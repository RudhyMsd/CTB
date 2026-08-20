@extends('layouts.admin')

@section('title', $item->name.' - Kelurahan')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">Detail Kelurahan</h1>
<a href="{{ route('admin.kelurahan.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
@if($item->image)<img src="{{ media_url($item->image) }}" alt="{{ $item->name }}" class="w-full h-64 object-cover">@endif
<div class="p-stack-lg space-y-stack-md">
<h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $item->name }}</h2>
@if($item->description)
<div class="prose prose-neutral max-w-none">{!! nl2br(e($item->description)) !!}</div>
@endif
@if($item->address)
<p class="flex items-center gap-2 text-on-surface-variant text-body-sm"><span class="material-symbols-outlined text-[18px]">location_on</span>{{ $item->address }}</p>
@endif
@if($item->phone)
<p class="flex items-center gap-2 text-on-surface-variant text-body-sm"><span class="material-symbols-outlined text-[18px]">call</span>{{ $item->phone }}</p>
@endif
@if($item->email)
<p class="flex items-center gap-2 text-on-surface-variant text-body-sm"><span class="material-symbols-outlined text-[18px]">mail</span>{{ $item->email }}</p>
@endif
</div>
</div>

@can('update', $item)
<div class="mt-stack-lg">
<a href="{{ route('admin.kelurahan.edit', $item) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">edit</span>
Edit Kelurahan
</a>
</div>
@endcan

@endsection