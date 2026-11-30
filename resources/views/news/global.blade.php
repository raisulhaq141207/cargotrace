@extends('layouts.app')

@section('title', 'Global Logistics News')
@section('header_title', 'Global Logistics News')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <header class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.16em] text-blue-700">CargoTrace intelligence</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#071b3a] sm:text-3xl">Global Logistics News</h1>
            <p class="mt-2 text-sm text-slate-500">Shipping, trade, supply chain, and world updates from international publishers.</p>
            <p class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] text-slate-400">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2 py-1 font-bold text-emerald-700"><span class="live-dot h-1.5 w-1.5 rounded-full bg-emerald-500"></span> LIVE</span>
                <span id="news-last-updated">Connecting to news sources…</span>
                <span id="news-source-health" class="hidden text-amber-700"></span>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if(!auth()->user()->isCustomer())
            <a href="{{ route('news.create') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-bold text-slate-700 transition hover:bg-slate-50"><i class="fa-solid fa-plus text-blue-600"></i> Publish Advisory</a>
            @endif
            <button type="button" id="news-refresh" class="inline-flex items-center gap-2 rounded-xl bg-[#1769db] px-3.5 py-2.5 text-[11px] font-bold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100"><i id="news-refresh-icon" class="fa-solid fa-rotate text-[10px]"></i> Refresh news</button>
        </div>
    </header>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5" aria-label="News filters">
        <form id="news-filter-form" class="grid gap-3 md:grid-cols-2 xl:grid-cols-[minmax(240px,1fr)_repeat(4,minmax(130px,.38fr))_auto]">
            <label class="relative block">
                <span class="sr-only">Search news</span>
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                <input id="news-search" type="search" value="{{ request('search') }}" maxlength="160" placeholder="Search shipping, ports, trade…" class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3 text-xs focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
            </label>
            <label class="block">
                <span class="sr-only">Category</span>
                <select id="news-category" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 focus:border-blue-400 focus:ring-4 focus:ring-blue-50">
                    <option value="">All categories</option>
                    <option value="Breaking News">Breaking News</option>
                    @foreach($categories as $category)
                    @if($category !== 'Breaking News')
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endif
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="sr-only">Source</span>
                <select id="news-source" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 focus:border-blue-400 focus:ring-4 focus:ring-blue-50">
                    <option value="">All sources</option>
                </select>
            </label>
            <label class="block">
                <span class="sr-only">Region</span>
                <select id="news-region" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 focus:border-blue-400 focus:ring-4 focus:ring-blue-50">
                    <option value="">All regions</option>
                </select>
            </label>
            <label class="block">
                <span class="sr-only">Sort order</span>
                <select id="news-sort" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 focus:border-blue-400 focus:ring-4 focus:ring-blue-50">
                    <option value="latest">Latest first</option>
                    <option value="oldest">Oldest first</option>
                </select>
            </label>
            <button type="submit" class="h-10 rounded-xl border border-slate-200 px-4 text-xs font-bold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">Search</button>
        </form>

        <div id="news-category-tabs" class="mt-4 flex gap-2 overflow-x-auto border-t border-slate-100 pt-4" role="group" aria-label="News categories">
            <button type="button" data-category="" class="shrink-0 rounded-full bg-blue-600 px-3 py-1.5 text-[10px] font-bold text-white">All</button>
            @foreach($categories as $category)
            <button type="button" data-category="{{ $category }}" class="shrink-0 rounded-full bg-slate-100 px-3 py-1.5 text-[10px] font-bold text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">{{ $category }}</button>
            @endforeach
        </div>
    </section>

    <section id="news-featured" class="hidden overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm" aria-label="Featured breaking news"></section>

    <div id="news-outage" class="hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800" role="status"></div>
    <section id="news-articles" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-live="polite">
        <div class="col-span-full rounded-2xl border border-slate-200 bg-white py-14 text-center">
            <i class="fa-solid fa-spinner fa-spin text-2xl text-blue-600"></i>
            <p class="mt-3 text-xs font-semibold text-slate-600">Loading global news from multiple publishers…</p>
        </div>
    </section>
    <nav class="flex items-center justify-between gap-3" aria-label="News pagination">
        <p id="news-pagination-label" class="text-[10px] text-slate-400"></p>
        <div class="flex gap-2">
            <button type="button" id="news-previous" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-slate-600 disabled:cursor-not-allowed disabled:opacity-40">Previous</button>
            <button type="button" id="news-next" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-slate-600 disabled:cursor-not-allowed disabled:opacity-40">Next</button>
        </div>
    </nav>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const feedUrl = @json(route('realtime.news-feed'));
    const refreshUrl = @json(route('realtime.news-feed.refresh'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const perPage = 12;
    const state = {
        page: 1,
        category: @json(request('category', '')),
        search: @json(request('search', '')),
        source: '',
        region: '',
        sort: 'latest',
        fetching: false,
        timer: null
    };
    const grid = document.getElementById('news-articles');
    const featured = document.getElementById('news-featured');
    const lastUpdated = document.getElementById('news-last-updated');
    const refreshButton = document.getElementById('news-refresh');
    const sourceSelect = document.getElementById('news-source');
    const regionSelect = document.getElementById('news-region');
    let seenSources = new Set();
    let firstLoad = true;

    function safeHttpsUrl(value) {
        try {
            const url = new URL(value);
            return url.protocol === 'https:' && !url.username && !url.password ? url.href : null;
        } catch {
            return null;
        }
    }

    function relativeTime(value) {
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return 'Publication time unavailable';
        const minutes = Math.round((date.getTime() - Date.now()) / 60000);
        const formatter = new Intl.RelativeTimeFormat(undefined, { numeric: 'auto' });
        if (Math.abs(minutes) < 60) return formatter.format(minutes, 'minute');
        if (Math.abs(minutes) < 1440) return formatter.format(Math.round(minutes / 60), 'hour');
        return formatter.format(Math.round(minutes / 1440), 'day');
    }

    function imageElement(url, title, featuredImage = false) {
        const valid = safeHttpsUrl(url);
        const wrapper = document.createElement('div');
        wrapper.className = featuredImage
            ? 'flex min-h-48 items-center justify-center bg-gradient-to-br from-blue-50 to-slate-100 sm:min-h-64'
            : 'flex h-44 items-center justify-center overflow-hidden bg-gradient-to-br from-blue-50 to-slate-100';
        if (valid) {
            const image = document.createElement('img');
            image.src = valid;
            image.alt = title || 'News article image';
            image.loading = 'lazy';
            image.referrerPolicy = 'no-referrer';
            image.className = featuredImage ? 'h-full max-h-80 w-full object-cover' : 'h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]';
            image.addEventListener('error', () => {
                const fallback = document.createElement('i');
                fallback.className = 'fa-solid fa-earth-americas text-3xl text-blue-300';
                wrapper.replaceChildren(fallback);
            }, { once: true });
            wrapper.append(image);
        } else {
            const fallback = document.createElement('i');
            fallback.className = 'fa-solid fa-earth-americas text-3xl text-blue-300';
            wrapper.append(fallback);
        }
        return wrapper;
    }

    function updateFilters() {
        document.getElementById('news-search').value = state.search;
        document.getElementById('news-category').value = state.category;
        document.getElementById('news-sort').value = state.sort;
        for (const button of document.querySelectorAll('#news-category-tabs [data-category]')) {
            const active = button.dataset.category === state.category;
            button.className = `shrink-0 rounded-full px-3 py-1.5 text-[10px] font-bold transition ${active ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-700'}`;
        }
    }

    function renderFeatured(article) {
        if (!article) {
            featured.classList.add('hidden');
            featured.replaceChildren();
            return;
        }
        featured.classList.remove('hidden');
        featured.replaceChildren();
        const layout = document.createElement('div');
        layout.className = 'grid md:grid-cols-[.8fr_1.2fr]';
        layout.append(imageElement(article.image, article.title, true));

        const content = document.createElement('div');
        content.className = 'flex flex-col items-start justify-center p-5 sm:p-7';
        const badge = document.createElement('span');
        badge.className = 'rounded-full bg-rose-50 px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wider text-rose-600';
        badge.textContent = 'Breaking News';
        const meta = document.createElement('p');
        meta.className = 'mt-3 text-[10px] font-bold uppercase tracking-wide text-blue-700';
        meta.textContent = `${article.source} · ${article.category} · ${relativeTime(article.publishedAt)}`;
        const title = document.createElement('h2');
        title.className = 'mt-2 text-lg font-extrabold leading-snug text-[#102b4d] sm:text-xl';
        title.textContent = article.title;
        const summary = document.createElement('p');
        summary.className = 'mt-2 line-clamp-3 text-xs leading-6 text-slate-500';
        summary.textContent = article.description || 'Open the publisher story for details.';
        const link = safeHttpsUrl(article.url);
        if (link) {
            const anchor = document.createElement('a');
            anchor.href = link;
            anchor.target = '_blank';
            anchor.rel = 'noopener noreferrer';
            anchor.className = 'mt-4 inline-flex items-center gap-2 text-[11px] font-bold text-blue-700 hover:text-blue-900';
            anchor.textContent = 'Read full story';
            const icon = document.createElement('i');
            icon.className = 'fa-solid fa-arrow-up-right-from-square text-[9px]';
            anchor.append(icon);
            content.append(badge, meta, title, summary, anchor);
        } else {
            content.append(badge, meta, title, summary);
        }
        layout.append(content);
        featured.append(layout);
    }

    function renderArticles(articles) {
        if (!articles.length) {
            const empty = document.createElement('div');
            empty.className = 'col-span-full rounded-2xl border border-slate-200 bg-white py-14 text-center';
            const icon = document.createElement('i');
            icon.className = 'fa-regular fa-newspaper text-3xl text-slate-300';
            const message = document.createElement('p');
            message.className = 'mt-3 text-xs font-semibold text-slate-600';
            message.textContent = 'No news articles match these filters.';
            empty.append(icon, message);
            grid.replaceChildren(empty);
            return;
        }

        const cards = articles.map(article => {
            const card = document.createElement('article');
            card.className = 'group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-blue-100 hover:shadow-md';
            card.append(imageElement(article.image, article.title));
            const content = document.createElement('div');
            content.className = 'p-4';
            const meta = document.createElement('div');
            meta.className = 'flex flex-wrap items-center justify-between gap-2 text-[9px]';
            const category = document.createElement('span');
            category.className = 'rounded-full bg-blue-50 px-2 py-1 font-bold text-blue-700';
            category.textContent = article.category || 'Global Trade';
            const time = document.createElement('time');
            time.className = 'text-slate-400';
            time.dateTime = article.publishedAt || '';
            time.textContent = relativeTime(article.publishedAt);
            meta.append(category, time);
            const source = document.createElement('p');
            source.className = 'mt-3 text-[9px] font-bold uppercase tracking-wide text-slate-400';
            source.textContent = `${article.source || 'International publisher'}${article.region ? ` · ${article.region}` : ''}`;
            const title = document.createElement('h2');
            title.className = 'mt-1 line-clamp-3 text-sm font-extrabold leading-snug text-[#17345d]';
            title.textContent = article.title;
            const summary = document.createElement('p');
            summary.className = 'mt-2 line-clamp-3 text-[11px] leading-5 text-slate-500';
            summary.textContent = article.description || 'Read the original publisher article for more information.';
            const url = safeHttpsUrl(article.url);
            if (url) {
                const link = document.createElement('a');
                link.href = url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.className = 'mt-4 inline-flex items-center gap-1.5 text-[10px] font-bold text-blue-700 transition hover:text-blue-900';
                link.textContent = 'Read at source';
                const icon = document.createElement('i');
                icon.className = 'fa-solid fa-arrow-up-right-from-square text-[8px]';
                link.append(icon);
                content.append(meta, source, title, summary, link);
            } else {
                content.append(meta, source, title, summary);
            }
            card.append(content);
            return card;
        });
        grid.replaceChildren(...cards);
    }

    function updateSources(sources) {
        const current = sourceSelect.value;
        const found = new Set(sources.filter(Boolean));
        if ([...found].every(source => seenSources.has(source))) return;
        seenSources = new Set([...seenSources, ...found]);
        const options = [...seenSources].sort().map(source => {
            const option = document.createElement('option');
            option.value = source;
            option.textContent = source;
            return option;
        });
        sourceSelect.replaceChildren(Object.assign(document.createElement('option'), { value: '', textContent: 'All sources' }), ...options);
        sourceSelect.value = current;
    }

    function updateRegions(articles) {
        const current = regionSelect.value;
        const regions = [...new Set(articles.map(article => article.region).filter(Boolean))].sort();
        const options = regions.map(region => {
            const option = document.createElement('option');
            option.value = region;
            option.textContent = region;
            return option;
        });
        regionSelect.replaceChildren(Object.assign(document.createElement('option'), { value: '', textContent: 'All regions' }), ...options);
        regionSelect.value = regions.includes(current) ? current : '';
        state.region = regionSelect.value;
    }

    function formatUpdatedAt(timestamp) {
        if (!timestamp) return 'Update time unavailable';
        const date = new Date(timestamp);
        return Number.isNaN(date.getTime()) ? 'Update time unavailable' : `Last updated ${relativeTime(date.toISOString())}`;
    }

    async function loadNews({ refresh = false } = {}) {
        if (state.fetching) return;
        state.fetching = true;
        refreshButton.disabled = true;
        document.getElementById('news-refresh-icon').classList.add('animate-spin');
        const params = new URLSearchParams({ page: String(state.page), limit: String(perPage), sort: state.sort });
        if (state.category === 'Breaking News') params.set('breaking', '1');
        else if (state.category) params.set('category', state.category);
        if (state.search) params.set('search', state.search);
        if (state.source) params.set('source', state.source);
        if (state.region) params.set('region', state.region);

        try {
            let response;
            if (refresh) {
                response = await fetch(refreshUrl, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify(Object.fromEntries(params))
                });
            } else {
                response = await fetch(`${feedUrl}?${params}`, {
                    cache: 'no-store',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
            }
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'The news feed is temporarily unavailable.');
            if (data.source !== 'CargoTrace Global News' || !Array.isArray(data.articles)) throw new Error('The news feed returned an invalid response.');

            const filtered = data.articles;
            if (state.category === 'Breaking News') {
                renderFeatured(filtered.find(article => article.isBreaking) || null);
            } else {
                renderFeatured(data.articles.find(article => article.isBreaking) || null);
            }
            renderArticles(filtered);
            updateSources(data.availableSources || []);
            updateRegions(filtered);
            const failed = Array.isArray(data.failedSources) ? data.failedSources : [];
            const outage = document.getElementById('news-outage');
            outage.classList.toggle('hidden', failed.length === 0 && !data.isStale);
            outage.textContent = failed.length || data.isStale
                ? `Some news sources are temporarily unavailable${failed.length ? ` (${failed.join(', ')})` : ''}. Showing the latest available updates.`
                : '';
            lastUpdated.textContent = `${data.isStale ? 'Cached update · ' : ''}${formatUpdatedAt(data.lastUpdated || data.timestamp)} · ${data.availableSources?.length || 0} sources`;
            const pagination = data.pagination || { page: state.page, lastPage: 1, total: filtered.length };
            document.getElementById('news-pagination-label').textContent = pagination.total
                ? `Page ${pagination.page} of ${pagination.lastPage} · ${pagination.total} articles`
                : '';
            document.getElementById('news-previous').disabled = pagination.page <= 1;
            document.getElementById('news-next').disabled = pagination.page >= pagination.lastPage;
            firstLoad = false;
        } catch (exception) {
            const outage = document.getElementById('news-outage');
            outage.classList.remove('hidden');
            outage.textContent = 'Some news sources are temporarily unavailable. Showing the latest available updates; retry in a moment.';
            if (firstLoad) {
                const message = document.createElement('div');
                message.className = 'col-span-full rounded-2xl border border-rose-200 bg-rose-50 p-6 text-center text-xs text-rose-700';
                message.textContent = exception.message || 'News is temporarily unavailable. Please try again.';
                grid.replaceChildren(message);
            }
            lastUpdated.textContent = 'News temporarily unavailable';
        } finally {
            state.fetching = false;
            refreshButton.disabled = false;
            document.getElementById('news-refresh-icon').classList.remove('animate-spin');
        }
    }

    document.getElementById('news-filter-form').addEventListener('submit', event => {
        event.preventDefault();
        state.search = document.getElementById('news-search').value.trim();
        state.category = document.getElementById('news-category').value;
        state.sort = document.getElementById('news-sort').value;
        state.source = sourceSelect.value;
        state.region = regionSelect.value;
        state.page = 1;
        loadNews();
    });
    document.getElementById('news-category').addEventListener('change', event => {
        state.category = event.target.value;
        state.page = 1;
        updateFilters();
        loadNews();
    });
    document.getElementById('news-sort').addEventListener('change', event => {
        state.sort = event.target.value;
        state.page = 1;
        loadNews();
    });
    document.getElementById('news-category-tabs').addEventListener('click', event => {
        const button = event.target.closest('[data-category]');
        if (!button) return;
        state.category = button.dataset.category;
        state.page = 1;
        updateFilters();
        loadNews();
    });
    sourceSelect.addEventListener('change', () => {
        state.source = sourceSelect.value;
        state.page = 1;
        loadNews();
    });
    regionSelect.addEventListener('change', () => {
        state.region = regionSelect.value;
        state.page = 1;
        loadNews();
    });
    document.getElementById('news-previous').addEventListener('click', () => {
        state.page = Math.max(1, state.page - 1);
        loadNews();
    });
    document.getElementById('news-next').addEventListener('click', () => {
        state.page += 1;
        loadNews();
    });
    refreshButton.addEventListener('click', () => loadNews({ refresh: true }));
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) loadNews();
    });

    updateFilters();
    loadNews();
    state.timer = window.setInterval(() => {
        if (!document.hidden) loadNews();
    }, 60000);
});
</script>
@endpush
