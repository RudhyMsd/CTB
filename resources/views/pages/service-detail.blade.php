@extends('layouts.public')

@section('title', $layanan->title.' - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<!-- Breadcrumbs -->
<nav class="mb-stack-md flex text-on-surface-variant text-label-sm font-label-sm items-center gap-2 pt-stack-lg">
<a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="{{ route('services') }}">Layanan Publik</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-primary font-medium line-clamp-1">{{ $layanan->title }}</span>
</nav>
<!-- Page Header -->
<div class="mb-stack-lg">
<h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-2">{{ $layanan->title }}</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">{{ $layanan->description }}</p>
</div>
<!-- 2-Column Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<!-- Left Column: Detailed Information (8 cols) -->
<div class="lg:col-span-8 flex flex-col gap-stack-lg">
<!-- Deskripsi Layanan -->
<section class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl p-6 card-shadow-hover transition-shadow relative overflow-hidden">
<div class="absolute top-0 left-0 w-full h-[3px] bg-secondary"></div>
<h2 class="font-headline-md text-headline-md text-primary mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">info</span>
                        Deskripsi Layanan
                    </h2>
<div class="font-body-md text-body-md text-on-surface-variant space-y-4">
<p>{{ $layanan->description }}</p>
<p>Kecamatan Tarakan Barat berkomitmen memberikan pelayanan yang transparan, cepat, dan mudah diakses oleh seluruh lapisan masyarakat sesuai dengan standar operasional prosedur yang berlaku.</p>
</div>
</section>
<!-- Persyaratan -->
@if ($requirements->count())
<section class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl p-6 card-shadow-hover transition-shadow relative overflow-hidden">
<div class="absolute top-0 left-0 w-full h-[3px] bg-secondary"></div>
<h2 class="font-headline-md text-headline-md text-primary mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">assignment</span>
                        Persyaratan Dokumen
                    </h2>
<ul class="space-y-3 font-body-md text-body-md text-on-surface-variant">
@foreach ($requirements as $line)
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-success-accessible mt-0.5">check_circle</span>
<span>{{ $line }}</span>
</li>
@endforeach
</ul>
</section>
@endif
<!-- Prosedur (Stepped) -->
<section class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl p-6 card-shadow-hover transition-shadow relative overflow-hidden">
<div class="absolute top-0 left-0 w-full h-[3px] bg-secondary"></div>
<h2 class="font-headline-md text-headline-md text-primary mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">format_list_numbered</span>
                        Prosedur Pengajuan
                    </h2>
<div class="relative pl-8 border-l-2 border-surface-variant space-y-8">
@forelse ($prosedur as $index => $step)
<div class="relative">
<div class="absolute -left-[41px] top-0 w-8 h-8 rounded-full bg-surface-container-lowest border-2 border-secondary flex items-center justify-center text-secondary font-label-bold text-label-bold bg-white">{{ $index + 1 }}</div>
<h3 class="font-label-bold text-label-bold text-primary mb-1 text-lg">Langkah {{ $index + 1 }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant">{{ $step }}</p>
</div>
@empty
<div class="relative">
<div class="absolute -left-[41px] top-0 w-8 h-8 rounded-full bg-surface-container-lowest border-2 border-secondary flex items-center justify-center text-secondary font-label-bold text-label-bold bg-white">1</div>
<h3 class="font-label-bold text-label-bold text-primary mb-1 text-lg">Hubungi Petugas</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Silakan hubungi loket pelayanan kecamatan untuk mengetahui prosedur pengajuan yang berlaku.</p>
</div>
@endforelse
</div>
</section>
</div>
<!-- Right Column: Action Sidebar (4 cols) -->
<div class="lg:col-span-4 flex flex-col gap-stack-md">
<!-- Action Card -->
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl p-6 sticky top-[100px] shadow-sm">
<h3 class="font-headline-md text-headline-md text-primary mb-4">Panduan &amp; Informasi</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6">Silakan hubungi petugas pelayanan di loket atau gunakan kontak resmi kecamatan untuk informasi lebih lanjut.</p>
<a href="{{ route('services') }}" class="flex items-center justify-center gap-2 w-full bg-primary text-on-primary font-label-bold text-label-bold py-3 px-4 rounded-lg hover:bg-primary-container transition-colors mb-4">
<span class="material-symbols-outlined" style="font-variation-settings: 'wght' 400;">list_alt</span>
                        Layanan Lainnya
                    </a>
<a href="{{ route('contact') }}" class="flex items-center justify-center gap-2 w-full bg-transparent border-2 border-secondary text-secondary font-label-bold text-label-bold py-3 px-4 rounded-lg hover:bg-secondary/5 transition-colors">
<span class="material-symbols-outlined" style="font-variation-settings: 'wght' 400;">mail</span>
                        Tanya Petugas
                    </a>
<div class="mt-6 pt-6 border-t border-indigo-subtle">
<div class="flex items-center gap-3 mb-3">
<div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center text-primary">
<span class="material-symbols-outlined">schedule</span>
</div>
<div>
<div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Estimasi Waktu</div>
<div class="font-label-bold text-label-bold text-primary">{{ $layanan->estimasi_waktu ?: 'Sesuai Standar Pelayanan' }}</div>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center text-primary">
<span class="material-symbols-outlined">payments</span>
</div>
<div>
<div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Biaya Layanan</div>
<div class="font-label-bold text-label-bold text-success-accessible">{{ $layanan->biaya ?: 'Gratis (Rp 0,-)' }}</div>
</div>
</div>
</div>
</div>
<!-- Contact Support Card -->
<div class="bg-surface-variant rounded-2xl p-6 mt-4">
<h4 class="font-label-bold text-label-bold text-primary mb-2 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">support_agent</span>
                        Butuh Bantuan?
                    </h4>
<p class="font-body-md text-body-md text-on-surface-variant text-sm mb-4">Hubungi layanan informasi kami jika Anda memiliki pertanyaan terkait proses ini.</p>
<a class="font-label-bold text-label-bold text-primary flex items-center gap-2 hover:underline" href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['phone'] ?? '') }}">
<span class="material-symbols-outlined text-[18px]">phone</span>
                        {{ $siteSettings['phone'] ?? '(0551) 123456' }}
                    </a>
</div>
</div>
</div>

</div>
@endsection