<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - CargoTrace Global Visibility Platform</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            800: '#0f2238',
                            900: '#0b192c',
                            950: '#071220',
                        },
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#0284c7',
                            600: '#0369a1',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts & Font Awesome Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Leaflet.js Map CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            color-scheme: light;
            --surface: #ffffff;
            --ink: #10243b;
            --muted: #6b7b90;
            --line: #e6edf4;
            --accent: #0e7490;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fc; }
        html, body { max-width: 100%; }

        .leaflet-container {
            z-index: 1;
            font-family: inherit;
        }

        main {
            scroll-behavior: smooth;
        }

        .bg-white.rounded-2xl, .bg-white.rounded-xl {
            border-color: var(--line);
            box-shadow: 0 5px 20px rgba(33, 75, 120, .045);
            transition: box-shadow .22s ease, transform .22s ease, border-color .22s ease;
        }

        .bg-white.rounded-2xl:hover, .bg-white.rounded-xl:hover {
            border-color: #d6e2ec;
            box-shadow: 0 10px 28px rgba(33, 75, 120, .075);
        }

        #dashboard-shell > * {
            animation: rise-in .55s both;
        }

        #dashboard-shell > *:nth-child(2) { animation-delay: .06s; }
        #dashboard-shell > *:nth-child(3) { animation-delay: .12s; }
        #dashboard-shell > *:nth-child(4) { animation-delay: .18s; }
        #dashboard-shell > *:nth-child(5) { animation-delay: .24s; }

        @keyframes rise-in {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .live-dot {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, .55);
            animation: live-pulse 1.8s infinite;
        }

        .vessel-icon {
            animation: vessel-pulse 2.4s ease-in-out infinite;
        }

        .route-animated {
            animation: route-flow 3s linear infinite;
        }

        @keyframes live-pulse {
            70% { box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        @keyframes vessel-pulse {
            50% { transform: scale(1.08); }
        }

        @keyframes route-flow {
            to { stroke-dashoffset: -26; }
        }

        .currency-result {
            transition: opacity .2s ease, transform .2s ease;
        }

        .currency-result.is-updating {
            opacity: .45;
            transform: translateY(2px);
        }

        .mobile-shortcut {
            -webkit-tap-highlight-color: transparent;
        }

        main h1 {
            color: #172f50;
            letter-spacing: -.035em;
        }

        main h2,
        main h3 {
            color: #203b5e;
        }

        main .bg-white.rounded-2xl,
        main .bg-white.rounded-xl {
            border-color: #e2eaf4;
            box-shadow: 0 4px 18px rgba(30, 64, 110, .055);
        }

        main .bg-white.rounded-2xl:hover,
        main .bg-white.rounded-xl:hover {
            border-color: #d3e1f1;
            box-shadow: 0 9px 24px rgba(30, 64, 110, .085);
        }

        main button.bg-slate-800,
        main a.bg-slate-800 {
            background-color: #1769db;
        }

        main button.bg-slate-800:hover,
        main a.bg-slate-800:hover {
            background-color: #1558bd;
        }

        main label {
            color: #526782;
        }

        main input:not([type="checkbox"]):not([type="radio"]),
        main select,
        main textarea {
            border-color: #dce5f1;
            border-radius: .65rem;
        }

        main input:not([type="checkbox"]):not([type="radio"]):focus,
        main select:focus,
        main textarea:focus {
            border-color: #60a5fa;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
        }

        main table thead {
            background: #f7f9fc;
            color: #74839b;
        }

        main table tbody tr {
            transition: background-color .18s ease;
        }

        main table tbody tr:hover {
            background-color: #f8faff;
        }

        main table th {
            font-size: 9px;
            letter-spacing: .08em;
        }

        main details > summary {
            color: #1769db;
        }

        @media (max-width: 767px) {
            body { overflow-x: hidden; }
            main, main > * { min-width: 0; }
            main .overflow-x-auto {
                max-width: 100%;
                -webkit-overflow-scrolling: touch;
            }
            main input:not([type="checkbox"]):not([type="radio"]),
            main select,
            main textarea {
                max-width: 100%;
                min-height: 42px;
                font-size: 16px;
            }
            main input[type="checkbox"],
            main input[type="radio"] {
                min-height: 0;
            }
            main button,
            main a {
                -webkit-tap-highlight-color: transparent;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-full bg-[#f4f7fc] text-slate-800 antialiased">
    @auth
    @php
        $userNames = explode(' ', auth()->user()->name);
        $initials = strtoupper(substr($userNames[0] ?? 'U', 0, 1) . substr($userNames[1] ?? '', 0, 1));
        if (strlen($initials) === 1) $initials .= strtoupper(substr($userNames[0] ?? 'U', 1, 1));
        $unreadCount = auth()->user()->unreadNotifications()->count();
        $navItem = 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-[11px] font-semibold transition';
        $navActive = 'bg-[#1769db] text-white shadow-lg shadow-blue-950/20';
        $navIdle = 'text-slate-300 hover:bg-white/10 hover:text-white';
    @endphp
    <div class="min-h-screen md:flex">
        <aside class="hidden md:fixed md:inset-y-0 md:flex md:w-[252px] md:flex-col md:border-r md:border-[#17345d] md:bg-[#071b3a]">
            <a href="{{ route('dashboard') }}" class="flex h-[76px] items-center gap-3 border-b border-white/10 px-6">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1769db] text-white shadow-md shadow-blue-950/30"><i class="fa-solid fa-ship"></i></span>
                <span><span class="block text-[16px] font-extrabold tracking-tight text-white">CargoTrace</span><span class="block text-[9px] font-medium text-blue-200/70">Track · Manage · Deliver</span></span>
            </a>
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}" class="{{ $navItem }} {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}"><i class="fa-solid fa-gauge-high w-4 text-center"></i><span>Dashboard</span></a>
                <a href="{{ route('shipments.index') }}" class="{{ $navItem }} {{ request()->routeIs('shipments.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-boxes-stacked w-4 text-center"></i><span>{{ auth()->user()->isCustomer() ? 'My Shipments' : 'Global Shipments' }}</span></a>
                <a href="{{ route('tracking.index') }}" class="{{ $navItem }} {{ request()->routeIs('tracking.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-location-crosshairs w-4 text-center"></i><span>Live Tracking</span></a>
                <a href="{{ route('tracking.index') }}" class="{{ $navItem }} {{ $navIdle }}"><i class="fa-solid fa-earth-americas w-4 text-center"></i><span>Global Map</span></a>
                <a href="{{ route('news.index') }}" class="{{ $navItem }} {{ request()->routeIs('news.*') ? $navActive : $navIdle }}"><i class="fa-regular fa-newspaper w-4 text-center"></i><span>News &amp; Updates</span><span class="ml-auto rounded-full bg-emerald-400/15 px-1.5 py-0.5 text-[8px] font-bold text-emerald-300">LIVE</span></a>
                <a href="{{ route('currency.index') }}" class="{{ $navItem }} {{ request()->routeIs('currency.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-money-bill-transfer w-4 text-center"></i><span>Currency Converter</span></a>
                <a href="{{ route('exceptions.index') }}" class="{{ $navItem }} {{ request()->routeIs('exceptions.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-triangle-exclamation w-4 text-center"></i><span>Exceptions</span></a>
                <a href="{{ route('reports.index') }}" class="{{ $navItem }} {{ request()->routeIs('reports.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-chart-pie w-4 text-center"></i><span>Analytics</span></a>
                <a href="{{ route('notifications.index') }}" class="{{ $navItem }} {{ request()->routeIs('notifications.*') ? $navActive : $navIdle }}"><i class="fa-regular fa-bell w-4 text-center"></i><span>Notifications</span>@if($unreadCount > 0)<span class="ml-auto rounded-full bg-rose-500 px-1.5 py-0.5 text-[9px] text-white">{{ $unreadCount }}</span>@endif</a>
                <a href="{{ route('settings.edit') }}" class="{{ $navItem }} {{ request()->routeIs('settings.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-gear w-4 text-center"></i><span>Settings</span></a>
                @unless(auth()->user()->isCustomer())
                <a href="{{ route('carriers.index') }}" class="{{ $navItem }} {{ request()->routeIs('carriers.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-truck w-4 text-center"></i><span>Carriers</span></a>
                @endunless
                @if(auth()->user()->isAdmin())
                <a href="{{ route('audit-logs.index') }}" class="{{ $navItem }} {{ request()->routeIs('audit-logs.*') ? $navActive : $navIdle }}"><i class="fa-solid fa-shield-halved w-4 text-center"></i><span>Audit Logs</span></a>
                @endif
            </nav>
            <div class="px-3 pb-3">
                <div class="rounded-2xl border border-white/10 bg-white/[.06] p-3.5">
                    <span class="mb-2 flex h-8 w-8 items-center justify-center rounded-lg bg-blue-500/20 text-blue-200"><i class="fa-solid fa-earth-americas text-sm"></i></span>
                    <p class="text-[11px] font-bold text-white">Logistics without borders</p>
                    <p class="mt-1 text-[9px] leading-relaxed text-blue-100/60">One clear view of every shipment, everywhere.</p>
                    <a href="{{ route('tracking.index') }}" class="mt-3 inline-flex items-center gap-1.5 text-[9px] font-bold text-blue-300 transition hover:text-white">Explore global tracking <i class="fa-solid fa-arrow-right text-[8px]"></i></a>
                </div>
            </div>
            <div class="border-t border-white/10 p-3">
                <div class="flex items-center gap-2.5 rounded-xl p-2.5 transition hover:bg-white/[.06]">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-500/20 text-[11px] font-extrabold text-blue-200">{{ $initials }}</span>
                    <span class="min-w-0 flex-1"><span class="block truncate text-[10px] font-bold text-white">{{ auth()->user()->name }}</span><span class="block text-[9px] capitalize text-blue-200/60">{{ auth()->user()->role }}</span></span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="rounded-lg p-2 text-blue-200/60 transition hover:bg-rose-500/15 hover:text-rose-200" aria-label="Sign out"><i class="fa-solid fa-arrow-right-from-bracket text-xs"></i></button></form>
                </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1 md:ml-[252px]">
            <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
                <div class="flex h-[68px] items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2 md:hidden"><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-600 text-white"><i class="fa-solid fa-ship text-xs"></i></span><span class="text-sm font-extrabold text-[#132c4e]">CargoTrace</span></a>
                    <form method="GET" action="{{ route('shipments.index') }}" class="relative hidden w-full max-w-[560px] sm:block">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[11px] text-slate-400"></i>
                        <input type="search" name="search" value="{{ request()->routeIs('shipments.*') ? request('search') : '' }}" placeholder="Search shipment, tracking number, or destination..." aria-label="Search shipments" class="h-10 w-full rounded-xl border border-slate-200 bg-[#f7f9fc] pl-10 pr-4 text-xs text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-sky-300 focus:bg-white focus:ring-4 focus:ring-sky-50">
                    </form>
                    <div class="ml-auto flex items-center gap-2 sm:gap-3">
                        <label class="hidden items-center gap-1.5 rounded-lg border border-slate-200 px-2.5 py-2 text-[10px] font-semibold text-slate-600 sm:flex">
                            <i class="fa-solid fa-globe text-slate-400"></i>
                            <select aria-label="Language" class="border-0 bg-transparent p-0 pr-4 text-[10px] font-semibold text-slate-600 focus:ring-0"><option>EN</option></select>
                        </label>
                        <span class="hidden items-center gap-1 rounded-full bg-emerald-50 px-2 py-1 text-[9px] font-bold text-emerald-700 sm:inline-flex"><span class="live-dot h-1.5 w-1.5 rounded-full bg-emerald-500"></span> LIVE</span>
                        <a href="{{ route('notifications.index') }}" class="relative flex h-9 w-9 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100" aria-label="Notifikasi"><i class="fa-regular fa-bell text-sm"></i><span id="nav-notif-badge" class="absolute right-1.5 top-1.5 {{ $unreadCount > 0 ? '' : 'hidden' }}"><span class="flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[8px] font-bold text-white"><span id="nav-notif-count">{{ $unreadCount }}</span></span></span></a>
                        <span class="hidden h-8 w-px bg-slate-200 sm:block"></span>
                        <span class="hidden text-right sm:block"><span class="block max-w-[120px] truncate text-[10px] font-bold text-slate-800">{{ auth()->user()->name }}</span><span class="block text-[9px] capitalize text-slate-400">{{ auth()->user()->role }}</span></span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-100 text-[10px] font-extrabold text-sky-700">{{ $initials }}</span>
                        <button id="mobile-menu-toggle" type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 md:hidden" aria-controls="mobile-navigation" aria-expanded="false" aria-label="Buka menu navigasi" onclick="toggleMobileNavigation()">
                            <i id="mobile-menu-icon" class="fa-solid fa-bars"></i>
                        </button>
                    </div>
                </div>
                <nav id="mobile-navigation" aria-label="Navigasi lengkap" class="hidden border-t border-slate-100 bg-white px-4 py-3 shadow-lg md:hidden">
                    <div class="grid max-h-[65vh] grid-cols-2 gap-2 overflow-y-auto">
                        <a href="{{ route('dashboard') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-gauge-high w-4 text-center"></i>Dashboard</a>
                        <a href="{{ route('shipments.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('shipments.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-boxes-stacked w-4 text-center"></i>{{ auth()->user()->isCustomer() ? 'My Shipments' : 'Shipments' }}</a>
                        <a href="{{ route('tracking.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('tracking.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-earth-americas w-4 text-center"></i>Live Tracking &amp; Map</a>
                        <a href="{{ route('news.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('news.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-regular fa-newspaper w-4 text-center"></i>News &amp; Updates</a>
                        <a href="{{ route('currency.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('currency.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-money-bill-transfer w-4 text-center"></i>Currency Converter</a>
                        <a href="{{ route('exceptions.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('exceptions.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-triangle-exclamation w-4 text-center"></i>Exceptions</a>
                        <a href="{{ route('reports.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-chart-pie w-4 text-center"></i>Analytics</a>
                        <a href="{{ route('notifications.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('notifications.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-regular fa-bell w-4 text-center"></i>Notifications @if($unreadCount > 0)<span class="rounded-full bg-rose-500 px-1.5 py-0.5 text-[9px] text-white">{{ $unreadCount }}</span>@endif</a>
                        <a href="{{ route('settings.edit') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('settings.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-gear w-4 text-center"></i>Settings</a>
                        @unless(auth()->user()->isCustomer())
                        <a href="{{ route('carriers.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('carriers.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-truck w-4 text-center"></i>Carriers</a>
                        @endunless
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('audit-logs.index') }}" class="flex min-h-[44px] items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold {{ request()->routeIs('audit-logs.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"><i class="fa-solid fa-shield-halved w-4 text-center"></i>Audit Logs</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="col-span-2 border-t border-slate-100 pt-2">
                            @csrf
                            <button type="submit" class="flex min-h-[44px] w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-600 hover:bg-rose-50"><i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i>Sign out</button>
                        </form>
                    </div>
                </nav>
            </header>
            <nav aria-label="Navigasi cepat" class="flex w-full min-w-0 max-w-full gap-2 overflow-x-auto px-4 pt-3 md:hidden">
                <a href="{{ route('dashboard') }}" class="mobile-shortcut shrink-0 rounded-lg bg-white px-3 py-2 text-[10px] font-semibold text-slate-600 shadow-sm"><i class="fa-solid fa-gauge-high mr-1 text-sky-600"></i>Dashboard</a>
                <a href="{{ route('shipments.index') }}" class="mobile-shortcut shrink-0 rounded-lg bg-white px-3 py-2 text-[10px] font-semibold text-slate-600 shadow-sm"><i class="fa-solid fa-boxes-stacked mr-1 text-sky-600"></i>Shipments</a>
                <a href="{{ route('tracking.index') }}" class="mobile-shortcut shrink-0 rounded-lg bg-white px-3 py-2 text-[10px] font-semibold text-slate-600 shadow-sm"><i class="fa-solid fa-earth-americas mr-1 text-sky-600"></i>Map</a>
                <a href="{{ route('news.index') }}" class="mobile-shortcut shrink-0 rounded-lg bg-white px-3 py-2 text-[10px] font-semibold text-slate-600 shadow-sm"><i class="fa-regular fa-newspaper mr-1 text-sky-600"></i>News</a>
                <a href="{{ route('notifications.index') }}" class="mobile-shortcut shrink-0 rounded-lg bg-white px-3 py-2 text-[10px] font-semibold text-slate-600 shadow-sm"><i class="fa-regular fa-bell mr-1 text-sky-600"></i>Alerts</a>
            </nav>
            <main class="min-h-[calc(100vh-68px)] px-4 py-5 sm:px-6 lg:px-8 lg:py-7">
                @if(session('success'))
                <div class="mb-4 flex items-center rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-xs text-emerald-800"><i class="fa-solid fa-circle-check mr-2.5 text-base text-emerald-500"></i><span class="font-medium">{{ session('success') }}</span></div>
                @endif
                @if(session('error'))
                <div class="mb-4 flex items-center rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-800"><i class="fa-solid fa-triangle-exclamation mr-2.5 text-base text-rose-500"></i><span class="font-medium">{{ session('error') }}</span></div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    @auth
    <script>
        window.toggleMobileNavigation = function(forceClose = false) {
            const menu = document.getElementById('mobile-navigation');
            const toggle = document.getElementById('mobile-menu-toggle');
            const icon = document.getElementById('mobile-menu-icon');
            if (!menu || !toggle || !icon) return;

            const shouldOpen = forceClose ? false : menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !shouldOpen);
            toggle.setAttribute('aria-expanded', String(shouldOpen));
            toggle.setAttribute('aria-label', shouldOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            icon.classList.toggle('fa-bars', !shouldOpen);
            icon.classList.toggle('fa-xmark', shouldOpen);
        };

        document.querySelectorAll('#mobile-navigation a').forEach(link => {
            link.addEventListener('click', () => window.toggleMobileNavigation(true));
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') window.toggleMobileNavigation(true);
        });
    </script>
    @endauth

    <!-- Global Notification Polling -->
    @auth
    <script>
        (function() {
            async function syncNotifications() {
                try {
                    const res = await fetch('{{ route('realtime.dashboard-stats') }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    const badge = document.getElementById('nav-notif-badge');
                    const count = document.getElementById('nav-notif-count');
                    if (badge && count) {
                        const val = data.unread_notifications || 0;
                        count.textContent = val;
                        if (val > 0) badge.classList.remove('hidden');
                        else badge.classList.add('hidden');
                    }
                } catch(e) {}
            }
            setInterval(syncNotifications, 10000);
        })();
    </script>
    @endauth

    @stack('scripts')
</body>
</html>
