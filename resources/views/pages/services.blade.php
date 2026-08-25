@extends('layouts.public')
@section('html-class', 'splash-done')

@section('title', 'Layanan Publik - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<x-public.page-hero
    eyebrow="Layanan"
    title="Direktori Layanan Publik"
    subtitle="Pusat informasi dan persyaratan layanan administrasi kependudukan dan perizinan di lingkungan Pemerintah Kecamatan Tarakan Barat. Akses formulir dan panduan lengkap di sini."
    icon="description"
    crumb="Layanan"
/>

<div class="max-w-container-max mx-auto px-margin-desktop pt-10 lg:pt-16 pb-stack-lg">

<!-- Helpful Info Card -->
<div class="reveal mb-stack-lg md:flex-row md:items-center md:justify-between md:gap-8 bg-primary pattern-hero text-on-primary rounded-[16px] shadow-float overflow-hidden relative flex flex-col p-5 md:p-6">
<div class="ctb-blob-b absolute -top-16 -right-8 w-48 h-48 bg-secondary/25 rounded-full blur-3xl" aria-hidden="true"></div>
<div class="ctb-blob-a absolute -bottom-16 -left-8 w-48 h-48 bg-primary-tint/40 rounded-full blur-3xl" aria-hidden="true"></div>
<div class="relative z-10 md:max-w-md">
<h3 class="font-headline-sm text-headline-sm font-bold mb-2">Butuh Bantuan Cepat?</h3>
<p class="text-on-primary/75 mb-4 md:mb-0 font-body-sm text-body-sm">Layanan pengaduan dan informasi kecamatan tersedia pada jam kerja operasional.</p>
</div>
<div class="relative z-10 space-y-3 md:text-right">
<div class="flex items-center gap-3 md:justify-end">
<span class="material-symbols-outlined text-secondary-fixed text-[20px]">schedule</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Jam Operasional</p>
<p class="font-label-bold text-label-bold">{{ $siteSettings['jam_operasional'] ?? 'Senin - Jumat, 08:00 - 15:00 WITA' }}</p>
</div>
</div>
<div class="flex items-center gap-3 md:justify-end">
<span class="material-symbols-outlined text-secondary-fixed text-[20px]">support_agent</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Layanan Bantuan</p>
<p class="font-label-bold text-label-bold">{{ $siteSettings['phone'] ?? '0812-3456-7890' }} (WhatsApp)</p>
</div>
</div>
</div>
</div>

<!-- Search and Filter Bar -->
<form method="GET" action="{{ route('services') }}" class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-4 mb-stack-lg flex flex-col md:flex-row gap-4 items-center justify-between">
<div class="relative w-full md:w-1/2">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
<input name="q" value="{{ request('q') }}" class="w-full pl-12 pr-4 py-3 rounded-lg border border-outline-variant/60 focus:border-secondary focus:ring-2 focus:ring-secondary/10 font-body-md bg-surface-bright outline-none transition-all" placeholder="Cari layanan (mis: Surat Keterangan Domisili)" type="text"/>
</div>
<button type="submit" class="px-6 py-3 rounded-lg bg-primary text-on-primary font-label-bold text-label-bold hover:bg-primary-container transition-colors whitespace-nowrap">Cari Layanan</button>
</form>
<!-- Service List (stacked) -->
<div class="grid grid-cols-1 gap-gutter">
@forelse ($layanan as $index => $layananItem)
<div class="reveal bg-surface-container-lowest rounded-[16px] border border-outline-variant/60 card-hover overflow-hidden relative group">
<div class="absolute top-0 left-0 w-full h-1 {{ $index % 2 === 0 ? 'bg-secondary' : 'bg-primary' }}"></div>
<div class="p-5 md:p-6 grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-8 lg:items-center">
<div class="lg:col-span-5">
<div class="flex items-center gap-3 mb-2">
<div class="w-10 h-10 shrink-0 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">{{ $layananItem->icon ?: 'description' }}</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-primary leading-snug">{{ $layananItem->title }}</h2>
</div>
@if ($layananItem->description)
<p class="text-sm text-on-surface-variant line-clamp-2">{{ $layananItem->description }}</p>
@endif
</div>
<div class="lg:col-span-4">
@if ($layananItem->requirements)
@php
$req = collect(preg_split('/\r\n|\r|\n/', (string) $layananItem->requirements))->filter(fn ($l) => trim($l) !== '')->take(3);
@endphp
@if ($req->count())
<h4 class="font-label-bold text-label-bold text-primary mb-2">Syarat Utama</h4>
<ul class="space-y-1.5">
@foreach ($req as $line)
<li class="flex items-start gap-2 text-sm text-on-surface-variant">
<span class="material-symbols-outlined text-success-accessible text-[16px] mt-0.5">check_circle</span>
<span class="line-clamp-1">{{ $line }}</span>
</li>
@endforeach
</ul>
@endif
@endif
</div>
<div class="lg:col-span-3 lg:text-right">
<a href="{{ route('service.detail', $layananItem->slug) }}" class="inline-flex items-center gap-2 border border-secondary text-secondary px-3.5 py-1.5 rounded-lg hover:bg-secondary/5 transition-colors font-label-bold text-label-bold whitespace-nowrap">
                            Lihat Syarat
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</div>
@empty
<div class="bg-surface-container-lowest rounded-[16px] border border-outline-variant/60 p-10 text-center">
<p class="font-body-md text-body-md text-on-surface-variant">Belum ada layanan yang tersedia.</p>
</div>
@endforelse

</div>

</div>
@endsection