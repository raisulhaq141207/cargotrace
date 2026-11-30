<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#09243d">
    <meta name="description" content="CargoTrace membantu bisnis memantau pengiriman, rute, status kargo, dan operasional logistik dalam satu platform.">
    <title>CargoTrace | Logistics Without Limits</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { color-scheme: light; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-image { background-image: linear-gradient(90deg, rgba(5, 28, 49, .88) 0%, rgba(5, 28, 49, .55) 42%, rgba(5, 28, 49, .04) 100%), url('https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=2200&q=85'); background-position: center; background-size: cover; }
        .journey-image { background-image: linear-gradient(90deg, rgba(5, 28, 49, .1), rgba(5, 28, 49, .04)), url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1800&q=85'); background-position: center; background-size: cover; }
        .service-image { background-position: center; background-size: cover; transition: transform .6s ease; }
        .service-card:hover .service-image { transform: scale(1.05); }
        .fade-up { animation: fade-up .75s both; }
        @keyframes fade-up { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; scroll-behavior: auto !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">
    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <nav class="mx-auto flex h-[68px] max-w-7xl items-center justify-between px-5 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="CargoTrace beranda">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-700 text-white shadow-md shadow-sky-900/20"><i class="fa-solid fa-ship"></i></span>
                <span class="text-lg font-extrabold tracking-tight text-[#0b2947]">Cargo<span class="text-sky-600">Trace</span></span>
            </a>
            <div class="hidden items-center gap-8 text-[12px] font-semibold text-slate-600 md:flex">
                <a class="transition hover:text-sky-700" href="#about">Tentang</a>
                <a class="transition hover:text-sky-700" href="#services">Layanan</a>
                <a class="transition hover:text-sky-700" href="#network">Jaringan</a>
                <a class="transition hover:text-sky-700" href="#tracking">Tracking</a>
                <a class="transition hover:text-sky-700" href="#contact">Kontak</a>
            </div>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-[#0b3760] px-4 py-2.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-sky-700">Buka Dashboard <i class="fa-solid fa-arrow-right ml-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="hidden px-3 py-2 text-[11px] font-bold text-slate-600 transition hover:text-sky-700 sm:inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#0b3760] px-4 py-2.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-sky-700">Mulai Sekarang <i class="fa-solid fa-arrow-right ml-1"></i></a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-image relative isolate flex min-h-[520px] items-center overflow-hidden sm:min-h-[590px]">
            <div class="mx-auto w-full max-w-7xl px-5 py-20 lg:px-8">
                <div class="fade-up max-w-2xl text-white">
                    <p class="mb-4 flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.24em] text-sky-200"><span class="h-px w-8 bg-sky-300"></span> Global shipping &amp; logistics</p>
                    <h1 class="max-w-xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-6xl">Menggerakkan dunia,<br><span class="text-sky-300">tanpa batas.</span></h1>
                    <p class="mt-5 max-w-lg text-sm leading-6 text-slate-200 sm:text-base">Pantau perjalanan kargo, hubungkan tim operasional, dan ambil keputusan lebih cepat dengan visibilitas logistik CargoTrace.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('shipments.index') }}" class="rounded-lg bg-sky-500 px-5 py-3 text-xs font-extrabold text-white shadow-lg shadow-sky-950/30 transition hover:-translate-y-0.5 hover:bg-sky-400">Lacak Pengiriman <i class="fa-solid fa-arrow-right ml-2"></i></a>
                            <a href="{{ route('dashboard') }}" class="rounded-lg border border-white/50 bg-white/10 px-5 py-3 text-xs font-bold text-white backdrop-blur transition hover:bg-white/20">Buka Dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="rounded-lg bg-sky-500 px-5 py-3 text-xs font-extrabold text-white shadow-lg shadow-sky-950/30 transition hover:-translate-y-0.5 hover:bg-sky-400">Mulai Pengiriman <i class="fa-solid fa-arrow-right ml-2"></i></a>
                            <a href="#services" class="rounded-lg border border-white/50 bg-white/10 px-5 py-3 text-xs font-bold text-white backdrop-blur transition hover:bg-white/20">Jelajahi Layanan</a>
                        @endauth
                    </div>
                    <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-white/25 pt-4 text-[10px] font-medium text-slate-200">
                        <span><i class="fa-solid fa-location-dot mr-1.5 text-sky-300"></i>Pelacakan rute langsung</span>
                        <span><i class="fa-solid fa-globe mr-1.5 text-sky-300"></i>Jangkauan global</span>
                        <span><i class="fa-solid fa-shield-halved mr-1.5 text-sky-300"></i>Informasi terpusat</span>
                    </div>
                </div>
            </div>
            <div class="pointer-events-none absolute bottom-0 right-0 h-20 w-full bg-gradient-to-t from-[#09243d]/30 to-transparent"></div>
        </section>

        <section class="border-b border-slate-200 bg-[#f7f9fb]">
            <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-y divide-slate-200 px-5 py-5 sm:grid-cols-4 sm:divide-y-0 lg:px-8">
                <div class="px-4 py-3 sm:px-7"><p class="text-xl font-extrabold text-[#102f50]"><i class="fa-solid fa-earth-asia mr-2 text-sky-600"></i>Global</p><p class="mt-1 text-[10px] text-slate-500">Rute lintas wilayah</p></div>
                <div class="px-4 py-3 sm:px-7"><p class="text-xl font-extrabold text-[#102f50]"><i class="fa-solid fa-boxes-stacked mr-2 text-sky-600"></i>Terpadu</p><p class="mt-1 text-[10px] text-slate-500">Satu visibilitas kargo</p></div>
                <div class="px-4 py-3 sm:px-7"><p class="text-xl font-extrabold text-[#102f50]"><i class="fa-solid fa-chart-line mr-2 text-sky-600"></i>Real-time</p><p class="mt-1 text-[10px] text-slate-500">Pembaruan status kiriman</p></div>
                <div class="px-4 py-3 sm:px-7"><p class="text-xl font-extrabold text-[#102f50]"><i class="fa-solid fa-headset mr-2 text-sky-600"></i>Terhubung</p><p class="mt-1 text-[10px] text-slate-500">Tim dan pelanggan selaras</p></div>
            </div>
        </section>

        <section id="services" class="mx-auto max-w-7xl px-5 py-16 sm:py-20 lg:px-8">
            <div class="mb-8 grid gap-5 md:grid-cols-2 md:items-end">
                <div><p class="mb-2 text-[10px] font-extrabold uppercase tracking-[.22em] text-sky-700">Solusi kami</p><h2 class="max-w-lg text-3xl font-extrabold leading-tight tracking-tight text-[#102f50] sm:text-4xl">Logistik yang dibangun untuk bisnis Anda.</h2></div>
                <p class="max-w-lg text-sm leading-6 text-slate-500 md:justify-self-end">Dari keberangkatan hingga tujuan, CargoTrace membantu Anda mengawasi proses pengiriman dengan informasi yang mudah dipahami.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('register') }}" class="service-card group overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="h-36 overflow-hidden"><div class="service-image h-full w-full" style="background-image:url('https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=800&q=80')"></div></div>
                    <div class="p-4"><span class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><i class="fa-solid fa-ship"></i></span><h3 class="text-sm font-extrabold text-[#102f50]">Ocean Freight</h3><p class="mt-1 text-[11px] leading-5 text-slate-500">Visibilitas pengiriman laut dan rute pelabuhan.</p><span class="mt-3 inline-flex text-xs font-bold text-sky-700">Jelajahi <i class="fa-solid fa-arrow-right ml-2 transition group-hover:translate-x-1"></i></span></div>
                </a>
                <a href="{{ route('register') }}" class="service-card group overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="h-36 overflow-hidden"><div class="service-image h-full w-full" style="background-image:url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80')"></div></div>
                    <div class="p-4"><span class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><i class="fa-solid fa-plane"></i></span><h3 class="text-sm font-extrabold text-[#102f50]">Air Freight</h3><p class="mt-1 text-[11px] leading-5 text-slate-500">Pantau kargo udara dengan pembaruan status.</p><span class="mt-3 inline-flex text-xs font-bold text-sky-700">Jelajahi <i class="fa-solid fa-arrow-right ml-2 transition group-hover:translate-x-1"></i></span></div>
                </a>
                <a href="{{ route('register') }}" class="service-card group overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="h-36 overflow-hidden"><div class="service-image h-full w-full" style="background-image:url('https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=800&q=80')"></div></div>
                    <div class="p-4"><span class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><i class="fa-solid fa-truck"></i></span><h3 class="text-sm font-extrabold text-[#102f50]">Ground Transport</h3><p class="mt-1 text-[11px] leading-5 text-slate-500">Pantau pergerakan kargo antarkota dan hub.</p><span class="mt-3 inline-flex text-xs font-bold text-sky-700">Jelajahi <i class="fa-solid fa-arrow-right ml-2 transition group-hover:translate-x-1"></i></span></div>
                </a>
                <a href="{{ route('register') }}" class="service-card group overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="h-36 overflow-hidden"><div class="service-image h-full w-full" style="background-image:url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80')"></div></div>
                    <div class="p-4"><span class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><i class="fa-solid fa-warehouse"></i></span><h3 class="text-sm font-extrabold text-[#102f50]">Warehousing</h3><p class="mt-1 text-[11px] leading-5 text-slate-500">Koordinasi perjalanan barang dan lokasi tujuan.</p><span class="mt-3 inline-flex text-xs font-bold text-sky-700">Jelajahi <i class="fa-solid fa-arrow-right ml-2 transition group-hover:translate-x-1"></i></span></div>
                </a>
            </div>
        </section>

        <section id="network" class="overflow-hidden bg-[#082642] text-white">
            <div class="mx-auto grid max-w-7xl items-center gap-6 px-5 py-14 md:grid-cols-[.8fr_1.2fr] lg:px-8 lg:py-16">
                <div class="relative z-10">
                    <p class="mb-2 text-[10px] font-bold uppercase tracking-[.22em] text-sky-300">Jaringan global</p>
                    <h2 class="max-w-md text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Terhubung di setiap rute utama.</h2>
                    <p class="mt-4 max-w-md text-xs leading-6 text-slate-300">Ikuti perjalanan kargo dari titik asal hingga tujuan. CargoTrace menyatukan peta, status pengiriman, dan informasi penting dalam satu ruang kerja.</p>
                    <div class="mt-7 grid max-w-sm grid-cols-3 divide-x divide-white/20 border border-white/20 py-3">
                        <div class="px-3"><strong class="block text-lg">24/7</strong><span class="text-[9px] text-slate-300">Pemantauan</span></div>
                        <div class="px-3"><strong class="block text-lg">Live</strong><span class="text-[9px] text-slate-300">Status kiriman</span></div>
                        <div class="px-3"><strong class="block text-lg">OSM</strong><span class="text-[9px] text-slate-300">Peta terbuka</span></div>
                    </div>
                </div>
                <div class="relative min-h-[250px] sm:min-h-[330px]" aria-label="Ilustrasi rute logistik global">
                    <div class="absolute inset-0 opacity-30" style="background-image:radial-gradient(circle at 50% 50%, #0ea5e9 0, transparent 52%);"></div>
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 760 360" fill="none" role="img" aria-labelledby="route-map-title">
                        <title id="route-map-title">Ilustrasi peta rute kargo global</title>
                        <g fill="#1b7194" opacity=".38">
                            <path d="M75 85 115 56l51 10 20 24 48 7 11 19-24 17-11 38-34 9-27 36-26-8-15-39-29-18-32-37z"/>
                            <path d="m220 205 35 15 18 42-11 54-22 35-17-33-5-45-20-35z"/>
                            <path d="m342 83 36-18 46 7 21 22 48-4 20 17 51-4 43 23-19 27-44 1-27 26-40-8-31 16-37-23-33 10-19-28-39-10-17-28z"/>
                            <path d="m414 191 49 12 27 31-9 48-30 41-28-24-14-42-24-26z"/>
                            <path d="m555 225 50-18 63 13 32 30-20 27-51 8-27-20-38 7-25-23z"/>
                        </g>
                        <g stroke="#38bdf8" stroke-width="1.5" opacity=".75">
                            <path d="M140 123Q306 10 440 118"/><path d="M140 123Q375 286 590 244"/><path d="M440 118Q515 152 590 244"/><path d="M272 267Q377 99 440 118"/>
                        </g>
                        <g fill="#bae6fd" stroke="#0ea5e9" stroke-width="5">
                            <circle cx="140" cy="123" r="5"/><circle cx="272" cy="267" r="5"/><circle cx="440" cy="118" r="5"/><circle cx="590" cy="244" r="5"/>
                        </g>
                    </svg>
                    <div class="absolute bottom-3 right-2 space-y-2 rounded-xl border border-white/10 bg-[#09243d]/80 p-3 text-[9px] text-slate-200 backdrop-blur">
                        <p><i class="fa-solid fa-circle mr-2 text-[7px] text-sky-300"></i>Pelabuhan utama</p>
                        <p><i class="fa-solid fa-minus mr-2 text-sky-300"></i>Rute pengiriman</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="mx-auto grid max-w-7xl overflow-hidden px-5 py-14 sm:py-16 lg:grid-cols-[.75fr_1.25fr] lg:px-8">
            <div class="flex flex-col justify-center py-4 lg:pr-10">
                <p class="mb-2 text-[10px] font-extrabold uppercase tracking-[.22em] text-sky-700">Operasional global</p>
                <h2 class="max-w-sm text-3xl font-extrabold leading-tight tracking-tight text-[#102f50]">Dirancang untuk perjalanan kargo.</h2>
                <p class="mt-3 max-w-md text-xs leading-6 text-slate-500">Sederhanakan koordinasi logistik dengan data yang terhubung, pembaruan status, dan konteks operasional yang mudah diakses.</p>
                <a href="{{ route('register') }}" class="mt-5 inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-wider text-sky-800">Kenali CargoTrace <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="journey-image mt-7 min-h-[230px] rounded-xl shadow-lg shadow-slate-900/10 lg:mt-0 lg:min-h-[300px]"></div>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-2">
            <div class="relative flex min-h-[200px] items-end overflow-hidden bg-slate-800 p-6 text-white sm:p-8">
                <div class="absolute inset-0 bg-cover bg-center opacity-60 transition duration-700 hover:scale-105" style="background-image:linear-gradient(0deg,rgba(5,28,49,.9),rgba(5,28,49,.05)),url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80')"></div>
                <div class="relative"><p class="text-[9px] font-bold uppercase tracking-[.2em] text-sky-200">01 — Air freight</p><h3 class="mt-1 text-lg font-extrabold">Cepat. Terhubung. Terpantau.</h3></div>
            </div>
            <div class="relative flex min-h-[200px] items-end overflow-hidden bg-slate-800 p-6 text-white sm:p-8">
                <div class="absolute inset-0 bg-cover bg-center opacity-60 transition duration-700 hover:scale-105" style="background-image:linear-gradient(0deg,rgba(5,28,49,.9),rgba(5,28,49,.05)),url('https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1200&q=80')"></div>
                <div class="relative"><p class="text-[9px] font-bold uppercase tracking-[.2em] text-sky-200">02 — Ocean freight</p><h3 class="mt-1 text-lg font-extrabold">Rute laut dalam satu pandangan.</h3></div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-14 sm:py-16 lg:px-8">
            <div class="mb-8 text-center"><p class="mb-2 text-[10px] font-extrabold uppercase tracking-[.22em] text-sky-700">Mengapa CargoTrace</p><h2 class="text-2xl font-extrabold tracking-tight text-[#102f50] sm:text-3xl">Visibilitas yang menggerakkan bisnis.</h2></div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="border-l-2 border-sky-600 pl-4"><i class="fa-solid fa-globe text-sky-700"></i><h3 class="mt-3 text-xs font-extrabold text-[#102f50]">Jaringan terhubung</h3><p class="mt-1 text-[10px] leading-5 text-slate-500">Informasi perjalanan kargo tersusun di satu tempat.</p></div>
                <div class="border-l-2 border-sky-600 pl-4"><i class="fa-solid fa-shield-halved text-sky-700"></i><h3 class="mt-3 text-xs font-extrabold text-[#102f50]">Kontrol operasional</h3><p class="mt-1 text-[10px] leading-5 text-slate-500">Pantau status dan tindak lanjuti kendala pengiriman.</p></div>
                <div class="border-l-2 border-sky-600 pl-4"><i class="fa-solid fa-eye text-sky-700"></i><h3 class="mt-3 text-xs font-extrabold text-[#102f50]">Visibilitas langsung</h3><p class="mt-1 text-[10px] leading-5 text-slate-500">Ikuti pembaruan perjalanan dan estimasi kedatangan.</p></div>
                <div class="border-l-2 border-sky-600 pl-4"><i class="fa-solid fa-users text-sky-700"></i><h3 class="mt-3 text-xs font-extrabold text-[#102f50]">Kolaborasi tim</h3><p class="mt-1 text-[10px] leading-5 text-slate-500">Operator dan customer melihat informasi sesuai aksesnya.</p></div>
            </div>
        </section>

        <section id="tracking" class="border-y border-sky-100 bg-sky-50/80">
            <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-7 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                <div><p class="text-[9px] font-extrabold uppercase tracking-[.2em] text-sky-700">Lacak pengiriman</p><h2 class="mt-1 text-lg font-extrabold text-[#102f50]">Ketahui posisi kargo Anda.</h2><p class="mt-1 text-[10px] text-slate-500">Masuk untuk melihat status dan detail perjalanan pengiriman.</p></div>
                @auth
                    <a href="{{ route('shipments.index') }}" class="shrink-0 rounded-lg bg-[#0b3760] px-5 py-3 text-[10px] font-extrabold text-white transition hover:bg-sky-700">Buka Daftar Pengiriman <i class="fa-solid fa-arrow-right ml-2"></i></a>
                @else
                    <a href="{{ route('login') }}" class="shrink-0 rounded-lg bg-[#0b3760] px-5 py-3 text-[10px] font-extrabold text-white transition hover:bg-sky-700">Masuk untuk Tracking <i class="fa-solid fa-arrow-right ml-2"></i></a>
                @endauth
            </div>
        </section>
    </main>

    <footer id="contact" class="bg-[#071e34] text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 py-10 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
            <div>
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-lg font-extrabold text-white"><i class="fa-solid fa-ship text-sky-400"></i>Cargo<span class="text-sky-400">Trace</span></a>
                <p class="mt-3 max-w-xs text-[10px] leading-5 text-slate-400">Platform visibilitas pengiriman untuk membantu tim logistik bekerja lebih terhubung.</p>
            </div>
            <div><h3 class="text-[10px] font-extrabold uppercase tracking-wider text-white">Jelajahi</h3><div class="mt-3 space-y-2 text-[10px]"><a class="block hover:text-sky-300" href="#about">Tentang kami</a><a class="block hover:text-sky-300" href="#services">Layanan</a><a class="block hover:text-sky-300" href="#network">Jaringan</a></div></div>
            <div><h3 class="text-[10px] font-extrabold uppercase tracking-wider text-white">Akun</h3><div class="mt-3 space-y-2 text-[10px]"><a class="block hover:text-sky-300" href="{{ route('login') }}">Masuk</a><a class="block hover:text-sky-300" href="{{ route('register') }}">Daftar</a><a class="block hover:text-sky-300" href="{{ route('news.index') }}">Maritime News</a></div></div>
            <div><h3 class="text-[10px] font-extrabold uppercase tracking-wider text-white">Hubungi kami</h3><p class="mt-3 text-[10px] leading-5 text-slate-400"><i class="fa-solid fa-envelope mr-2 text-sky-400"></i>Tim CargoTrace<br><i class="fa-solid fa-location-dot mr-2 text-sky-400"></i>Indonesia</p></div>
        </div>
        <div class="border-t border-white/10"><div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-4 text-[9px] text-slate-500 sm:flex-row sm:justify-between lg:px-8"><span>© {{ date('Y') }} CargoTrace. Semua hak dilindungi.</span><span>Shipping visibility, built for your business.</span></div></div>
    </footer>
</body>
</html>
