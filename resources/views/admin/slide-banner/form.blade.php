@extends('layouts.admin')

@section('title', ($item ? 'Edit Banner' : 'Tambah Banner').' - Kecamatan Tarakan Barat')

@section('content')

@php
$title = $item ? 'Edit Banner' : 'Tambah Banner';
$action = $item ? route('admin.slide-banner.update', $item) : route('admin.slide-banner.store');
$method = $item ? 'PUT' : 'POST';
@endphp

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">{{ $title }}</h1>
<a href="{{ route('admin.slide-banner.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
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
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Judul</label>
<input type="text" name="title" value="{{ old('title', $item?->title) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>

@include('admin.partials.media-field', [
    'field' => 'image',
    'label' => 'Gambar Banner',
    'value' => $item?->image,
    'help' => 'Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Urutan</label>
<input type="number" name="order" value="{{ old('order', $item?->order ?? 1) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>

<div class="flex items-center gap-2">
<input type="checkbox" name="is_active" value="1" id="is_active" class="h-4 w-4 rounded border-border-subtle text-primary focus:ring-primary" @checked(old('is_active', $item?->is_active))>
<label for="is_active" class="font-label-bold text-label-bold text-on-surface">Aktifkan banner</label>
</div>

<div class="flex items-center gap-3 pt-stack-sm">
<button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">save</span>
Simpan
</button>
<a href="{{ route('admin.slide-banner.index') }}" class="px-4 py-2 border border-border-subtle text-on-surface-variant font-label-bold text-label-bold hover:bg-surface-container rounded-lg transition-colors">Batal</a>
</div>

</form>

@endsection