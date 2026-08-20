@extends('layouts.public')

@section('title', 'Beranda - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<!-- Hero Carousel -->
<section id="heroCarousel" class="relative w-full overflow-hidden bg-primary pattern-hero min-h-[640px] lg:min-h-[100svh] flex items-center">

    {{-- Ambient glow --}}
    <div class="absolute -top-32 -left-24 w-[40rem] h-[40rem] rounded-full bg-primary-tint/40 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 right-0 w-[36rem] h-[36rem] rounded-full bg-secondary/20 blur-3xl translate-y-1/3" aria-hidden="true"></div>

    <div class="relative z-10 px-4 lg:px-margin-desktop max-w-container-max mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 py-16 lg:py-24">

        {{-- Left: editorial copy --}}
        <div class="lg:col-span-7 flex flex-col justify-center hero-stagger">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 ring-1 ring-white/15 mb-6 w-max">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-fixed opacity-60"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-secondary-fixed"></span>
                </span>
                <span class="font-label-sm text-label-sm text-on-primary/90">Portal Resmi Pemerintah Kota Tarakan</span>
            </div>

            <h1 class="font-display-lg text-display-lg-mobile lg:text-display-lg text-on-primary mb-6 leading-[1.05] tracking-tight">
                Selamat Datang di Website Resmi <br class="hidden lg:block">
                <span class="text-secondary-fixed">Kecamatan Tarakan Barat</span>
            </h1>

            <p id="heroSlideTitle" class="font-body-lg text-body-lg text-on-primary/75 mb-10 max-w-2xl leading-relaxed">
                {{ $slides->first()?->title ?? $siteSettings['tagline'] }}
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 rounded-full bg-on-primary px-7 py-3.5 font-label-bold text-label-bold text-primary shadow-float transition-all hover:-translate-y-0.5 hover:shadow-card active:scale-[.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                    Jelajahi Layanan
                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </a>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 rounded-full border border-on-primary/30 px-7 py-3.5 font-label-bold text-label-bold text-on-primary transition-all hover:bg-white/10 hover:border-on-primary/50 active:scale-[.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-fixed">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                    Tentang Kecamatan
                </a>
            </div>
        </div>

        {{-- Right: slideshow panel (desktop) --}}
        <div class="hidden lg:block lg:col-span-5 relative self-center">
            <div class="relative rounded-3xl overflow-hidden ring-1 ring-white/15 shadow-float aspect-[4/5]">
                @foreach ($slides as $i => $slide)
                    <div class="hero-slide absolute inset-0 w-full h-full {{ $i === 0 ? 'hero-active' : '' }}" data-title="{{ $slide->title }}">
                        <div class="w-full h-full bg-cover bg-center kenburns" style="background-image: url('{{ media_url($slide->image) }}')"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent"></div>
                    </div>
                @endforeach
                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur px-3 py-1.5 ring-1 ring-white/20">
                        <span class="material-symbols-outlined text-[16px] text-secondary-fixed">auto_awesome</span>
                        <span class="font-label-sm text-label-sm text-on-primary">Sorotan Kegiatan</span>
                    </div>
                    <div class="flex gap-1.5">
                        @foreach ($slides as $i => $slide)
                            <span class="w-1.5 h-1.5 rounded-full {{ $i === 0 ? 'bg-secondary-fixed' : 'bg-white/30' }}"></span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Floating trust chip --}}
            <div class="absolute -bottom-6 -left-8 rounded-2xl bg-on-primary shadow-float ring-1 ring-outline-variant/40 p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary">location_city</span>
                </div>
                <div>
                    <div class="font-headline-sm text-headline-sm text-primary leading-none">Tarakan Barat</div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant mt-1">Kalimantan Utara</div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var section = document.getElementById('heroCarousel');
    var slides = section ? section.querySelectorAll('.hero-slide') : [];
    var titleEl = document.getElementById('heroSlideTitle');
    var current = 0, timer = null;

    if (slides.length < 2) return;

    function show(i) {
        current = i;
        slides.forEach(function (s, idx) {
            s.classList.toggle('hero-active', idx === i);
        });
        if (titleEl) titleEl.textContent = slides[i].getAttribute('data-title');
    }

    function next() { show((current + 1) % slides.length); }

    function start() {
        clearInterval(timer);
        timer = setInterval(next, 5000);
    }

    function stop() { clearInterval(timer); }

    section.addEventListener('mouseenter', stop);
    section.addEventListener('mouseleave', start);
    start();
})();
</script>

