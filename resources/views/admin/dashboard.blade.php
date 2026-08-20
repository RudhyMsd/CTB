@extends('layouts.admin')

@section('title', 'Admin Dashboard - Kecamatan Tarakan Barat')

@section('content')

<!-- Page Header -->
<div class="flex justify-between items-end mb-stack-lg">
<div>
<h1 class="font-headline-md text-headline-md text-primary mb-1">Tinjauan Sistem</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Ringkasan aktivitas dan data terkini Kecamatan Tarakan Barat.</p>
</div>
<div class="flex gap-3">
<a href="{{ route('admin.berita.create') }}" class="bg-primary text-on-primary font-label-bold text-label-bold px-4 py-2 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-2 shadow-sm">
<span class="material-symbols-outlined text-[18px]">add</span>
Buat Berita
</a>
</div>
</div>

<!-- Metrics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-6 flex flex-col relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full -mr-4 -mt-4"></div>
<div class="flex items-center justify-between mb-4 relative z-10">
<span class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Total Berita</span>
<span class="material-symbols-outlined text-primary bg-primary/10 p-2 rounded-lg">newspaper</span>
</div>
<div class="relative z-10">
<span class="font-headline-lg text-headline-lg text-on-surface block">{{ $counts['berita'] }}</span>
</div>
</div>

<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-6 flex flex-col relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-secondary/5 rounded-bl-full -mr-4 -mt-4"></div>
<div class="flex items-center justify-between mb-4 relative z-10">
<span class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Total Layanan</span>
<span class="material-symbols-outlined text-secondary bg-secondary/10 p-2 rounded-lg">support_agent</span>
</div>
<div class="relative z-10">
<span class="font-headline-lg text-headline-lg text-on-surface block">{{ $counts['layanan'] }}</span>
</div>
</div>

<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-6 flex flex-col relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-status-warning/5 rounded-bl-full -mr-4 -mt-4"></div>
<div class="flex items-center justify-between mb-4 relative z-10">
<span class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Total Agenda</span>
<span class="material-symbols-outlined text-status-warning bg-status-warning/10 p-2 rounded-lg">event</span>
</div>
<div class="relative z-10">
<span class="font-headline-lg text-headline-lg text-on-surface block">{{ $counts['agenda'] }}</span>
</div>
</div>

<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-6 flex flex-col relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-tertiary-container/5 rounded-bl-full -mr-4 -mt-4"></div>
<div class="flex items-center justify-between mb-4 relative z-10">
<span class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Dokumen PPID</span>
<span class="material-symbols-outlined text-tertiary-container bg-tertiary-container/10 p-2 rounded-lg">description</span>
</div>
<div class="relative z-10">
<span class="font-headline-lg text-headline-lg text-on-surface block">{{ $counts['dokumen_ppid'] }}</span>
</div>
</div>
</div>

<!-- Secondary metrics -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-gutter mt-gutter">
<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-4 flex items-center justify-between">
<div>
<span class="block font-body-sm text-body-sm text-on-surface-variant">Slide Banner</span>
<span class="font-headline-sm text-headline-sm text-on-surface">{{ $counts['slide_banner'] }}</span>
</div>
<span class="material-symbols-outlined text-on-surface-variant">view_carousel</span>
</div>
<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-4 flex items-center justify-between">
<div>
<span class="block font-body-sm text-body-sm text-on-surface-variant">Kelurahan</span>
<span class="font-headline-sm text-headline-sm text-on-surface">{{ $counts['kelurahan'] }}</span>
</div>
<span class="material-symbols-outlined text-on-surface-variant">location_city</span>
</div>
<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-4 flex items-center justify-between">
<div>
<span class="block font-body-sm text-body-sm text-on-surface-variant">Foto Galeri</span>
<span class="font-headline-sm text-headline-sm text-on-surface">{{ $counts['galeri'] }}</span>
</div>
<span class="material-symbols-outlined text-on-surface-variant">gallery_thumbnail</span>
</div>
<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-4 flex items-center justify-between">
<div>
<span class="block font-body-sm text-body-sm text-on-surface-variant">Pesan Masuk</span>
<span class="font-headline-sm text-headline-sm text-on-surface">{{ $counts['pesan_masuk'] }} @if($counts['pesan_belum_dibaca'])<span class="text-status-warning">({{ $counts['pesan_belum_dibaca'] }} baru)</span>@endif</span>
</div>
<span class="material-symbols-outlined text-on-surface-variant">mail</span>
</div>
</div>

