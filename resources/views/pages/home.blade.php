@extends('layouts.public')

@section('title', 'Beranda - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('splash')
<x-public.splash-screen />
@endsection

@section('content')

<!-- Hero Carousel -->
<section id="heroCarousel" class="relative w-full overflow-hidden bg-primary text-on-primary pattern-hero min-h-[560px] lg:min-h-[100svh] flex items-center rounded-b-[2.5rem] lg:rounded-b-[4rem]">

    {{-- Animated background blobs (moving) --}}
    <div class="ctb-blob-a absolute -top-24 -left-20 w-[34rem] h-[34rem] rounded-full bg-primary-tint/45 blur-3xl" aria-hidden="true"></div>
    <div class="ctb-blob-b absolute bottom-0 right-0 w-[30rem] h-[30rem] rounded-full bg-secondary/25 blur-3xl translate-y-1/4" aria-hidden="true"></div>
    <div class="ctb-blob-a absolute top-1/3 right-1/4 w-72 h-72 rounded-full bg-primary-fixed-dim/15 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 lg:px-margin-desktop max-w-container-max mx-auto w-full lg:grid lg:grid-cols-12 gap-14 pt-24 pb-16 lg:py-24">

        {{-- Left: editorial copy, slightly rotated pill --}}
        <div class="lg:col-span-7 flex flex-col justify-center hero-stagger">
            <div
                class="mb-10 lg:mb-12 w-max lg:-mt-20"
                x-data="{ now: new Date() }"
                x-init="setInterval(() => now = new Date(), 1000)"
            >
                <div class="flex items-center gap-2.5 font-display-lg text-3xl lg:text-[40px] font-semibold text-on-primary tabular-nums leading-none">
                    <span class="material-symbols-outlined text-[26px] lg:text-[32px] text-secondary-fixed">schedule</span>
                    <span x-text="now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit', timeZone: 'Asia/Makassar' })"></span>
                    <span class="self-end mb-0.5 font-label-sm text-label-sm font-bold text-secondary-fixed tracking-wider">WITA</span>
                </div>
                <div class="mt-2.5 font-label-sm text-label-sm text-on-primary/80 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[14px] text-secondary-fixed">calendar_month</span>
                    <span x-text="new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Makassar' }).format(now)"></span>
                </div>
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 ring-1 ring-white/20 -rotate-2 mb-7 w-max">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-fixed opacity-70"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-secondary-fixed"></span>
                </span>
                <span class="font-label-sm text-label-sm text-on-primary/90">Sarana Informasi dan Pelayanan Publik</span>
            </div>

            <h1 class="font-display-lg text-display-lg-mobile lg:text-display-lg leading-[1.04] tracking-tight">
                Melayani dengan
                <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary-fixed via-emerald-200 to-secondary-fixed">Hati, Bekerja</span>
                <br><span>untuk Rakyat</span>
            </h1>

            <p id="heroSlideTitle" class="font-body-lg text-body-lg text-on-primary/80 mt-7 mb-10 max-w-2xl leading-relaxed">
                {{ $slides->first()?->title ?? $siteSettings['tagline'] }}
            </p>

            <div class="flex flex-wrap gap-3.5">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full bg-on-primary px-7 py-3.5 font-label-bold text-label-bold text-primary shadow-float transition-all hover:-translate-y-0.5 hover:shadow-card active:scale-[.98] rotate-[0.5deg] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                    Layanan Pengaduan
                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </a>
                <a href="{{ route('pengaduan.status') }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-7 py-3.5 font-label-bold text-label-bold text-on-primary transition-all hover:bg-white/10 hover:border-white/50 active:scale-[.98] -rotate-[0.5deg] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                    <span class="material-symbols-outlined text-[20px]">manage_search</span>
                    Cek Status Pengaduan
                </a>
            </div>

            {{-- mini trust row --}}
            <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 text-on-primary/60">
                <span class="inline-flex items-center gap-1.5 font-label-sm"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">verified</span>Terpercaya &amp; Transparan</span>
                <span class="inline-flex items-center gap-1.5 font-label-sm"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">schedule</span>5 Kelurahan, 1 Pelayanan</span>
            </div>
        </div>

        {{-- Right: stacked card-deck banner --}}
        <div class="hidden md:flex lg:col-span-5 relative self-center items-center lg:mt-0 hero-deck-anim">

            {{-- the deck --}}
            <div class="relative w-[min(88vw,400px)] xl:w-[430px] h-[min(112vw,520px)] xl:h-[560px]">
                @foreach ($slides as $i => $slide)
<div
                    class="hero-deck-card absolute left-1/2 top-1/2 w-full h-full rounded-3xl overflow-hidden ring-1 ring-white/15 shadow-float will-change-transform group"
                    data-title="{{ $slide->title }}"
                >
                    <div class="w-full h-full bg-cover bg-center transition-transform duration-700 ease-out group-hover:scale-[1.06]" style="background-image: url('{{ media_url($slide->image) }}')"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/70 via-transparent to-transparent"></div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var section = document.getElementById('heroCarousel');
    var cards = section ? section.querySelectorAll('.hero-deck-card') : [];
    var dots = section ? section.querySelectorAll('[data-deck-dot]') : [];
    var titleEl = document.getElementById('heroSlideTitle');
    var active = 0, timer = null;
    var n = cards.length;

    if (n < 2) return;

    var EASE = 'transform 0.9s cubic-bezier(0.16,1,0.3,1), opacity 0.9s ease';

    function layout() {
        for (var i = 0; i < n; i++) {
            var d = (i - active + n) % n; // 0 = front
            var x = 0, y = 0, r = 0, s = 1, o = 1;
            if (d === 1) { x = 104;  y = 34; r = 9;  s = 0.9;  o = 0.85; }
            else if (d === 2) { x = -104; y = 34; r = -9; s = 0.9;  o = 0.7; }
            else if (d === 3) { x = 0;    y = 122; r = 0;  s = 0.8;  o = 0.55; }
            else if (d >= 4) { o = 0; }
            var c = cards[i];
            c.style.transform = 'translate(-50%,-50%) translate(' + x + 'px,' + y + 'px) rotate(' + r + 'deg) scale(' + s + ')';
            c.style.opacity = o;
            c.style.zIndex = n - d;
        }
        dots.forEach(function (d, idx) {
            d.className = 'rounded-full transition-all duration-500 ' + (idx === active ? 'w-5 bg-secondary-fixed' : 'w-1.5 bg-white/30');
        });
        if (titleEl) titleEl.textContent = cards[active].getAttribute('data-title');
    }

    // initial boot: place cards, then let them ease in
    cards.forEach(function (c) { c.style.transition = 'none'; });
    layout();
    void cards[0].offsetWidth; // force reflow so the none-transition paint settles
    cards.forEach(function (c) { c.style.transition = EASE; });

    function next() { active = (active + 1) % n; layout(); }

    function start() {
        clearInterval(timer);
        timer = setInterval(next, 3000);
    }

    function stop() { clearInterval(timer); }

    section.addEventListener('mouseenter', stop);
    section.addEventListener('mouseleave', start);

    cards.forEach(function (card, idx) {
        card.style.cursor = 'pointer';
        card.addEventListener('click', function () {
            if (idx === active) return;
            active = idx;
            layout();
            start();
        });
    });

    start();
})();
</script>

