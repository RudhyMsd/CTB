@extends('layouts.admin')

@section('title', ($item ? 'Edit Agenda' : 'Tambah Agenda').' - Kecamatan Tarakan Barat')

@section('content')

@php
$title = $item ? 'Edit Agenda' : 'Tambah Agenda';
$action = $item ? route('admin.agenda.update', $item) : route('admin.agenda.store');
$method = $item ? 'PUT' : 'POST';
@endphp

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">{{ $title }}</h1>
<a href="{{ route('admin.agenda.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>

@if ($errors->any())
<div class="mb-stack-md p-stack-md rounded-lg bg-status-error/10 text-status-error border border-status-error/20">
<ul class="list-disc pl-4 space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif

<form action="{{ $action }}" method="POST" class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm p-stack-lg space-y-stack-md max-w-3xl">
@csrf
@method($method)

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Judul Agenda <span class="text-status-error">*</span></label>
<input type="text" name="title" value="{{ old('title', $item?->title) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Tanggal & Waktu</label>
<input type="datetime-local" name="event_date" value="{{ old('event_date', $item?->event_date ? $item->event_date->format('Y-m-d\TH:i') : '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Lokasi</label>
<input type="text" name="location" value="{{ old('location', $item?->location) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Deskripsi</label>
<textarea name="description" rows="5" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('description', $item?->description) }}</textarea>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Status</label>
<select name="status" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary">
<option value="draft" @selected(old('status', $item?->status) === 'draft')>Draft</option>
<option value="published" @selected(old('status', $item?->status) === 'published')>Published</option>
</select>
</div>

<div class="flex items-center gap-3 pt-stack-sm">
<button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">save</span>
Simpan
</button>
<a href="{{ route('admin.agenda.index') }}" class="px-4 py-2 border border-border-subtle text-on-surface-variant font-label-bold text-label-bold hover:bg-surface-container rounded-lg transition-colors">Batal</a>
</div>

</form>

@endsection