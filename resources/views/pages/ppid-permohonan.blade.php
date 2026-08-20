@extends('layouts.public')

@section('title', 'Permohonan Informasi - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<!-- Hero -->
<section class="relative bg-surface-container-lowest border-b border-indigo-subtle overflow-hidden">
<div class="absolute inset-0 batik-pattern opacity-50"></div>
<div class="max-w-container-max mx-auto px-margin-desktop py-16 md:py-24 relative z-10 text-center max-w-3xl">
<div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container rounded-full text-primary font-label-bold text-label-sm border border-indigo-subtle mb-4">
<span class="material-symbols-outlined text-[16px]">edit_note</span>
Layanan Permohonan Informasi Publik
</div>
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary">Permohonan Informasi</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
Isi formulir di bawah ini untuk mengajukan permohonan informasi publik kepada PPID Kecamatan Tarakan Barat.
</p>
</div>
</section>

<section class="max-w-container-max mx-auto px-margin-desktop py-stack-lg grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<div class="lg:col-span-2">
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6 md:p-10">

@if (session('success'))
<div class="mb-8 rounded-xl bg-primary-container/30 border border-primary/30 p-6">
<div class="flex items-center gap-3 mb-2">
<span class="material-symbols-outlined text-primary">check_circle</span>
<h3 class="font-headline-md text-headline-md text-primary">Permohonan Berhasil Terkirim</h3>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mb-4">Terima kasih. Simpan kode tiket berikut untuk memantau status permohonan Anda.</p>
<div class="flex items-center justify-between gap-4 bg-surface-container rounded-lg border border-indigo-subtle px-5 py-4">
<div>
<span class="font-label-md text-label-md text-on-surface-variant">Kode Tiket Anda</span>
<div class="font-headline-sm text-headline-sm text-primary font-bold tracking-wide">{{ session('success') }}</div>
</div>
<a class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors" href="{{ route('ppid.status') }}">
Cek Status <span class="material-symbols-outlined text-[18px]">manage_search</span>
</a>
</div>
</div>
@endif

@if ($errors->any())
<div class="mb-8 rounded-xl bg-error-container text-on-error-container p-4 border border-error/30">
<ul class="list-disc list-inside font-body-md text-body-md space-y-1">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form method="POST" action="{{ route('ppid.permohonan.store') }}" class="space-y-6">
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="nama">Nama Lengkap <span class="text-error">*</span></label>
<input class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="nama" id="nama" value="{{ old('nama') }}" required>
</div>
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="nik">NIK / Nomer Induk Kependudukan <span class="text-error">*</span></label>
<input class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="nik" id="nik" value="{{ old('nik') }}" required maxlength="16">
</div>
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="telepon">Nomor Telepon / WhatsApp <span class="text-error">*</span></label>
<input class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" type="text" name="telepon" id="telepon" value="{{ old('telepon') }}" required>
</div>
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="email">Alamat Email <span class="text-on-surface-variant text-label-sm">(opsional)</span></label>
<input class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" type="email" name="email" id="email" value="{{ old('email') }}">
</div>
</div>
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="alamat">Alamat Lengkap Pemohon <span class="text-error">*</span></label>
<textarea class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" name="alamat" id="alamat" rows="3" required>{{ old('alamat') }}</textarea>
</div>
<div>
<label class="font-label-md text-label-md text-on-surface mb-2 block" for="rincian">Rincian Informasi yang Diminta <span class="text-error">*</span></label>
<textarea class="w-full px-4 py-3 rounded-lg border border-indigo-subtle bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" name="rincian" id="rincian" rows="5" placeholder="Jelaskan informasi, data, atau dokumen publik yang Anda butuhkan..." required>{{ old('rincian') }}</textarea>
</div>
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">info</span>
Bidang permohonan bertanda <span class="text-error font-semibold">*</span> wajib diisi.
</div>
<div class="pt-2">
<button class="inline-flex items-center gap-2 bg-primary text-on-primary px-8 py-3 rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors" type="submit">
Kirim Permohonan <span class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
</form>
</div>
</div>

<aside class="space-y-6">
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6">
<h4 class="font-headline-sm text-headline-sm text-primary mb-4 flex items-center gap-2"><span class="material-symbols-outlined">schedule</span>Waktu Pemrosesan</h4>
<ul class="font-body-md text-body-md text-on-surface-variant space-y-3">
<li class="flex gap-3"><span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">event</span>Berkas diproses maksimal <strong class="text-on-surface">10 hari kerja</strong> sejak permohonan diterima.</li>
<li class="flex gap-3"><span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">extension</span>Dapat diperpanjang <strong class="text-on-surface">7 hari kerja</strong> apabila diperlukan.</li>
</ul>
</div>

<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6">
<h4 class="font-headline-sm text-headline-sm text-primary mb-4 flex items-center gap-2"><span class="material-symbols-outlined">confirmation_number</span>Kode Tiket</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
Setiap permohonan akan diberikan <strong class="text-on-surface">kode tiket</strong> unik setelah berhasil dikirim. Gunakan kode tersebut untuk memantau status permohonan pada halaman
<a class="text-secondary font-semibold hover:underline" href="{{ route('ppid.status') }}">Cek Status</a>.
</p>
</div>

<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-6">
<h4 class="font-headline-sm text-headline-sm text-primary mb-4 flex items-center gap-2"><span class="material-symbols-outlined">gavel</span>Dasar Hukum</h4>
<ul class="font-body-sm text-body-sm text-on-surface-variant list-disc list-inside space-y-2">
<li>Undang-Undang No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</li>
<li>Peraturan PPID Kecamatan Tarakan Barat tentang Pelayanan Informasi Publik.</li>
</ul>
</div>

<div class="bg-primary-container/20 border border-primary/30 rounded-xl p-6">
<h4 class="font-headline-sm text-headline-sm text-primary mb-2 flex items-center gap-2"><span class="material-symbols-outlined">campaign</span>Perhatian</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
Mohon isi data dengan benar dan lengkap agar proses verifikasi permohonan dapat berjalan lancar. Data pemohon hanya digunakan untuk keperluan layanan informasi publik.
</p>
</div>
</aside>
</section>

@endsection