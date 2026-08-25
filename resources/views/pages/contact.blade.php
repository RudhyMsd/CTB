@extends('layouts.public')
@section('html-class', 'splash-done')

@section('title', 'Layanan Pengaduan Masyarakat - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<x-public.page-hero
    eyebrow="Layanan"
    title="Layanan Pengaduan Masyarakat"
    subtitle="Sampaikan pengaduan, aspirasi, atau masukan Anda kepada Pemerintah Kecamatan Tarakan Barat. Tim kami akan merespons secepatnya."
    icon="campaign"
    crumb="Hubungi Kami"
/>

<div class="max-w-container-max mx-auto px-margin-desktop pt-16 lg:pt-24">

<div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-stack-lg items-start">
<!-- Pengaduan CTA -->
<div class="lg:col-span-7">
<h2 class="font-headline-md text-headline-md text-primary mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">edit_note</span>
Formulir Pengaduan Masyarakat
</h2>
<div class="bg-surface-container-lowest border border-outline-variant/60 rounded-2xl p-8 relative overflow-hidden">
<div aria-hidden="true" class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-full -mr-6 -mt-6"></div>

<div class="relative z-10">
<div class="w-14 h-14 rounded-2xl bg-secondary-container flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-[28px]">campaign</span>
</div>

<h3 class="font-headline-sm text-headline-sm text-primary mb-3">Sampaikan Pengaduan Anda</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed max-w-xl mb-8">
Kini pengaduan masyarakat dilayani melalui formulir Google Form berikut. Laporan Anda akan langsung masuk ke sistem dan ditindaklanjuti oleh petugas kami.
</p>

<div class="space-y-4 mb-10">
<div class="flex items-start gap-4">
<span class="w-8 h-8 shrink-0 rounded-full bg-primary-container flex items-center justify-center font-display-lg text-label-bold text-on-primary">1</span>
<div>
<p class="font-label-bold text-label-bold text-on-surface">Isi formulir pengaduan</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Lengkapi data diri dan uraian aduan pada Google Form.</p>
</div>
</div>
<div class="flex items-start gap-4">
<span class="w-8 h-8 shrink-0 rounded-full bg-primary-container flex items-center justify-center font-display-lg text-label-bold text-on-primary">2</span>
<div>
<p class="font-label-bold text-label-bold text-on-surface">Laporan masuk ke petugas kami</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pengaduan Anda langsung tercatat di sistem Kecamatan.</p>
</div>
</div>
<div class="flex items-start gap-4">
<span class="w-8 h-8 shrink-0 rounded-full bg-primary-container flex items-center justify-center font-display-lg text-label-bold text-on-primary">3</span>
<div>
<p class="font-label-bold text-label-bold text-on-surface">Pantau balasan petugas</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Cek status menggunakan nomor HP Anda pada menu <a class="text-secondary hover:underline" href="{{ route('pengaduan.status') }}">Cek Status Pengaduan</a>.</p>
</div>
</div>
</div>

@if ($googleFormUrl = $siteSettings['google_form_url'] ?? null)
<a href="{{ $googleFormUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto rounded-full bg-secondary px-8 py-4 font-label-bold text-label-bold text-white shadow-tint transition-all hover:bg-secondary-hover hover:-translate-y-0.5 hover:shadow-float active:scale-[.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
<span class="material-symbols-outlined text-[20px]">edit_note</span>
Isi Formulir Pengaduan
<span class="material-symbols-outlined text-[18px]">open_in_new</span>
</a>
@else
<div class="rounded-xl border border-dashed border-outline-variant bg-surface-container-low/60 p-5 flex items-start gap-3">
<span class="material-symbols-outlined text-status-warning text-[22px]">error</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Formulir pengaduan sedang tidak tersedia. Silakan hubungi kami melalui kontak di samping.</p>
</div>
@endif

<div class="mt-6 pt-6 border-t border-outline-variant/60 flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-[20px] mt-0.5">info</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Balasan petugas dapat dipantau melalui halaman <strong>Cek Status Pengaduan</strong> dengan memasukkan nomor HP yang digunakan saat melapor.</p>
</div>
</div>
</div>
</div>

<!-- Contact Info -->
<div class="lg:col-span-5 bg-primary pattern-hero text-on-primary rounded-[2.5rem] lg:rounded-[3rem] p-8 relative overflow-hidden shadow-float">
<div class="ctb-blob-b absolute -top-20 -right-10 w-64 h-64 bg-secondary/25 rounded-full blur-3xl" aria-hidden="true"></div>
<div class="ctb-blob-a absolute -bottom-20 -left-10 w-64 h-64 bg-primary-tint/40 rounded-full blur-3xl" aria-hidden="true"></div>
<div class="relative z-10 flex flex-col">
<h3 class="font-headline-md text-headline-md font-bold mb-6">Informasi Kontak</h3>
<div class="space-y-5">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary-fixed mt-0.5">location_on</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Alamat</p>
<p class="font-body-md text-body-md">{{ $siteSettings['address'] ?? 'Alamat resmi Kecamatan Tarakan Barat.' }}</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">phone</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Telepon</p>
<p class="font-body-md text-body-md">{{ $siteSettings['phone'] ?? 'Nomor telepon resmi.' }}</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">mail</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Email</p>
<p class="font-body-md text-body-md">{{ $siteSettings['email'] ?? 'Email resmi.' }}</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">schedule</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Jam Operasional</p>
<p class="font-body-md text-body-md">{{ $siteSettings['jam_operasional'] ?? 'Senin - Jumat, 08:00 - 15:00 WITA' }}</p>
</div>
</div>
</div>
@if ($maps = $siteSettings['maps_url'] ?? null)
<div class="pt-8">
<iframe title="Lokasi {{ $siteSettings['site_name'] ?? '' }}" src="{{ $maps }}" loading="lazy" class="w-full h-56 rounded-2xl border-0"></iframe>
</div>
@endif
</div>
</div>
</div>
</div>

<!-- Bukti Tindak Lanjut Pengaduan -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col items-center text-center mb-10 gap-4 reveal">
        <div>
            <div class="flex items-center justify-center gap-3 mb-3">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Transparansi</span>
                <div class="w-8 h-[2px] bg-secondary"></div>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Bukti Tindak Lanjut Pengaduan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl mx-auto">Laporan yang telah ditindaklanjuti petugas, lengkap dengan foto sebelum-sesudah dan respons resmi.</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-full border border-outline-variant px-5 py-2.5 font-label-bold text-label-bold text-secondary hover:bg-primary/5 transition-colors" href="{{ route('bukti.pengaduan') }}">
            Semua Bukti Pengaduan
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </a>
    </div>

    @if ($bukti->isEmpty())
    <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/60 p-12 text-center reveal">
        <span class="material-symbols-outlined text-[56px] text-primary-fixed-dim inline-block mb-3">fact_check</span>
        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada bukti tindak lanjut yang dipublikasikan.</p>
    </div>
    @else
    <div class="overflow-hidden reveal">
        <div class="marquee-track">
            @foreach ($bukti as $item)
                <div class="flex-shrink-0 w-[min(85vw,340px)] h-[420px]"><x-public.bukti-card :item="$item" /></div>
            @endforeach
            @foreach ($bukti as $item)
                <div class="flex-shrink-0 w-[min(85vw,340px)] h-[420px]"><x-public.bukti-card :item="$item" /></div>
            @endforeach
        </div>
    </div>
    @endif
</section>

@endsection