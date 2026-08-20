@extends('layouts.admin')

@section('title', 'Permohonan Info - Kecamatan Tarakan Barat')

@php
$statusBadge = [
    'terkirim' => 'bg-sky-100 text-sky-800',
    'diproses' => 'bg-amber-100 text-amber-800',
    'selesai' => 'bg-emerald-100 text-emerald-800',
    'ditolak' => 'bg-rose-100 text-rose-800',
];
@endphp

@section('content')

<div class="mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary mb-1">Permohonan Info</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Permohonan informasi publik yang diajukan masyarakat melalui form PPID.</p>
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-border-subtle">
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Kode Tiket</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Nama</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Telepon</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Tanggal</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Status</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
@forelse ($items as $item)
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3 px-4 font-label-bold text-label-bold text-primary">{{ $item->kode_tiket }}</td>
<td class="py-3 px-4 text-on-surface">{{ $item->nama }}</td>
<td class="py-3 px-4 text-on-surface-variant">{{ $item->telepon }}</td>
<td class="py-3 px-4 text-on-surface-variant">{{ $item->created_at?->translatedFormat('d M Y') }}</td>
<td class="py-3 px-4">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusBadge[$item->status] ?? 'bg-surface-container-high text-on-surface-variant' }}">{{ ucfirst($item->status) }}</span>
</td>
<td class="py-3 px-4 text-right">
<div class="inline-flex items-center gap-1">
<a href="{{ route('admin.permohonan-info.show', $item) }}" class="p-1.5 rounded text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors" title="Lihat"><span class="material-symbols-outlined text-[18px]">visibility</span></a>
<form method="POST" action="{{ route('admin.permohonan-info.destroy', $item) }}" onsubmit="return confirm('Hapus permohonan ini?');" class="inline">
@csrf @method('DELETE')
<button class="p-1.5 rounded text-on-surface-variant hover:text-status-error hover:bg-surface-container transition-colors" title="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</form>
</div>
</td>
</tr>
@empty
<tr><td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada permohonan masuk.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>

@endsection