@extends('layouts.admin')

@section('title', $item->title.' - Download Formulir')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<a href="{{ route('admin.formulir.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">arrow_back</span>
Kembali
</a>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
<div class="p-6 border-b border-border-subtle">
<h1 class="font-headline-md text-headline-md text-primary">{{ $item->title }}</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Ditambahkan oleh {{ $item->author?->name ?? 'System' }} • {{ $item->created_at?->translatedFormat('d M Y H:i') }}</p>
</div>
<div class="p-6 flex items-center justify-between gap-4 flex-wrap">
<span class="text-on-surface-variant font-body-sm text-body-sm">File formulir PDF siap diunduh.</span>
<a href="{{ media_url($item->file) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors">
<span class="material-symbols-outlined text-[18px]">download</span>
Unduh File
</a>
</div>
</div>

@endsection