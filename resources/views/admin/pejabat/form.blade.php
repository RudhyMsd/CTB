@extends('layouts.admin')

@section('title', ($item ? 'Edit Pejabat' : 'Tambah Pejabat').' - Kecamatan Tarakan Barat')

@section('content')

@php
$title = $item ? 'Edit Pejabat' : 'Tambah Pejabat';
$action = $item ? route('admin.pejabat.update', $item) : route('admin.pejabat.store');
$method = $item ? 'PUT' : 'POST';
@endphp

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">{{ $title }}</h1>
<a href="{{ route('admin.pejabat.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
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
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Nama <span class="text-status-error">*</span></label>
<input type="text" name="nama" value="{{ old('nama', $item?->nama) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Jabatan <span class="text-status-error">*</span></label>
<input type="text" name="jabatan" value="{{ old('jabatan', $item?->jabatan) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">NIP</label>
<input type="text" name="nip" value="{{ old('nip', $item?->nip) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Pangkat / Golongan</label>
<input type="text" name="pangkat_golongan" value="{{ old('pangkat_golongan', $item?->pangkat_golongan) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="mis: Pembina, IV/a">
</div>
</div>

@include('admin.partials.media-field', [
    'field' => 'image',
    'label' => 'Foto Pejabat',
    'value' => $item?->image,
    'help' => 'Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Urutan</label>
<input type="number" name="sort_order" min="1" value="{{ old('sort_order', $item?->sort_order ?? 1) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Status</label>
<select name="status" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
<option value="active" @selected(old('status', $item?->status ?? 'active') === 'active')>Aktif</option>
<option value="inactive" @selected(old('status', $item?->status ?? 'active') === 'inactive')>Nonaktif</option>
</select>
</div>

<div class="flex items-center gap-3 pt-stack-sm">
<button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">save</span>
Simpan
</button>
<a href="{{ route('admin.pejabat.index') }}" class="px-4 py-2 border border-border-subtle text-on-surface-variant font-label-bold text-label-bold hover:bg-surface-container rounded-lg transition-colors">Batal</a>
</div>

</form>

@endsection