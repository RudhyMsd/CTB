@extends('layouts.public')
@section('html-class', 'splash-done')

@section('title', 'Bukti Tindak Lanjut Pengaduan - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<x-public.page-hero
    eyebrow="Transparansi"
    title="Bukti Tindak Lanjut Pengaduan"
    subtitle="Kumpulan laporan masyarakat yang telah ditindaklanjuti petugas, lengkap dengan dokumentasi foto sebelum-sesudah dan respons resmi dari pihak kecamatan."
    icon="fact_check"
    crumb="Bukti Pengaduan"
/>

<div class="max-w-container-max mx-auto px-4 lg:px-margin-desktop py-10 lg:py-16">

    @if ($bukti->isEmpty())
    <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/60 p-12 text-center">
        <span class="material-symbols-outlined text-[56px] text-primary-fixed-dim inline-block mb-3">fact_check</span>
        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada bukti tindak lanjut yang dipublikasikan.</p>
    </div>
    @else
    <div class="reveal grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
        @foreach ($bukti as $item)
            <x-public.bukti-card :item="$item" />
        @endforeach
    </div>

    <div class="mt-10">
        {{ $bukti->links() }}
    </div>
    @endif

</div>

@endsection
