@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', auth()->user()->isCustomer() ? 'Customer Portal' : (auth()->user()->isOperator() ? 'Operations Workspace' : 'Admin Workspace'))

@section('content')
@php($isCustomer = auth()->user()->isCustomer())
<div id="dashboard-shell" class="space-y-5">

    <section class="relative isolate overflow-hidden rounded-[24px] border border-blue-100 bg-[#edf5ff] shadow-sm">
        <div class="grid min-h-[250px] lg:grid-cols-[1.1fr_.9fr]">
            <div class="relative z-10 flex flex-col items-start justify-center p-6 sm:p-8 lg:p-10">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white/80 px-3 py-1.5 text-[9px] font-bold uppercase tracking-[.14em] text-blue-700">
                    <span class="live-dot h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Global visibility platform
                </span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[#071b3a] sm:text-4xl">CargoTrace</h1>
                <p class="mt-1 text-base font-bold text-[#1769db] sm:text-lg">Global Logistics, Real-Time Insights</p>
                <p class="mt-2 max-w-xl text-xs leading-6 text-slate-600 sm:text-sm">Track shipments, get live updates, and stay informed with the latest logistics news worldwide.</p>
                <div class="mt-4 flex items-center gap-2 rounded-xl border border-blue-100 bg-white/80 px-3 py-2 lg:hidden">
                    <span class="live-dot h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500">World time · UTC</span>
                    <time id="utc-clock-mobile" class="text-[10px] font-extrabold text-[#071b3a]">--:--:--</time>
                    <span id="utc-date-mobile" class="text-[9px] text-slate-500"></span>
                </div>
                <div class="mt-5 flex flex-wrap gap-2.5">
                    <a href="#dashboard-statistics" class="inline-flex items-center gap-2 rounded-xl bg-[#1769db] px-4 py-2.5 text-[11px] font-bold text-white shadow-md shadow-blue-900/15 transition hover:-translate-y-0.5 hover:bg-blue-700">Explore Features <i class="fa-solid fa-arrow-down text-[9px]"></i></a>
                    <a href="{{ route('tracking.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-4 py-2.5 text-[11px] font-bold text-[#17345d] transition hover:-translate-y-0.5 hover:border-blue-300 hover:bg-blue-50"><i class="fa-regular fa-circle-play text-blue-600"></i> Watch Demo</a>
                </div>
            </div>
            <div class="relative hidden min-h-[250px] overflow-hidden lg:block" aria-hidden="true">
                <div class="absolute inset-y-0 right-0 w-full bg-gradient-to-br from-[#dbeaff] via-[#e7f2ff] to-[#f3f8ff]"></div>
                <div class="absolute right-[-40px] top-[-100px] h-[360px] w-[360px] rounded-full border border-blue-200/60"></div>
                <div class="absolute right-[-5px] top-[-65px] h-[290px] w-[290px] rounded-full border border-blue-200/60"></div>
                <svg class="absolute inset-0 h-full w-full" viewBox="0 0 560 280" fill="none">
                    <path d="M66 183C146 83 234 217 310 126C365 61 428 94 506 47" stroke="#73A8F5" stroke-width="2" stroke-dasharray="5 7" class="route-animated"/>
                    <path d="M70 183C161 230 210 42 310 126C382 185 436 190 506 47" stroke="#A4C8FA" stroke-width="1.5" stroke-dasharray="3 7"/>
                    <circle cx="66" cy="183" r="6" fill="#1769DB"/><circle cx="310" cy="126" r="7" fill="#fff" stroke="#1769DB" stroke-width="3"/><circle cx="506" cy="47" r="6" fill="#16A979"/>
                </svg>
                <div class="absolute left-[12%] top-[54%] flex h-10 w-10 items-center justify-center rounded-full bg-white text-blue-700 shadow-lg shadow-blue-900/10"><i class="fa-solid fa-ship"></i></div>
                <div class="absolute left-[53%] top-[38%] flex h-10 w-10 items-center justify-center rounded-full bg-white text-blue-700 shadow-lg shadow-blue-900/10"><i class="fa-solid fa-plane"></i></div>
                <div class="absolute right-[10%] top-[10%] flex h-10 w-10 items-center justify-center rounded-full bg-white text-emerald-600 shadow-lg shadow-blue-900/10"><i class="fa-solid fa-warehouse"></i></div>
                <div class="absolute bottom-5 right-5 flex min-w-[164px] items-center gap-3 rounded-2xl border border-white/80 bg-white/95 px-4 py-3 shadow-lg shadow-blue-900/10">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i class="fa-regular fa-clock"></i></span>
                    <span><span class="block text-[8px] font-bold uppercase tracking-[.12em] text-slate-400">World time · UTC</span><time id="utc-clock" class="mt-0.5 block text-lg font-extrabold leading-tight tracking-wide text-[#071b3a]">--:--:--</time><span id="utc-date" class="block text-[9px] font-medium text-slate-500">Loading date...</span></span>
                </div>
                <span class="absolute bottom-[37%] left-[28%] rounded-full bg-white/80 px-2.5 py-1 text-[8px] font-bold text-blue-800 shadow-sm">Asia Pacific</span>
                <span class="absolute right-[18%] top-[43%] rounded-full bg-white/80 px-2.5 py-1 text-[8px] font-bold text-blue-800 shadow-sm">Europe</span>
            </div>
        </div>
    </section>

    <section class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.16em] text-sky-700">{{ $isCustomer ? 'Customer workspace' : 'Global logistics operations' }}</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-[#172f50]">{{ $isCustomer ? 'My Shipments' : 'Operations Overview' }}</h2>
            <p class="mt-1 text-xs text-slate-500">{{ $isCustomer ? 'Track and manage visibility across your shipments.' : 'A live view of your global shipping activity.' }}</p>
        </div>
        @unless($isCustomer)
        <a href="{{ route('shipments.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1769db] px-4 py-2.5 text-[10px] font-bold text-white shadow-md shadow-blue-700/15 transition hover:-translate-y-0.5 hover:bg-blue-700">
            <i class="fa-solid fa-plus"></i> New Shipment
        </a>
        @else
        <a href="{{ route('shipments.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1769db] px-4 py-2.5 text-[10px] font-bold text-white shadow-md shadow-blue-700/15 transition hover:bg-blue-700">
            <i class="fa-solid fa-box"></i> Track shipment
        </a>
        @endunless
    </section>

    <!-- Breaking Maritime Advisory Banner (Live Polled) -->
    <div id="dashboard-breaking-banner" class="{{ (isset($breakingNews) && $breakingNews) ? '' : 'hidden' }} flex items-center justify-between gap-3 rounded-xl border border-rose-100 bg-white px-4 py-2.5 text-xs shadow-sm">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="flex shrink-0 items-center gap-1 rounded-full border border-rose-100 bg-rose-50 px-2 py-0.5 text-[10px] font-bold uppercase text-rose-600">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-ping"></span> Advisory
            </span>
            <span id="dashboard-breaking-title" class="truncate font-bold text-slate-700">{{ $breakingNews?->title }}</span>
            <span id="dashboard-breaking-summary" class="hidden truncate text-slate-400 sm:inline">— {{ $breakingNews?->summary }}</span>
        </div>
        <a id="dashboard-breaking-link" href="{{ route('news.index') }}" class="ml-3 flex shrink-0 items-center gap-1 font-semibold text-sky-700 hover:text-sky-900">
            <span>View global news</span> &rarr;
        </a>
    </div>

    <!-- Shipment overview -->
    <div id="dashboard-statistics" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        
        <!-- Total Shipments -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3.5 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-box"></i>
            </div>
            <div>
                <div class="text-[11px] font-medium text-slate-500">{{ $isCustomer ? 'My Shipments' : 'Total Shipments' }}</div>
                <div id="stat-total" class="text-2xl font-bold text-slate-900 leading-tight">{{ number_format($totalShipments) }}</div>
            </div>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3.5 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <div class="text-[11px] font-medium text-slate-500">In Transit</div>
                <div id="stat-intransit" class="text-2xl font-bold text-slate-900 leading-tight">{{ number_format($inTransitCount) }}</div>
            </div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3.5 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-truck"></i>
            </div>
            <div>
                <div class="text-[11px] font-medium text-slate-500">Delivered</div>
                <div id="stat-delivered" class="text-2xl font-bold text-slate-900 leading-tight">{{ number_format($deliveredCount) }}</div>
            </div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3.5 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <div class="text-[11px] font-medium text-slate-500">Exceptions</div>
                <div id="stat-exceptions" class="text-2xl font-bold text-slate-900 leading-tight">{{ number_format($openExceptionsCount) }}</div>
                <div class="text-[9px] text-slate-400">Open issues</div>
            </div>
        </div>

    </div>

    <!-- 2. Middle Row: 3 Widget Cards (Shipments by Status, Delay Rate by Carrier, Shipment Map) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Widget 1: Shipments by Status (Bar Chart + Total Badge) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm lg:col-span-4 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $isCustomer ? 'Status kiriman saya' : 'Shipments by Status' }}</h3>
                        <p class="text-[11px] text-slate-400">{{ $isCustomer ? 'Ringkasan perjalanan seluruh kiriman Anda' : 'Overview of shipments by status' }}</p>
                    </div>
                </div>

                <!-- Legend on Top -->
                <div class="flex flex-wrap items-center gap-3 mt-3 text-[10px] text-slate-600 font-medium">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#0284c7]"></span> In Transit (<span id="legend-intransit">{{ $inTransitCount }}</span>)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#10b981]"></span> Delivered (<span id="legend-delivered">{{ $deliveredCount }}</span>)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#f97316]"></span> Delayed (<span id="legend-delayed">{{ $delayedCount }}</span>)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#ef4444]"></span> Open Exceptions (<span id="legend-exceptions">{{ $openExceptionsCount }}</span>)
                    </span>
                </div>
            </div>

            <!-- Bar Chart & Total Box -->
            <div class="flex items-end gap-3 mt-4">
                <div class="relative h-44 min-w-0 flex-1">
                    <canvas id="statusBarChart"></canvas>
                </div>
                <div class="bg-sky-50/70 border border-sky-100 rounded-xl p-3 text-center shrink-0 w-28">
                    <div id="stat-total-badge" class="text-2xl font-extrabold text-sky-600 leading-tight">{{ $totalShipments }}</div>
                    <div class="text-[10px] text-slate-500 font-medium mt-0.5">{{ $isCustomer ? 'My Shipments' : 'Total Shipments' }}</div>
                </div>
            </div>
        </div>

        <!-- Widget 2: Delay Rate by Carrier (Donut Chart + Center Text + Legend List) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm lg:col-span-3 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">{{ $isCustomer ? 'Ketepatan pengiriman' : 'Delay Rate by Carrier' }}</h3>
                <p class="text-[11px] text-slate-400">{{ $isCustomer ? 'Ringkasan keterlambatan pada kiriman Anda' : 'Distribution of delay rates across carriers' }}</p>
            </div>

            <!-- Donut + Legend Layout -->
            <div class="my-auto flex flex-col items-stretch justify-between gap-4 pt-2 sm:flex-row sm:items-center">
                <!-- Donut Chart with Center Text Overlay -->
                <div class="relative flex h-36 w-36 shrink-0 items-center justify-center self-center sm:self-auto">
                    <canvas id="carrierDonutChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                        <span id="donut-avg-rate" class="text-lg font-extrabold text-slate-900 leading-none">{{ $delayRate }}%</span>
                        <span class="text-[9px] text-slate-400 font-semibold uppercase tracking-tight mt-0.5">Average Delay Rate</span>
                    </div>
                </div>

                <!-- Carrier Legend List -->
                <div class="min-w-0 flex-1 space-y-2.5 pr-2">
                    @forelse($carrierChartData as $c)
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2 truncate">
                            <span class="w-2.5 h-2.5 rounded-sm shrink-0" style="background-color: {{ $c['color'] }}"></span>
                            <span class="font-medium text-slate-700 truncate text-[11px]">{{ $c['name'] }}</span>
                        </div>
                        <span class="font-bold text-slate-600 text-[11px] shrink-0 ml-1">{{ $c['percentage'] }}%</span>
                    </div>
                    @empty
                    <div class="text-xs text-slate-400">No active carriers.</div>
                    @endforelse
                </div>
            </div>

            <div class="text-[10px] text-slate-400 pt-2 border-t border-slate-100 flex items-center justify-between">
                <span>Threshold: {{ config('cargotrace.delay_threshold_hours', 12) }}h</span>
                <span class="text-emerald-600 font-semibold">Active Fleet</span>
            </div>
        </div>

        <!-- Widget 3: Shipment Map (Interactive Leaflet Map with World View) -->
        <div id="global-tracking-map" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm lg:col-span-5 flex flex-col justify-between">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Global Tracking Map</h3>
                    <p class="text-[11px] text-slate-400">Real-time global routes &amp; locations</p>
                </div>
                <a href="{{ route('tracking.index') }}" class="text-[11px] font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                    <span>World Map</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                </a>
            </div>

            <!-- Mini Map Canvas -->
            <div class="relative rounded-xl overflow-hidden border border-slate-200 h-44">
                <div id="shipmentMiniMap" class="w-full h-full"></div>
            </div>

            <div class="flex items-center justify-between text-[10px] text-slate-500 font-medium pt-2.5">
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Origin (A)</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-sky-500"></span> Transit (B)</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Target (C)</span>
            </div>
        </div>

    </div>

    <!-- 3. Bottom Row: Recent Shipments Table (Matches Mockup Table Design) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- Table Header Bar with Filter & Export -->
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">{{ $isCustomer ? 'Kiriman terbaru saya' : 'Recent Shipments' }}</h3>
                <p class="text-xs text-slate-400">{{ $isCustomer ? 'Pantau perkembangan kiriman Anda' : 'Live overview of all shipments' }}</p>
            </div>

            <div class="flex items-center gap-2.5">
                <!-- Filter Dropdown Button -->
                <div class="relative" id="filterDropdownContainer">
                    <button type="button" onclick="document.getElementById('filterMenu').classList.toggle('hidden')"
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                        <i class="fa-solid fa-arrow-down-wide-short text-slate-400 text-[11px]"></i>
                        <span>Filter</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-slate-400"></i>
                    </button>
                    <!-- Filter Dropdown Menu -->
                    <div id="filterMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-200 p-2 z-20 text-xs">
                        <a href="{{ route('dashboard') }}" class="block px-3 py-1.5 rounded-lg hover:bg-slate-50 text-slate-700">All Shipments</a>
                        <a href="{{ route('dashboard', ['status' => 'IN_TRANSIT']) }}" class="block px-3 py-1.5 rounded-lg hover:bg-slate-50 text-slate-700">In Transit Only</a>
                        <a href="{{ route('dashboard', ['status' => 'DELAYED']) }}" class="block px-3 py-1.5 rounded-lg hover:bg-slate-50 text-slate-700">Delayed Only</a>
                        <a href="{{ route('dashboard', ['status' => 'DELIVERED']) }}" class="block px-3 py-1.5 rounded-lg hover:bg-slate-50 text-slate-700">Delivered Only</a>
                    </div>
                </div>

                <!-- Export CSV Button (Real Working Download) -->
                <a href="{{ route('shipments.export') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition shadow-sm">
                    <i class="fa-solid fa-download text-slate-400 text-[11px]"></i>
                    <span>Export</span>
                </a>
            </div>
        </div>

        <!-- Shipments Data Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-400 font-semibold text-[11px]">
                    <tr>
                        <th class="py-3 px-5">Shipment No.</th>
                        @unless($isCustomer)
                        <th class="py-3 px-5">Customer</th>
                        @endunless
                        <th class="py-3 px-5">Carrier</th>
                        <th class="py-3 px-5">Origin</th>
                        <th class="py-3 px-5">Destination</th>
                        <th class="py-3 px-5">ETA</th>
                        <th class="py-3 px-5">Status</th>
                    </tr>
                </thead>
                <tbody id="dashboard-shipments-tbody" class="divide-y divide-slate-100 font-medium">
                    @forelse($recentShipments as $s)
                    <tr class="hover:bg-slate-50/60 transition" data-id="{{ $s->id }}">
                        <!-- Shipment No (Blue Link) -->
                        <td class="py-3.5 px-5 font-bold text-sky-600 hover:underline">
                            <a href="{{ route('shipments.show', $s) }}">
                                {{ $s->shipment_number }}
                            </a>
                        </td>

                        <!-- Customer -->
                        @unless($isCustomer)
                        <td class="py-3.5 px-5 text-slate-700">
                            {{ $s->customer?->company ?? $s->customer?->name }}
                        </td>
                        @endunless

                        <!-- Carrier -->
                        <td class="py-3.5 px-5 text-slate-700">
                            {{ $s->carrier?->name }}
                        </td>

                        <!-- Origin -->
                        <td class="py-3.5 px-5 text-slate-600">
                            {{ $s->origin?->city }}, {{ $s->origin?->country }}
                        </td>

                        <!-- Destination -->
                        <td class="py-3.5 px-5 text-slate-600">
                            {{ $s->destination?->city }}, {{ $s->destination?->country }}
                        </td>

                        <!-- ETA -->
                        <td class="py-3.5 px-5 text-slate-600 font-mono text-[11px]">
                            {{ $s->estimated_arrival?->format('Y-m-d') ?? $s->expected_arrival?->format('Y-m-d') }}
                        </td>

                        <!-- Status Badge (Matching Red DELAYED, Cyan IN TRANSIT, Green DELIVERED) -->
                        <td class="py-3.5 px-5">
                            @if($s->is_delayed)
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-600 text-white shadow-sm">
                                DELAYED
                            </span>
                            @elseif($s->current_status === 'IN_TRANSIT')
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#0284c7] text-white shadow-sm">
                                IN TRANSIT
                            </span>
                            @elseif($s->current_status === 'DELIVERED')
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-600 text-white shadow-sm">
                                DELIVERED
                            </span>
                            @elseif($s->current_status === 'BOOKED')
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-sky-500 text-white shadow-sm">
                                BOOKED
                            </span>
                            @elseif($s->current_status === 'PICKED_UP')
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-indigo-500 text-white shadow-sm">
                                PICKED UP
                            </span>
                            @else
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-200 text-slate-700">
                                {{ $s->current_status }}
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $isCustomer ? 6 : 7 }}" class="py-8 text-center text-slate-400">No shipments found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('currency.partials.converter')

    <!-- 4. Maritime News & Port Advisories Widget -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span>Real-Time News</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                        <span class="live-dot h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        <span>Live Intel</span>
                    </span>
                </h3>
                <p class="text-xs text-slate-400">Global logistics headlines · updated <span id="dashboard-news-updated">connecting...</span></p>
            </div>
            <a href="{{ route('news.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                <span>View All News</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div id="dashboard-news-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="col-span-full py-4 text-center text-xs text-slate-400">Loading global news from multiple publishers…</div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function updateUtcClock() {
            const now = new Date();
            const time = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'UTC',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hourCycle: 'h23'
            }).format(now);
            const date = new Intl.DateTimeFormat('en-US', {
                timeZone: 'UTC',
                weekday: 'short',
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            }).format(now);
            const clock = document.getElementById('utc-clock');
            const mobileClock = document.getElementById('utc-clock-mobile');
            const dateLabel = document.getElementById('utc-date');
            const mobileDateLabel = document.getElementById('utc-date-mobile');
            if (clock) clock.textContent = time;
            if (mobileClock) mobileClock.textContent = time;
            if (dateLabel) dateLabel.textContent = date;
            if (mobileDateLabel) mobileDateLabel.textContent = date;
        }
        updateUtcClock();
        window.setInterval(updateUtcClock, 1000);

        function safeArticleUrl(value) {
            try {
                const url = new URL(value);
                return url.protocol === 'https:' && !url.username && !url.password ? url.href : null;
            } catch {
                return null;
            }
        }
        
        // ─────────────────────────────────────────────────────────────────
        // 1. Status Bar Chart (4 Bars: In Transit, Delivered, Delayed, Open Exc)
        // ─────────────────────────────────────────────────────────────────
        const ctxBar = document.getElementById('statusBarChart').getContext('2d');
        const statusBarChart = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['In Transit', 'Delivered', 'Delayed', 'Exceptions'],
                datasets: [{
                    data: [
                        {{ $inTransitCount }},
                        {{ $deliveredCount }},
                        {{ $delayedCount }},
                        {{ $openExceptionsCount }}
                    ],
                    backgroundColor: [
                        '#0284c7', // In Transit (Blue)
                        '#10b981', // Delivered (Green)
                        '#f97316', // Delayed (Orange)
                        '#ef4444'  // Exceptions (Red)
                    ],
                    borderRadius: 6,
                    barPercentage: 0.65,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.raw} shipments`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { size: 10 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });

        // ─────────────────────────────────────────────────────────────────
        // 2. Carrier Donut Chart (Delay Rate by Carrier)
        // ─────────────────────────────────────────────────────────────────
        const carrierData = {!! json_encode($carrierChartData) !!};
        const donutLabels = carrierData.map(c => c.name);
        const donutValues = carrierData.map(c => c.percentage);
        const donutColors = carrierData.map(c => c.color);

        const ctxDonut = document.getElementById('carrierDonutChart').getContext('2d');
        const carrierDonutChart = new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: donutLabels.length ? donutLabels : ['Standard'],
                datasets: [{
                    data: donutValues.length ? donutValues : [100],
                    backgroundColor: donutColors.length ? donutColors : ['#0284c7'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '72%'
            }
        });

        // ─────────────────────────────────────────────────────────────────
        // 3. Mini Leaflet World Map with Real Shipments & Waypoints
        // ─────────────────────────────────────────────────────────────────
        const mapShipments = {!! json_encode($mapShipments) !!};

        const miniMap = L.map('shipmentMiniMap', {
            zoomControl: false,
            attributionControl: true
        }).setView([20.0, 40.0], 1.5); // Global World Centering

        // OpenStreetMap global tiles with required attribution.
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(miniMap);

        // Zoom control in bottom right
        L.control.zoom({ position: 'bottomright' }).addTo(miniMap);

        // Render actual active world shipments
        const allBounds = [];

        mapShipments.forEach(s => {
            if (!s.origin_lat || !s.dest_lat) return;

            // Route line between Origin & Destination
            const routeLine = [
                [s.origin_lat, s.origin_lng],
                [s.current_lat, s.current_lng],
                [s.dest_lat, s.dest_lng]
            ];
            allBounds.push([s.origin_lat, s.origin_lng]);
            allBounds.push([s.dest_lat, s.dest_lng]);

            L.polyline(routeLine, {
                color: s.is_delayed ? '#ef4444' : '#0284c7',
                weight: 2,
                opacity: 0.7,
                dashArray: '4, 5',
                className: 'route-animated'
            }).addTo(miniMap);

            // Vessel Marker (B)
            const bIcon = L.divIcon({
                className: 'mini-map-pin',
                html: `<div class="vessel-icon" style="background-color:${s.is_delayed ? '#ef4444' : '#0284c7'}; width:18px; height:18px; border-radius:50%; border:2px solid #ffffff; box-shadow:0 1px 3px rgba(0,0,0,0.3); color:#ffffff; font-weight:bold; font-size:9px; display:flex; align-items:center; justify-content:center;">B</div>`,
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });

            L.marker([s.current_lat, s.current_lng], { icon: bIcon })
                .bindPopup(`<b>#${s.shipment_number}</b><br><small>${s.carrier || ''}</small><br><a href="${s.show_url}" style="color:#0284c7;font-weight:bold;">Track &rarr;</a>`)
                .addTo(miniMap);
        });

        // Always show primary global corridor if bounds found
        if (allBounds.length > 0) {
            miniMap.fitBounds(allBounds, { padding: [15, 15] });
        } else {
            // Default world coordinates (Jakarta to Rotterdam)
            miniMap.setView([15.0, 60.0], 2);
        }

        // ─────────────────────────────────────────────────────────────────
        // 4. Real-time Live Polling Engine (Every 5 seconds)
        // ─────────────────────────────────────────────────────────────────
        async function fetchLiveDashboard() {
            try {
                const res = await fetch('{{ route('realtime.dashboard-stats') }}', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();

                // Update 5 KPI Cards
                updateText('stat-total', data.total_shipments);
                updateText('stat-intransit', data.in_transit_count);
                updateText('stat-delivered', data.delivered_count);
                updateText('stat-delayed', data.delayed_count);
                updateText('stat-exceptions', data.open_exceptions_count);
                updateText('stat-total-badge', data.total_shipments);

                // Update Legend numbers
                updateText('legend-intransit', data.in_transit_count);
                updateText('legend-delivered', data.delivered_count);
                updateText('legend-delayed', data.delayed_count);
                updateText('legend-exceptions', data.open_exceptions_count);

                // Update Bar Chart
                if (statusBarChart) {
                    statusBarChart.data.datasets[0].data = [
                        data.in_transit_count,
                        data.delivered_count,
                        data.delayed_count,
                        data.open_exceptions_count
                    ];
                    statusBarChart.update();
                }

                // Update Average Delay Rate text
                const avgEl = document.getElementById('donut-avg-rate');
                if (avgEl && data.delay_rate !== undefined) {
                    avgEl.textContent = data.delay_rate + '%';
                }

                // Update table if shipments provided
                if (data.recent_shipments && data.recent_shipments.length > 0) {
                    renderTableRows(data.recent_shipments);
                }

            } catch (err) {
                // Silently ignore network retry errors
            }
        }

        function updateText(id, val) {
            const el = document.getElementById(id);
            if (el && String(el.textContent).trim() !== String(val)) {
                el.textContent = val;
                el.classList.add('text-sky-500');
                setTimeout(() => el.classList.remove('text-sky-500'), 400);
            }
        }

        function renderTableRows(shipments) {
            const tbody = document.getElementById('dashboard-shipments-tbody');
            if (!tbody) return;
            const showCustomerColumn = @json(!$isCustomer);

            tbody.innerHTML = shipments.map(s => {
                let badge = '';
                if (s.is_delayed) {
                    badge = `<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-600 text-white shadow-sm">DELAYED</span>`;
                } else if (s.current_status === 'IN_TRANSIT') {
                    badge = `<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#0284c7] text-white shadow-sm">IN TRANSIT</span>`;
                } else if (s.current_status === 'DELIVERED') {
                    badge = `<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-600 text-white shadow-sm">DELIVERED</span>`;
                } else {
                    badge = `<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-200 text-slate-700">${s.current_status}</span>`;
                }

                return `
                <tr class="hover:bg-slate-50/60 transition" data-id="${s.id}">
                    <td class="py-3.5 px-5 font-bold text-sky-600 hover:underline">
                        <a href="${s.show_url}">${s.shipment_number}</a>
                    </td>
                    ${showCustomerColumn ? `<td class="py-3.5 px-5 text-slate-700">${s.customer_name || '-'}</td>` : ''}
                    <td class="py-3.5 px-5 text-slate-700">${s.carrier_name || '-'}</td>
                    <td class="py-3.5 px-5 text-slate-600">${s.origin_city || '-'}</td>
                    <td class="py-3.5 px-5 text-slate-600">${s.destination_city || '-'}</td>
                    <td class="py-3.5 px-5 text-slate-600 font-mono text-[11px]">${s.eta ? s.eta.split(',')[0] : '-'}</td>
                    <td class="py-3.5 px-5">${badge}</td>
                </tr>`;
            }).join('');
        }

        async function refreshGoogleNews() {
            const grid = document.getElementById('dashboard-news-grid');
            const updatedAt = document.getElementById('dashboard-news-updated');
            if (!grid || document.hidden) return;

            try {
                const response = await fetch("{{ route('realtime.news-feed') }}", {
                    cache: 'no-store',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) throw new Error('Global news feed request failed.');

                const data = await response.json();
                if (data.source !== 'CargoTrace Global News' || !Array.isArray(data.articles)) {
                    throw new Error('Global news response is invalid.');
                }

                const currentIds = Array.from(grid.querySelectorAll('[data-news-id]')).map(card => card.dataset.newsId);
                const incoming = data.articles.slice(0, 4);
                const incomingIds = incoming.map(article => String(article.id));
                const unchanged = currentIds.length === incomingIds.length
                    && currentIds.every((id, index) => id === incomingIds[index]);

                if (!unchanged) {
                    const cards = incoming.map(article => {
                        const articleUrl = safeArticleUrl(article.url);
                        if (!articleUrl) return null;

                        const card = document.createElement('a');
                        card.href = articleUrl;
                        card.target = '_blank';
                        card.rel = 'noopener noreferrer';
                        card.dataset.newsId = String(article.id);
                        card.className = 'p-3.5 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:border-slate-300 transition flex flex-col justify-between group';

                        const imageUrl = safeArticleUrl(article.image);
                        if (imageUrl) {
                            const image = document.createElement('img');
                            image.src = imageUrl;
                            image.alt = '';
                            image.loading = 'lazy';
                            image.referrerPolicy = 'no-referrer';
                            image.className = 'mb-3 h-24 w-full rounded-lg bg-blue-50 object-cover';
                            image.addEventListener('error', () => image.remove(), { once: true });
                            card.append(image);
                        } else {
                            const imagePlaceholder = document.createElement('div');
                            imagePlaceholder.className = 'mb-3 flex h-24 items-center justify-center rounded-lg bg-gradient-to-br from-blue-50 to-slate-100 text-xl text-blue-300';
                            const icon = document.createElement('i');
                            icon.className = 'fa-solid fa-earth-americas';
                            imagePlaceholder.append(icon);
                            card.append(imagePlaceholder);
                        }

                        const content = document.createElement('div');
                        const meta = document.createElement('div');
                        meta.className = 'flex items-center justify-between text-[10px] text-slate-400 mb-1.5';
                        const source = document.createElement('span');
                        source.className = 'font-bold text-sky-600 uppercase truncate';
                        source.textContent = article.source || 'Global news source';
                        const time = document.createElement('span');
                        time.className = 'shrink-0 ml-2';
                        time.textContent = article.time_ago || '';
                        meta.append(source, time);

                        const title = document.createElement('h4');
                        title.className = 'font-bold text-xs text-slate-900 group-hover:text-sky-600 transition line-clamp-2 leading-snug';
                        title.textContent = article.title || '';
                        const category = document.createElement('span');
                        category.className = 'mt-2 inline-flex w-fit rounded-full bg-blue-50 px-2 py-0.5 text-[9px] font-bold text-blue-700';
                        category.textContent = article.category || 'Global Trade';
                        const summary = document.createElement('p');
                        summary.className = 'text-[11px] text-slate-500 mt-1 line-clamp-2 leading-relaxed';
                        summary.textContent = article.description || article.summary || '';
                        content.append(meta, title, category, summary);

                        const footer = document.createElement('div');
                        footer.className = 'mt-3 pt-2 border-t border-slate-200/60 text-[10px] font-bold text-sky-600 flex items-center justify-between';
                        const label = document.createElement('span');
                        label.textContent = 'Baca berita lengkap';
                        const icon = document.createElement('i');
                        icon.className = 'fa-solid fa-arrow-up-right-from-square text-[9px]';
                        footer.append(label, icon);
                        card.append(content, footer);
                        return card;
                    }).filter(Boolean);

                    if (cards.length) {
                        grid.replaceChildren(...cards);
                    } else {
                        const empty = document.createElement('div');
                        empty.className = 'col-span-full py-4 text-center text-xs text-slate-400';
                        empty.textContent = 'Global news is temporarily unavailable.';
                        grid.replaceChildren(empty);
                    }
                }

                if (updatedAt && data.timestamp) {
                    updatedAt.textContent = new Intl.DateTimeFormat('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    }).format(new Date(data.timestamp));
                    if (data.isStale || (data.failedSources && data.failedSources.length)) {
                        updatedAt.textContent += ' · some sources unavailable; showing latest available updates';
                    }
                }
            } catch (error) {
                if (updatedAt) updatedAt.textContent = 'news temporarily unavailable';
            }
        }
        refreshGoogleNews();
        setInterval(refreshGoogleNews, 30000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) refreshGoogleNews();
        });

        // Poll every 5 seconds
        setInterval(fetchLiveDashboard, 5000);
    });
</script>
@endpush
