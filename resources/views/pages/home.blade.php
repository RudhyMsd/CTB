@extends('layouts.public')

@section('title', 'Beranda - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<!-- Hero Carousel -->
<section id="heroCarousel" class="relative w-full overflow-hidden bg-primary text-on-primary pattern-hero min-h-[680px] lg:min-h-[100svh] flex items-center rounded-b-[2.5rem] lg:rounded-b-[4rem]">

    {{-- Animated background blobs (moving) --}}
    <div class="ctb-blob-a absolute -top-24 -left-20 w-[34rem] h-[34rem] rounded-full bg-primary-tint/45 blur-3xl" aria-hidden="true"></div>
    <div class="ctb-blob-b absolute bottom-0 right-0 w-[30rem] h-[30rem] rounded-full bg-secondary/25 blur-3xl translate-y-1/4" aria-hidden="true"></div>
    <div class="ctb-blob-a absolute top-1/3 right-1/4 w-72 h-72 rounded-full bg-primary-fixed-dim/15 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 lg:px-margin-desktop max-w-container-max mx-auto w-full lg:grid lg:grid-cols-12 gap-14 py-16 lg:py-24">

        {{-- Left: editorial copy, slightly rotated pill --}}
        <div class="lg:col-span-7 flex flex-col justify-center hero-stagger">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 ring-1 ring-white/20 -rotate-2 mb-7 w-max">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-fixed opacity-70"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-secondary-fixed"></span>
                </span>
                <span class="font-label-sm text-label-sm text-on-primary/90">Portal Resmi Pemerintah Kota Tarakan</span>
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
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 rounded-full bg-on-primary px-7 py-3.5 font-label-bold text-label-bold text-primary shadow-float transition-all hover:-translate-y-0.5 hover:shadow-card active:scale-[.98] rotate-[0.5deg] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                    Jelajahi Layanan
                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </a>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-7 py-3.5 font-label-bold text-label-bold text-on-primary transition-all hover:bg-white/10 hover:border-white/50 active:scale-[.98] -rotate-[0.5deg] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                    Tentang Kecamatan
                </a>
            </div>

            {{-- mini trust row --}}
            <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 text-on-primary/60">
                <span class="inline-flex items-center gap-1.5 font-label-sm"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">verified</span>Terpercaya &amp; Transparan</span>
                <span class="inline-flex items-center gap-1.5 font-label-sm"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">schedule</span>5 Kelurahan, 1 Pelayanan</span>
            </div>
        </div>

        {{-- Right: stacked card-deck banner --}}
        <div class="lg:col-span-5 relative self-center flex flex-col items-center mt-12 lg:mt-0">

            {{-- floating accents --}}
            <div class="absolute -left-2 md:left-auto md:-left-8 top-2 md:top-6 -rotate-3 rounded-2xl bg-on-primary shadow-float ring-1 ring-outline-variant/40 px-4 py-3 flex items-center gap-3 z-30">
                <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary">location_city</span>
                </div>
                <div>
                    <div class="font-headline-sm text-headline-sm text-primary leading-none">Tarakan Barat</div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant mt-1">Kalimantan Utara</div>
                </div>
            </div>

            <div class="absolute -right-2 md:right-auto md:-right-6 bottom-40 md:bottom-16 rotate-3 rounded-2xl bg-secondary-fixed text-on-secondary-fixed shadow-float px-4 py-2.5 z-30">
                <div class="font-label-bold text-headline-sm leading-none">
                    {{ number_format((int) ($siteSettings['jumlah_penduduk'] ?? 0), 0, ".", ".") }}
                </div>
                <div class="font-label-sm text-on-secondary-fixed/80 mt-0.5">Penduduk</div>
            </div>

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

                <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 inline-flex items-center gap-1.5 rounded-full bg-white/10 backdrop-blur px-3 py-1.5 ring-1 ring-white/20">
                    <span class="material-symbols-outlined text-[16px] text-secondary-fixed">auto_awesome</span>
                    <div class="flex gap-1.5">
                        @foreach ($slides as $i => $slide)
                            <span class="h-1.5 rounded-full transition-all duration-500 {{ $i === 0 ? 'w-5 bg-secondary-fixed' : 'w-1.5 bg-white/30' }}" data-deck-dot=""></span>
                        @endforeach
                    </div>
                </div>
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
    start();
})();
</script>