<!-- Main Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mt-stack-lg">
<!-- Recent Activity -->
<div class="lg:col-span-2 space-y-gutter">
<div class="bg-surface-container-lowest rounded-lg border border-border-subtle overflow-hidden">
<div class="px-6 py-4 border-b border-border-subtle flex justify-between items-center bg-surface-container-low/50">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Aktivitas Terkini</h2>
<a href="{{ route('admin.activity') }}" class="font-label-bold text-label-bold text-primary hover:underline">Lihat Semua</a>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-border-subtle">
<th class="px-6 py-3 font-body-sm text-body-sm font-bold text-on-surface-variant uppercase tracking-wider">Aktivitas</th>
<th class="px-6 py-3 font-body-sm text-body-sm font-bold text-on-surface-variant uppercase tracking-wider">Oleh</th>
<th class="px-6 py-3 font-body-sm text-body-sm font-bold text-on-surface-variant uppercase tracking-wider">Waktu</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-on-surface divide-y divide-border-subtle">
@forelse ($activities as $log)
<tr class="transition-colors hover:bg-surface-container-low/40">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary bg-primary/10 p-1.5 rounded-lg text-[18px]">history</span>
<span class="font-medium">{{ $log->description }}</span>
</div>
</td>
<td class="px-6 py-4 text-on-surface-variant">{{ $log->author?->name ?? 'System' }}</td>
<td class="px-6 py-4 text-on-surface-variant font-data-mono text-data-mono">{{ $log->created_at?->translatedFormat('d M Y H:i') }}</td>
</tr>
@empty
<tr><td colspan="3" class="px-6 py-8 text-center text-on-surface-variant">Belum ada aktivitas.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>

<!-- Quick Actions -->
<div class="space-y-gutter">
<div class="bg-surface-container-lowest rounded-lg border border-border-subtle p-6">
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Tindakan Cepat</h3>
<div class="space-y-3">
<a href="{{ route('admin.berita.create') }}" class="w-full flex items-center justify-between p-3 rounded-lg border border-border-subtle hover:border-primary hover:bg-surface-container-low transition-colors group">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">edit_note</span>
</div>
<span class="font-label-bold text-label-bold text-on-surface">Tulis Berita Baru</span>
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary">arrow_forward</span>
</a>
<a href="{{ route('admin.agenda.create') }}" class="w-full flex items-center justify-between p-3 rounded-lg border border-border-subtle hover:border-primary hover:bg-surface-container-low transition-colors group">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-status-warning/10 flex items-center justify-center text-status-warning group-hover:bg-status-warning group-hover:text-white transition-colors">
<span class="material-symbols-outlined text-[18px]">calendar_add_on</span>
</div>
<span class="font-label-bold text-label-bold text-on-surface">Tambah Agenda</span>
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary">arrow_forward</span>
</a>
<a href="{{ route('admin.layanan.create') }}" class="w-full flex items-center justify-between p-3 rounded-lg border border-border-subtle hover:border-primary hover:bg-surface-container-low transition-colors group">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center text-secondary group-hover:bg-secondary group-hover:text-on-secondary transition-colors">
<span class="material-symbols-outlined text-[18px]">support_agent</span>
</div>
<span class="font-label-bold text-label-bold text-on-surface">Tambah Layanan</span>
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>

@endsection