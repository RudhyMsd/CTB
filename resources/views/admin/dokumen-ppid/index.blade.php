@extends('layouts.admin')

@section('title', 'Dokumen PPID - Kecamatan Tarakan Barat')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-stack-md mb-stack-lg">
<div>
<h1 class="font-headline-md text-headline-md text-primary mb-1">Dokumen PPID</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kelola dokumen informasi publik.</p>
</div>
@can('create', App\Models\DokumenPpid::class)
<a href="{{ route('admin.dokumen-ppid.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors w-fit shadow-sm">
<span class="material-symbols-outlined text-[18px]">add</span>
Tambah Dokumen
</a>
@endcan
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-border-subtle">
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Judul</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Kategori</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Tahun</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
@forelse ($items as $item)
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3 px-4 font-label-bold text-label-bold text-on-surface">{{ $item->title }}</td>
<td class="py-3 px-4">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface">{{ $item->category }}</span>
</td>
<td class="py-3 px-4 text-on-surface-variant">{{ $item->year ?? '-' }}</td>
<td class="py-3 px-4 text-right">
<div class="inline-flex items-center gap-1">
@if($item->file)
<a href="{{ media_url($item->file) }}" target="_blank" rel="noopener" class="p-1.5 rounded text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors" title="Unduh"><span class="material-symbols-outlined text-[18px]">download</span></a>
@endif
@can('update', $item)
<a href="{{ route('admin.dokumen-ppid.edit', $item) }}" class="p-1.5 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors" title="Edit"><span class="material-symbols-outlined text-[18px]">edit</span></a>
@endcan
@can('delete', $item)
<form method="POST" action="{{ route('admin.dokumen-ppid.destroy', $item) }}" onsubmit="return confirm('Hapus dokumen ini?');" class="inline">
@csrf @method('DELETE')
<button class="p-1.5 rounded text-on-surface-variant hover:text-status-error hover:bg-surface-container transition-colors" title="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</form>
@endcan
</div>
</td>
</tr>
@empty
<tr><td colspan="4" class="py-8 text-center text-on-surface-variant">Belum ada dokumen.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>

@endsection