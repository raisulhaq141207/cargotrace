@extends('layouts.app')

@section('title', 'Global World Tracking Map')
@section('header_title', 'Global Fleet Map')

@section('content')
<div class="space-y-5">

    <!-- Top Toolbar & Live Telemetry Bar -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        
        <!-- Left Title & Counters -->
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-700">
                <i class="fa-solid fa-earth-americas"></i>
            </div>
            <div>
                <p class="text-[9px] font-bold uppercase tracking-[.16em] text-sky-700">Live tracking</p>
                <h1 class="flex items-center gap-2 text-xl font-extrabold tracking-tight text-[#172f50]">
                    <span>Global Map</span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[9px] font-bold uppercase text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span> Live Fleet
                    </span>
                </h1>
                <p class="text-[10px] text-slate-500">Real-time shipment tracking across the world</p>
            </div>
        </div>

        <!-- Filter Buttons & Layer Switcher -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- Filter Pills -->
            <div class="flex items-center rounded-xl border border-slate-200 bg-white p-1 text-[10px] font-semibold text-slate-600 shadow-sm">
                <button type="button" onclick="filterMap('ALL')" id="btn-all" class="rounded-lg bg-blue-600 px-3 py-1.5 text-white shadow-sm transition">All ({{ $shipments->count() }})</button>
                <button type="button" onclick="filterMap('IN_TRANSIT')" id="btn-transit" class="rounded-lg px-3 py-1.5 text-sky-700 transition hover:bg-sky-50">In Transit ({{ $inTransitCount }})</button>
                <button type="button" onclick="filterMap('DELAYED')" id="btn-delayed" class="rounded-lg px-3 py-1.5 text-rose-600 transition hover:bg-rose-50">Delayed ({{ $delayedCount }})</button>
            </div>

            <!-- Map Type Switcher -->
            <button type="button" id="mapTypeButton" onclick="toggleMapTypeMenu()" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <i class="fa-solid fa-layer-group mr-1.5 text-sky-600"></i>
                Jenis peta
            </button>

            <button type="button" id="mapViewToggle" onclick="toggleMapView()" aria-pressed="true" class="rounded-xl border border-sky-200 bg-sky-50 px-3 py-2 text-[10px] font-semibold text-sky-700 shadow-sm transition hover:bg-sky-100">
                <i class="fa-solid fa-map mr-1.5"></i>
                Peta 2D
            </button>

            <!-- Weather Toggle -->
            <button type="button" id="weatherToggleButton" onclick="toggleWeatherLayer()" aria-pressed="false" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-700 shadow-sm transition hover:bg-sky-50">
                <i class="fa-solid fa-cloud-sun mr-1.5 text-sky-600"></i>
                Cuaca
            </button>

            <!-- Reset View Button -->
            <button type="button" onclick="resetWorldView()" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50" title="Reset World View">
                <i class="fa-solid fa-arrows-rotate mr-1"></i> Reset View
            </button>
        </div>

    </div>

    <!-- Main World Map Canvas (Full Viewport Height) -->
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1fr)_290px]">
        <div id="map-canvas-wrapper" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden relative" style="height: calc(100vh - 220px); min-height: 480px;">
            <div id="worldGlobeCanvas" class="absolute inset-0 h-full w-full bg-[#06152c]" role="img" aria-label="Globe interaktif dengan rute pengiriman global"></div>
            <div id="worldMapCanvas" class="hidden h-full w-full"></div>

            <!-- Map Type Picker -->
            <div id="mapTypeMenu" class="absolute right-4 top-4 z-[1000] hidden w-[min(430px,calc(100%-2rem))] rounded-2xl border border-slate-200 bg-white px-5 pb-5 pt-4 shadow-2xl">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-2xl font-normal tracking-tight text-slate-800">Jenis peta</h2>
                    <button type="button" onclick="toggleMapTypeMenu(false)" class="flex h-10 w-10 items-center justify-center rounded-full text-slate-700 transition hover:bg-slate-100" aria-label="Tutup pilihan peta">
                        <i class="fa-solid fa-xmark text-2xl"></i>
                    </button>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <button type="button" data-map-type="osm" onclick="selectMapType('osm')" class="map-type-option group text-center transition">
                        <span class="map-preview map-preview-default mx-auto mb-2 block h-[112px] w-[112px] rounded-2xl border-[3px] border-transparent transition"></span>
                        <span class="map-type-label block text-lg text-slate-700">Default</span>
                    </button>
                    <button type="button" data-map-type="satellite" onclick="selectMapType('satellite')" class="map-type-option group text-center transition">
                        <span class="map-preview map-preview-satellite mx-auto mb-2 block h-[112px] w-[112px] rounded-2xl border-[3px] border-transparent transition"></span>
                        <span class="map-type-label block text-lg text-slate-700">Satelit</span>
                    </button>
                    <button type="button" data-map-type="terrain" onclick="selectMapType('terrain')" class="map-type-option group text-center transition">
                        <span class="map-preview map-preview-terrain mx-auto mb-2 block h-[112px] w-[112px] rounded-2xl border-[3px] border-transparent transition"></span>
                        <span class="map-type-label block text-lg text-slate-700">Medan</span>
                    </button>
                </div>
            </div>

            <!-- Weather Warning Panel -->
            <div id="weatherWarningPanel" class="absolute left-4 top-4 z-[1000] hidden max-w-[260px] overflow-hidden rounded-xl border border-rose-200 bg-white/95 shadow-lg backdrop-blur-sm">
                <div class="flex items-center gap-2 border-b border-rose-100 bg-rose-50 px-3 py-2 text-[10px] font-extrabold uppercase tracking-wide text-rose-700">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Peringatan Cuaca</span>
                    <span id="weatherWarningCount" class="ml-auto rounded-full bg-rose-600 px-1.5 py-0.5 text-[8px] text-white">0</span>
                    <button id="weatherWarningToggle" type="button" onclick="toggleWeatherWarningPanel()" aria-expanded="true" aria-controls="weatherWarningContent" aria-label="Ciutkan daftar peringatan" title="Ciutkan daftar peringatan" class="flex h-7 w-7 items-center justify-center rounded-lg text-rose-700 transition hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-300">
                        <i id="weatherWarningToggleIcon" class="fa-solid fa-chevron-up"></i>
                    </button>
                </div>
                <div id="weatherWarningContent">
                    <p id="weatherWarningStatus" class="px-3 py-2 text-[9px] text-slate-500">Aktifkan lapisan Cuaca untuk memeriksa seluruh peta.</p>
                    <div id="weatherWarningList" class="max-h-36 overflow-y-auto divide-y divide-slate-100"></div>
                </div>
            </div>

            <!-- Floating Legend Overlay -->
            <div class="absolute bottom-5 left-5 z-[1000] max-w-xs space-y-2 rounded-xl border border-slate-200/80 bg-white/95 p-3.5 text-xs shadow-lg backdrop-blur-sm pointer-events-auto">
            <div class="mb-1 flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-slate-900">
                <span>Map Legend</span>
                <span class="text-[9px] text-slate-400 font-normal">WGS84</span>
            </div>
            <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-[11px] text-slate-600">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 border border-white shrink-0"></span>
                    <span>Origin Hub</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-indigo-600 border border-white shrink-0"></span>
                    <span>Destination</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-md bg-sky-500 text-white flex items-center justify-center text-[9px]"><i class="fa-solid fa-ship"></i></div>
                    <span>On Schedule</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-md bg-rose-500 text-white flex items-center justify-center text-[9px]"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <span>Delayed Ship</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-md border border-rose-500 bg-rose-100 text-rose-600 flex items-center justify-center text-[9px]"><i class="fa-solid fa-cloud-bolt"></i></div>
                    <span>Weather Alert</span>
                </div>
            </div>
            <div class="pt-1.5 border-t border-slate-100 text-[10px] text-slate-400">
                Click any vessel or port pin for live telemetry &amp; voyage details.
            </div>
            </div>
        </div>

        <aside class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:h-[calc(100vh-220px)] xl:min-h-[480px]">
            <div class="flex items-center justify-between border-b border-slate-100 p-4">
                <div><h2 class="text-xs font-extrabold text-[#172f50]">Active Shipments</h2><p class="mt-0.5 text-[9px] text-slate-400">Latest fleet activity</p></div>
                <a href="{{ route('shipments.index') }}" class="text-[9px] font-bold text-blue-700 hover:text-blue-900">View all <i class="fa-solid fa-arrow-right ml-1"></i></a>
            </div>
            <div class="flex-1 divide-y divide-slate-100 overflow-y-auto">
                @forelse($shipments->take(8) as $shipment)
                <a href="{{ route('shipments.show', $shipment) }}" class="block p-3.5 transition hover:bg-blue-50/50">
                    <div class="flex items-center justify-between gap-2">
                        <span class="truncate text-[10px] font-extrabold text-[#172f50]">{{ $shipment->shipment_number }}</span>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[8px] font-bold {{ $shipment->is_delayed ? 'bg-rose-50 text-rose-600' : ($shipment->current_status === 'DELIVERED' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700') }}">{{ $shipment->is_delayed ? 'Delayed' : str_replace('_', ' ', $shipment->current_status) }}</span>
                    </div>
                    <p class="mt-1 truncate text-[9px] text-slate-500">{{ $shipment->origin?->city ?? 'Origin' }} <i class="fa-solid fa-arrow-right mx-1 text-[8px] text-slate-300"></i> {{ $shipment->destination?->city ?? 'Destination' }}</p>
                    <div class="mt-2 flex items-center justify-between text-[8px] text-slate-400">
                        <span><i class="fa-solid fa-truck mr-1"></i>{{ $shipment->carrier?->name ?? 'Carrier pending' }}</span>
                        <span class="font-semibold {{ $shipment->is_delayed ? 'text-rose-600' : 'text-emerald-600' }}">{{ $shipment->is_delayed ? 'Attention' : 'On schedule' }}</span>
                    </div>
                </a>
                @empty
                <div class="flex h-full flex-col items-center justify-center p-6 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600"><i class="fa-solid fa-box-open"></i></span>
                    <p class="mt-3 text-[10px] font-bold text-slate-700">No active shipments</p>
                    <p class="mt-1 text-[9px] text-slate-400">Shipments will appear here when available.</p>
                </div>
                @endforelse
            </div>
            <div class="grid grid-cols-3 border-t border-slate-100 bg-slate-50/70 px-3 py-3 text-center">
                <div><span class="block text-xs font-extrabold text-sky-700">{{ $inTransitCount }}</span><span class="text-[8px] text-slate-400">In transit</span></div>
                <div class="border-x border-slate-200"><span class="block text-xs font-extrabold text-rose-600">{{ $delayedCount }}</span><span class="text-[8px] text-slate-400">Delayed</span></div>
                <div><span class="block text-xs font-extrabold text-emerald-600">{{ $deliveredCount }}</span><span class="text-[8px] text-slate-400">Delivered</span></div>
            </div>
        </aside>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/globe.gl@2.46.2/dist/globe.gl.min.js"></script>
<style>
    .map-preview {
        background-color: #dbeaf1;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }
    .map-preview-default {
        background-image:
            linear-gradient(148deg, transparent 0 45%, rgba(111, 158, 196, .95) 46% 58%, transparent 59%),
            linear-gradient(42deg, transparent 0 57%, rgba(255, 255, 255, .9) 58% 65%, transparent 66%),
            linear-gradient(145deg, #bde8d2 0 32%, #8fd3d7 33% 55%, #d8ead1 56% 75%, #a8c7ae 76%);
    }
    .map-preview-satellite {
        background-image:
            repeating-linear-gradient(148deg, transparent 0 17px, rgba(210, 205, 189, .72) 18px 21px, transparent 22px 30px),
            linear-gradient(135deg, #5e7054 0 38%, #899176 39% 52%, #59694f 53%);
    }
    .map-preview-terrain {
        background-image:
            linear-gradient(58deg, transparent 0 38%, rgba(255,255,255,.95) 39% 48%, transparent 49%),
            linear-gradient(118deg, transparent 0 46%, rgba(112, 126, 112, .52) 47% 53%, transparent 54%),
            linear-gradient(145deg, #ced4c4 0 28%, #8fa08e 29% 52%, #c6ceba 53% 72%, #7d8a7e 73%);
    }
    .map-type-option.is-active .map-preview {
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, .12);
    }
    .map-type-option.is-active .map-type-label {
        color: #0e7490;
    }
    .weather-marker {
        background: rgba(255, 255, 255, .96);
        border: 1px solid #bae6fd;
        border-radius: 9px;
        box-shadow: 0 4px 12px rgba(14, 116, 144, .18);
        color: #0f172a;
        line-height: 1;
        min-width: 58px;
        padding: 6px 7px;
        text-align: center;
    }
    .weather-marker .weather-temp {
        display: block;
        font-size: 11px;
        font-weight: 800;
    }
    .weather-marker .weather-wind {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 8px;
    }
    .weather-marker.weather-alert {
        border: 2px solid #e11d48;
        background: #fff1f2;
        box-shadow: 0 0 0 4px rgba(225, 29, 72, .12), 0 4px 12px rgba(225, 29, 72, .22);
        animation: weather-alert-pulse 1.8s ease-in-out infinite;
    }
    @keyframes weather-alert-pulse {
        50% { transform: scale(1.08); }
    }
    #weatherToggleButton.is-active {
        border-color: #7dd3fc;
        background: #f0f9ff;
        color: #0369a1;
    }
    @media (max-width: 480px) {
        #mapTypeMenu {
            width: calc(100% - 1.5rem) !important;
        }
        #mapTypeMenu .grid {
            gap: .5rem;
        }
        #mapTypeMenu .map-preview {
            width: 84px;
            height: 84px;
        }
        #mapTypeMenu .map-type-label {
            font-size: 0.875rem;
        }
    }
    @media (max-width: 767px) {
        #map-canvas-wrapper {
            height: 60svh !important;
            min-height: 360px !important;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // ─────────────────────────────────────────────────────────────────
        // 1. Initialize the 2D map and interactive 3D globe
        // ─────────────────────────────────────────────────────────────────
        const worldMap = L.map('worldMapCanvas', {
            zoomControl: true,
            minZoom: 2,
            maxZoom: 18,
            worldCopyJump: true
        }).setView([20.0, 10.0], 2.5); // Global view centering Atlantic / Europe / Asia

        // Tile layer definitions
        const tileLayers = {
            osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }),
            satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: 'Tiles &copy; Esri'
            }),
            terrain: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                subdomains: 'abc',
                maxZoom: 17,
                attribution: 'Map data &copy; OpenStreetMap contributors, SRTM | Map style &copy; OpenTopoMap'
            })
        };

        let selectedMapType = localStorage.getItem('cargotrace-map-type');
        if (!Object.prototype.hasOwnProperty.call(tileLayers, selectedMapType)) {
            selectedMapType = 'osm';
        }
        let currentLayer = tileLayers[selectedMapType].addTo(worldMap);

        const globeCanvas = document.getElementById('worldGlobeCanvas');
        const worldMapCanvas = document.getElementById('worldMapCanvas');
        const mapViewToggle = document.getElementById('mapViewToggle');
        let globeInstance = null;
        let globeAvailable = typeof window.Globe === 'function';
        let isGlobeView = globeAvailable && localStorage.getItem('cargotrace-global-map-view') !== 'map';
        let currentShipmentFilter = 'ALL';
        let weatherLayerEnabled = false;
        const globeLocationPoints = [];
        const globeShipmentPoints = [];
        const globeWeatherPoints = [];
        const globeArcSegments = [];

        if (globeAvailable) {
            try {
                globeInstance = window.Globe()(globeCanvas)
                    .globeImageUrl('https://unpkg.com/three-globe/example/img/earth-blue-marble.jpg')
                    .bumpImageUrl('https://unpkg.com/three-globe/example/img/earth-topology.png')
                    .backgroundColor('rgba(6, 21, 44, 0)')
                    .showAtmosphere(true)
                    .atmosphereColor('#60a5fa')
                    .atmosphereAltitude(0.18)
                    .pointLabel(point => point.label)
                    .pointColor(point => point.color)
                    .pointRadius(point => point.radius)
                    .pointAltitude(point => point.altitude)
                    .pointResolution(12)
                    .arcColor(arc => arc.color)
                    .arcStroke(arc => arc.stroke)
                    .arcAltitudeAutoScale(0.35)
                    .arcDashLength(0.35)
                    .arcDashGap(0.18)
                    .arcDashAnimateTime(1800)
                    .arcLabel(arc => arc.label)
                    .onPointClick(point => {
                        if (point.url) {
                            window.location.href = point.url;
                            return;
                        }
                        globeInstance.pointOfView({ lat: point.lat, lng: point.lng, altitude: 1.8 }, 900);
                    });
                globeInstance.controls().autoRotate = true;
                globeInstance.controls().autoRotateSpeed = 0.28;
                globeInstance.controls().enableZoom = true;
                globeInstance.pointOfView({ lat: 20, lng: 10, altitude: 2.2 });
            } catch (error) {
                console.error('Unable to initialize the 3D world globe:', error);
                globeAvailable = false;
                isGlobeView = false;
            }
        }

        if (!globeAvailable) {
            mapViewToggle.disabled = true;
            mapViewToggle.title = 'Globe 3D tidak tersedia. Peta 2D tetap dapat digunakan.';
            mapViewToggle.classList.add('cursor-not-allowed', 'opacity-60');
            mapViewToggle.innerHTML = '<i class="fa-solid fa-earth-americas mr-1.5"></i> Globe 3D tidak tersedia';
        }

        const syncGlobeData = () => {
            if (!globeInstance) return;

            const visibleShipments = shipment => {
                if (currentShipmentFilter === 'IN_TRANSIT') return shipment.current_status === 'IN_TRANSIT';
                if (currentShipmentFilter === 'DELAYED') return Boolean(shipment.is_delayed);
                return true;
            };
            const visibleShipmentIds = new Set(
                globeShipmentPoints.filter(point => visibleShipments(point.shipment)).map(point => point.shipment.id)
            );

            globeInstance
                .pointsData([
                    ...globeLocationPoints,
                    ...globeShipmentPoints.filter(point => visibleShipments(point.shipment)),
                    ...(weatherLayerEnabled ? globeWeatherPoints : [])
                ])
                .arcsData(globeArcSegments.filter(arc => visibleShipmentIds.has(arc.shipmentId)));
        };

        const setMapView = view => {
            if (view === 'globe' && !globeAvailable) {
                console.error('The 3D globe library is unavailable; keeping the 2D map active.');
                return;
            }

            isGlobeView = view === 'globe';
            globeCanvas.classList.toggle('hidden', !isGlobeView);
            worldMapCanvas.classList.toggle('hidden', isGlobeView);
            mapViewToggle.setAttribute('aria-pressed', String(isGlobeView));
            if (globeAvailable) {
                mapViewToggle.innerHTML = isGlobeView
                    ? '<i class="fa-solid fa-map mr-1.5"></i> Peta 2D'
                    : '<i class="fa-solid fa-earth-americas mr-1.5"></i> Globe 3D';
            }
            localStorage.setItem('cargotrace-global-map-view', isGlobeView ? 'globe' : 'map');

            if (isGlobeView && globeInstance) {
                const bounds = globeCanvas.getBoundingClientRect();
                globeInstance.width(bounds.width).height(bounds.height);
                syncGlobeData();
            } else {
                requestAnimationFrame(() => worldMap.invalidateSize({ pan: false }));
            }
        };

        window.toggleMapView = function() {
            setMapView(isGlobeView ? 'map' : 'globe');
        };

        setMapView(isGlobeView ? 'globe' : 'map');
        window.addEventListener('resize', () => {
            if (!isGlobeView || !globeInstance) return;
            const bounds = globeCanvas.getBoundingClientRect();
            globeInstance.width(bounds.width).height(bounds.height);
        });

        window.changeMapLayer = function(layerName) {
            worldMap.removeLayer(currentLayer);
            currentLayer = tileLayers[layerName] || tileLayers.osm;
            currentLayer.addTo(worldMap);
        };

        window.toggleMapTypeMenu = function(forceOpen) {
            const menu = document.getElementById('mapTypeMenu');
            if (!menu) return;
            const shouldOpen = typeof forceOpen === 'boolean' ? forceOpen : menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !shouldOpen);
        };

        window.selectMapType = function(layerName) {
            selectedMapType = layerName;
            changeMapLayer(layerName);
            localStorage.setItem('cargotrace-map-type', layerName);
            document.querySelectorAll('.map-type-option').forEach(option => {
                option.classList.toggle('is-active', option.dataset.mapType === layerName);
            });
            toggleMapTypeMenu(false);
        };

        document.querySelector(`[data-map-type="${selectedMapType}"]`)?.classList.add('is-active');

        window.resetWorldView = function() {
            worldMap.setView([20.0, 10.0], 2.5);
            if (globeInstance) {
                globeInstance.pointOfView({ lat: 20, lng: 10, altitude: 2.2 }, 900);
            }
        };

        window.toggleWeatherLayer = function() {
            const button = document.getElementById('weatherToggleButton');
            const isVisible = worldMap.hasLayer(weatherMarkers);

            if (isVisible) {
                worldMap.removeLayer(weatherMarkers);
                weatherLayerEnabled = false;
                button?.classList.remove('is-active');
                button?.setAttribute('aria-pressed', 'false');
            } else {
                worldMap.addLayer(weatherMarkers);
                weatherLayerEnabled = true;
                button?.classList.add('is-active');
                button?.setAttribute('aria-pressed', 'true');
                refreshGlobalWeatherWarnings();
            }
            syncGlobeData();
        };

        // ─────────────────────────────────────────────────────────────────
        // 2. Global Ports & Hubs
        // ─────────────────────────────────────────────────────────────────
        const locations = {!! json_encode($locations) !!};
        const portMarkers = L.layerGroup().addTo(worldMap);

        locations.forEach(loc => {
            if (!loc.latitude || !loc.longitude) return;

            const isPort = loc.type === 'PORT';
            globeLocationPoints.push({
                lat: Number(loc.latitude),
                lng: Number(loc.longitude),
                color: isPort ? '#38bdf8' : '#fbbf24',
                radius: isPort ? 0.2 : 0.16,
                altitude: 0.012,
                label: `${String(loc.name).replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character])} · ${isPort ? 'Port' : 'Hub'}`
            });
            const iconHtml = `<div style="background-color:#0f172a; width:18px; height:18px; border-radius:50%; border:2px solid #ffffff; box-shadow:0 1px 3px rgba(0,0,0,0.4); color:#ffffff; font-size:9px; display:flex; align-items:center; justify-content:center;">
                <i class="fa-solid ${isPort ? 'fa-anchor' : 'fa-warehouse'}"></i>
            </div>`;

            const icon = L.divIcon({
                className: 'custom-port-marker',
                html: iconHtml,
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });

            L.marker([loc.latitude, loc.longitude], { icon: icon })
                .bindPopup(`
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; min-width:160px;">
                        <div style="font-weight:bold; font-size:12px; color:#0f172a;">${loc.name}</div>
                        <div style="font-size:10px; color:#64748b; margin-top:2px;">${loc.city}, ${loc.country} (${loc.code})</div>
                        <div style="margin-top:4px; font-size:9px; font-weight:bold; color:#0284c7; text-transform:uppercase;">${loc.type} TERMINAL</div>
                    </div>
                `)
                .addTo(portMarkers);
        });

        // ─────────────────────────────────────────────────────────────────
        // 3. Shipments, Ocean Routes & Active Vessels
        // ─────────────────────────────────────────────────────────────────
        const shipments = {!! json_encode($shipments) !!};
        const allShipmentLayers = [];
        const weatherMarkers = L.layerGroup();
        const weatherCache = new Map();
        const weatherWarnings = [];
        let weatherWarningPanelCollapsed = false;
        let globalWeatherScanned = false;
        let globalWeatherScan = null;
        let globalWeatherFailureCount = 0;

        const getWeatherIcon = (code) => {
            if (code >= 95) return 'fa-bolt';
            if (code >= 71) return 'fa-snowflake';
            if (code >= 51) return 'fa-cloud-rain';
            if (code >= 1) return 'fa-cloud';
            return 'fa-sun';
        };

        const escapeMapHtml = (value) => String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);

        const getWeatherWarning = (weather) => {
            const code = Number(weather?.weathercode ?? 0);
            const windSpeed = Number(weather?.windspeed ?? 0);

            if (code >= 95) return 'Badai petir';
            if (windSpeed >= 40) return 'Angin kencang';
            if (code >= 80) return 'Hujan deras';
            if (code >= 71) return 'Salju';
            if (code === 48) return 'Kabut lebat';
            return null;
        };

        const updateWeatherWarningPanel = () => {
            const panel = document.getElementById('weatherWarningPanel');
            const list = document.getElementById('weatherWarningList');
            const count = document.getElementById('weatherWarningCount');
            if (!panel || !list || !count) return;

            panel.classList.remove('hidden');
            document.getElementById('weatherWarningContent')?.classList.toggle('hidden', weatherWarningPanelCollapsed);
            count.textContent = weatherWarnings.length;
            list.innerHTML = weatherWarnings.map(warning => `
                <button type="button" onclick="focusWeatherWarning(${warning.latitude}, ${warning.longitude})" class="block w-full px-3 py-2 text-left transition hover:bg-rose-50">
                    <span class="block text-[9px] font-extrabold text-slate-800">${escapeMapHtml(warning.label)}</span>
                    <span class="mt-1 block text-[9px] text-rose-600"><i class="fa-solid fa-triangle-exclamation mr-1"></i>${warning.reason}</span>
                    <span class="mt-0.5 block text-[8px] text-slate-400">${warning.temperature}°C • Angin ${warning.windSpeed} km/h</span>
                </button>
            `).join('');

            const status = document.getElementById('weatherWarningStatus');
            if (status && globalWeatherScan) {
                status.textContent = 'Memeriksa cuaca buruk di seluruh peta...';
            } else if (status && !globalWeatherScanned && weatherWarnings.length > 0) {
                status.textContent = `${weatherWarnings.length} peringatan cuaca pada shipment. Aktifkan Cuaca untuk memeriksa seluruh peta.`;
            } else if (status && globalWeatherScanned && globalWeatherFailureCount > 0) {
                status.textContent = `Pemeriksaan selesai sebagian; ${globalWeatherFailureCount} area gagal dimuat. ${weatherWarnings.length} peringatan terdeteksi.`;
            } else if (status && globalWeatherScanned && weatherWarnings.length === 0) {
                status.textContent = 'Tidak ada cuaca buruk terdeteksi pada area yang diperiksa.';
            } else if (status) {
                status.textContent = 'Aktifkan lapisan Cuaca untuk memeriksa seluruh peta.';
            }
        };

        window.toggleWeatherWarningPanel = function() {
            const content = document.getElementById('weatherWarningContent');
            const button = document.getElementById('weatherWarningToggle');
            const icon = document.getElementById('weatherWarningToggleIcon');
            if (!content || !button || !icon) return;

            weatherWarningPanelCollapsed = !weatherWarningPanelCollapsed;
            content.classList.toggle('hidden', weatherWarningPanelCollapsed);
            button.setAttribute('aria-expanded', String(!weatherWarningPanelCollapsed));
            button.setAttribute('aria-label', weatherWarningPanelCollapsed ? 'Buka daftar peringatan' : 'Ciutkan daftar peringatan');
            button.setAttribute('title', weatherWarningPanelCollapsed ? 'Buka daftar peringatan' : 'Ciutkan daftar peringatan');
            icon.classList.toggle('fa-chevron-up', !weatherWarningPanelCollapsed);
            icon.classList.toggle('fa-chevron-down', weatherWarningPanelCollapsed);
        };

        window.focusWeatherWarning = function(latitude, longitude) {
            worldMap.flyTo([latitude, longitude], Math.max(worldMap.getZoom(), 5), { duration: 0.8 });
            if (globeInstance && isGlobeView) {
                globeInstance.pointOfView({ lat: latitude, lng: longitude, altitude: 1.8 }, 900);
            }
        };

        const fetchLiveWeather = async (latitude, longitude) => {
            const cacheKey = `${latitude.toFixed(2)},${longitude.toFixed(2)}`;
            if (weatherCache.has(cacheKey)) return weatherCache.get(cacheKey);

            const request = fetch(`https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current_weather=true`)
                .then(response => response.ok ? response.json() : null)
                .then(data => data?.current_weather ? {
                    temperature: data.current_weather.temperature,
                    windspeed: data.current_weather.windspeed,
                    weathercode: data.current_weather.weathercode,
                    condition: 'Live weather'
                } : null)
                .catch(() => null);

            weatherCache.set(cacheKey, request);
            return request;
        };

        const addWeatherMarker = async (latitude, longitude, snapshot, shipmentNumber) => {
            let weather = snapshot;

            if (!weather) {
                weather = await fetchLiveWeather(latitude, longitude);
            }

            if (!weather) return;

            const temperature = Number(weather.temperature);
            const windSpeed = Number(weather.windspeed);
            const weatherCode = Number(weather.weathercode ?? 0);
            const icon = getWeatherIcon(weatherCode);
            const warningReason = getWeatherWarning(weather);
            const isWeatherAlert = Boolean(warningReason);

            if (isWeatherAlert) {
                const warningKey = `${shipmentNumber}-${latitude}-${longitude}`;
                const alreadyListed = weatherWarnings.some(warning => warning.key === warningKey);
                if (!alreadyListed) {
                    weatherWarnings.push({
                        key: warningKey,
                        label: `Shipment ${shipmentNumber}`,
                        latitude,
                        longitude,
                        reason: warningReason,
                        temperature: Number.isFinite(temperature) ? temperature.toFixed(1) : '-',
                        windSpeed: Number.isFinite(windSpeed) ? windSpeed.toFixed(1) : '-'
                    });
                    updateWeatherWarningPanel();
                }
            }

            const weatherIcon = L.divIcon({
                className: 'weather-marker-container',
                html: `
                    <div class="weather-marker ${isWeatherAlert ? 'weather-alert' : ''}">
                        <span class="weather-temp"><i class="fa-solid ${icon} mr-1 text-sky-600"></i>${Number.isFinite(temperature) ? `${temperature.toFixed(1)}°C` : '-'}</span>
                        <span class="weather-wind"><i class="fa-solid fa-wind mr-1"></i>${Number.isFinite(windSpeed) ? `${windSpeed.toFixed(1)} km/h` : '-'}</span>
                    </div>
                `,
                iconSize: [58, 42],
                iconAnchor: [29, 21]
            });

            L.marker([latitude, longitude], { icon: weatherIcon, zIndexOffset: 500 })
                .bindPopup(`
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; min-width:170px;">
                        <div style="font-weight:bold; font-size:12px; color:#0f172a;">Weather at ${shipmentNumber}</div>
                        <div style="margin-top:5px; font-size:11px; color:#475569;">
                            ${isWeatherAlert ? `<div style="margin-bottom:5px;padding:5px;border-radius:5px;background:#fff1f2;color:#be123c;font-weight:bold;"><i class="fa-solid fa-triangle-exclamation" style="margin-right:5px;"></i>Peringatan: ${warningReason}</div>` : ''}
                            <div><i class="fa-solid ${icon}" style="color:#0284c7;margin-right:5px;"></i><b>${Number.isFinite(temperature) ? `${temperature.toFixed(1)}°C` : 'Temperature unavailable'}</b></div>
                            <div style="margin-top:3px;">${weather.condition || 'Weather conditions'}</div>
                            <div style="margin-top:3px;"><i class="fa-solid fa-wind" style="margin-right:5px;"></i>Wind: ${Number.isFinite(windSpeed) ? `${windSpeed.toFixed(1)} km/h` : '-'}</div>
                        </div>
                    </div>
                `)
                .addTo(weatherMarkers);

            globeWeatherPoints.push({
                lat: Number(latitude),
                lng: Number(longitude),
                color: isWeatherAlert ? '#fb7185' : '#7dd3fc',
                radius: isWeatherAlert ? 0.24 : 0.14,
                altitude: 0.018,
                label: `${escapeMapHtml(shipmentNumber)} · ${Number.isFinite(temperature) ? `${temperature.toFixed(1)}°C` : 'Weather'}${warningReason ? ` · ${warningReason}` : ''}`
            });
            syncGlobeData();
        };

        const addGlobalWeatherWarning = (latitude, longitude, weather, reason) => {
            const temperature = Number(weather.temperature);
            const windSpeed = Number(weather.windspeed);
            const label = `Area global (${latitude.toFixed(1)}, ${longitude.toFixed(1)})`;
            const key = `global-${latitude},${longitude}`;
            if (weatherWarnings.some(warning => warning.key === key)) return;

            const warning = {
                key,
                label,
                latitude,
                longitude,
                reason,
                temperature: Number.isFinite(temperature) ? temperature.toFixed(1) : '-',
                windSpeed: Number.isFinite(windSpeed) ? windSpeed.toFixed(1) : '-'
            };
            weatherWarnings.push(warning);

            const icon = L.divIcon({
                className: 'weather-marker-container',
                html: '<div class="weather-marker weather-alert" style="min-width:34px;padding:8px;"><i class="fa-solid fa-triangle-exclamation text-rose-600"></i></div>',
                iconSize: [38, 38],
                iconAnchor: [19, 19]
            });

            L.marker([latitude, longitude], { icon, zIndexOffset: 1000 })
                .bindPopup(`
                    <div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:170px;">
                        <div style="font-weight:bold;font-size:12px;color:#0f172a;">Peringatan cuaca buruk</div>
                        <div style="margin-top:5px;font-size:11px;color:#be123c;font-weight:bold;">${reason}</div>
                        <div style="margin-top:4px;font-size:10px;color:#475569;">Suhu: ${Number.isFinite(temperature) ? `${temperature.toFixed(1)}°C` : '-'}</div>
                        <div style="font-size:10px;color:#475569;">Angin: ${Number.isFinite(windSpeed) ? `${windSpeed.toFixed(1)} km/h` : '-'}</div>
                        <div style="margin-top:4px;font-size:9px;color:#94a3b8;">Koordinat: ${latitude.toFixed(1)}, ${longitude.toFixed(1)}</div>
                    </div>
                `)
                .addTo(weatherMarkers);

            globeWeatherPoints.push({
                lat: Number(latitude),
                lng: Number(longitude),
                color: '#fb7185',
                radius: 0.24,
                altitude: 0.018,
                label: `${escapeMapHtml(reason)} · ${latitude.toFixed(1)}, ${longitude.toFixed(1)}`
            });
            syncGlobeData();
        };

        const refreshGlobalWeatherWarnings = () => {
            if (globalWeatherScanned) {
                updateWeatherWarningPanel();
                return Promise.resolve();
            }
            if (globalWeatherScan) return globalWeatherScan;

            const status = document.getElementById('weatherWarningStatus');
            const panel = document.getElementById('weatherWarningPanel');
            if (status) status.textContent = 'Memeriksa cuaca buruk di seluruh peta...';
            panel?.classList.remove('hidden');

            const coordinates = [];
            const latitudes = [-85];
            for (let latitude = -80; latitude <= 80; latitude += 10) {
                latitudes.push(latitude);
            }
            latitudes.push(85);

            for (const latitude of latitudes) {
                for (let longitude = -180; longitude < 180; longitude += 10) {
                    coordinates.push({ latitude, longitude });
                }
            }

            const batches = [];
            for (let index = 0; index < coordinates.length; index += 40) {
                batches.push(coordinates.slice(index, index + 40));
            }

            let failedBatches = 0;
            globalWeatherScan = Promise.all(batches.map(async batch => {
                const latitudes = batch.map(point => point.latitude).join(',');
                const longitudes = batch.map(point => point.longitude).join(',');
                const url = `https://api.open-meteo.com/v1/forecast?latitude=${latitudes}&longitude=${longitudes}&current_weather=true&wind_speed_unit=kmh`;

                try {
                    const response = await fetch(url);
                    if (!response.ok) throw new Error(`Weather API returned ${response.status}`);

                    const responseData = await response.json();
                    const results = Array.isArray(responseData) ? responseData : [responseData];
                    results.forEach((result, index) => {
                        const current = result?.current_weather ?? result?.current;
                        if (!current) return;

                        const weather = {
                            temperature: current.temperature ?? current.temperature_2m,
                            windspeed: current.windspeed ?? current.wind_speed_10m,
                            weathercode: current.weathercode ?? current.weather_code
                        };
                        const reason = getWeatherWarning(weather);
                        if (reason) {
                            const point = batch[index];
                            if (point) addGlobalWeatherWarning(point.latitude, point.longitude, weather, reason);
                        }
                    });
                } catch (error) {
                    failedBatches += 1;
                    console.error('Unable to load global weather warnings:', error);
                }
            })).then(() => {
                globalWeatherScanned = true;
                globalWeatherFailureCount = failedBatches;
                updateWeatherWarningPanel();
            }).finally(() => {
                globalWeatherScan = null;
            });

            return globalWeatherScan;
        };

        shipments.forEach(s => {
            if (!s.origin || !s.destination) return;

            const isDelayed = s.is_delayed;
            const status = s.current_status;

            // Compute vessel position (latest event, or interpolated)
            const events = s.tracking_events || [];
            let vesselLat, vesselLng;

            if (events.length > 0 && events[events.length - 1].latitude && events[events.length - 1].longitude) {
                vesselLat = events[events.length - 1].latitude;
                vesselLng = events[events.length - 1].longitude;
            } else {
                vesselLat = (s.origin.latitude + s.destination.latitude) / 2;
                vesselLng = (s.origin.longitude + s.destination.longitude) / 2;
            }

            const latestWeather = events.length > 0 ? events[events.length - 1].weather_snapshot : null;
            addWeatherMarker(vesselLat, vesselLng, latestWeather, s.shipment_number);

            // Route points: Origin -> Waypoints -> Destination
            const routeCoords = [[s.origin.latitude, s.origin.longitude]];
            events.forEach(ev => {
                if (ev.latitude && ev.longitude) {
                    routeCoords.push([ev.latitude, ev.longitude]);
                }
            });
            routeCoords.push([s.destination.latitude, s.destination.longitude]);

            // Draw route polyline
            const lineColor = isDelayed ? '#ef4444' : (status === 'DELIVERED' ? '#10b981' : '#0284c7');
            for (let index = 0; index < routeCoords.length - 1; index += 1) {
                globeArcSegments.push({
                    shipmentId: s.id,
                    startLat: Number(routeCoords[index][0]),
                    startLng: Number(routeCoords[index][1]),
                    endLat: Number(routeCoords[index + 1][0]),
                    endLng: Number(routeCoords[index + 1][1]),
                    color: lineColor,
                    stroke: isDelayed ? 0.8 : 0.55,
                    label: `${escapeMapHtml(s.shipment_number)} · ${escapeMapHtml(s.origin.city)} → ${escapeMapHtml(s.destination.city)}`
                });
            }
            globeShipmentPoints.push({
                shipment: s,
                lat: Number(vesselLat),
                lng: Number(vesselLng),
                color: lineColor,
                radius: isDelayed ? 0.27 : 0.2,
                altitude: 0.025,
                url: `/shipments/${s.id}`,
                label: `${escapeMapHtml(s.shipment_number)} · ${escapeMapHtml(s.current_status)}`
            });
            const polyline = L.polyline(routeCoords, {
                color: lineColor,
                weight: isDelayed ? 3 : 2.5,
                opacity: 0.75,
                dashArray: status === 'DELIVERED' ? null : '6, 7',
                className: status === 'DELIVERED' ? '' : 'route-animated',
                lineJoin: 'round'
            }).addTo(worldMap);

            // Vessel Marker (Ship Icon)
            const shipBg = isDelayed ? '#ef4444' : (status === 'DELIVERED' ? '#10b981' : '#0284c7');
            const shipIconHtml = `
                <div style="position:relative;">
                    <div class="vessel-icon" style="background-color:${shipBg}; width:28px; height:28px; border-radius:8px; border:2px solid #ffffff; box-shadow:0 3px 6px rgba(0,0,0,0.3); color:#ffffff; font-size:12px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-ship"></i>
                    </div>
                    ${isDelayed ? '<span style="position:absolute; top:-4px; right:-4px; width:10px; height:10px; background:#ef4444; border:2px solid #ffffff; border-radius:50%;"></span>' : ''}
                </div>`;

            const shipIcon = L.divIcon({
                className: 'custom-ship-marker',
                html: shipIconHtml,
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });

            const vesselMarker = L.marker([vesselLat, vesselLng], { icon: shipIcon })
                .bindPopup(`
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; min-width:220px;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-weight:bold; font-size:13px; color:#0f172a;">#${s.shipment_number}</span>
                            <span style="font-size:9px; font-weight:bold; padding:2px 6px; border-radius:4px; color:#ffffff; background:${shipBg};">${s.current_status}</span>
                        </div>
                        <div style="font-size:11px; color:#64748b; margin-top:2px;">Carrier: <b>${s.carrier ? s.carrier.name : '-'}</b></div>
                        
                        <div style="margin-top:6px; padding:6px; background:#f8fafc; border-radius:6px; font-size:10px; color:#334155;">
                            <div><b>Route:</b> ${s.origin.city} (${s.origin.code}) &rarr; ${s.destination.city} (${s.destination.code})</div>
                            <div style="margin-top:2px;"><b>Cargo:</b> ${s.cargo_type} • ${Number(s.weight).toLocaleString()} kg</div>
                            ${isDelayed ? `<div style="margin-top:2px; color:#e11d48; font-weight:bold;"><i class="fa-solid fa-clock-rotate-left"></i> Delayed +${Math.round(s.delay_duration_minutes/60)}h (${s.delay_severity})</div>` : '<div style="margin-top:2px; color:#10b981; font-weight:semibold;"><i class="fa-solid fa-circle-check"></i> On Schedule</div>'}
                            ${latestWeather ? `<div style="margin-top:4px;color:#0284c7;"><i class="fa-solid fa-cloud-sun mr-1"></i><b>Weather:</b> ${latestWeather.temperature ?? '-'}°C, ${latestWeather.condition ?? 'Conditions unavailable'} • Wind ${latestWeather.windspeed ?? '-'} km/h</div>` : ''}
                        </div>

                        <div style="margin-top:8px; text-align:right;">
                            <a href="/shipments/${s.id}" style="font-size:11px; font-weight:bold; color:#0284c7; text-decoration:none;">
                                View Full Tracking &rarr;
                            </a>
                        </div>
                    </div>
                `)
                .addTo(worldMap);

            allShipmentLayers.push({
                shipment: s,
                polyline: polyline,
                marker: vesselMarker
            });
        });
        syncGlobeData();

        // ─────────────────────────────────────────────────────────────────
        // 4. Filtering Logic (All, In Transit, Delayed)
        // ─────────────────────────────────────────────────────────────────
        window.filterMap = function(filterType) {
            currentShipmentFilter = filterType;
            // Update button styles
            ['btn-all', 'btn-transit', 'btn-delayed'].forEach(id => {
                const btn = document.getElementById(id);
                if (btn) btn.className = 'px-3 py-1 rounded-lg hover:text-slate-900 transition';
            });

            if (filterType === 'ALL') {
                document.getElementById('btn-all').className = 'px-3 py-1 rounded-lg bg-white shadow-sm text-slate-900 transition font-bold';
            } else if (filterType === 'IN_TRANSIT') {
                document.getElementById('btn-transit').className = 'px-3 py-1 rounded-lg bg-sky-500 shadow-sm text-white transition font-bold';
            } else if (filterType === 'DELAYED') {
                document.getElementById('btn-delayed').className = 'px-3 py-1 rounded-lg bg-rose-500 shadow-sm text-white transition font-bold';
            }

            allShipmentLayers.forEach(item => {
                let show = true;
                if (filterType === 'IN_TRANSIT') {
                    show = item.shipment.current_status === 'IN_TRANSIT';
                } else if (filterType === 'DELAYED') {
                    show = item.shipment.is_delayed;
                }

                if (show) {
                    if (!worldMap.hasLayer(item.polyline)) worldMap.addLayer(item.polyline);
                    if (!worldMap.hasLayer(item.marker)) worldMap.addLayer(item.marker);
                } else {
                    if (worldMap.hasLayer(item.polyline)) worldMap.removeLayer(item.polyline);
                    if (worldMap.hasLayer(item.marker)) worldMap.removeLayer(item.marker);
                }
            });
            syncGlobeData();
        };

    });
</script>
@endpush