<!-- Statistik band -->
<section class="relative z-20 px-2 lg:px-margin-desktop max-w-container-max mx-auto my-14 lg:my-20">
    <div class="gap-y-6 gap-x-1 lg:gap-x-10" style="display:grid; grid-template-columns: repeat(4, minmax(0, 1fr));">
        <div class="border-l-2 border-secondary text-center px-2 lg:px-5 reveal" style="--reveal-d:.05s">
            <span class="material-symbols-outlined hidden lg:inline text-secondary text-[22px] mb-2">group</span>
            <div class="text-base lg:text-display-lg-mobile font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_penduduk'] ?? 0), 0, ".", ".") }}</div>
            <p class="text-[9px] lg:text-label-sm text-on-surface-variant mt-0.5 lg:mt-2">Penduduk</p>
        </div>
        <div class="border-l-2 border-primary text-center px-2 lg:px-5 reveal" style="--reveal-d:.15s">
            <span class="material-symbols-outlined hidden lg:inline text-primary text-[22px] mb-2">family_home</span>
            <div class="text-base lg:text-display-lg-mobile font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_kk'] ?? 0), 0, ".", ".") }}</div>
            <p class="text-[9px] lg:text-label-sm text-on-surface-variant mt-0.5 lg:mt-2">Kepala Keluarga</p>
        </div>
        <div class="border-l-2 border-secondary text-center px-2 lg:px-5 reveal" style="--reveal-d:.25s">
            <span class="material-symbols-outlined hidden lg:inline text-secondary text-[22px] mb-2">location_city</span>
            <div class="text-base lg:text-display-lg-mobile font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_kelurahan'] ?? 0), 0, ".", ".") }}</div>
            <p class="text-[9px] lg:text-label-sm text-on-surface-variant mt-0.5 lg:mt-2">Kelurahan</p>
        </div>
        <div class="border-l-2 border-primary text-center px-2 lg:px-5 reveal" style="--reveal-d:.35s">
            <span class="material-symbols-outlined hidden lg:inline text-primary text-[22px] mb-2">home_work</span>
            <div class="text-base lg:text-display-lg-mobile font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_rt'] ?? 0), 0, ".", ".") }}</div>
            <p class="text-[9px] lg:text-label-sm text-on-surface-variant mt-0.5 lg:mt-2">Rukun Tetangga</p>
        </div>
    </div>
