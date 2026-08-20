@extends('layouts.admin')

@section('title', $item->title.' - Dokumen PPID')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">Detail Dokumen</h1>
<a href="{{ route('admin.dokumen-ppid.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
<div class="p-stack-lg space-y-stack-md">
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface">{{ $item->category }}</span>
@if($item->year)
<span class="text-on-surface-variant text-body-sm">Tahun {{ $item->year }}</span>
@endif
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $item->title }}</h2>
<p class="text-on-surface-variant text-body-sm">Dikelola oleh {{ $item->author?->name ?? 'System' }} &middot; {{ $item->updated_at?->translatedFormat('d M Y') }}</p>
@if($item->file)
<a href="{{ media_url($item->file) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm w-fit">
<span class="material-symbols-outlined text-[18px]">download</span>
Unduh Dokumen
</a>
@endif
</div>
</div>

@can('update', $item)
<div class="mt-stack-lg">
<a href="{{ route('admin.dokumen-ppid.edit', $item) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">edit</span>
Edit Dokumen
</a>
</div>
@endcan

@endsection