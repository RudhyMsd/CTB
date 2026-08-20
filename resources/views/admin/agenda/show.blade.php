@extends('layouts.admin')

@section('title', $item->title.' - Agenda')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">Detail Agenda</h1>
<a href="{{ route('admin.agenda.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
<div class="p-stack-lg space-y-stack-md">
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $item->status === 'published' ? 'bg-status-success/10 text-status-success' : 'bg-status-warning/10 text-status-warning' }}">{{ $item->status }}</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $item->title }}</h2>
@if($item->event_date)
<p class="flex items-center gap-2 text-on-surface-variant text-body-sm"><span class="material-symbols-outlined text-[18px]">event</span>{{ $item->event_date->translatedFormat('l, d F Y - H:i') }}</p>
@endif
@if($item->location)
<p class="flex items-center gap-2 text-on-surface-variant text-body-sm"><span class="material-symbols-outlined text-[18px]">location_on</span>{{ $item->location }}</p>
@endif
@if($item->description)
<div class="prose prose-neutral max-w-none">{!! nl2br(e($item->description)) !!}</div>
@endif
</div>
</div>

@can('update', $item)
<div class="mt-stack-lg">
<a href="{{ route('admin.agenda.edit', $item) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">edit</span>
Edit Agenda
</a>
</div>
@endcan

@endsection