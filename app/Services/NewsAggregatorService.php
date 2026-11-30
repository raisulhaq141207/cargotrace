<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use SimpleXMLElement;
use Throwable;

class NewsAggregatorService
{
    public const CATEGORIES = [
        'Breaking News',
        'Shipping',
        'Maritime',
        'Air Cargo',
        'Supply Chain',
        'Global Trade',
        'Ports',
        'Customs',
        'Weather & Disruptions',
        'Economy',
        'Technology',
    ];

    private const CACHE_KEY = 'news-aggregator.global.v1';
    private const LAST_GOOD_CACHE_KEY = 'news-aggregator.global.last-good.v1';
    private const CACHE_MINUTES = 10;

    /**
     * Return a filtered page from the latest normalized global news collection.
     *
     * @return array<string, mixed>
     */
    public function latest(array $filters = [], bool $refresh = false): array
    {
        $feed = $this->cacheResults($refresh);
        $articles = $feed['articles'];

        if (!empty($filters['breaking'])) {
            $articles = array_values(array_filter($articles, fn (array $article): bool => $article['isBreaking']));
        }

        if (!empty($filters['category'])) {
            $category = $this->normalizeCategory((string) $filters['category']);
            $articles = array_values(array_filter($articles, fn (array $article): bool => $category === 'Breaking News'
                ? $article['isBreaking']
                : $article['category'] === $category));
        }

        if (!empty($filters['source'])) {
            $source = mb_strtolower(trim((string) $filters['source']));
            $articles = array_values(array_filter(
                $articles,
                fn (array $article): bool => mb_strtolower($article['source']) === $source
            ));
        }

        if (!empty($filters['region'])) {
            $region = mb_strtolower(trim((string) $filters['region']));
            $articles = array_values(array_filter(
                $articles,
                fn (array $article): bool => mb_strtolower((string) $article['region']) === $region
            ));
        }

        if (!empty($filters['search'])) {
            $search = mb_strtolower(trim((string) $filters['search']));
            $articles = array_values(array_filter($articles, function (array $article) use ($search): bool {
                return str_contains(mb_strtolower($article['title'] . ' ' . $article['description'] . ' ' . $article['source']), $search);
            }));
        }

        if (($filters['sort'] ?? 'latest') === 'oldest') {
            $articles = array_reverse($articles);
        }

        $total = count($articles);
        $page = max(1, (int) ($filters['page'] ?? 1));
        $limit = min(50, max(1, (int) ($filters['limit'] ?? 20)));

        return [
            ...$feed,
            'articles' => array_slice($articles, ($page - 1) * $limit, $limit),
            'count' => $total,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'lastPage' => max(1, (int) ceil($total / $limit)),
            ],
        ];
    }

    /**
     * Fetch all configured feeds concurrently; failed feeds do not block healthy sources.
     *
     * @return array{articles: array<int, array<string, mixed>>, availableSources: array<int, string>, failedSources: array<int, string>}
     */
    public function fetchAllSources(): array
    {
        $sources = config('services.news.sources', []);
        $responses = [];

        try {
            $responses = Http::pool(function (Pool $pool) use ($sources): array {
                $requests = [];
                foreach ($sources as $source) {
                    $requests[$source['id']] = $pool->as($source['id'])
                        ->accept('application/rss+xml, application/atom+xml, application/xml, text/xml')
                        ->withUserAgent('CargoTrace Global News/1.0 (+https://cargotrace.local)')
                        ->timeout(8)
                        ->get($source['url']);
                }

                return $requests;
            });
        } catch (Throwable $exception) {
            Log::warning('Unable to request global news feeds.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);
        }

        $articles = [];
        $availableSources = [];
        $failedSources = [];

        foreach ($sources as $source) {
            $response = $responses[$source['id']] ?? null;

            if (!($response instanceof Response) || !$response->successful()) {
                $failedSources[] = $source['name'];
                continue;
            }

            try {
                $items = $this->parseRSS($response->body());
                $sourceArticles = [];
                foreach ($items as $item) {
                    $article = $this->normalizeArticle($item, $source);
                    if ($article !== null) {
                        $sourceArticles[] = $article;
                    }
                }

                $availableSources[] = $source['name'];
                array_push($articles, ...$sourceArticles);
            } catch (Throwable $exception) {
                $failedSources[] = $source['name'];
                Log::warning('Unable to parse a global news feed.', [
                    'source' => $source['name'],
                    'exception' => $exception::class,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        $articles = $this->sortByNewest($this->detectDuplicates($articles));
        $articles = array_slice($articles, 0, 150);
        $this->detectBreakingNews($articles);

        return compact('articles', 'availableSources', 'failedSources');
    }

    /**
     * Parse RSS 2.0 and Atom entries without allowing XML network access.
     *
     * @return array<int, SimpleXMLElement>
     */
    public function parseRSS(string $xml): array
    {
        $previousErrorMode = libxml_use_internal_errors(true);

        try {
            $feed = simplexml_load_string($xml, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
            if (!$feed) {
                throw new \UnexpectedValueException('The source returned invalid XML.');
            }

            $items = $feed->xpath('//*[local-name()="item"] | //*[local-name()="entry"]');

            return is_array($items) ? $items : [];
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }
    }

    /**
     * Convert a publisher feed item to a safe, stable article record.
     *
     * @return array<string, mixed>|null
     */
    public function normalizeArticle(SimpleXMLElement $item, array $source): ?array
    {
        $title = $this->plainText($this->xmlValue($item, ['title']));
        $url = $this->articleUrl($item);
        $date = $this->xmlValue($item, ['pubDate', 'published', 'updated', 'date']);
        if ($title === '' || $url === null || $date === '') {
            return null;
        }

        try {
            $published = Carbon::parse($date);
        } catch (Throwable) {
            return null;
        }

        $description = $this->plainText($this->xmlValue($item, ['description', 'summary', 'encoded', 'content']));
        $image = $this->imageUrl($item);
        $category = $this->categorizeArticle($title . ' ' . $description, $source['category'] ?? null);
        $canonicalUrl = $this->canonicalUrl($url);

        return [
            'id' => hash('sha256', mb_strtolower($title) . '|' . $canonicalUrl . '|' . $source['id']),
            'title' => Str::limit($title, 240, ''),
            'description' => Str::limit($description, 360, ''),
            'summary' => Str::limit($description, 240, ''),
            'url' => $url,
            'image' => $image,
            'image_url' => $image,
            'source' => $source['name'],
            'category' => $category,
            'category_label' => $category,
            'region' => $this->detectRegion($title . ' ' . $description),
            'publishedAt' => $published->toIso8601String(),
            'published_at_iso' => $published->toIso8601String(),
            'published_at' => $published->format('d M Y, H:i'),
            'time_ago' => $published->diffForHumans(),
            'fetchedAt' => now()->toIso8601String(),
            'isBreaking' => $this->isBreaking($title, $published),
            'is_breaking' => $this->isBreaking($title, $published),
        ];
    }

    public function categorizeArticle(string $text, ?string $default = null): string
    {
        $text = mb_strtolower($text);
        $categories = [
            'Weather & Disruptions' => ['weather', 'storm', 'typhoon', 'hurricane', 'flood', 'disruption', 'earthquake', 'wildfire', 'closure', 'fog'],
            'Customs' => ['customs', 'tariff', 'duty-free', 'border clearance', 'import duty'],
            'Ports' => ['port', 'terminal', 'harbor', 'harbour', 'canal', 'dock', 'container hub'],
            'Air Cargo' => ['air cargo', 'air freight', 'cargo airline', 'aviation', 'airport', 'aircraft'],
            'Shipping' => ['shipping', 'freight', 'vessel', 'container ship', 'cargo ship', 'tanker', 'carrier', 'sailing'],
            'Maritime' => ['maritime', 'seafarer', 'ocean', 'sea lane', 'marine'],
            'Supply Chain' => ['supply chain', 'logistics', 'warehouse', 'distribution', 'last mile', 'supply-chain'],
            'Global Trade' => ['global trade', 'trade deal', 'trade route', 'export', 'import', 'trade agreement'],
            'Economy' => ['economy', 'economic', 'market', 'inflation', 'gdp', 'currency', 'business'],
            'Technology' => ['technology', 'automation', 'artificial intelligence', 'digital', 'software', 'robotics'],
        ];

        foreach ($categories as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $category;
                }
            }
        }

        return in_array($default, self::CATEGORIES, true) ? $default : 'Global Trade';
    }

    /**
     * Keep the first occurrence of a story, deduplicating by canonical URL and normalized title.
     *
     * @param array<int, array<string, mixed>> $articles
     * @return array<int, array<string, mixed>>
     */
    public function detectDuplicates(array $articles): array
    {
        $seenUrls = [];
        $seenTitles = [];
        $unique = [];

        foreach ($articles as $article) {
            $url = $this->canonicalUrl($article['url']);
            $title = preg_replace('/[^a-z0-9]+/u', '', mb_strtolower($article['title'])) ?? '';
            if (isset($seenUrls[$url]) || ($title !== '' && isset($seenTitles[$title]))) {
                continue;
            }

            $seenUrls[$url] = true;
            $seenTitles[$title] = true;
            $unique[] = $article;
        }

        return $unique;
    }

    /**
     * @param array<int, array<string, mixed>> $articles
     * @return array<int, array<string, mixed>>
     */
    public function sortByNewest(array $articles): array
    {
        usort($articles, fn (array $a, array $b): int => Carbon::parse($b['publishedAt'])->timestamp <=> Carbon::parse($a['publishedAt'])->timestamp);

        return $articles;
    }

    /**
     * Mark articles that publishers identify as breaking or urgent.
     *
     * @param array<int, array<string, mixed>> $articles
     * @return array<int, array<string, mixed>>
     */
    public function detectBreakingNews(array &$articles): array
    {
        foreach ($articles as &$article) {
            $breaking = $this->isBreaking($article['title'], Carbon::parse($article['publishedAt']));
            $article['isBreaking'] = $breaking;
            $article['is_breaking'] = $breaking;
        }
        unset($article);

        return array_values(array_filter($articles, fn (array $article): bool => $article['isBreaking']));
    }

    /**
     * Fetch and cache a single global snapshot, retaining a last-known-good copy for outages.
     *
     * @return array<string, mixed>
     */
    public function cacheResults(bool $refresh = false): array
    {
        if (!$refresh && Cache::has(self::CACHE_KEY)) {
            return Cache::get(self::CACHE_KEY);
        }

        $lock = Cache::lock('news-aggregator.refresh-lock.v1', 30);
        if (!$lock->get()) {
            $lastGood = Cache::get(self::LAST_GOOD_CACHE_KEY);
            if (is_array($lastGood)) {
                return [...$lastGood, 'isStale' => true];
            }

            $timestamp = now()->toIso8601String();

            return [
                'articles' => [],
                'availableSources' => [],
                'failedSources' => [],
                'timestamp' => $timestamp,
                'lastUpdated' => $timestamp,
                'isStale' => true,
            ];
        }

        try {
            return $this->refreshCache();
        } finally {
            $lock->release();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function refreshCache(): array
    {
        $result = $this->fetchAllSources();
        $fetchedAt = now()->toIso8601String();

        if ($result['articles'] === [] && $result['failedSources'] !== []) {
            $stale = Cache::get(self::LAST_GOOD_CACHE_KEY);
            if (is_array($stale)) {
                $stale['isStale'] = true;
                $stale['failedSources'] = $result['failedSources'];

                return $stale;
            }
        }

        $snapshot = [
            ...$result,
            'timestamp' => $fetchedAt,
            'lastUpdated' => $fetchedAt,
            'isStale' => false,
        ];

        Cache::put(self::CACHE_KEY, $snapshot, now()->addMinutes(self::CACHE_MINUTES));
        if ($result['articles'] !== []) {
            Cache::put(self::LAST_GOOD_CACHE_KEY, $snapshot, now()->addDays(2));
        }

        return $snapshot;
    }

    private function normalizeCategory(string $category): string
    {
        $normalized = str_replace('-', ' ', trim($category));
        $aliases = [
            'PORT ADVISORY' => 'Ports',
            'WEATHER ALERT' => 'Weather & Disruptions',
            'REGULATORY' => 'Global Trade',
            'CARRIER UPDATE' => 'Shipping',
            'TRADE LANE' => 'Global Trade',
        ];
        if (isset($aliases[strtoupper($normalized)])) {
            return $aliases[strtoupper($normalized)];
        }

        foreach (self::CATEGORIES as $label) {
            if (mb_strtolower($label) === mb_strtolower($normalized)) {
                return $label;
            }
        }

        return $normalized;
    }

    private function isBreaking(string $title, Carbon $published): bool
    {
        return (bool) preg_match('/\b(breaking|urgent|emergency|alert|crisis)\b/i', $title)
            || ($published->greaterThan(now()->subMinutes(30)) && (bool) preg_match('/\b(attack|explosion|collision|closure|strike|evacuation)\b/i', $title));
    }

    private function detectRegion(string $text): ?string
    {
        $regions = [
            'Asia Pacific' => ['asia', 'china', 'japan', 'singapore', 'indonesia', 'india', 'korea', 'australia', 'new zealand', 'hong kong', 'vietnam', 'thailand', 'malaysia', 'philippines'],
            'Europe' => ['europe', 'united kingdom', 'britain', 'france', 'germany', 'netherlands', 'rotterdam', 'belgium', 'italy', 'spain', 'sweden', 'norway', 'denmark', 'poland'],
            'Middle East' => ['middle east', 'united arab emirates', 'uae', 'dubai', 'saudi arabia', 'qatar', 'kuwait', 'oman', 'bahrain', 'yemen', 'iran', 'iraq'],
            'North America' => ['north america', 'united states', 'usa', 'canada', 'mexico', 'new york', 'los angeles', 'houston', 'vancouver'],
            'Latin America' => ['latin america', 'brazil', 'argentina', 'chile', 'panama', 'colombia', 'peru'],
            'Africa' => ['africa', 'south africa', 'egypt', 'kenya', 'nigeria', 'morocco', 'suez'],
        ];
        $text = mb_strtolower($text);

        foreach ($regions as $region => $keywords) {
            foreach ($keywords as $keyword) {
                if (preg_match('/(?<![\pL\pN])' . preg_quote($keyword, '/') . '(?![\pL\pN])/u', $text)) {
                    return $region;
                }
            }
        }

        return null;
    }

    private function plainText(string $value): string
    {
        $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = strip_tags($decoded);

        return trim(preg_replace('/\s+/u', ' ', $plain) ?? '');
    }

    private function xmlValue(SimpleXMLElement $item, array $names): string
    {
        foreach ($names as $name) {
            if (isset($item->{$name}) && trim((string) $item->{$name}) !== '') {
                return (string) $item->{$name};
            }
        }

        foreach ($item->getNamespaces(true) as $namespace) {
            foreach ($item->children($namespace) as $child) {
                if (in_array($child->getName(), $names, true) && trim((string) $child) !== '') {
                    return (string) $child;
                }
            }
        }

        return '';
    }

    private function articleUrl(SimpleXMLElement $item): ?string
    {
        if (isset($item->link) && trim((string) $item->link) !== '') {
            return $this->safeHttpsUrl(trim((string) $item->link));
        }

        foreach ($item->link ?? [] as $link) {
            $attributes = $link->attributes();
            if (isset($attributes['href'])) {
                $url = $this->safeHttpsUrl((string) $attributes['href']);
                if ($url !== null) {
                    return $url;
                }
            }
        }

        return null;
    }

    private function imageUrl(SimpleXMLElement $item): ?string
    {
        foreach (['enclosure', 'thumbnail', 'content'] as $element) {
            if (!isset($item->{$element})) {
                continue;
            }
            $attributes = $item->{$element}->attributes();
            if (isset($attributes['url'])) {
                $url = $this->safeHttpsUrl((string) $attributes['url']);
                if ($url !== null) {
                    return $url;
                }
            }
        }

        foreach ($item->children('media', true) as $media) {
            $attributes = $media->attributes();
            if (isset($attributes['url'])) {
                $url = $this->safeHttpsUrl((string) $attributes['url']);
                if ($url !== null) {
                    return $url;
                }
            }
        }

        return null;
    }

    private function safeHttpsUrl(string $url): ?string
    {
        $parts = parse_url($url);
        if (!filter_var($url, FILTER_VALIDATE_URL)
            || ($parts['scheme'] ?? null) !== 'https'
            || empty($parts['host'])
            || isset($parts['user'])
            || isset($parts['pass'])) {
            return null;
        }

        return $url;
    }

    private function canonicalUrl(string $url): string
    {
        $parts = parse_url($url);
        if (!$parts || empty($parts['host'])) {
            return $url;
        }

        $path = rtrim($parts['path'] ?? '', '/');

        return mb_strtolower($parts['host']) . $path;
    }
}