</section>

<!-- Sambutan Camat -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

        <div class="lg:col-span-5 reveal relative">
            {{-- offset accent frame --}}
            <div class="absolute -top-6 -left-6 w-28 h-28 -rotate-6 rounded-3xl bg-secondary-container/70" aria-hidden="true"></div>
            <div class="absolute -bottom-6 -right-5 w-36 h-36 rotate-6 rounded-3xl bg-primary-container/70" aria-hidden="true"></div>

            <div class="relative rotate-[-1.5deg] rounded-2xl overflow-hidden shadow-card ring-1 ring-outline-variant/40 aspect-[4/5] group">
                @if ($camatPhoto = media_url($siteSettings['camat_photo'] ?? null))
                    <img class="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-[1.05]" src="{{ $camatPhoto }}" alt="Foto Camat Tarakan Barat">
                @else
                    <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                        <span class="material-symbols-outlined text-[64px] text-primary-fixed-dim">person</span>
                    </div>
                @endif
            </div>

            <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 rotate-1 rounded-2xl bg-on-primary shadow-float ring-1 ring-outline-variant/40 px-5 py-3 text-center">
                <div class="font-headline-sm text-headline-sm text-primary">{{ $siteSettings['camat_name'] }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">Camat Tarakan Barat</div>
            </div>
        </div>

        <div class="lg:col-span-7 reveal">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Sambutan</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary mb-5 max-w-xl">Satu Langkah Lebih Dekat dalam Pelayanan Publik</h2>
            <p class="font-headline-sm text-headline-sm italic text-on-surface-variant/90 mb-6 max-w-xl leading-relaxed">“{{ $siteSettings['sambutan_quote'] }}”</p>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-[65ch] leading-relaxed mb-8">{{ $siteSettings['sambutan_text'] }}</p>
            <a href="{{ route('about') }}" class="inline-flex items-center gap-2 font-label-bold text-label-bold rounded-full border border-outline-variant px-5 py-2.5 text-secondary hover:bg-primary/5 transition-colors">
                Selengkapnya tentang kami
                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        </div>
    </div>
</section>

<!-- Layanan Utama (editorial rows) -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row md:justify-between md:items-end mb-6 gap-4 reveal">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Layanan</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Layanan Utama</h2>
        </div>
        <a class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-hover transition-colors group" href="{{ route('services') }}">
            Lihat Semua Layanan
            <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

    <div class="border-t border-outline-variant/70 divide-y divide-outline-variant/70 reveal">
        @forelse ($services as $index => $layanan)
        @php $accents = ['text-secondary', 'text-primary', 'text-secondary', 'text-primary']; @endphp
        <a href="{{ route('service.detail', $layanan->slug) }}" class="group flex items-center gap-5 md:gap-8 py-6 md:py-7 hover:bg-surface-container-low/40 transition-colors rounded-2xl -mx-2 px-2">
            <span class="font-display-lg text-headline-lg font-bold {{ $accents[$index % 4] }} tabular-nums hidden sm:block">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="w-12 h-12 md:w-14 md:h-14 shrink-0 rounded-2xl {{ $index % 2 === 0 ? 'bg-secondary-container' : 'bg-primary-container' }} flex items-center justify-center transition-transform duration-300 group-hover:rotate-6 group-hover:scale-105">
                <span class="material-symbols-outlined text-2xl {{ $accents[$index % 4] }}">{{ $layanan->icon ?: 'description' }}</span>
            </span>
            <span class="flex-1 min-w-0">
                <h3 class="font-headline-md text-headline-md text-primary group-hover:text-secondary-hover transition-colors">{{ $layanan->title }}</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 line-clamp-2 max-w-2xl">{{ $layanan->description }}</p>
            </span>
            <span class="shrink-0 inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary">
                <span class="hidden lg:inline">Akses</span>
                <span class="w-10 h-10 rounded-full border border-outline-variant group-hover:bg-secondary group-hover:text-white group-hover:border-secondary flex items-center justify-center transition-all duration-300">
                    <span class="material-symbols-outlined text-[20px] group-hover:-rotate-45 transition-transform duration-300">arrow_outward</span>
                </span>
            </span>
        </a>
        @empty
        <p class="md:col-span-3 font-body-md text-body-md text-on-surface-variant py-8">Belum ada layanan yang tersedia.</p>
        @endforelse
    </div>
</section>

<!-- Pengaduan Masyarakat (SP4N-LAPOR!) -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="bg-primary rounded-[2.5rem] overflow-hidden relative shadow-float pattern-hero lg:-rotate-[0.4deg]">
        <div class="ctb-blob-b absolute -top-24 -right-10 w-80 h-80 bg-secondary/30 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="ctb-blob-a absolute -bottom-24 -left-10 w-80 h-80 bg-primary-tint/40 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 p-8 md:p-14 lg:p-16 items-center lg:rotate-[0.4deg]">

            <div class="reveal">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 ring-1 ring-white/15 rotate-1 mb-6">
                    <span class="material-symbols-outlined text-secondary-fixed text-[16px]">campaign</span>
                    <span class="font-label-sm text-label-sm text-on-primary">Transparansi &amp; Respons</span>
                </div>
                <h2 class="font-display-lg-mobile text-display-lg-mobile lg:text-display-lg text-on-primary mb-4 leading-tight">Layanan Aspirasi <span class="text-secondary-fixed italic">dan Pengaduan</span> Online</h2>
                <p class="font-body-lg text-body-lg text-on-primary/75 mb-8 max-w-xl leading-relaxed">
                    Sampaikan laporan, kritik, dan saran Anda melalui sistem SP4N-LAPOR!. Kami menjamin kerahasiaan identitas pelapor dan menindaklanjuti setiap laporan demi perbaikan pelayanan.
                </p>
                <div class="flex flex-wrap gap-4 items-center">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full bg-secondary-fixed px-6 py-3 font-label-bold text-label-bold text-on-secondary-fixed-variant transition-all hover:-translate-y-0.5 active:scale-[.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                        Lapor Sekarang
                        <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                    </a>
                    <a href="{{ route('pengaduan.status') }}" class="inline-flex items-center gap-2 rounded-full border border-secondary-fixed/70 px-6 py-3 font-label-bold text-label-bold text-secondary-fixed transition-all hover:bg-white/10 active:scale-[.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                        <span class="material-symbols-outlined text-[20px]">manage_search</span>
                        Cek Status Pengaduan
                    </a>
                </div>
            </div>

            <div class="bg-white/5 border border-white/15 rounded-3xl p-8 backdrop-blur-sm reveal -rotate-1" style="--reveal-d:.15s">
                <h3 class="font-headline-md text-headline-md text-on-primary mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary-fixed">monitoring</span>
                    Statistik Pengaduan {{ $grafikPengaduan['tahun'] }}
                </h3>

                @php
                $w = 340; $h = 210; $padL = 30; $padR = 12; $padT = 16; $padB = 34;
                $maxY = max(4, max(max($grafikPengaduan['masuk']), max($grafikPengaduan['selesai'])));
                $maxY = (int) ceil($maxY / 4) * 4;
                $stepX = ($w - $padL - $padR) / 11;
                $cx = fn ($i) => $padL + $i * $stepX;
                $cy = fn ($v) => $padT + (1 - $v / $maxY) * ($h - $padT - $padB);
                $pointsOf = fn (array $vals) => implode(' ', array_map(fn ($v, $i) => round($cx($i), 1) . ',' . round($cy($v), 1), $vals, array_keys($vals)));
                $ptsMasuk = $pointsOf($grafikPengaduan['masuk']);
                $ptsSelesai = $pointsOf($grafikPengaduan['selesai']);
                $areaMasuk = $padL . ',' . round($cy(0)) . ' ' . $ptsMasuk . ' ' . round($cx(11)) . ',' . round($cy(0));
                $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                $gridVals = [$maxY, $maxY * 3 / 4, $maxY / 2, $maxY / 4, 0];
                $totalMasuk = array_sum($grafikPengaduan['masuk']);
                $totalSelesai = array_sum($grafikPengaduan['selesai']);
                @endphp

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mb-6">
                    <span class="inline-flex items-center gap-2 font-label-sm text-label-sm text-on-primary/80">
                        <span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed shadow-[0_0_8px_rgba(165,239,239,.7)]"></span>
                        Laporan Masuk
                        <strong class="text-on-primary font-bold tabular-nums">{{ $totalMasuk }}</strong>
                    </span>
                    <span class="inline-flex items-center gap-2 font-label-sm text-label-sm text-on-primary/80">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,.7)]"></span>
                        Selesai Ditindaklanjuti
                        <strong class="text-on-primary font-bold tabular-nums">{{ $totalSelesai }}</strong>
                    </span>
                </div>

                <svg viewBox="0 0 {{ $w }} {{ $h }}" class="w-full h-auto overflow-visible" role="img" aria-label="Diagram garis laporan pengaduan per bulan tahun {{ $grafikPengaduan['tahun'] }}">
                    <defs>
                        <linearGradient id="gradMasuk" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#a5efef" stop-opacity=".32"/>
                            <stop offset="100%" stop-color="#a5efef" stop-opacity="0"/>
                        </linearGradient>
                    </defs>

                    @foreach ($gridVals as $gv)
                    <line x1="{{ $padL }}" x2="{{ $w - $padR }}" y1="{{ round($cy($gv)) }}" y2="{{ round($cy($gv)) }}" stroke="rgba(255,255,255,.12)" stroke-width="1" stroke-dasharray="{{ $gv == 0 ? 'none' : '3 4' }}"/>
                    <text x="{{ $padL - 8 }}" y="{{ round($cy($gv)) + 3 }}" text-anchor="end" font-size="9" fill="rgba(255,255,255,.45)">{{ (int) $gv }}</text>
                    @endforeach

                    <polygon points="{{ $areaMasuk }}" fill="url(#gradMasuk)" class="ctb-area-fade"/>

                    <polyline points="{{ $ptsMasuk }}" fill="none" stroke="#a5efef" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ctb-line-draw"/>
                    <polyline points="{{ $ptsSelesai }}" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ctb-line-draw" style="animation-delay:.2s"/>

                    @foreach ($grafikPengaduan['masuk'] as $i => $v)
                    <circle cx="{{ round($cx($i)) }}" cy="{{ round($cy($v)) }}" r="3" fill="#0b2a5b" stroke="#a5efef" stroke-width="2">
                        <title>{{ $bulan[$i] }} {{ $grafikPengaduan['tahun'] }}: {{ $v }} laporan masuk</title>
                    </circle>
                    @endforeach
                    @foreach ($grafikPengaduan['selesai'] as $i => $v)
                    <circle cx="{{ round($cx($i)) }}" cy="{{ round($cy($v)) }}" r="2.5" fill="#34d399">
                        <title>{{ $bulan[$i] }} {{ $grafikPengaduan['tahun'] }}: {{ $v }} selesai ditindaklanjuti</title>
                    </circle>
                    @endforeach

                    @foreach ($bulan as $i => $b)
                    <text x="{{ round($cx($i)) }}" y="{{ $h - 10 }}" text-anchor="middle" font-size="9" fill="rgba(255,255,255,.55)">{{ $b }}</text>
                    @endforeach
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- Kabar Kecamatan (Berita) -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row md:justify-between md:items-end mb-10 gap-4 reveal">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Informasi</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Kabar Kecamatan</h2>
        </div>
        <a class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-hover transition-colors group" href="{{ route('news') }}">
            Semua Berita
            <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6">
        @forelse ($berita as $item)
        <article class="group rounded-2xl border border-outline-variant/60 bg-on-primary overflow-hidden shadow-card hover:shadow-float hover:-translate-y-1 transition-all duration-300 flex flex-col" style="--reveal-d:{{ ($loop->index % 3) * 0.08 }}s">
            <a href="{{ route('news.detail', $item->slug) }}" class="flex flex-col flex-grow">
                <div class="relative h-48 overflow-hidden bg-surface-container">
                    @if ($img = media_url($item->thumbnail))
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ $img }}" alt="{{ $item->title }}">
                    @else
                        <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                            <span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">image</span>
                        </div>
                    @endif
                    @if ($item->category)
                        <div class="absolute top-4 left-4 bg-on-primary/90 backdrop-blur px-3 py-1 rounded-full shadow-sm">
                            <span class="font-label-sm text-label-sm text-primary font-semibold">{{ $item->category }}</span>
                        </div>
                    @endif
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center gap-2 text-on-surface-variant mb-3">
                        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                        <span class="font-label-sm text-label-sm">{{ $item->created_at->locale('id')->translatedFormat('d F Y') }}</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-primary text-[18px] leading-snug mb-3 group-hover:text-secondary-hover transition-colors line-clamp-2">{{ $item->title }}</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant text-sm line-clamp-3 mb-4 flex-grow">{{ $item->excerpt }}</p>
                    <span class="font-label-bold text-label-bold text-secondary inline-flex items-center gap-1 mt-auto">Baca Selengkapnya <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">chevron_right</span></span>
                </div>
            </a>
        </article>
        @empty
        <p class="md:col-span-3 font-body-md text-body-md text-on-surface-variant">Belum ada berita yang dipublikasikan.</p>
        @endforelse
    </div>
