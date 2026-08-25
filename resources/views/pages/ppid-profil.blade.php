@extends('layouts.public')
@section('html-class', 'splash-done')

@section('title', 'Profil PPID - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<x-public.page-hero
    eyebrow="PPID"
    title="Profil PPID"
    subtitle="Pejabat Pengelola Informasi dan Dokumentasi (PPID) Kecamatan Tarakan Barat."
    icon="folder_shared"
    crumb="Profil PPID"
/>

<div class="max-w-container-max mx-auto px-margin-desktop pt-10 lg:pt-16">

<section class="reveal mb-stack-lg">
<div class="flex flex-col items-center">
@if ($struktur = media_url($siteSettings['ppid_struktur_image'] ?? null))
<div class="rounded-xl overflow-hidden border border-outline-variant/60 shadow-sm bg-surface-container-high mb-8">
<img class="w-full mx-auto object-contain" src="{{ $struktur }}" alt="Struktur Organisasi {{ $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat' }}" style="max-height:520px">
</div>
@endif
<div class="font-body-md text-body-md text-on-surface-variant space-y-4 text-center">
<p>PPID Kecamatan Tarakan Barat berfungsi sebagai garda terdepan dalam pengelolaan dan penyampaian informasi publik sesuai dengan amanat Undang-Undang No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</p>
<p>Kami berkomitmen untuk menyediakan akses informasi yang mudah, akurat, dan dapat dipertanggungjawabkan bagi seluruh pemangku kepentingan. Masyarakat dapat mengajukan permohonan informasi terkait program kerja, anggaran, serta dokumen publik lainnya melalui layanan permohonan informasi yang tersedia di website ini.</p>
</div>
<div class="mt-8 flex flex-wrap gap-4">
<a class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer">Ajukan Laporan <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
<a class="inline-flex items-center gap-2 bg-transparent border border-secondary text-secondary px-6 py-3 rounded-lg font-label-bold text-label-bold hover:bg-surface-container transition-colors" href="{{ route('ppid.documents') }}">Dokumen Publik</a>
</div>
</div>
</section>

</div>
@endsection