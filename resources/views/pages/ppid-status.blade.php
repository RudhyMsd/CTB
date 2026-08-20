@extends('layouts.public')

@section('title', 'Cek Status Permohonan - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@php
$statusInfo = [
    'terkirim' => ['label' => 'Terkirim', 'color' => 'bg-sky-100 text-sky-800 border-sky-300'],
    'diproses' => ['label' => 'Sedang Diproses', 'color' => 'bg-amber-100 text-amber-800 border-amber-300'],
    'selesai' => ['label' => 'Selesai', 'color' => 'bg-emerald-100 text-emerald-800 border-emerald-300'],
    'ditolak' => ['label' => 'Ditolak', 'color' => 'bg-rose-100 text-rose-800 border-rose-300'],
];
@endphp

@section('content')

<!-- Hero -->
<section class="relative bg-surface-container-lowest border-b border-indigo-subtle overflow-hidden reveal">
<div class="absolute inset-0 batik-pattern opacity-50"></div>
<div class="max-w-container-max mx-auto px-margin-desktop py-16 md:py-24 relative z-10 text-center max-w-3xl">
<div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container rounded-full text-primary font-label-bold text-label-sm border border-indigo-subtle mb-4">
<span class="material-symbols-outlined text-[16px]">manage_search</span>
Pemantauan Permohonan Informasi
</div>
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary">Cek Status Permohonan</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
Masukkan kode tiket permohonan Anda untuk melihat status terbaru dari pengajuan informasi yang telah dikirim.
</p>
</div>
</section>

<section class="max-w-container-max mx-auto px-margin-desktop py-stack-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<div class="lg:col-span-2">
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 md:p-10">

@if ($errors->any())
<div class="mb-8 rounded-xl bg-error-container text-on-error-container p-4 border border-error/30">
<ul class="list-disc list-inside font-body-md text-body-md space-y-1">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form method="POST" action="{{ route('ppid.status.check') }}" class="space-y-6">
@csrf
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="kode_tiket">Kode Tiket <span class="text-error">*</span></label>
<div class="flex flex-col sm:flex-row gap-3">
<input class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="kode_tiket" id="kode_tiket" placeholder="contoh: PPID-20260819-XXXXXX" value="{{ $kode ?? '' }}" required>
<button class="inline-flex items-center justify-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors whitespace-nowrap" type="submit">
<span class="material-symbols-outlined text-[18px]">search</span> Lacak Status
</button>
</div>
</div>
</form>

@if ($checked ?? false)
<div class="mt-10">
@if ($permohonan)
<div class="rounded-xl border border-indigo-subtle bg-surface-container-high overflow-hidden">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 border-b border-indigo-subtle">
<div>
<span class="font-label-md text-label-md text-on-surface-variant block">Kode Tiket</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">{{ $permohonan->kode_tiket }}</span>
</div>
@php $st = $statusInfo[$permohonan->status] ?? $statusInfo['terkirim']; @endphp
<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border font-label-bold text-label-md {{ $st['color'] }} w-fit">
<span class="material-symbols-outlined text-[16px]">circle</span>{{ $st['label'] }}
</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-6">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Nama Pemohon</span>
<div class="font-body-lg text-body-lg text-on-surface font-medium">{{ $permohonan->nama }}</div>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Pengajuan</span>
<div class="font-body-lg text-body-lg text-on-surface font-medium">{{ $permohonan->created_at->translatedFormat('d F Y') }}</div>
</div>
<div class="sm:col-span-2">
<span class="font-label-sm text-label-sm text-on-surface-variant">Rincian yang Diminta</span>
<div class="font-body-md text-body-md text-on-surface">{{ $permohonan->rincian }}</div>
</div>
</div>
</div>
@else
<div class="rounded-xl border border-error/40 bg-error-container/30 p-8 text-center">
<span class="material-symbols-outlined text-[48px] text-error mb-2 inline-block">search_off</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold mb-2">Kode tiket tidak ditemukan</h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md mx-auto">
Pastikan kode tiket yang Anda masukkan benar. Silakan periksa ulang kode tiket dari email / bukti pengajuan Anda.
</p>
</div>
@endif
</div>
@endif

</div>
</div>

<aside class="space-y-6">
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6">
<h4 class="font-headline-sm text-headline-sm text-primary mb-4 flex items-center gap-2"><span class="material-symbols-outlined">track_changes</span>Arti Status</h4>
<ul class="font-body-md text-body-md text-on-surface-variant space-y-3">
@foreach ($statusInfo as $key => $info)
<li class="flex items-center gap-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border font-label-bold text-label-sm {{ $info['color'] }}"><span class="material-symbols-outlined text-[14px]">circle</span>{{ $info['label'] }}</span>
<span>{{ $key === 'terkirim' ? 'Permohonan telah diterima oleh sistem.' : ($key === 'diproses' ? 'Permohonan sedang ditindaklanjuti.' : ($key === 'selesai' ? 'Informasi telah disampaikan.' : 'Permohonan tidak dapat dipenuhi.')) }}</span>
</li>
@endforeach
</ul>
</div>

<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6">
<h4 class="font-headline-sm text-headline-sm text-primary mb-2 flex items-center gap-2"><span class="material-symbols-outlined">help</span>Membutuhkan Bantuan?</h4>
<p class="font-body-md text-body-md text-on-surface-variant mb-4">Hubungi PPID Kecamatan Tarakan Barat melalui kanal yang tersedia.</p>
<a class="inline-flex items-center gap-1 text-secondary font-label-bold text-label-bold hover:underline" href="{{ route('sp4n') }}">
Kunjungi Layanan Pengaduan <span class="material-symbols-outlined text-[16px]">arrow_right_alt</span>
</a>
</div>
</aside>
</section>

@endsection