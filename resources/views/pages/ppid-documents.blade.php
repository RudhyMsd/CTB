@extends('layouts.public')
@section('html-class', 'splash-done')

@section('title', 'Repositori Dokumen PPID - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<x-public.page-hero
    eyebrow="PPID"
    title="Repositori Dokumen PPID"
    subtitle="Akses publikasi, laporan, dan dokumen resmi dari Pejabat Pengelola Informasi dan Dokumentasi (PPID) Kecamatan Tarakan Barat sebagai wujud transparansi tata kelola pemerintahan."
    icon="folder_open"
    crumb="Dokumen Publik"
/>

<div class="max-w-container-max mx-auto px-margin-desktop pt-10 lg:pt-16">
<!-- Search and Filter Controls -->
<form method="GET" action="{{ route('ppid.documents') }}" class="reveal bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-6 mb-stack-md shadow-sm transition-shadow hover:shadow-[0_4px_12px_rgba(0,32,69,0.04)]">
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
<!-- Search Bar -->
<div class="md:col-span-5 relative">
<label class="block font-label-bold text-label-bold text-primary mb-unit" for="search-doc">Cari Dokumen</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant" data-icon="search">search</span>
<input name="q" value="{{ request('q') }}" class="w-full pl-10 pr-4 py-2 bg-surface-bright border border-outline-variant/60 rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all placeholder:text-outline-variant" id="search-doc" placeholder="Ketik nama dokumen atau kata kunci..." type="text"/>
</div>
</div>
<!-- Category Filter -->
<div class="md:col-span-3">
<label class="block font-label-bold text-label-bold text-primary mb-unit" for="category-filter">Kategori</label>
<div class="relative">
<select name="kategori" onchange="this.form.submit()" class="w-full px-4 py-2 bg-surface-bright border border-outline-variant/60 rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all appearance-none cursor-pointer" id="category-filter">
<option value="">Semua Kategori</option>
<option value="berkala" @selected(request('kategori') === 'berkala')>Berkala</option>
<option value="serta-merta" @selected(request('kategori') === 'serta-merta')>Serta Merta</option>
<option value="setiap-saat" @selected(request('kategori') === 'setiap-saat')>Setiap Saat</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant pointer-events-none" data-icon="expand_more">expand_more</span>
</div>
</div>
<!-- Year Filter -->
<div class="md:col-span-2">
<label class="block font-label-bold text-label-bold text-primary mb-unit" for="year-filter">Tahun</label>
<div class="relative">
<select name="tahun" onchange="this.form.submit()" class="w-full px-4 py-2 bg-surface-bright border border-outline-variant/60 rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all appearance-none cursor-pointer" id="year-filter">
<option value="">Semua Tahun</option>
@foreach ($tahunList as $tahun)
<option value="{{ $tahun }}" @selected(request('tahun') === (string) $tahun)>{{ $tahun }}</option>
@endforeach
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant pointer-events-none" data-icon="expand_more">expand_more</span>
</div>
</div>
<!-- Submit -->
<div class="md:col-span-2 flex items-end">
<button type="submit" class="w-full px-4 py-2 bg-primary text-on-primary rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors">Terapkan</button>
</div>
</div>
</form>
<!-- Data Table Section -->
<div class="reveal bg-surface-container-lowest border-t-[3px] border-t-secondary border-x border-b border-outline-variant/60 rounded-b-xl rounded-t-md overflow-hidden shadow-sm transition-shadow hover:shadow-[0_4px_12px_rgba(0,32,69,0.04)]">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[800px]">
<thead>
<tr class="bg-surface-light border-b border-outline-variant/60">
<th class="py-4 px-6 font-label-bold text-label-bold text-primary w-[50%]">Nama Dokumen</th>
<th class="py-4 px-6 font-label-bold text-label-bold text-primary w-[20%]">Kategori</th>
<th class="py-4 px-6 font-label-bold text-label-bold text-primary w-[15%]">Tahun</th>
<th class="py-4 px-6 font-label-bold text-label-bold text-primary w-[15%] text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/60">
@forelse ($items as $item)
<tr class="hover:bg-surface-container-low transition-colors duration-150 group">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-outline-variant mt-0.5" data-icon="description" style="font-variation-settings: 'wght' 200;">description</span>
<div>
<p class="font-body-md text-body-md text-on-surface font-medium group-hover:text-primary transition-colors">{{ $item->title }}</p>
@if ($file = media_url($item->file))
<p class="font-label-sm text-label-sm text-on-surface-variant mt-1">PDF</p>
@endif
</div>
</div>
</td>
<td class="py-4 px-6">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-surface-container-high text-on-primary-fixed-variant capitalize">
                                {{ $item->category }}
</span>
</td>
<td class="py-4 px-6 font-body-md text-body-md text-on-surface-variant">{{ $item->year }}</td>
<td class="py-4 px-6 text-right">
@if ($file = media_url($item->file))
<a href="{{ $file }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded border border-secondary text-secondary hover:bg-secondary/5 font-label-bold text-label-sm transition-colors focus:ring-2 focus:ring-secondary/20 outline-none">
<span class="material-symbols-outlined text-[18px]" data-icon="download">download</span>
                                    Unduh
</a>
@else
<span class="font-label-sm text-label-sm text-outline-variant">Belum ada file</span>
@endif
</td>
</tr>
@empty
<tr>
<td colspan="4" class="py-12 text-center font-body-md text-body-md text-on-surface-variant">Tidak ada dokumen yang ditemukan.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="px-6 py-4 bg-surface-light border-t border-outline-variant/60 flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Menampilkan {{ $items->count() }} dokumen</span>
</div>
</div>

</div>
@endsection