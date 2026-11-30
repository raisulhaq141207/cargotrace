<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_authenticated_user_can_view_news_index(): void
    {
        News::create([
            'title' => 'Suez Canal Transit Protocol Update',
            'slug' => 'suez-canal-transit-protocol-update',
            'category' => 'PORT_ADVISORY',
            'summary' => 'Updated convoy transit schedule.',
            'content' => 'Full detailed guidance text.',
            'published_at' => now(),
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->customer)->get(route('news.index'));

        $response->assertOk()
            ->assertSee('Global Logistics News')
            ->assertSee('Loading global news from multiple publishers');
    }

    public function test_authenticated_user_can_view_news_detail(): void
    {
        $news = News::create([
            'title' => 'Gale Warning in Singapore Strait',
            'slug' => 'gale-warning-singapore-strait',
            'category' => 'WEATHER_ALERT',
            'summary' => 'Weather alert for marine vessels.',
            'content' => 'Full weather advisory content text.',
            'published_at' => now(),
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->customer)->get(route('news.show', $news->slug));

        $response->assertOk()
            ->assertSee('Gale Warning in Singapore Strait')
            ->assertSee('Full weather advisory content text');
    }

    public function test_authenticated_user_can_poll_filtered_global_news_from_multiple_sources(): void
    {
        Cache::forget('news-aggregator.global.v1');
        Cache::forget('news-aggregator.global.last-good.v1');
        config(['services.news.sources' => [
            ['id' => 'bbc-world', 'name' => 'BBC World', 'url' => 'https://feeds.bbc.test/world.xml', 'category' => 'Global Trade'],
            ['id' => 'freightwaves', 'name' => 'FreightWaves', 'url' => 'https://feeds.freight.test/logistics.xml', 'category' => 'Supply Chain'],
        ]]);
        $feed = '<?xml version="1.0"?><rss version="2.0"><channel><item><title>Singapore Strait Weather Update</title><link>https://publisher.test/singapore-weather</link><pubDate>Wed, 11 Nov 2026 06:00:00 GMT</pubDate><description>Weather disruption affects the shipping lane.</description></item></channel></rss>';
        Http::fake([
            'feeds.bbc.test/*' => Http::response($feed, 200, ['Content-Type' => 'application/rss+xml']),
            'feeds.freight.test/*' => Http::response($feed, 200, ['Content-Type' => 'application/rss+xml']),
        ]);

        $response = $this->actingAs($this->customer)
            ->getJson(route('realtime.news-feed', [
                'category' => 'Weather & Disruptions',
                'search' => 'Singapore',
            ]));

        $response->assertOk()
            ->assertJsonPath('source', 'CargoTrace Global News')
            ->assertJsonPath('count', 1)
            ->assertJsonPath('articles.0.title', 'Singapore Strait Weather Update')
            ->assertJsonPath('articles.0.source', 'BBC World')
            ->assertJsonPath('articles.0.category', 'Weather & Disruptions')
            ->assertJsonPath('articles.0.url', 'https://publisher.test/singapore-weather')
            ->assertJsonPath('availableSources.0', 'BBC World');

        Http::assertSent(fn ($request) => str_contains($request->url(), 'feeds.bbc.test/world.xml'));
        Http::assertSent(fn ($request) => str_contains($request->url(), 'feeds.freight.test/logistics.xml'));
    }

    public function test_news_feed_returns_a_graceful_error_state_when_all_sources_fail(): void
    {
        Cache::forget('news-aggregator.global.v1');
        Cache::forget('news-aggregator.global.last-good.v1');
        config(['services.news.sources' => [
            ['id' => 'unavailable', 'name' => 'Unavailable Publisher', 'url' => 'https://feeds.unavailable.test/rss.xml', 'category' => 'Global Trade'],
        ]]);
        Http::fake([
            'feeds.unavailable.test/*' => Http::response('Unavailable', 503),
        ]);

        $this->actingAs($this->customer)
            ->getJson(route('realtime.news-feed'))
            ->assertOk()
            ->assertJsonPath('source', 'CargoTrace Global News')
            ->assertJsonPath('count', 0)
            ->assertJsonPath('failedSources.0', 'Unavailable Publisher');
    }

    public function test_dashboard_loads_the_global_news_feed(): void
    {
        $response = $this->actingAs($this->customer)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Real-Time News')
            ->assertSee(route('realtime.news-feed'), false)
            ->assertSee('Loading global news from multiple publishers');
    }

    public function test_admin_can_publish_new_advisory(): void
    {
        $payload = [
            'title' => 'New Port Tariff Regulations 2026',
            'category' => 'REGULATORY',
            'summary' => 'Summary of new port charges.',
            'content' => 'Detailed regulation breakdown.',
            'is_breaking' => true,
        ];

        $response = $this->actingAs($this->admin)->post(route('news.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('news', [
            'title' => 'New Port Tariff Regulations 2026',
            'category' => 'REGULATORY',
            'is_breaking' => true,
        ]);
    }

    public function test_admin_can_delete_advisory(): void
    {
        $news = News::create([
            'title' => 'Obsolete Notice',
            'slug' => 'obsolete-notice',
            'category' => 'PORT_ADVISORY',
            'summary' => 'Old notice.',
            'content' => 'Old content.',
            'published_at' => now(),
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('news.destroy', $news));

        $response->assertRedirect(route('news.index'));
        $this->assertDatabaseMissing('news', [
            'id' => $news->id,
        ]);
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('news.index'));
        $response->assertRedirect(route('login'));
    }
}
