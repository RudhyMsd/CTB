@extends('layouts.public')

@section('title', 'Tentang Kami - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<section class="mb-stack-lg pt-stack-lg reveal">
<div class="max-w-3xl">
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-4">Tentang Kami</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">
Mengenal lebih dekat identitas, peran, serta komitmen Kecamatan Tarakan Barat dalam melayani masyarakat.
</p>
</div>
</section>
<section class="col-span-4 md:col-span-12 mb-stack-lg grid grid-cols-1 md:grid-cols-12 gap-gutter">
<div class="md:col-span-7 flex flex-col justify-center">
<h2 class="font-headline-lg text-headline-lg text-primary mb-6">Tentang Tarakan Barat</h2>
<div class="font-body-md text-body-md text-on-surface-variant space-y-4">
{!! nl2br(e($siteSettings['profil_description'])) !!}
</div>
</div>
<div class="md:col-span-5">
<div class="rounded-xl overflow-hidden border border-indigo-subtle shadow-sm h-full min-h-[300px]">
@if ($officeImage = media_url($siteSettings['about_office_image'] ?? null))
<img class="w-full h-full object-cover" src="{{ $officeImage }}" alt="Gedung Kecamatan Tarakan Barat">
@else
<div class="w-full h-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[96px] text-primary-fixed-dim">domain</span>
</div>
@endif
</div>
</div>
</section>
<section class="col-span-4 md:col-span-12 mb-stack-lg">
<h2 class="font-headline-lg text-headline-lg text-primary mb-6 text-center">Tugas &amp; Fungsi Utama</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
@php
$tugasFungsi = [
['icon' => 'gavel', 'title' => 'Penyelenggaraan Pemerintahan', 'description' => 'Melaksanakan kewenangan pemerintahan yang dilimpahkan oleh Walikota untuk menangani sebagian urusan otonomi daerah.'],
['icon' => 'security', 'title' => 'Ketentraman & Ketertiban', 'description' => 'Mengoordinasikan upaya penyelenggaraan ketentraman dan ketertiban umum serta penerapan dan penegakan peraturan daerah.'],
['icon' => 'engineering', 'title' => 'Pemeliharaan Prasarana', 'description' => 'Mengoordinasikan pemeliharaan prasarana dan sarana pelayanan umum di wilayah kecamatan.'],
];
@endphp
@foreach ($tugasFungsi as $tf)
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 hover:shadow-[0_4px_12px_rgba(0,32,69,0.04)] transition-shadow border-t-[3px] border-t-secondary relative overflow-hidden group">
<div class="mb-4 bg-surface-container-low w-12 h-12 rounded-full flex items-center justify-center group-hover:bg-primary transition-colors duration-300">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary transition-colors duration-300" data-icon="{{ $tf['icon'] }}">{{ $tf['icon'] }}</span>
</div>
<h3 class="font-label-bold text-label-bold text-on-surface mb-2">{{ $tf['title'] }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant">{{ $tf['description'] }}</p>
</div>
@endforeach
</div>
</section>
</div>
@endsection