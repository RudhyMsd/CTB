@extends('layouts.admin')

@section('title', ($item->title ?? 'Slide Banner').' - Detail')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">Detail Banner</h1>
<a href="{{ route('admin.slide-banner.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
@if($item->image)<img src="{{ media_url($item->image) }}" alt="{{ $item->title }}" class="w-full h-64 object-cover">@endif
<div class="p-stack-lg space-y-2">
<h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $item->title ?? '(tanpa judul)' }}</h2>
<p class="text-on-surface-variant text-body-sm">Urutan: <span class="text-on-surface">{{ $item->order }}</span></p>
<p class="text-on-surface-variant text-body-sm">Status: <span class="font-medium {{ $item->is_active ? 'text-status-success' : 'text-status-error' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></p>
</div>
</div>

@can('update', $item)
<div class="mt-stack-lg">
<a href="{{ route('admin.slide-banner.edit', $item) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">edit</span>
Edit Banner
</a>
</div>
@endcan

@endsection