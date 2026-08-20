@extends('layouts.public')

@section('title', 'Download Formulir - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<!-- Page Header -->
<div class="mb-stack-lg pt-stack-lg reveal">
<h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-stack-sm">Download Formulir</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">Unduh formulir resmi yang tersedia di Pemerintah Kecamatan Tarakan Barat. Pilih formulir, lalu klik tombol unduh untuk mengunduh file PDF.</p>
</div>

@if ($formulirs->isEmpty())
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-12 text-center text-on-surface-variant">
<span class="material-symbols-outlined text-[64px] text-primary-fixed-dim mb-2 inline-block">description</span>
<p class="font-body-md text-body-md">Belum ada formulir yang tersedia.</p>
</div>
@else
<!-- Form List -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter mb-stack-lg">
@foreach ($formulirs as $f)
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 flex items-center justify-between gap-4 hover-lift transition-shadow">
<div class="flex items-center gap-4 min-w-0">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">description</span>
</div>
<h2 class="font-body-lg text-body-lg text-on-surface font-semibold line-clamp-2">{{ $f->title }}</h2>
</div>
<a href="{{ media_url($f->file) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors shrink-0">
<span class="material-symbols-outlined text-[18px]">download</span>
Unduh
</a>
</div>
@endforeach
</div>
@endif

</div>
@endsection