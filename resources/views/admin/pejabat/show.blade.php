@extends('layouts.admin')

@section('title', 'Detail Pejabat - Kecamatan Tarakan Barat')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<div>
<a href="{{ route('admin.pejabat.index') }}" class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary font-label-bold text-label-bold mb-2"><span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali</a>
<h1 class="font-headline-md text-headline-md text-primary">{{ $item->nama }}</h1>
</div>
<span class="inline-flex px-3 py-1 rounded-full text-[12px] font-medium {{ $item->status === 'active' ? 'bg-status-success/10 text-success-accessible' : 'bg-outline/10 text-outline' }}">{{ ucfirst($item->status) }}</span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<div>
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg overflow-hidden">
@if ($item->image)
<img src="{{ media_url($item->image) }}" alt="Foto {{ $item->nama }}" class="w-full aspect-[4/5] object-cover">
@else
<div class="aspect-[4/5] w-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[72px] text-on-surface-variant">person</span>
</div>
@endif
</div>
</div>

<div class="lg:col-span-2">
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Informasi Pejabat</h2>
<dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-gutter gap-y-stack-sm">
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Nama</dt>
<dd class="font-body-lg text-body-lg text-on-surface font-medium">{{ $item->nama }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Jabatan</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->jabatan }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">NIP</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->nip ?? '-' }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Pangkat / Golongan</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->pangkat_golongan ?? '-' }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Urutan</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->sort_order }}</dd>
</div>
<div>
<dt class="font-label-md text-label-md text-on-surface-variant">Dibuat Oleh</dt>
<dd class="font-body-lg text-body-lg text-on-surface">{{ $item->author?->name ?? '-' }}</dd>
</div>
</dl>
<div class="mt-stack-lg flex items-center gap-3 pt-stack-md border-t border-border-subtle">
@can('update', $item)
<a href="{{ route('admin.pejabat.edit', $item) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span> Edit</a>
@endcan
@can('delete', $item)
<form method="POST" action="{{ route('admin.pejabat.destroy', $item) }}" onsubmit="return confirm('Hapus pejabat ini?');">
@csrf @method('DELETE')
<button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-status-error/10 text-status-error border border-status-error/30 font-label-bold text-label-bold rounded-lg hover:bg-status-error/20 transition-colors"><span class="material-symbols-outlined text-[18px]">delete</span> Hapus</button>
</form>
@endcan
</div>
</div>
</div>
</div>

@endsection