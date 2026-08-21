@extends('layouts.public')

@section('title', 'Layanan Pengaduan Masyarakat - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<x-public.page-hero
    eyebrow="Layanan"
    title="Layanan Pengaduan Masyarakat"
    subtitle="Sampaikan pengaduan, aspirasi, atau masukan Anda kepada Pemerintah Kecamatan Tarakan Barat. Tim kami akan merespons secepatnya."
    icon="campaign"
    crumb="Hubungi Kami"
/>

<div class="max-w-container-max mx-auto px-margin-desktop pt-16 lg:pt-24">

@if ($kode = session('kode'))
<div class="mb-stack-lg rounded-2xl border border-status-success/30 bg-status-success/5 overflow-hidden">
<div class="flex items-start gap-4 p-6 md:p-8">
<div class="w-12 h-12 shrink-0 rounded-full bg-status-success/15 flex items-center justify-center">
<span class="material-symbols-outlined text-status-success text-[26px]">check_circle</span>
</div>
<div class="flex-1">
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-1">Pengaduan Berhasil Dikirim</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-4">Terima kasih atas laporan Anda. Simpan <strong>kode pengaduan</strong> berikut untuk memantau status dan tanggapan petugas:</p>
<div class="inline-flex items-center gap-3 bg-surface-container-lowest border border-border-subtle rounded-xl px-5 py-3 mb-4">
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">confirmation_number</span>
<span class="font-headline-md text-headline-md text-primary font-bold tracking-wide">{{ $kode }}</span>
<button type="button" onclick="navigator.clipboard?.writeText('{{ $kode }}'); this.innerText='Tersalin!';" class="inline-flex items-center gap-1 text-secondary font-label-bold text-label-bold hover:underline">
<span class="material-symbols-outlined text-[16px]">content_copy</span> Salin
</button>
</div>
<div>
<a class="inline-flex items-center gap-2 bg-primary text-on-primary font-label-bold text-label-bold px-5 py-3 rounded-lg hover:bg-primary-container transition-colors" href="{{ route('pengaduan.status') }}?kode_tiket={{ $kode }}">
<span class="material-symbols-outlined text-[18px]">manage_search</span>
                            Cek Status Pengaduan
                        </a>
</div>
</div>
</div>
</div>
@elseif (session('success'))
<div class="mb-stack-lg p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="mb-stack-lg p-stack-md rounded-lg bg-status-error/10 text-status-error border border-status-error/20">
<ul class="list-disc pl-4 space-y-1">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-stack-lg items-start">
<!-- Contact Form -->
<h2 class="lg:col-span-12 font-headline-md text-headline-md text-primary mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">edit_note</span>
Formulir Pengaduan Masyarakat
</h2>
<div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant/60 rounded-2xl p-8">
<form method="POST" action="{{ route('contact.store') }}" enctype="multipart/form-data" class="space-y-stack-lg">
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Nama Lengkap <span class="text-status-error">*</span></label>
<input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap Anda" class="w-full px-3 py-2.5 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Nomor Telepon <span class="text-status-error">*</span></label>
<input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="mis: 0812-3456-7890" class="w-full px-3 py-2.5 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Email <span class="text-on-surface-variant">(opsional)</span></label>
<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full px-3 py-2.5 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Kategori Pengaduan <span class="text-status-error">*</span></label>
<select name="category" required class="w-full px-3 py-2.5 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
<option value="" disabled {{ old('category') ? '' : 'selected' }}>-- Pilih Kategori --</option>
@foreach (['Administrasi', 'Infrastruktur', 'Kebersihan', 'Keamanan'] as $cat)
<option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
@endforeach
</select>
</div>
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Subjek Pengaduan <span class="text-status-error">*</span></label>
<input type="text" name="subject" value="{{ old('subject') }}" required placeholder="mis: Perbaikan jalan rusak di RT 2" class="w-full px-3 py-2.5 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Isi Pengaduan <span class="text-status-error">*</span></label>
<textarea name="message" rows="6" required class="w-full px-3 py-2.5 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('message') }}</textarea>
</div>
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-2">Foto Bukti <span class="text-on-surface-variant">(opsional)</span></label>
<input type="file" name="photo" accept="image/*" class="w-full px-3 py-2.5 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent file:mr-3 file:rounded-md file:border-0 file:bg-primary/10 file:px-3 file:py-1.5 file:font-label-bold file:text-primary">
<p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.</p>
</div>
<button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">send</span>
                    Kirim Pengaduan
</button>
</form>
</div>

<!-- Contact Info -->
<div class="lg:col-span-5 bg-primary pattern-hero text-on-primary rounded-[2.5rem] lg:rounded-[3rem] p-8 relative overflow-hidden shadow-float">
<div class="ctb-blob-b absolute -top-20 -right-10 w-64 h-64 bg-secondary/25 rounded-full blur-3xl" aria-hidden="true"></div>
<div class="ctb-blob-a absolute -bottom-20 -left-10 w-64 h-64 bg-primary-tint/40 rounded-full blur-3xl" aria-hidden="true"></div>
<div class="relative z-10 flex flex-col">
<h3 class="font-headline-md text-headline-md font-bold mb-6">Informasi Kontak</h3>
<div class="space-y-5">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary-fixed mt-0.5">location_on</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Alamat</p>
<p class="font-body-md text-body-md">{{ $siteSettings['address'] ?? 'Alamat resmi Kecamatan Tarakan Barat.' }}</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">phone</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Telepon</p>
<p class="font-body-md text-body-md">{{ $siteSettings['phone'] ?? 'Nomor telepon resmi.' }}</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">mail</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Email</p>
<p class="font-body-md text-body-md">{{ $siteSettings['email'] ?? 'Email resmi.' }}</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary-fixed">schedule</span>
<div>
<p class="font-label-sm text-label-sm text-on-primary/70 uppercase tracking-wider">Jam Operasional</p>
<p class="font-body-md text-body-md">{{ $siteSettings['jam_operasional'] ?? 'Senin - Jumat, 08:00 - 15:00 WITA' }}</p>
</div>
</div>
</div>
@if ($maps = $siteSettings['maps_url'] ?? null)
<div class="pt-8">
<iframe title="Lokasi {{ $siteSettings['site_name'] ?? '' }}" src="{{ $maps }}" loading="lazy" class="w-full h-56 rounded-2xl border-0"></iframe>
</div>
@endif
</div>
</div>
</div>
</div>

<!-- Bukti Tindak Lanjut Pengaduan -->
<section class="py-10 lg:py-20 px-4 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col items-center text-center mb-10 gap-4 reveal">
        <div>
            <div class="flex items-center justify-center gap-3 mb-3">
                <div class="w-8 h-[2px] bg-secondary"></div>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Transparansi</span>
                <div class="w-8 h-[2px] bg-secondary"></div>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Bukti Tindak Lanjut Pengaduan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl mx-auto">Laporan yang telah ditindaklanjuti petugas, lengkap dengan foto sebelum-sesudah dan respons resmi.</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-full border border-outline-variant px-5 py-2.5 font-label-bold text-label-bold text-secondary hover:bg-primary/5 transition-colors" href="{{ route('bukti.pengaduan') }}">
            Semua Bukti Pengaduan
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </a>
    </div>

    @if ($bukti->isEmpty())
    <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/60 p-12 text-center reveal">
        <span class="material-symbols-outlined text-[56px] text-primary-fixed-dim inline-block mb-3">fact_check</span>
        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada bukti tindak lanjut yang dipublikasikan.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6">
        @foreach ($bukti as $item)
            <x-public.bukti-card :item="$item" />
        @endforeach
    </div>
    @endif
</section>

@endsection