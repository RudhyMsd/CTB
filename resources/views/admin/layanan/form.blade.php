@extends('layouts.admin')

@section('title', ($item ? 'Edit Layanan' : 'Tambah Layanan').' - Kecamatan Tarakan Barat')

@section('content')

@php
$title = $item ? 'Edit Layanan' : 'Tambah Layanan';
$action = $item ? route('admin.layanan.update', $item) : route('admin.layanan.store');
$method = $item ? 'PUT' : 'POST';
@endphp

<div class="flex items-center justify-between mb-stack-lg">
<h1 class="font-headline-md text-headline-md text-primary">{{ $title }}</h1>
<a href="{{ route('admin.layanan.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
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
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Nama Layanan <span class="text-status-error">*</span></label>
<input type="text" name="title" value="{{ old('title', $item?->title) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Ikon</label>
@php $icons = ['description','contact_page','assignment','storefront','home_work','handshake','badge','family_restroom','gavel','security','engineering','event','calendar_month','location_city','directions','medical_services','school','water_drop','bolt','groups','volunteer_activism','request_quote','receipt_long','verified','how_to_reg','folder_shared']; @endphp
@php $selectedIcon = (string) old('icon', $item?->icon ?? 'description'); @endphp
<div class="relative" style="z-index:20">
<input type="hidden" name="icon" id="layanan_icon" value="{{ $selectedIcon }}">
<button type="button" id="layanan_icon_trigger" onclick="toggleLayananIconDropdown()" class="w-full flex items-center justify-between px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
<span class="flex items-center gap-2"><span id="layanan_icon_preview" class="material-symbols-outlined text-[20px] text-primary">{{ $selectedIcon }}</span><span id="layanan_icon_name">{{ $selectedIcon }}</span></span>
<span class="material-symbols-outlined text-[18px] text-outline" id="layanan_icon_arrow">expand_more</span>
</button>
<div id="layanan_icon_list" class="hidden absolute left-0 right-0 top-full mt-1 max-h-64 overflow-auto bg-surface-container-lowest border border-border-subtle rounded-lg shadow-lg z-30" style="display:none">
@foreach ($icons as $ic)
<button type="button" onclick="selectLayananIcon('{{ $ic }}')" class="w-full flex items-center gap-2 px-3 py-2 text-left font-body-md text-body-md hover:bg-primary/10 transition-colors">
<span class="material-symbols-outlined text-[20px] text-primary">{{ $ic }}</span>
<span>{{ $ic }}</span>
</button>
@endforeach
</div>
</div>
</div>

<script>
function toggleLayananIconDropdown() {
    const list = document.getElementById('layanan_icon_list');
    const arrow = document.getElementById('layanan_icon_arrow');
    const isHidden = list.style.display === 'none';
    list.style.display = isHidden ? 'block' : 'none';
    arrow.textContent = isHidden ? 'expand_less' : 'expand_more';
}
function selectLayananIcon(icon) {
    document.getElementById('layanan_icon').value = icon;
    document.getElementById('layanan_icon_preview').textContent = icon;
    document.getElementById('layanan_icon_name').textContent = icon;
    document.getElementById('layanan_icon_list').style.display = 'none';
    document.getElementById('layanan_icon_arrow').textContent = 'expand_more';
}
document.addEventListener('click', function (e) {
    const list = document.getElementById('layanan_icon_list');
    const trigger = document.getElementById('layanan_icon_trigger');
    if (list && !list.contains(e.target) && !trigger.contains(e.target)) {
        list.style.display = 'none';
        document.getElementById('layanan_icon_arrow').textContent = 'expand_more';
    }
});
</script>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Deskripsi</label>
<textarea name="description" rows="5" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('description', $item?->description) }}</textarea>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Persyaratan</label>
<textarea name="requirements" rows="4" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('requirements', $item?->requirements) }}</textarea>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Prosedur Pengajuan</label>
<textarea name="prosedur" rows="5" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Tulis satu langkah per baris. Baris kosong diabaikan.">{{ old('prosedur', $item?->prosedur) }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Estimasi Waktu</label>
<input type="text" name="estimasi_waktu" value="{{ old('estimasi_waktu', $item?->estimasi_waktu) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="mis: 3 - 5 Hari Kerja">
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Biaya Layanan</label>
<input type="text" name="biaya" value="{{ old('biaya', $item?->biaya) }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="mis: Gratis (Rp 0,-)">
</div>
</div>

<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-1">Status</label>
<select name="status" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary">
<option value="active" @selected(old('status', $item?->status) === 'active')>Active</option>
<option value="inactive" @selected(old('status', $item?->status) === 'inactive')>Inactive</option>
</select>
</div>

<div class="flex items-center gap-3 pt-stack-sm">
<button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">save</span>
Simpan
</button>
<a href="{{ route('admin.layanan.index') }}" class="px-4 py-2 border border-border-subtle text-on-surface-variant font-label-bold text-label-bold hover:bg-surface-container rounded-lg transition-colors">Batal</a>
</div>

</form>

@endsection