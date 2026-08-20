@extends('layouts.public')

@section('title', 'Cek Status Pengaduan - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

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
Pemantauan Layanan Pengaduan Masyarakat
</div>
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary">Cek Status Pengaduan</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
Masukkan kode pengaduan Anda untuk melihat status terbaru, bukti foto, dan tanggapan dari petugas.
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

<form method="POST" action="{{ route('pengaduan.status.check') }}" class="space-y-6">
@csrf
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="kode_tiket">Kode Pengaduan <span class="text-error">*</span></label>
<div class="flex flex-col sm:flex-row gap-3">
<input class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="kode_tiket" id="kode_tiket" placeholder="contoh: ADU-20260820-XXXXXX" value="{{ $kode ?? '' }}" required>
<button class="inline-flex items-center justify-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors whitespace-nowrap" type="submit">
<span class="material-symbols-outlined text-[18px]">search</span> Lacak Status
</button>
</div>
</div>
</form>

@if ($checked ?? false)
<div class="mt-10">
@if ($pengaduan)
@php $st = $statusInfo[$pengaduan->status] ?? $statusInfo['terkirim']; @endphp
<div class="rounded-xl border border-indigo-subtle bg-surface-container-high overflow-hidden">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 border-b border-indigo-subtle">
<div>
<span class="font-label-md text-label-md text-on-surface-variant block">Kode Pengaduan</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">{{ $pengaduan->kode_tiket }}</span>
</div>
<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border font-label-bold text-label-md {{ $st['color'] }} w-fit">
<span class="material-symbols-outlined text-[16px]">circle</span>{{ $st['label'] }}
</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-6">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Nama Pelapor</span>
<div class="font-body-lg text-body-lg text-on-surface font-medium">{{ $pengaduan->name }}</div>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Pengajuan</span>
<div class="font-body-lg text-body-lg text-on-surface font-medium">{{ $pengaduan->created_at->translatedFormat('d F Y') }}</div>
</div>
@if ($pengaduan->category)
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Kategori</span>
<div class="font-body-md text-body-md text-on-surface">{{ $pengaduan->category }}</div>
</div>
@endif
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Subjek</span>
<div class="font-body-md text-body-md text-on-surface">{{ $pengaduan->subject ?? '-' }}</div>
</div>
<div class="sm:col-span-2">
<span class="font-label-sm text-label-sm text-on-surface-variant">Rincian Pengaduan</span>
<div class="font-body-md text-body-md text-on-surface whitespace-pre-wrap">{{ $pengaduan->message }}</div>
</div>
</div>
</div>

@if ($pengaduan->balasan)
<div class="mt-6 rounded-xl border border-secondary/40 bg-secondary/5 overflow-hidden">
<div class="px-5 py-4 border-b border-secondary/20">
<h4 class="font-headline-sm text-headline-sm text-secondary flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">forum</span>Tanggapan Petugas</h4>
</div>
<div class="p-5">
<p class="font-body-md text-body-md text-on-surface whitespace-pre-wrap">{{ $pengaduan->balasan }}</p>
</div>
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
<div class="rounded-xl border border-indigo-subtle bg-surface-container-lowest overflow-hidden">
<div class="px-5 py-4 border-b border-indigo-subtle">
<h4 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">photo_camera</span>Foto Sebelum</h4>
</div><div class="p-5">
@if ($photo = media_url($pengaduan->photo))
<img class="w-full rounded-lg object-contain border border-indigo-subtle" src="{{ $photo }}" alt="Foto bukti pengaduan" style="max-height:320px">
@else
<p class="font-body-md text-body-md text-on-surface-variant">Tidak ada foto bukti yang dilampirkan.</p>
@endif
</div>
</div>
<div class="rounded-xl border border-indigo-subtle bg-surface-container-lowest overflow-hidden">
<div class="px-5 py-4 border-b border-indigo-subtle">
<h4 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">verified</span>Foto Sesudah</h4>
</div>
<div class="p-5">
@if ($balasan = media_url($pengaduan->balasan_foto))
<img class="w-full rounded-lg object-contain border border-indigo-subtle" src="{{ $balasan }}" alt="Foto hasil tindak lanjut" style="max-height:320px">
@else
<p class="font-body-md text-body-md text-on-surface-variant">Belum ada foto tindak lanjut dari petugas.</p>
@endif
</div>
</div>
</div>

@else
<div class="rounded-xl border border-error/40 bg-error-container/30 p-8 text-center">
<span class="material-symbols-outlined text-[48px] text-error mb-2 inline-block">search_off</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold mb-2">Kode pengaduan tidak ditemukan</h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md mx-auto">
Pastikan kode pengaduan yang Anda masukkan benar. Kode dapat dilihat pada bukti saat pengaduan dikirim.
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
<span>{{ $key === 'terkirim' ? 'Pengaduan telah diterima oleh sistem.' : ($key === 'diproses' ? 'Pengaduan sedang ditindaklanjuti.' : ($key === 'selesai' ? 'Pengaduan telah ditindaklanjuti dan ditutup.' : 'Pengaduan tidak dapat diproses.')) }}</span>
</li>
@endforeach
</ul>
</div>

<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6">
<h4 class="font-headline-sm text-headline-sm text-primary mb-2 flex items-center gap-2"><span class="material-symbols-outlined">help</span>Ingin Mengadu?</h4>
<p class="font-body-md text-body-md text-on-surface-variant mb-4">Sampaikan pengaduan, aspirasi, atau masukan Anda melalui kanal resmi.</p>
<a class="inline-flex items-center gap-1 text-secondary font-label-bold text-label-bold hover:underline" href="{{ route('contact') }}">
Ajukan Pengaduan <span class="material-symbols-outlined text-[16px]">arrow_right_alt</span>
</a>
</div>
</aside>
</section>

@endsection