<!-- Statistik Section -->
<section class="relative z-20 -mt-10 lg:-mt-14 px-4 lg:px-margin-desktop max-w-container-max mx-auto mb-16">
    <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y md:divide-y-0 divide-outline-variant/50 bg-on-primary rounded-2xl shadow-card ring-1 ring-outline-variant/40 overflow-hidden">
        <div class="p-6 md:p-8 flex flex-col items-center text-center reveal" style="--reveal-d:.05s">
            <span class="material-symbols-outlined text-[22px] text-secondary mb-2">group</span>
            <h3 class="font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_penduduk'] ?? 0), 0, ".", ".") }}</h3>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Penduduk</p>
        </div>
        <div class="p-6 md:p-8 flex flex-col items-center text-center reveal" style="--reveal-d:.15s">
            <span class="material-symbols-outlined text-[22px] text-secondary mb-2">family_home</span>
            <h3 class="font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_kk'] ?? 0), 0, ".", ".") }}</h3>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Kepala Keluarga</p>
        </div>
        <div class="p-6 md:p-8 flex flex-col items-center text-center reveal" style="--reveal-d:.25s">
            <span class="material-symbols-outlined text-[22px] text-secondary mb-2">location_city</span>
            <h3 class="font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_kelurahan'] ?? 0), 0, ".", ".") }}</h3>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Kelurahan</p>
        </div>
        <div class="p-6 md:p-8 flex flex-col items-center text-center reveal" style="--reveal-d:.35s">
            <span class="material-symbols-outlined text-[22px] text-secondary mb-2">home_work</span>
            <h3 class="font-display-lg font-bold text-primary tabular-nums leading-none">{{ number_format((int) ($siteSettings['jumlah_rt'] ?? 0), 0, ".", ".") }}</h3>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Rukun Tetangga (RT)</p>
        </div>
    </div>
</section>

<!-- Sambutan Camat -->
<section class="py-10 lg:py-16 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
        <div class="lg:col-span-5 reveal relative">
            <div class="absolute -top-4 -left-4 w-24 h-24 rounded-2xl bg-secondary-container/60" aria-hidden="true"></div>
            <div class="absolute -bottom-5 -right-5 w-32 h-32 rounded-2xl bg-primary-container/60 -z-10" aria-hidden="true"></div>
            <div class="relative rounded-2xl overflow-hidden shadow-card ring-1 ring-outline-variant/40 aspect-[4/5]">
                @if ($camatPhoto = media_url($siteSettings['camat_photo'] ?? null))
                    <img class="w-full h-full object-cover object-top" src="{{ $camatPhoto }}" alt="Foto Camat Tarakan Barat">
                @else
                    <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                        <span class="material-symbols-outlined text-[64px] text-primary-fixed-dim">person</span>
                    </div>
                @endif
            </div>
            <div class="absolute bottom-4 left-4 rounded-xl bg-on-primary/95 backdrop-blur px-4 py-2.5 shadow-float">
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
            <div class="text-6xl font-display-lg font-bold text-secondary-fixed-dim leading-none mb-2">"</div>
            <p class="font-headline-sm text-headline-sm italic text-on-surface-variant/90 mb-6 max-w-xl">{{ $siteSettings['sambutan_quote'] }}</p>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-[65ch] leading-relaxed mb-8">{{ $siteSettings['sambutan_text'] }}</p>
            <a href="{{ route('about') }}" class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-hover transition-colors group">
                Selengkapnya tentang kami
                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        </div>
    </div>
</section>

