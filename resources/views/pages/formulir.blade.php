@extends('layouts.public')
@section('html-class', 'splash-done')

@section('title', 'Download Formulir - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<x-public.page-hero
    eyebrow="Layanan"
    title="Download Formulir"
    subtitle="Unduh formulir resmi yang tersedia di Pemerintah Kecamatan Tarakan Barat. Pilih formulir, lalu klik tombol unduh untuk mengunduh file PDF."
    icon="download"
    crumb="Download Formulir"
/>

<div class="max-w-container-max mx-auto px-margin-desktop pt-10 lg:pt-16">

@if ($formulirs->isEmpty())
<div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-12 text-center text-on-surface-variant">
<span class="material-symbols-outlined text-[64px] text-primary-fixed-dim mb-2 inline-block">description</span>
<p class="font-body-md text-body-md">Belum ada formulir yang tersedia.</p>
</div>
@else
<!-- Form Table -->
<div class="reveal bg-surface-container-lowest border-t-[3px] border-t-secondary border-x border-b border-outline-variant/60 rounded-b-xl rounded-t-md overflow-hidden shadow-sm transition-shadow hover:shadow-[0_4px_12px_rgba(0,32,69,0.04)] mb-stack-lg">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[640px]">
<thead>
<tr class="bg-surface-light border-b border-outline-variant/60">
<th class="py-4 px-6 font-label-bold text-label-bold text-primary w-[70%]">Nama Formulir</th>
<th class="py-4 px-6 font-label-bold text-label-bold text-primary w-[15%]">Tanggal Unggah</th>
<th class="py-4 px-6 font-label-bold text-label-bold text-primary w-[15%] text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/60">
@foreach ($formulirs as $f)
<tr class="hover:bg-surface-container-low transition-colors duration-150 group">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-outline-variant mt-0.5" data-icon="description" style="font-variation-settings: 'wght' 200;">description</span>
<div>
<p class="font-body-md text-body-md text-on-surface font-medium group-hover:text-primary transition-colors">{{ $f->title }}</p>
@if ($file = media_url($f->file))
<p class="font-label-sm text-label-sm text-on-surface-variant mt-1">PDF</p>
@endif
</div>
</div>
</td>
<td class="py-4 px-6 font-body-md text-body-md text-on-surface-variant">{{ $f->created_at->locale('id')->translatedFormat('d F Y') }}</td>
<td class="py-4 px-6 text-right">
@if ($file = media_url($f->file))
<a href="{{ $file }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded border border-secondary text-secondary hover:bg-secondary/5 font-label-bold text-label-sm transition-colors focus:ring-2 focus:ring-secondary/20 outline-none">
<span class="material-symbols-outlined text-[18px]" data-icon="download">download</span>
                                Unduh
</a>
@else
<span class="font-label-sm text-label-sm text-outline-variant">Belum ada file</span>
@endif
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="px-6 py-4 bg-surface-light border-t border-outline-variant/60 flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Menampilkan {{ $formulirs->count() }} formulir</span>
</div>
</div>
@endif

</div>
@endsection