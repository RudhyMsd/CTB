@extends('layouts.public')

@section('title', 'Layanan Publik - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop pb-stack-lg">
<!-- Page Header -->
<div class="mb-stack-lg pt-stack-lg reveal">
<h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-stack-sm">Direktori Layanan Publik</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">Pusat informasi dan persyaratan layanan administrasi kependudukan dan perizinan di lingkungan Pemerintah Kecamatan Tarakan Barat. Akses formulir dan panduan lengkap di sini.</p>
</div>
<!-- Search and Filter Bar -->
<form method="GET" action="{{ route('services') }}" class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-4 mb-stack-lg flex flex-col md:flex-row gap-4 items-center justify-between">
<div class="relative w-full md:w-1/2">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
<input name="q" value="{{ request('q') }}" class="w-full pl-12 pr-4 py-3 rounded-lg border border-indigo-subtle focus:border-secondary focus:ring-2 focus:ring-secondary/10 font-body-md bg-surface-bright outline-none transition-all" placeholder="Cari layanan (mis: Surat Keterangan Domisili)" type="text"/>
</div>
<button type="submit" class="px-6 py-3 rounded-lg bg-primary text-on-primary font-label-bold text-label-bold hover:bg-primary-container transition-colors whitespace-nowrap">Cari Layanan</button>
</form>
<!-- Service Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
@forelse ($layanan as $index => $layananItem)
<div class="{{ $index % 3 === 1 ? 'md:col-span-4' : ($index % 3 === 0 ? 'md:col-span-8' : 'md:col-span-12') }} bg-surface-container-lowest rounded-[16px] border border-indigo-subtle card-hover overflow-hidden flex flex-col relative group">
<div class="absolute top-0 left-0 w-full h-1 {{ $index % 2 === 0 ? 'bg-secondary' : 'bg-primary' }}"></div>
<div class="p-6 md:p-8 flex-grow">
<div class="flex items-center gap-3 mb-6">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">{{ $layananItem->icon ?: 'description' }}</span>
</div>
<h2 class="font-headline-md text-headline-md text-primary">{{ $layananItem->title }}</h2>
</div>
@if ($layananItem->description)
<p class="text-sm text-on-surface-variant line-clamp-3 mb-6">{{ $layananItem->description }}</p>
@endif
@if ($layananItem->requirements)
@php
$req = collect(preg_split('/\r\n|\r|\n/', (string) $layananItem->requirements))->filter(fn ($l) => trim($l) !== '')->take(3);
@endphp
@if ($req->count())
<div class="mb-6">
<h4 class="font-label-bold text-label-bold text-primary mb-3">Syarat Utama</h4>
<ul class="space-y-2">
@foreach ($req as $line)
<li class="flex items-start gap-2 text-sm text-on-surface-variant">
<span class="material-symbols-outlined text-success-accessible text-[16px] mt-0.5">check_circle</span>
<span class="line-clamp-1">{{ $line }}</span>
</li>
@endforeach
</ul>
</div>
@endif
@endif
<a href="{{ route('service.detail', $layananItem->slug) }}" class="inline-flex items-center gap-2 border border-secondary text-secondary px-4 py-2 rounded-lg hover:bg-secondary/5 transition-colors font-label-bold text-label-bold whitespace-nowrap">
                            Lihat Syarat
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
@empty
<div class="md:col-span-12 bg-surface-container-lowest rounded-[16px] border border-indigo-subtle p-10 text-center">
<p class="font-body-md text-body-md text-on-surface-variant">Belum ada layanan yang tersedia.</p>
</div>
@endforelse

<!-- Helpful Info Sidebar (Smaller Card) -->
<div class="md:col-span-4 bg-primary-container text-on-primary rounded-[16px] p-6 md:p-8 flex flex-col relative overflow-hidden">
<!-- Subtle background pattern using gradient -->
<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;"></div>
<div class="relative z-10 flex flex-col h-full">
<h3 class="font-headline-lg-mobile md:font-headline-md text-headline-lg-mobile md:text-headline-md font-bold mb-4">Butuh Bantuan Cepat?</h3>
<p class="text-on-primary-container mb-6 font-body-md">Layanan pengaduan dan informasi kecamatan tersedia pada jam kerja operasional.</p>
<div class="space-y-4">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">schedule</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary-container uppercase tracking-wider">Jam Operasional</p>
<p class="font-label-bold text-label-bold">{{ $siteSettings['jam_operasional'] ?? 'Senin - Jumat, 08:00 - 15:00 WITA' }}</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">support_agent</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary-container uppercase tracking-wider">Layanan Bantuan</p>
<p class="font-label-bold text-label-bold">{{ $siteSettings['phone'] ?? '0812-3456-7890' }} (WhatsApp)</p>
</div>
</div>
</div>
</div>
</div>

</div>

</div>
@endsection