<!-- Layanan Utama Bento Grid -->
<section class="py-10 lg:py-16 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4 reveal">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Layanan</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Layanan Utama</h2>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">Akses cepat ke berbagai layanan administrasi publik yang sering dibutuhkan oleh masyarakat.</p>
        </div>
        <a class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-hover transition-colors group" href="{{ route('services') }}">
            Lihat Semua Layanan
            <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse ($services as $index => $layanan)
        @php
            $tints = ['bg-secondary-container', 'bg-primary-container', 'bg-surface-container-high', 'bg-secondary-container'];
            $accents = ['border-secondary', 'border-primary', 'border-primary-tint', 'border-secondary'];
            $span = $index % 3 === 0 ? 'md:col-span-2' : '';
        @endphp
        <a class="{{ $span }} group relative rounded-2xl border border-outline-variant/60 border-t-4 {{ $accents[$index % 4] }} bg-on-primary p-7 md:p-8 shadow-card hover:shadow-float hover:-translate-y-1 transition-all duration-300 flex flex-col {{ $index % 3 === 0 ? 'min-h-[240px]' : 'min-h-[210px]' }} justify-between" style="--reveal-d:{{ ($index % 3) * 0.08 }}s" href="{{ route('service.detail', $layanan->slug) }}">
            <div class="absolute top-0 right-0 w-20 h-20 rounded-bl-2xl {{ $tints[$index % 4] }}/60 opacity-0 group-hover:opacity-100 transition-opacity" aria-hidden="true"></div>
            <div class="w-12 h-12 rounded-2xl {{ $tints[$index % 4] }} flex items-center justify-center mb-5 transition-colors">
                <span class="material-symbols-outlined text-2xl {{ $index % 2 === 0 ? 'text-secondary' : 'text-primary' }}">{{ $layanan->icon ?: 'description' }}</span>
            </div>
            <div>
                <h3 class="font-headline-md text-headline-md text-primary mb-2 group-hover:text-secondary-hover transition-colors">{{ $layanan->title }}</h3>
                <p class="font-body-md text-body-md text-on-surface-variant mb-4 line-clamp-3">{{ $layanan->description }}</p>
                <span class="font-label-bold text-label-bold text-secondary inline-flex items-center gap-1">
                    Akses Layanan
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_right_alt</span>
                </span>
            </div>
        </a>
        @empty
        <p class="md:col-span-3 font-body-md text-body-md text-on-surface-variant">Belum ada layanan yang tersedia.</p>
        @endforelse
    </div>
</section>

<!-- Pengaduan Masyarakat (SP4N-LAPOR!) -->
<section class="py-10 lg:py-16 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="bg-primary rounded-3xl overflow-hidden relative shadow-float pattern-hero">
        <div class="absolute -top-24 -right-10 w-72 h-72 bg-secondary/30 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="absolute -bottom-24 -left-10 w-72 h-72 bg-primary-tint/40 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 p-8 md:p-14 lg:p-16 items-center">

            <div class="reveal">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 ring-1 ring-white/15 mb-6">
                    <span class="material-symbols-outlined text-secondary-fixed text-[16px]">campaign</span>
                    <span class="font-label-sm text-label-sm text-on-primary">Transparansi &amp; Respons</span>
                </div>
                <h2 class="font-display-lg-mobile text-display-lg-mobile lg:text-display-lg text-on-primary mb-4 leading-tight">
                    Layanan Aspirasi dan Pengaduan Online
                </h2>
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
                <a class="text-on-primary/80 font-label-bold text-label-bold hover:text-secondary-fixed transition-colors underline decoration-secondary-fixed/40 underline-offset-4 mt-4 inline-block" href="{{ route('sp4n') }}">
                    Pelajari tata cara melapor
                </a>
            </div>

            <div class="bg-on-primary/5 border border-on-primary/15 rounded-2xl p-8 backdrop-blur-sm reveal" style="--reveal-d:.15s">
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
                        <div class="w-full bg-white/10 rounded-full h-2">
                            <div class="bg-secondary-fixed h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-label-sm text-label-sm text-on-primary/80 mb-2">
                            <span>Selesai Ditindaklanjuti</span>
                            <span class="text-emerald-300 font-bold tabular-nums">{{ $laporanSelesai }} ({{ $pctSelesai }}%)</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-2">
                            <div class="bg-emerald-400 h-2 rounded-full" style="width: {{ $pctSelesai }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-label-sm text-label-sm text-on-primary/80 mb-2">
                            <span>Dalam Proses</span>
                            <span class="text-secondary-fixed font-bold tabular-nums">{{ $laporanProses }} ({{ $pctProses }}%)</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-2">
                            <div class="bg-secondary-fixed h-2 rounded-full" style="width: {{ $pctProses }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kabar Kecamatan (Berita) -->
<section class="py-10 lg:py-16 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4 reveal">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Informasi</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Kabar Kecamatan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Berita dan informasi terbaru seputar kegiatan di Tarakan Barat.</p>
        </div>
        <a class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-hover transition-colors group" href="{{ route('news') }}">
            Semua Berita
            <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse ($berita as $item)
        <article class="group rounded-2xl border border-outline-variant/60 bg-on-primary overflow-hidden shadow-card hover:shadow-float hover:-translate-y-1 transition-all duration-300 flex flex-col" style="--reveal-d:{{ ($loop->index % 3) * 0.08 }}s">
            <a href="{{ route('news.detail', $item->slug) }}" class="flex flex-col flex-grow">
                <div class="relative h-44 overflow-hidden bg-surface-container">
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

@endsection