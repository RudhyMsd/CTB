@extends('layouts.public')
@section('html-class', 'splash-done')

@section('title', 'SP4N-LAPOR! - Kecamatan Tarakan Barat')

@section('content')

<x-public.page-hero
    eyebrow="SP4N-LAPOR!"
    title="{{ $siteSettings['sp4n_title'] }}"
    subtitle="{{ $siteSettings['sp4n_description'] }}"
    icon="campaign"
    crumb="SP4N-LAPOR!"
/>

<div class="max-w-container-max mx-auto px-margin-desktop">
@if ($sp4nHero = media_url($siteSettings['sp4n_hero_image'] ?? null))
<div class="reveal max-w-4xl mx-auto -mt-10 relative z-20 rounded-2xl overflow-hidden shadow-float ring-1 ring-outline-variant/40">
    <img class="w-full object-cover" src="{{ $sp4nHero }}" alt="SP4N LAPOR">
</div>
@endif
<div class="reveal flex justify-center -mt-6 relative z-20 mb-stack-lg">
    <a class="inline-flex items-center justify-center gap-2 rounded-full bg-secondary text-on-secondary font-label-bold text-label-bold px-8 py-4 shadow-float transition-all hover:bg-secondary-hover hover:-translate-y-0.5 active:scale-[.98]" href="{{ $siteSettings['sp4n_lapor_url'] ?? '#' }}" rel="noopener noreferrer" target="_blank">
        LAPORKAN SEKARANG
        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
    </a>
</div>
<!-- What is SP4N LAPOR -->
<section class="reveal mb-stack-lg bg-surface rounded-xl p-stack-lg border border-outline-variant/60 shadow-sm hover:shadow-[0_8px_24px_rgba(0,32,69,0.04)] transition-shadow">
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
<section class="reveal mb-stack-lg">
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
<div class="bg-surface-lowest rounded-xl p-stack-md border border-outline-variant/60 hover:shadow-[0_8px_24px_rgba(0,32,69,0.04)] transition-shadow border-t-[3px] border-t-secondary relative overflow-hidden group">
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
