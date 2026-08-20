@extends('layouts.public')

@section('title', 'Visi & Misi - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<section class="mb-stack-lg">
<div class="relative rounded-xl overflow-hidden p-8 bg-surface-container border border-indigo-subtle">
<div>
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-4">Visi &amp; Misi</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">
Arah dan komitmen pelayanan yang menjadi pedoman bagi seluruh jajaran.
</p>
</div>
</div>
</section>

<section class="col-span-4 md:col-span-12 mb-stack-lg">
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
<div class="md:col-span-5 bg-primary rounded-xl p-8 flex flex-col justify-center text-on-primary shadow-sm relative overflow-hidden">
<div class="absolute -right-12 -bottom-12 opacity-10">
<span class="material-symbols-outlined text-[200px]" data-icon="visibility" style="font-variation-settings: 'FILL' 1;">visibility</span>
</div>
<div class="relative z-10">
<div class="flex items-center gap-3 mb-4">
<span class="material-symbols-outlined text-secondary-fixed" data-icon="flag">flag</span>
<h2 class="font-headline-md text-headline-md text-secondary-fixed">Visi Kami</h2>
</div>
<p class="font-display-lg text-[28px] leading-[36px] font-bold tracking-tight">
"{{ $siteSettings['visi'] }}"
</p>
</div>
</div>
<div class="md:col-span-7 bg-surface-container-lowest rounded-xl p-8 border border-indigo-subtle shadow-sm">
<div class="flex items-center gap-3 mb-6">
<span class="material-symbols-outlined text-primary" data-icon="track_changes">track_changes</span>
<h2 class="font-headline-md text-headline-md text-primary">Misi Strategis</h2>
</div>
<ul class="space-y-4">
@php
$misi = collect(preg_split('/\r\n|\r|\n/', (string) ($siteSettings['misi'] ?? '')))->filter(fn ($l) => trim($l) !== '')->values();
$misiIcons = ['assured_workload', 'handshake', 'diversity_3'];
@endphp
@foreach ($misi as $index => $text)
<li class="flex items-start gap-4">
<div class="bg-surface-container-high p-2 rounded-lg mt-1">
<span class="material-symbols-outlined text-primary text-[20px]" data-icon="{{ $misiIcons[$index % 3] ?? 'task_alt' }}">{{ $misiIcons[$index % 3] ?? 'task_alt' }}</span>
</div>
<div>
<h3 class="font-label-bold text-label-bold text-on-surface">Misi {{ $index + 1 }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant">{{ $text }}</p>
</div>
</li>
@endforeach
@if ($misi->isEmpty())
<li class="text-on-surface-variant font-body-md">Misi belum diisi.</li>
@endif
</ul>
</div>
</div>
</section>

</div>
@endsection