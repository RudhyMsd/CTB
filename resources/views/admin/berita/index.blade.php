@extends('layouts.admin')

@section('title', 'Berita - Kecamatan Tarakan Barat')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-stack-md mb-stack-lg">
<div>
<h1 class="font-headline-md text-headline-md text-primary mb-1">Manajemen Berita</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kelola artikel dan berita. Konten milik admin lain hanya bisa dilihat.</p>
</div>
@can('create', App\Models\Berita::class)
<a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors w-fit shadow-sm">
<span class="material-symbols-outlined text-[18px]">add</span>
Tambah Berita
</a>
@endcan
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">
{{ session('success') }}
</div>
@endif

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-border-subtle">
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Judul</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Kategori</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Penulis</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Status</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
@forelse ($items as $item)
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3 px-4 font-label-bold text-label-bold text-on-surface">{{ $item->title }}</td>
<td class="py-3 px-4">
@if($item->category)
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface">{{ $item->category }}</span>
@else
<span class="text-on-surface-variant">-</span>
@endif
</td>
<td class="py-3 px-4 text-on-surface-variant">{{ $item->author?->name ?? 'System' }}</td>
<td class="py-3 px-4">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $item->status === 'published' ? 'bg-status-success/10 text-status-success' : 'bg-status-warning/10 text-status-warning' }}">
{{ $item->status }}
</span>
</td>
<td class="py-3 px-4 text-right">
<div class="inline-flex items-center gap-1">
<a href="{{ route('admin.berita.show', $item) }}" class="p-1.5 rounded text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors" title="Lihat"><span class="material-symbols-outlined text-[18px]">visibility</span></a>
@can('update', $item)
<a href="{{ route('admin.berita.edit', $item) }}" class="p-1.5 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors" title="Edit"><span class="material-symbols-outlined text-[18px]">edit</span></a>
@endcan
@can('delete', $item)
<form method="POST" action="{{ route('admin.berita.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');" class="inline">
@csrf @method('DELETE')
<button class="p-1.5 rounded text-on-surface-variant hover:text-status-error hover:bg-surface-container transition-colors" title="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</form>
@endcan
</div>
</td>
</tr>
@empty
<tr><td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada berita.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>

@endsection