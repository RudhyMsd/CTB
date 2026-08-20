@extends('layouts.public')

@section('title', 'Beranda - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<!-- Hero Carousel -->
<section id="heroCarousel" class="relative w-full overflow-hidden bg-surface-container-low min-h-[640px] min-h-[100svh] flex items-center">
<!-- Background Layers -->
<div class="absolute inset-0 w-full h-full">
@foreach ($slides as $i => $slide)
<div class="hero-slide absolute inset-0 w-full h-full {{ $i === 0 ? 'hero-active' : '' }}" data-title="{{ $slide->title }}">
<div class="w-full h-full bg-cover bg-center kenburns" style="background-image: url('{{ media_url($slide->image) }}')"></div>
</div>
@endforeach
<!-- Gradient Overlay to ensure text readability -->
<div class="absolute inset-0 bg-gradient-to-r from-surface/40 via-surface/25 to-transparent"></div>
</div>
<div class="relative z-10 px-margin-desktop max-w-container-max mx-auto w-full grid grid-cols-1 md:grid-cols-12 gap-gutter">
<div class="md:col-span-7 flex flex-col justify-center py-stack-lg hero-stagger">
<div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container border border-indigo-subtle mb-6 w-max">
<span class="material-symbols-outlined text-secondary text-[16px]">verified</span>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Portal Resmi Pemerintah</span>
</div>
<h1 class="font-display-lg text-display-lg text-primary mb-6 leading-tight">
                        Selamat Datang di Website Resmi <br/>
<span class="text-secondary">{{ $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat' }}</span>
</h1>
<p id="heroSlideTitle" class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-2xl">
                        {{ $slides->first()?->title ?? $siteSettings['tagline'] }}
                    </p>
<div class="flex flex-wrap gap-4">
<a href="{{ route('services') }}" class="bg-primary text-on-primary font-label-bold text-label-bold px-8 py-4 rounded-lg hover:bg-primary-container active:scale-[.98] transition-all duration-300 shadow-sm flex items-center gap-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                            Jelajahi Layanan
                            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
<a href="{{ route('about') }}" class="bg-transparent text-secondary border border-secondary font-label-bold text-label-bold px-8 py-4 rounded-lg hover:bg-surface-container active:scale-[.98] transition-all duration-300 flex items-center gap-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
<span class="material-symbols-outlined text-[20px]">info</span>
                            Tentang Kecamatan
                        </a>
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
<section class="relative -mt-16 z-20 px-margin-desktop max-w-container-max mx-auto mb-stack-lg">
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-gutter">
<!-- Stat Card 1 -->
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 shadow-sm hover:shadow-[0_4px_16px_rgba(0,32,69,0.06)] transition-all duration-300 flex flex-col items-center text-center group reveal" style="--reveal-d:.05s">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center mb-4 group-hover:bg-primary-fixed transition-colors">
<span class="material-symbols-outlined text-primary text-[28px]">group</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-primary mb-1 tabular-nums">{{ number_format((int) ($siteSettings['jumlah_penduduk'] ?? 0), 0, ".", ".") }}</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Penduduk</p>
</div>
<!-- Stat Card 2 -->
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 shadow-sm hover:shadow-[0_4px_16px_rgba(0,32,69,0.06)] transition-all duration-300 flex flex-col items-center text-center group reveal" style="--reveal-d:.15s">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center mb-4 group-hover:bg-secondary-fixed transition-colors">
<span class="material-symbols-outlined text-secondary text-[28px]">family_home</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-primary mb-1 tabular-nums">{{ number_format((int) ($siteSettings['jumlah_kk'] ?? 0), 0, ".", ".") }}</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Kepala Keluarga</p>
</div>
<!-- Stat Card 3 -->
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 shadow-sm hover:shadow-[0_4px_16px_rgba(0,32,69,0.06)] transition-all duration-300 flex flex-col items-center text-center group reveal" style="--reveal-d:.25s">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center mb-4 group-hover:bg-primary-fixed transition-colors">
<span class="material-symbols-outlined text-primary text-[28px]">location_city</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-primary mb-1 tabular-nums">{{ number_format((int) ($siteSettings['jumlah_kelurahan'] ?? 0), 0, ".", ".") }}</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Kelurahan</p>
</div>
<!-- Stat Card 4 -->
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 shadow-sm hover:shadow-[0_4px_16px_rgba(0,32,69,0.06)] transition-all duration-300 flex flex-col items-center text-center group reveal" style="--reveal-d:.35s">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center mb-4 group-hover:bg-secondary-fixed transition-colors">
<span class="material-symbols-outlined text-secondary text-[28px]">home_work</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-primary mb-1 tabular-nums">{{ number_format((int) ($siteSettings['jumlah_rt'] ?? 0), 0, ".", ".") }}</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Rukun Tetangga (RT)</p>
</div>
</div>
</section>
<!-- Sambutan Camat -->
<section class="py-stack-lg px-margin-desktop max-w-container-max mx-auto reveal">
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-sm">
<div class="md:w-2/5 relative h-64 md:h-auto bg-surface-container-high">
@if ($camatPhoto = media_url($siteSettings['camat_photo'] ?? null))
<img class="w-full h-full object-cover object-top absolute inset-0" src="{{ $camatPhoto }}" alt="Foto Camat Tarakan Barat">
@else
<div class="w-full h-full absolute inset-0 bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[72px] text-primary-fixed-dim">person</span>
</div>
@endif
</div>
<div class="md:w-3/5 p-8 md:p-12 flex flex-col justify-center">
<div class="mb-6 flex items-center gap-3">
<div class="w-10 h-[2px] bg-secondary"></div>
<span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Sambutan</span>
</div>
<h2 class="font-headline-md text-headline-md text-primary mb-6 italic text-on-surface-variant/90 border-l-4 border-tertiary-fixed-dim pl-6 py-2">
                        "{{ $siteSettings['sambutan_quote'] }}"
                    </h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-8 line-clamp-4">
                        {{ $siteSettings['sambutan_text'] }}
                    </p>
<div>
<h4 class="font-label-bold text-label-bold text-primary text-lg">{{ $siteSettings['camat_name'] }}</h4>
<p class="font-label-sm text-label-sm text-on-surface-variant">Camat Tarakan Barat</p>
</div>
</div>
</div>
</section>
<!-- Layanan Utama Bento Grid -->
<section class="py-stack-lg px-margin-desktop max-w-container-max mx-auto bg-surface-light rounded-3xl mb-stack-lg pattern-bg reveal">
<div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary mb-2">Layanan Utama</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xl">Akses cepat ke berbagai layanan administrasi publik yang sering dibutuhkan oleh masyarakat.</p>
</div>
<a class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-fixed-dim transition-colors group" href="{{ route('services') }}">
                    Lihat Semua Layanan
                    <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
@forelse ($services as $index => $layanan)
@php
$accent = ['border-t-secondary', 'border-t-tertiary-fixed-dim', 'border-t-primary', 'border-t-primary-container'][$index % 4];
$span = $index % 3 === 0 ? 'md:col-span-2' : '';
$minHeight = $index % 3 === 0 ? 'min-h-[240px]' : 'min-h-[200px]';
@endphp
<a class="{{ $span }} bg-surface-container-lowest border border-indigo-subtle border-t-4 {{ $accent }} rounded-xl p-6 md:p-8 hover:shadow-[0_8px_24px_rgba(0,32,69,0.06)] transition-all duration-300 group {{ $minHeight }} flex flex-col justify-between" href="{{ route('service.detail', $layanan->slug) }}">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center mb-4 group-hover:bg-secondary/10 transition-colors">
<span class="material-symbols-outlined text-secondary text-[28px]">{{ $layanan->icon ?: 'description' }}</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-primary mb-2 group-hover:text-secondary transition-colors">{{ $layanan->title }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-4 line-clamp-3">{{ $layanan->description }}</p>
<span class="font-label-sm text-label-sm text-secondary flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">Akses Layanan <span class="material-symbols-outlined text-[16px]">arrow_right_alt</span></span>
</div>
</a>
@empty
<p class="md:col-span-3 font-body-md text-body-md text-on-surface-variant">Belum ada layanan yang tersedia.</p>
@endforelse
</div>
</section>
<!-- Pengaduan Masyarakat (SP4N-LAPOR!) -->
<section class="py-stack-lg px-margin-desktop max-w-container-max mx-auto mb-stack-lg reveal">
<div class="bg-primary rounded-3xl overflow-hidden relative shadow-md">
<!-- Abstract decorative shapes -->
<div class="absolute top-0 right-0 w-64 h-64 bg-secondary opacity-20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
<div class="absolute bottom-0 left-0 w-80 h-80 bg-primary-fixed opacity-10 rounded-full blur-3xl translate-y-1/3 -translate-x-1/4"></div>
<div class="relative z-10 grid grid-cols-1 md:grid-cols-2 p-10 md:p-16 gap-10 items-center">
<div>
<div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-tint/30 border border-surface-tint mb-6">
<span class="material-symbols-outlined text-secondary-fixed text-[16px]">campaign</span>
<span class="font-label-sm text-label-sm text-on-primary uppercase tracking-wider">Transparansi &amp; Respons</span>
</div>
<h2 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-on-primary mb-4 leading-tight">
                            Layanan Aspirasi dan Pengaduan Online
                        </h2>
<p class="font-body-lg text-body-lg text-surface-variant mb-8">
                            Sampaikan laporan, kritik, dan saran Anda melalui sistem SP4N-LAPOR!. Kami menjamin kerahasiaan identitas pelapor dan menindaklanjuti setiap laporan demi perbaikan pelayanan.
                        </p>
<div class="flex flex-wrap gap-4 items-center">
<a href="{{ route('contact') }}" class="bg-secondary-fixed text-on-secondary-fixed-variant font-label-bold text-label-bold px-6 py-3 rounded-lg hover:bg-on-primary active:scale-[.98] transition-all duration-300 flex items-center gap-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-on-primary">
                                Lapor Sekarang
                                <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                            </a>
<a href="{{ route('pengaduan.status') }}" class="bg-transparent border border-secondary-fixed text-secondary-fixed font-label-bold text-label-bold px-6 py-3 rounded-lg hover:bg-surface-tint/20 active:scale-[.98] transition-all duration-300 flex items-center gap-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-on-primary">
<span class="material-symbols-outlined text-[20px]">manage_search</span>
                                Cek Status Pengaduan
                            </a>
</div>
<a class="text-on-primary font-label-bold text-label-bold hover:text-secondary-fixed transition-colors underline decoration-secondary-fixed/50 underline-offset-4 mt-3 inline-block" href="{{ route('sp4n') }}">Pelajari Tata Cara</a>
</div>
<div class="bg-on-primary-fixed-variant/40 border border-surface-tint rounded-2xl p-8 backdrop-blur-sm">
<h3 class="font-headline-md text-headline-md text-on-primary mb-6 flex items-center gap-2">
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
<div class="space-y-6">
<div>
<div class="flex justify-between font-label-sm text-label-sm text-surface-variant mb-2">
<span>Laporan Masuk</span>
<span class="text-on-primary font-bold">{{ $laporanMasuk }}</span>
</div>
<div class="w-full bg-surface-tint/50 rounded-full h-2">
<div class="bg-secondary-fixed h-2 rounded-full" style="width: 100%"></div>
</div>
</div>
<div>
<div class="flex justify-between font-label-sm text-label-sm text-surface-variant mb-2">
<span>Selesai Ditindaklanjuti</span>
<span class="text-success-accessible font-bold">{{ $laporanSelesai }} ({{ $pctSelesai }}%)</span>
</div>
<div class="w-full bg-surface-tint/50 rounded-full h-2">
<div class="bg-success-accessible h-2 rounded-full" style="width: {{ $pctSelesai }}%"></div>
</div>
</div>
<div>
<div class="flex justify-between font-label-sm text-label-sm text-surface-variant mb-2">
<span>Dalam Proses</span>
<span class="text-tertiary-fixed-dim font-bold">{{ $laporanProses }} ({{ $pctProses }}%)</span>
</div>
<div class="w-full bg-surface-tint/50 rounded-full h-2">
<div class="bg-tertiary-fixed-dim h-2 rounded-full" style="width: {{ $pctProses }}%"></div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Kabar Kecamatan (Berita) -->
<section class="py-stack-lg px-margin-desktop max-w-container-max mx-auto mb-stack-lg reveal">
<div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary mb-2">Kabar Kecamatan</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Berita dan informasi terbaru seputar kegiatan di Tarakan Barat.</p>
</div>
<a class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-fixed-dim transition-colors group" href="{{ route('news') }}">
                    Semua Berita
                    <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
@forelse ($berita as $item)
<article class="bg-surface-container-lowest border border-indigo-subtle rounded-xl overflow-hidden hover:shadow-[0_4px_20px_rgba(0,32,69,0.08)] transition-all duration-300 group cursor-pointer flex flex-col">
<a href="{{ route('news.detail', $item->slug) }}" class="flex flex-col flex-grow">
<div class="relative h-48 overflow-hidden bg-surface-container">
@if ($img = media_url($item->thumbnail))
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $img }}" alt="{{ $item->title }}">
@else
<div class="w-full h-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">image</span>
</div>
@endif
@if ($item->category)
<div class="absolute top-4 left-4 bg-surface/90 backdrop-blur-sm px-3 py-1 rounded-md">
<span class="font-label-sm text-label-sm text-primary font-semibold">{{ $item->category }}</span>
</div>
@endif
</div>
<div class="p-6 flex flex-col flex-grow">
<div class="flex items-center gap-2 text-on-surface-variant mb-3">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
<span class="font-label-sm text-label-sm">{{ $item->created_at->locale('id')->translatedFormat('d F Y') }}</span>
</div>
<h3 class="font-headline-md text-headline-md text-primary text-[18px] leading-snug mb-3 group-hover:text-secondary transition-colors line-clamp-2">{{ $item->title }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant text-sm line-clamp-3 mb-4 flex-grow">{{ $item->excerpt }}</p>
<span class="font-label-bold text-label-bold text-secondary flex items-center gap-1 mt-auto">Baca Selengkapnya <span class="material-symbols-outlined text-[16px]">chevron_right</span></span>
</div>
</a>
</article>
@empty
<p class="md:col-span-3 font-body-md text-body-md text-on-surface-variant">Belum ada berita yang dipublikasikan.</p>
@endforelse
</div>
</section>

@endsection
