@extends('layouts.admin')

@section('title', ($item ? 'Edit Dokumen' : 'Tambah Dokumen').' - Kecamatan Tarakan Barat')

@section('content')

@php
$title = $item ? 'Edit Dokumen' : 'Tambah Dokumen';
$action = $item ? route('admin.dokumen-ppid.update', $item) : route('admin.dokumen-ppid.store');
$method = $item ? 'PUT' : 'POST';
@endphp

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">{{ $title }}</h1>
<a href="{{ route('admin.dokumen-ppid.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

@if ($errors->any())
<div class="mb-stack-md p-stack-md rounded-lg bg-status-error/10 text-status-error border border-status-error/20">
<ul class="list-disc pl-4 space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm p-stack-lg space-y-stack-md max-w-3xl">
@csrf
@method($method)

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Judul Dokumen <span class="text-status-error">*</span></label>
<input type="text" name="title" value="{{ old('title', $item?->title) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Kategori <span class="text-status-error">*</span></label>
<select name="category" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary">
<option value="berkala" @selected(old('category', $item?->category) === 'berkala')>Berkala</option>
<option value="serta-merta" @selected(old('category', $item?->category) === 'serta-merta')>Serta-merta</option>
<option value="setiap-saat" @selected(old('category', $item?->category) === 'setiap-saat')>Setiap saat</option>
</select>
</div>

@include('admin.partials.media-field', [
    'field' => 'file',
    'label' => 'File Dokumen',
    'value' => $item?->file,
    'accept' => 'application/pdf,.pdf',
    'help' => 'Format: PDF. Maksimal 30 MB.',
])

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Tahun</label>
<input type="text" name="year" value="{{ old('year', $item?->year) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" maxlength="4" placeholder="2026">
</div>

<div class="flex items-center gap-3 pt-stack-sm">
<button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">save</span>
Simpan
</button>
<a href="{{ route('admin.dokumen-ppid.index') }}" class="px-4 py-2 border border-border-subtle text-on-surface-variant font-label-bold text-label-bold hover:bg-surface-container rounded-lg transition-colors">Batal</a>
</div>

</form>

@endsection