</section>

<!-- Bukti Tindak Lanjut Pengaduan -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4 reveal">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Transparansi</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Bukti Tindak Lanjut Pengaduan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl">Laporan yang telah ditindaklanjuti petugas, lengkap dengan foto sebelum-sesudah dan respons resmi.</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-full border border-outline-variant px-5 py-2.5 font-label-bold text-label-bold text-secondary hover:bg-primary/5 transition-colors" href="{{ route('bukti.pengaduan') }}">
            Semua Bukti Pengaduan
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </a>
    </div>

    @if ($bukti->isEmpty())
    <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/60 p-12 text-center reveal">
        <span class="material-symbols-outlined text-[56px] text-primary-fixed-dim inline-block mb-3">fact_check</span>
        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada bukti tindak lanjut yang dipublikasikan.</p>
    </div>
    @else
    <div class="overflow-hidden reveal">
        <div class="marquee-track">
            @foreach ($bukti as $item)
                <div class="flex-shrink-0 w-[min(85vw,340px)] h-[420px]"><x-public.bukti-card :item="$item" /></div>
            @endforeach
            @foreach ($bukti as $item)
                <div class="flex-shrink-0 w-[min(85vw,340px)] h-[420px]"><x-public.bukti-card :item="$item" /></div>
            @endforeach
        </div>
    </div>
    @endif
</section>

@endsection