@extends('layouts.admin')

@section('title', 'Detail Permohonan - Kecamatan Tarakan Barat')

@php
$statusBadge = [
    'terkirim' => 'bg-sky-100 text-sky-800',
    'diproses' => 'bg-amber-100 text-amber-800',
    'selesai' => 'bg-emerald-100 text-emerald-800',
    'ditolak' => 'bg-rose-100 text-rose-800',
];
@endphp

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<div>
<a href="{{ route('admin.permohonan-info.index') }}" class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary font-label-bold text-label-bold mb-2"><span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali</a>
<h1 class="font-headline-md text-headline-md text-primary">{{ $item->kode_tiket }}</h1>
</div>
<span class="inline-flex px-3 py-1 rounded-full text-[12px] font-medium {{ $statusBadge[$item->status] ?? 'bg-surface-container-high text-on-surface-variant' }}">{{ ucfirst($item->status) }}</span>
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<div class="lg:col-span-2 space-y-gutter">
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Data Pemohon</h2>
<dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-gutter gap-y-stack-sm">
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Nama</dt>
<dd class="font-body-lg text-body-lg text-on-surface font-medium">{{ $item->nama }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">NIK</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->nik }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Telepon</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->telepon }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Email</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->email ?? '-' }}</dd>
</div>
<div class="sm:col-span-2">
<dt class="font-label-md text-label-md text-on-surface-variant">Alamat</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->alamat }}</dd>
</div>
</dl>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Rincian yang Diminta</h2>
<p class="font-body-md text-body-md text-on-surface whitespace-pre-wrap">{{ $item->rincian }}</p>
</div>
</div>

<aside class="space-y-gutter">
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Ubah Status</h2>
<form method="POST" action="{{ route('admin.permohonan-info.status', $item) }}" class="space-y-4">
@csrf
<select name="status" class="w-full px-4 py-3 rounded-lg border border-border-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary">
@foreach (['terkirim', 'diproses', 'selesai', 'ditolak'] as $s)
<option value="{{ $s }}" @selected($item->status === $s)>{{ ucfirst($s) }}</option>
@endforeach
</select>
<button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-primary text-on-primary px-4 py-3 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors">
<span class="material-symbols-outlined text-[18px]">update</span> Simpan Status
</button>
</form>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-2">Informasi</h2>
<dl class="space-y-stack-sm">
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Diajukan</dt>
<dd class="font-body-md text-body-md text-on-surface">{{ $item->created_at?->translatedFormat('l, d F Y H:i') }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Diperbarui</dt>
<dd class="font-body-md text-body-md text-on-surface">{{ $item->updated_at?->translatedFormat('l, d F Y H:i') }}</dd>
</div>
</dl>
</div>

<form method="POST" action="{{ route('admin.permohonan-info.destroy', $item) }}" onsubmit="return confirm('Hapus permohonan ini?');">
@csrf @method('DELETE')
<button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-status-error/10 text-status-error border border-status-error/30 px-4 py-3 rounded-lg font-label-bold text-label-bold hover:bg-status-error/20 transition-colors">
<span class="material-symbols-outlined text-[18px]">delete</span> Hapus Permohonan
</button>
</form>
</aside>
</div>

@endsection