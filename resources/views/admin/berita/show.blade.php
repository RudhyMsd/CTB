@extends('layouts.admin')

@section('title', $item->title.' - Berita')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">Detail Berita</h1>
<a href="{{ route('admin.berita.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
@if($item->thumbnail)
<img src="{{ media_url($item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-64 object-cover">
@endif
<div class="p-stack-lg space-y-stack-md">
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $item->status === 'published' ? 'bg-status-success/10 text-status-success' : 'bg-status-warning/10 text-status-warning' }}">{{ $item->status }}</span>
@if($item->category)
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface">{{ $item->category }}</span>
@endif
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $item->title }}</h2>
<p class="text-on-surface-variant text-body-sm">Ditulis oleh <span class="text-on-surface">{{ $item->author?->name ?? 'System' }}</span> &middot; {{ $item->created_at?->translatedFormat('d M Y') }}</p>
@if($item->excerpt)
<div class="border-l-4 border-primary pl-4 font-body-md text-body-md text-on-surface-variant italic">{{ $item->excerpt }}</div>
@endif
<div class="prose prose-neutral max-w-none">{!! nl2br(e($item->content ?? '')) !!}</div>
</div>
</div>

@can('update', $item)
<div class="mt-stack-lg">
<a href="{{ route('admin.berita.edit', $item) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">edit</span>
Edit Berita
</a>
</div>
@endcan

@endsection