<!-- Marquee ticker -->
<div class="relative max-w-container-max mx-auto px-4 lg:px-margin-desktop reveal">
    <div class="ctb-marquee -mt-1 overflow-hidden rounded-2xl bg-primary text-on-primary shadow-card">
        <div class="ctb-marquee-track flex whitespace-nowrap py-4 w-max">
            @php $keywords = ['Pelayanan Publik', 'SP4N-LAPOR!', 'PPID', ($siteSettings['site_name'] ?? 'Pemerintah Kota Tarakan'), 'Aduan Masyarakat', 'Transparansi', '5 Kelurahan', 'Bersama untuk Rakyat']; @endphp
            @for ($rep = 0; $rep < 2; $rep++)
            <div class="flex items-center shrink-0">
                @foreach ($keywords as $k)
                    <span class="inline-flex items-center gap-2 mx-6 font-display-lg text-headline-md">
                        <span class="text-secondary-fixed">✦</span>{{ $k }}
                    </span>
                @endforeach
            </div>
            @endfor
        </div>
    </div>
</div>

<!-- Statistik band -->
<section class="relative z-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto my-14 lg:my-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 gap-x-6 lg:gap-x-10">
        <div class="border-l-2 border-secondary pl-5 reveal" style="--reveal-d:.05s">
            <span class="material-symbols-outlined text-secondary text-[22px] mb-2">group</span>
            <div class="font-display-lg text-display-lg-mobile font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_penduduk'] ?? 0), 0, ".", ".") }}</div>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Penduduk</p>
        </div>
        <div class="border-l-2 border-primary pl-5 reveal" style="--reveal-d:.15s">
            <span class="material-symbols-outlined text-primary text-[22px] mb-2">family_home</span>
            <div class="font-display-lg text-display-lg-mobile font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_kk'] ?? 0), 0, ".", ".") }}</div>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Kepala Keluarga</p>
        </div>
        <div class="border-l-2 border-secondary pl-5 reveal" style="--reveal-d:.25s">
            <span class="material-symbols-outlined text-secondary text-[22px] mb-2">location_city</span>
            <div class="font-display-lg text-display-lg-mobile font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_kelurahan'] ?? 0), 0, ".", ".") }}</div>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Kelurahan</p>
        </div>
        <div class="border-l-2 border-primary pl-5 reveal" style="--reveal-d:.35s">
            <span class="material-symbols-outlined text-primary text-[22px] mb-2">home_work</span>
            <div class="font-display-lg text-display-lg-mobile font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_rt'] ?? 0), 0, ".", ".") }}</div>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Rukun Tetangga (RT)</p>
        </div>
    </div>
</section>

