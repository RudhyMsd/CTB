@extends('layouts.admin')

@section('title', 'Pesan dari '.$item->name)

@php
$statusBadge = [
    'terkirim' => 'bg-sky-100 text-sky-800',
    'diproses' => 'bg-amber-100 text-amber-800',
    'selesai' => 'bg-emerald-100 text-emerald-800',
    'ditolak' => 'bg-rose-100 text-rose-800',
];
@endphp

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<div>
<h1 class="font-headline-md text-headline-md text-primary">Detail Pesan</h1>
@if ($item->kode_tiket)
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $item->kode_tiket }}</p>
@endif
</div>
<div class="flex items-center gap-3">
<span class="inline-flex px-3 py-1 rounded-full text-[12px] font-medium {{ $statusBadge[$item->status] ?? 'bg-surface-container-high text-on-surface-variant' }}">{{ ucfirst($item->status ?? 'terkirim') }}</span>
<a href="{{ route('admin.pesan-masuk.index') }}" class="font-label-bold text-label-bold text-on-surface-variant hover:text-primary transition-colors">Kembali</a>
</div>
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="mb-stack-md p-stack-md rounded-lg bg-status-error/10 text-status-error border border-status-error/20">
<ul class="list-disc pl-4 space-y-1">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<div class="lg:col-span-2 space-y-6">
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden max-w-3xl">
<div class="p-stack-lg space-y-stack-md">
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface">{{ $item->is_read ? 'Dibaca' : 'Baru' }}</span>
@if (($item->source ?? 'web') === 'google_form')
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-secondary-container text-on-secondary-container">Google Form</span>
@else
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface">Form Web</span>
@endif
<span class="text-on-surface-variant text-body-sm">{{ $item->created_at?->translatedFormat('l, d F Y H:i') }}</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $item->subject ?? '(tanpa subjek)' }}</h2>
@if ($item->category)
<div class="flex flex-wrap gap-2">
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-container-high text-on-surface-variant">Kategori: {{ $item->category }}</span>
</div>
@endif
<div class="bg-surface-container-low rounded p-stack-md space-y-1">
<p class="font-label-bold text-label-bold text-on-surface">{{ $item->name }}</p>
@if ($item->phone)<p class="text-on-surface-variant text-body-sm">Telepon: {{ $item->phone }}</p>@endif
@if ($item->email)<p class="text-on-surface-variant text-body-sm">{{ $item->email }}</p>@endif
</div>
@if ($photo = media_url($item->photo))
<div class="rounded-lg overflow-hidden border border-border-subtle bg-surface-container-high">
<img class="w-full object-contain" src="{{ $photo }}" alt="Foto bukti {{ $item->name }}" style="max-height:480px">
</div>
@endif
<div class="prose prose-neutral max-w-none">{!! nl2br(e($item->message)) !!}</div>

<div class="flex flex-wrap items-center gap-2 pt-stack-sm">
@if ($item->phone)
<a href="https://wa.me/{{ $item->waNumber() }}?text={{ rawurlencode('Halo '.$item->name.', kami dari Pemerintah Kecamatan Tarakan Barat. Kami ingin menindaklanjuti pengaduan Anda'.(($item->kode_tiket) ? ' ('.$item->kode_tiket.')' : '').'.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 bg-status-success text-white font-label-bold text-label-bold rounded-lg hover:brightness-95 transition-all shadow-sm w-fit">
<span class="material-symbols-outlined text-[18px]">chat</span>
Balas via WhatsApp
</a>
@endif
@if ($item->email)
<a href="mailto:{{ $item->email }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm w-fit">
<span class="material-symbols-outlined text-[18px]">mail</span>
Balas via Email
</a>
@endif
<form method="POST" action="{{ route('admin.pesan-masuk.destroy', $item) }}" onsubmit="return confirm('Hapus pesan ini?');">
@csrf @method('DELETE')
<button class="inline-flex items-center gap-2 px-4 py-2 border border-status-error/30 text-status-error font-label-bold text-label-bold rounded-lg hover:bg-status-error/10 transition-colors">
<span class="material-symbols-outlined text-[18px]">delete</span>
Hapus
</button>
</form>
</div>
</div>
</div>

@if ($item->kode_tiket && ($item->balasan || $item->balasan_foto))
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Balasan Terkirim</h2>
@if ($item->balasan)
<div class="mb-4">
<h4 class="font-label-md text-label-md text-on-surface-variant mb-1">Pesan Balasan</h4>
<p class="font-body-md text-body-md text-on-surface whitespace-pre-wrap bg-surface-container-low rounded p-stack-md">{{ $item->balasan }}</p>
</div>
@endif
@if ($foto = media_url($item->balasan_foto))
<div>
<h4 class="font-label-md text-label-md text-on-surface-variant mb-1">Foto Balasan</h4>
<img class="w-full rounded-lg object-contain border border-border-subtle" src="{{ $foto }}" alt="Foto balasan" style="max-height:320px">
</div>
@endif
</div>
@endif
</div>

<aside class="space-y-gutter">
@if ($item->kode_tiket)
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Ubah Status</h2>
<form method="POST" action="{{ route('admin.pesan-masuk.status', $item) }}" class="space-y-4">
@csrf
<select name="status" class="w-full px-4 py-3 rounded-lg border border-border-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary">
@foreach (\App\Models\PesanMasuk::STATUS as $s)
<option value="{{ $s }}" @selected($item->status === $s)>{{ ucfirst($s) }}</option>
@endforeach
</select>
<button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-primary text-on-primary px-4 py-3 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors">
<span class="material-symbols-outlined text-[18px]">update</span> Simpan Status
</button>
</form>
</div>

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Balas Pengaduan</h2>
<form method="POST" action="{{ route('admin.pesan-masuk.reply', $item) }}" enctype="multipart/form-data" class="space-y-4">
@csrf
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Pesan Balasan</label>
<textarea name="balasan" rows="5" class="w-full px-3 py-2.5 bg-surface-container-high border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary">{{ old('balasan', $item->balasan) }}</textarea>
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Foto Balasan <span class="text-on-surface-variant font-body-sm">(opsional)</span></label>
<input type="file" name="balasan_foto" accept="image/*" class="w-full px-3 py-2.5 bg-surface-container-high border border-border-subtle rounded-lg font-body-md text-body-md file:mr-3 file:rounded-md file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:font-label-bold file:text-primary">
<p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Format: JPG, PNG, WebP, GIF. Maksimal 30 MB.</p>
</div>
<button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-primary text-on-primary px-4 py-3 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors">
<span class="material-symbols-outlined text-[18px]">forum</span> Kirim Balasan
</button>
</form>
</div>
@endif
</aside>
</div>

@endsection