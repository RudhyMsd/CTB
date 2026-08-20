@extends('layouts.public')

@section('title', 'SP4N-LAPOR! - Kecamatan Tarakan Barat')

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<!-- Hero Section -->
<section class="mt-stack-lg mb-stack-lg flex flex-col md:flex-row items-center gap-gutter">
<div class="md:w-1/2 flex flex-col items-start gap-stack-md">
<h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary">
                    {{ $siteSettings['sp4n_title'] }}
                </h1>
<p class="font-headline-md text-headline-md text-on-surface-variant">
                    {{ $siteSettings['sp4n_subtitle'] }}
                </p>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-4">
                    {{ $siteSettings['sp4n_description'] }}
                </p>
<a class="inline-flex items-center justify-center bg-primary text-on-primary font-label-bold text-label-bold px-8 py-4 rounded-lg hover:shadow-[0_4px_12px_rgba(0,32,69,0.15)] transition-all" href="{{ $siteSettings['sp4n_lapor_url'] ?? '#' }}" rel="noopener noreferrer" target="_blank">
                    LAPORKAN SEKARANG
                    <span class="material-symbols-outlined ml-2 icon-stroke" data-icon="arrow_forward">arrow_forward</span>
</a>
</div>
<div class="md:w-1/2 w-full h-[400px] rounded-xl overflow-hidden shadow-sm border border-indigo-subtle relative">
@if ($sp4nHero = media_url($siteSettings['sp4n_hero_image'] ?? null))
<img class="w-full h-full object-cover absolute inset-0" src="{{ $sp4nHero }}" alt="SP4N LAPOR">
@else
<div class="w-full h-full absolute inset-0 bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[96px] text-primary-fixed-dim">report</span>
</div>
@endif
<div class="absolute inset-0 bg-gradient-to-t from-primary/40 to-transparent"></div>
</div>
</section>
<!-- What is SP4N LAPOR -->
<section class="mb-stack-lg bg-surface rounded-xl p-stack-lg border border-indigo-subtle shadow-sm hover:shadow-[0_8px_24px_rgba(0,32,69,0.04)] transition-shadow">
<div class="max-w-3xl">
<h2 class="font-headline-lg text-headline-lg text-primary mb-stack-md">{{ $siteSettings['sp4n_intro_title'] }}</h2>
@php
$intro = collect(preg_split('/\r\n|\r|\n/', (string) ($siteSettings['sp4n_intro_text'] ?? '')))->filter(fn ($l) => trim($l) !== '')->values();
@endphp
@foreach ($intro as $paragraph)
<p class="font-body-md text-body-md text-on-surface-variant {{ ! $loop->last ? 'mb-4' : '' }}">{{ $paragraph }}</p>
@endforeach
@if ($intro->isEmpty())
<p class="font-body-md text-body-md text-on-surface-variant">Informasi SP4N-LAPOR! belum diisi.</p>
@endif
</div>
</section>
<!-- Types of Reports -->
<section class="mb-stack-lg">
<h2 class="font-headline-lg text-headline-lg text-primary mb-stack-md text-center">Jenis Laporan</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
@php
$jenis = [
['icon' => 'campaign', 'title' => 'Pengaduan', 'description' => 'Sampaikan keluhan atas pelayanan publik yang tidak sesuai dengan standar pelayanan, atau pengabaian kewajiban oleh penyelenggara.'],
['icon' => 'forum', 'title' => 'Aspirasi', 'description' => 'Berikan saran, masukan, atau gagasan membangun terkait kebijakan atau program pembangunan daerah.'],
['icon' => 'info', 'title' => 'Permintaan Informasi', 'description' => 'Ajukan permohonan informasi publik yang dibutuhkan terkait penyelenggaraan pemerintahan daerah.'],
];
@endphp
@foreach ($jenis as $item)
<div class="bg-surface-lowest rounded-xl p-stack-md border border-indigo-subtle hover:shadow-[0_8px_24px_rgba(0,32,69,0.04)] transition-shadow border-t-[3px] border-t-secondary relative overflow-hidden group">
<div class="absolute top-4 right-4 text-secondary/10 group-hover:text-secondary/20 transition-colors">
<span class="material-symbols-outlined text-[64px]" data-icon="{{ $item['icon'] }}">{{ $item['icon'] }}</span>
</div>
<div class="mb-4">
<span class="material-symbols-outlined text-secondary text-3xl icon-stroke" data-icon="{{ $item['icon'] }}">{{ $item['icon'] }}</span>
</div>
<h3 class="font-headline-md text-headline-md text-primary mb-2">{{ $item['title'] }}</h3>
<p class="font-body-md text-body-md text-on-surface-variant">{{ $item['description'] }}</p>
</div>
@endforeach
</div>
</section>

</div>
@endsection