<!-- Sambutan Camat -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

        <div class="lg:col-span-5 reveal relative order-2 lg:order-1">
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

        <div class="lg:col-span-7 reveal order-1 lg:order-2">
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
    <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-4 reveal">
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
    <div class="bg-primary rounded-[2.5rem] overflow-hidden relative shadow-float pattern-hero -rotate-[0.4deg]">
        <div class="ctb-blob-b absolute -top-24 -right-10 w-80 h-80 bg-secondary/30 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="ctb-blob-a absolute -bottom-24 -left-10 w-80 h-80 bg-primary-tint/40 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 p-8 md:p-14 lg:p-16 items-center rotate-[0.4deg]">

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
                <h3 class="font-headline-md text-headline-md text-on-primary mb-8 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary-fixed">monitoring</span>
                    Statistik Pengaduan {{ $siteSettings['stat_tahun'] }}
                </h3>
                @php
                $laporanMasuk = (int) ($siteSettings['stat_laporan_masuk'] ?? 0);
                $laporanSelesai = (int) ($siteSettings['stat_laporan_selesai'] ?? 0);
                $laporanProses = (int) ($siteSettings['stat_laporan_proses'] ?? 0);
                $pctSelesai = $laporanMasuk > 0 ? round($laporanSelesai / $laporanMasuk * 100) : 0;
                $pctProses = $laporanMasuk > 0 ? (100 - $pctSelesai) : 0;
                @endphp
                <div class="space-y-7">
                    <div>
                        <div class="flex justify-between font-label-sm text-label-sm text-on-primary/80 mb-2">
                            <span>Laporan Masuk</span>
                            <span class="text-on-primary font-bold tabular-nums">{{ $laporanMasuk }}</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-2"><div class="bg-secondary-fixed h-2 rounded-full" style="width: 100%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between font-label-sm text-label-sm text-on-primary/80 mb-2">
                            <span>Selesai Ditindaklanjuti</span>
                            <span class="text-emerald-300 font-bold tabular-nums">{{ $laporanSelesai }} ({{ $pctSelesai }}%)</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-2"><div class="bg-emerald-400 h-2 rounded-full" style="width: {{ $pctSelesai }}%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between font-label-sm text-label-sm text-on-primary/80 mb-2">
                            <span>Dalam Proses</span>
                            <span class="text-secondary-fixed font-bold tabular-nums">{{ $laporanProses }} ({{ $pctProses }}%)</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-2"><div class="bg-secondary-fixed h-2 rounded-full" style="width: {{ $pctProses }}%"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kabar Kecamatan (Berita) -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4 reveal">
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

    @php
        $featured = $berita->shift();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6">
        @if ($featured)
        <article class="lg:col-span-7 group relative rounded-[2rem] overflow-hidden shadow-card hover:shadow-float transition-all duration-300 reveal" style="--reveal-d:.05s">
            <a href="{{ route('news.detail', $featured->slug) }}" class="block relative min-h-[420px] lg:min-h-full h-full">
                <div class="absolute inset-0 bg-surface-container">
                    @if ($img = media_url($featured->thumbnail))
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ $img }}" alt="{{ $featured->title }}">
                    @else
                        <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                            <span class="material-symbols-outlined text-[64px] text-primary-fixed-dim">image</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/30 to-transparent"></div>
                </div>
                @if ($featured->category)
                    <div class="absolute top-5 left-5 bg-on-primary/90 backdrop-blur px-3 py-1 rounded-full shadow-sm">
                        <span class="font-label-sm text-label-sm text-primary font-semibold">{{ $featured->category }}</span>
                    </div>
                @endif
                <div class="absolute bottom-0 inset-x-0 p-7 lg:p-9 text-on-primary">
                    <div class="flex items-center gap-2 mb-3 text-on-primary/80">
                        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                        <span class="font-label-sm text-label-sm">{{ $featured->created_at->locale('id')->translatedFormat('d F Y') }}</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-on-primary leading-snug mb-3 lg:text-[26px] line-clamp-2 lg:max-w-xl">{{ $featured->title }}</h3>
                    <span class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary-fixed">Baca Selengkapnya <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span></span>
                </div>
            </a>
        </article>
        @endif

        <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-5 reveal" style="--reveal-d:.15s">
            @forelse ($berita as $item)
            <article class="group flex gap-4 items-stretch rounded-2xl border border-outline-variant/60 bg-on-primary overflow-hidden shadow-card hover:shadow-float hover:-translate-y-0.5 transition-all duration-300">
                <a href="{{ route('news.detail', $item->slug) }}" class="flex w-full">
                    <div class="relative w-28 lg:w-32 shrink-0 overflow-hidden bg-surface-container">
                        @if ($img = media_url($item->thumbnail))
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $img }}" alt="{{ $item->title }}">
                        @else
                            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary-fixed-dim">image</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-center p-4">
                        <span class="font-label-sm text-label-sm text-secondary mb-1.5">{{ $item->created_at->locale('id')->translatedFormat('d M Y') }}</span>
                        <h3 class="font-headline-sm text-headline-sm text-primary leading-snug group-hover:text-secondary-hover transition-colors line-clamp-2">{{ $item->title }}</h3>
                    </div>
                </a>
            </article>
            @empty
            <p class="lg:col-span-1 font-body-md text-body-md text-on-surface-variant">Belum ada berita lainnya.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection