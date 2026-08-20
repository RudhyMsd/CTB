@extends('layouts.admin')

@section('title', $item->title.' - Layanan')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">Detail Layanan</h1>
<a href="{{ route('admin.layanan.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
<div class="p-stack-lg space-y-stack-md">
<div class="flex items-center gap-3">
@if($item->icon)<span class="material-symbols-outlined text-4xl text-primary">{{ $item->icon }}</span>@endif
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $item->title }}</h2>
<p class="text-on-surface-variant text-body-sm">Diperbarui oleh {{ $item->author?->name ?? 'System' }} &middot; {{ $item->updated_at?->translatedFormat('d M Y') }}</p>
</div>
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $item->status === 'active' ? 'bg-status-success/10 text-status-success' : 'bg-surface-container-high text-on-surface-variant' }}">{{ $item->status }}</span>
</div>

@if($item->description)
<div>
<h3 class="font-label-bold text-label-bold text-on-surface mb-2">Deskripsi</h3>
<div class="prose prose-neutral max-w-none">{!! nl2br(e($item->description)) !!}</div>
</div>
@endif

@if($item->requirements)
<div>
<h3 class="font-label-bold text-label-bold text-on-surface mb-2">Persyaratan</h3>
<div class="prose prose-neutral max-w-none">{!! nl2br(e($item->requirements)) !!}</div>
</div>
@endif
</div>
</div>

@can('update', $item)
<div class="mt-stack-lg">
<a href="{{ route('admin.layanan.edit', $item) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">edit</span>
Edit Layanan
</a>
</div>
@endcan

@endsection