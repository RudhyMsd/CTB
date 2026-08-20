@extends('layouts.admin')

@section('title', 'Pesan Masuk - Kecamatan Tarakan Barat')

@section('content')

<div class="mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary mb-1">Pesan Masuk</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pesan yang dikirim pengunjung melalui form kontak.</p>
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-border-subtle">
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Nama</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Kategori</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Subjek</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Tanggal</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Status</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
@forelse ($items as $item)
<tr class="hover:bg-surface-container-low/50 transition-colors {{ !$item->is_read ? 'bg-status-warning/5' : '' }}">
<td class="py-3 px-4 font-label-bold text-label-bold text-on-surface">{{ $item->name }}</td>
<td class="py-3 px-4"><span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface-variant">{{ $item->category ?? '-' }}</span></td>
<td class="py-3 px-4 text-on-surface">{{ $item->subject ?? '-' }}</td>
<td class="py-3 px-4 text-on-surface-variant">{{ $item->created_at?->translatedFormat('d M Y') }}</td>
<td class="py-3 px-4">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $item->is_read ? 'bg-surface-container-high text-on-surface-variant' : 'bg-primary/10 text-primary' }}">{{ $item->is_read ? 'Dibaca' : 'Baru' }}</span>
<div class="mt-1">
@php $sbadge = ['terkirim'=>'bg-sky-100 text-sky-800','diproses'=>'bg-amber-100 text-amber-800','selesai'=>'bg-emerald-100 text-emerald-800','ditolak'=>'bg-rose-100 text-rose-800']; @endphp
@if ($item->kode_tiket)
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $sbadge[$item->status] ?? 'bg-surface-container-high text-on-surface-variant' }}">{{ ucfirst($item->status) }}</span>
@else
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface-variant">{{ $item->email ? 'Email' : 'Tanpa Tiket' }}</span>
@endif
</div>
</td>
<td class="py-3 px-4 text-right">
<div class="inline-flex items-center gap-1">
<a href="{{ route('admin.pesan-masuk.show', $item) }}" class="p-1.5 rounded text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors" title="Lihat"><span class="material-symbols-outlined text-[18px]">visibility</span></a>
<form method="POST" action="{{ route('admin.pesan-masuk.destroy', $item) }}" onsubmit="return confirm('Hapus pesan ini?');" class="inline">
@csrf @method('DELETE')
<button class="p-1.5 rounded text-on-surface-variant hover:text-status-error hover:bg-surface-container transition-colors" title="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</form>
</div>
</td>
</tr>
@empty
<tr><td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada pesan masuk.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>

@endsection