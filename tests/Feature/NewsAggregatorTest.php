<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\NewsAggregatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use SimpleXMLElement;
use Tests\TestCase;

class NewsAggregatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('news-aggregator.global.v1');
        Cache::forget('news-aggregator.global.last-good.v1');
    }

    public function test_authenticated_news_api_aggregates_feeds_deduplicates_and_reports_partial_failures(): void
    {
        config(['services.news.sources' => [
            ['id' => 'world-one', 'name' => 'World Publisher', 'url' => 'https://world.test/rss.xml', 'category' => 'Global Trade'],
            ['id' => 'logistics', 'name' => 'Logistics Publisher', 'url' => 'https://logistics.test/rss.xml', 'category' => 'Shipping'],
            ['id' => 'unavailable', 'name' => 'Unavailable Publisher', 'url' => 'https://unavailable.test/rss.xml', 'category' => 'Global Trade'],
        ]]);
        $worldFeed = '<?xml version="1.0"?><rss><channel>
            <item><title>Singapore container ship resumes transit</title><link>https://publisher.test/story-one</link><pubDate>Wed, 11 Nov 2026 06:00:00 GMT</pubDate><description>Shipping updates for the route.</description></item>
            <item><title>Port closure alert issued</title><link>https://publisher.test/story-two</link><pubDate>Wed, 11 Nov 2026 07:00:00 GMT</pubDate><description>Port authorities issue a safety alert.</description></item>
        </channel></rss>';
        $duplicateFeed = '<?xml version="1.0"?><rss><channel>
            <item><title>Singapore container ship resumes transit</title><link>https://another-publisher.test/same-story</link><pubDate>Wed, 11 Nov 2026 05:00:00 GMT</pubDate><description>Same story from another feed.</description></item>
        </channel></rss>';
        Http::fake([
            'world.test/*' => Http::response($worldFeed, 200, ['Content-Type' => 'application/rss+xml']),
            'logistics.test/*' => Http::response($duplicateFeed, 200, ['Content-Type' => 'application/rss+xml']),
            'unavailable.test/*' => Http::response('Unavailable', 503),
        ]);

        $response = $this->actingAs(User::factory()->create(), 'sanctum')
            ->getJson('/api/news?limit=10');

        $response->assertOk()
            ->assertJsonPath('source', 'CargoTrace Global News')
            ->assertJsonPath('count', 2)
            ->assertJsonPath('pagination.total', 2)
            ->assertJsonPath('failedSources.0', 'Unavailable Publisher')
            ->assertJsonPath('articles.0.title', 'Port closure alert issued')
            ->assertJsonPath('articles.0.isBreaking', true)
            ->assertJsonPath('articles.1.category', 'Shipping')
            ->assertJsonPath('articles.1.region', 'Asia Pacific');

        Http::assertSent(fn ($request) => str_contains($request->url(), 'world.test/rss.xml'));
        Http::assertSent(fn ($request) => str_contains($request->url(), 'logistics.test/rss.xml'));
    }

    public function test_stale_news_snapshot_is_returned_when_all_sources_are_unavailable(): void
    {
        config(['services.news.sources' => [
            ['id' => 'publisher', 'name' => 'Publisher', 'url' => 'https://publisher.test/rss.xml', 'category' => 'Shipping'],
        ]]);
        Http::fakeSequence('publisher.test/*')
            ->push(
                '<rss><channel><item><title>Fresh shipping story</title><link>https://publisher.test/story</link><pubDate>Wed, 11 Nov 2026 06:00:00 GMT</pubDate></item></channel></rss>',
                200
            )
            ->push('Unavailable', 503);

        $service = app(NewsAggregatorService::class);
        $service->latest();
        Cache::forget('news-aggregator.global.v1');
        $feed = $service->latest();

        $this->assertTrue($feed['isStale']);
        $this->assertSame('Fresh shipping story', $feed['articles'][0]['title']);
        $this->assertSame(['Publisher'], $feed['failedSources']);
    }

    public function test_connection_failure_from_one_feed_does_not_discard_successful_sources(): void
    {
        config(['services.news.sources' => [
            ['id' => 'healthy', 'name' => 'Healthy Publisher', 'url' => 'https://healthy.test/rss.xml', 'category' => 'Shipping'],
            ['id' => 'offline', 'name' => 'Offline Publisher', 'url' => 'https://offline.test/rss.xml', 'category' => 'Global Trade'],
        ]]);
        Http::fake([
            'healthy.test/*' => Http::response(
                '<rss><channel><item><title>Carrier shipping update</title><link>https://healthy.test/story</link><pubDate>Wed, 11 Nov 2026 06:00:00 GMT</pubDate></item></channel></rss>',
                200
            ),
            'offline.test/*' => Http::failedConnection(),
        ]);

        $feed = app(NewsAggregatorService::class)->latest();

        $this->assertCount(1, $feed['articles']);
        $this->assertSame(['Healthy Publisher'], $feed['availableSources']);
        $this->assertSame(['Offline Publisher'], $feed['failedSources']);
    }

    public function test_atom_articles_are_normalized_and_unsafe_links_are_rejected(): void
    {
        $service = app(NewsAggregatorService::class);
        $source = ['id' => 'publisher', 'name' => 'Publisher', 'category' => 'Global Trade'];
        $items = $service->parseRSS(
            '<feed xmlns="http://www.w3.org/2005/Atom"><entry><title>Air cargo capacity expands</title><link href="https://publisher.test/air"/><updated>2026-11-11T08:00:00Z</updated><summary><![CDATA[<b>New cargo capacity</b> announced.]]></summary></entry></feed>'
        );

        $this->assertCount(1, $items);
        $article = $service->normalizeArticle($items[0], $source);
        $this->assertInstanceOf(SimpleXMLElement::class, $items[0]);
        $this->assertSame('Air Cargo', $article['category']);
        $this->assertSame('New cargo capacity announced.', $article['description']);

        $unsafe = $service->parseRSS(
            '<rss><channel><item><title>Unsafe destination</title><link>javascript:alert(1)</link><pubDate>Wed, 11 Nov 2026 06:00:00 GMT</pubDate></item></channel></rss>'
        );
        $this->assertNull($service->normalizeArticle($unsafe[0], $source));
    }
}
