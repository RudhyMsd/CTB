@extends('layouts.admin')

@section('title', 'Pengaturan Website - Kecamatan Tarakan Barat')

@section('content')

<div class="flex items-center justify-between mb-stack-lg">
<div>
<h1 class="font-headline-md text-headline-md text-primary mb-1">Pengaturan Website</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kelola informasi publik dan konfigurasi situs web kecamatan.</p>
</div>
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="mb-stack-md p-stack-md rounded-lg bg-status-error/10 text-status-error border border-status-error/20">
<ul class="list-disc pl-4 space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm max-w-3xl">
@csrf
@method('PUT')

<div class="px-6 py-4 border-b border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Identitas Website</h3>
</div>
<div class="p-6 space-y-stack-lg">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Nama Website <span class="text-status-error">*</span></label>
<input name="site_name" type="text" value="{{ old('site_name', $settings['site_name'] ?? 'Kecamatan Tarakan Barat') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Tagline</label>
<input name="tagline" type="text" value="{{ old('tagline', $settings['tagline'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
</div>

<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Deskripsi Singkat (Footer)</label>
<textarea name="description" rows="3" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('description', $settings['description'] ?? '') }}</textarea>
</div>

@include('admin.partials.media-field', [
    'field' => 'logo',
    'label' => 'Logo Website',
    'value' => $settings['logo'] ?? null,
    'help' => 'Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Statistik Wilayah (Beranda)</h3>
</div>
<div class="p-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Jumlah Penduduk</label>
<input name="jumlah_penduduk" type="number" min="0" value="{{ old('jumlah_penduduk', $settings['jumlah_penduduk'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Jumlah Kepala Keluarga (KK)</label>
<input name="jumlah_kk" type="number" min="0" value="{{ old('jumlah_kk', $settings['jumlah_kk'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Jumlah Kelurahan</label>
<input name="jumlah_kelurahan" type="number" min="0" value="{{ old('jumlah_kelurahan', $settings['jumlah_kelurahan'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Jumlah Rukun Tetangga (RT)</label>
<input name="jumlah_rt" type="number" min="0" value="{{ old('jumlah_rt', $settings['jumlah_rt'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
</div>
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Sambutan Camat (Beranda)</h3>
</div>
<div class="p-6 space-y-stack-lg">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Nama Camat</label>
<input name="camat_name" type="text" value="{{ old('camat_name', $settings['camat_name'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="mis: Bpk. [Nama Camat], M.Si">
</div>
@include('admin.partials.media-field', [
    'field' => 'camat_photo',
    'label' => 'Foto Camat',
    'value' => $settings['camat_photo'] ?? null,
    'help' => 'Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Kutipan Sambutan</label>
<textarea name="sambutan_quote" rows="2" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('sambutan_quote', $settings['sambutan_quote'] ?? '') }}</textarea>
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Teks Sambutan</label>
<textarea name="sambutan_text" rows="6" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('sambutan_text', $settings['sambutan_text'] ?? '') }}</textarea>
</div>
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Tentang Kami</h3>
</div>
<div class="p-6 space-y-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Deskripsi Profil (Halaman Tentang Kami)</label>
<textarea name="profil_description" rows="5" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('profil_description', $settings['profil_description'] ?? '') }}</textarea>
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Visi</label>
<textarea name="visi" rows="3" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('visi', $settings['visi'] ?? '') }}</textarea>
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Misi</label>
<textarea name="misi" rows="6" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Tulis satu poin misi per baris.">{{ old('misi', $settings['misi'] ?? '') }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
@include('admin.partials.media-field', [
    'field' => 'about_office_image',
    'label' => 'Gambar Gedung Kantor',
    'value' => $settings['about_office_image'] ?? null,
    'help' => 'Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])
</div>
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Statistik Pengaduan (Beranda)</h3>
</div>
<div class="p-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Tahun</label>
<input name="stat_tahun" type="text" maxlength="4" value="{{ old('stat_tahun', $settings['stat_tahun'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="2026">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Total Laporan Masuk</label>
<input name="stat_laporan_masuk" type="number" min="0" value="{{ old('stat_laporan_masuk', $settings['stat_laporan_masuk'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Selesai Ditindaklanjuti</label>
<input name="stat_laporan_selesai" type="number" min="0" value="{{ old('stat_laporan_selesai', $settings['stat_laporan_selesai'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Dalam Proses</label>
<input name="stat_laporan_proses" type="number" min="0" value="{{ old('stat_laporan_proses', $settings['stat_laporan_proses'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
</div>
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Informasi Kontak</h3>
</div>
<div class="p-6 space-y-stack-lg">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Email Resmi</label>
<input name="email" type="email" value="{{ old('email', $settings['email'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Nomor Telepon</label>
<input name="phone" type="text" value="{{ old('phone', $settings['phone'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
</div>

<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Alamat Lengkap</label>
<textarea name="address" rows="2" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('address', $settings['address'] ?? '') }}</textarea>
</div>

<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Google Maps Embed URL</label>
<input name="maps_url" type="url" value="{{ old('maps_url', $settings['maps_url'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary font-data-mono focus:border-transparent">
</div>
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Jam Operasional &amp; Gambar Halaman PPID</h3>
</div>
<div class="p-6 space-y-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Jam Operasional</label>
<input name="jam_operasional" type="text" value="{{ old('jam_operasional', $settings['jam_operasional'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="mis: Senin - Jumat, 08:00 - 15:00 WITA">
</div>
@include('admin.partials.media-field', [
    'field' => 'ppid_struktur_image',
    'label' => 'Gambar Struktur Kecamatan (Profil PPID)',
    'value' => $settings['ppid_struktur_image'] ?? null,
    'help' => 'Tampil di atas deskripsi pada halaman Profil PPID. Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Halaman Struktur Organisasi</h3>
</div>
<div class="p-6 space-y-stack-lg">
@include('admin.partials.media-field', [
    'field' => 'struktur_organisasi_image',
    'label' => 'Gambar Struktur Organisasi',
    'value' => $settings['struktur_organisasi_image'] ?? null,
    'help' => 'Tampil pada halaman Struktur Organisasi. Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])
</div>

<div class="px-6 py-4 border-y border-border-subtle bg-surface-container-high/30">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Halaman SP4N-LAPOR!</h3>
</div>
<div class="p-6 space-y-stack-lg">
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Judul Utama (Hero)</label>
<input name="sp4n_title" type="text" value="{{ old('sp4n_title', $settings['sp4n_title'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Subjudul (Hero)</label>
<input name="sp4n_subtitle" type="text" value="{{ old('sp4n_subtitle', $settings['sp4n_subtitle'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Deskripsi (Hero)</label>
<textarea name="sp4n_description" rows="3" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('sp4n_description', $settings['sp4n_description'] ?? '') }}</textarea>
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Judul Penjelasan (Apa itu SP4N)</label>
<input name="sp4n_intro_title" type="text" value="{{ old('sp4n_intro_title', $settings['sp4n_intro_title'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">Teks Penjelasan</label>
<textarea name="sp4n_intro_text" rows="4" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Tulis satu paragraf per baris.">{{ old('sp4n_intro_text', $settings['sp4n_intro_text'] ?? '') }}</textarea>
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">URL Tombol Lapor (link ke lapor.go.id)</label>
<input name="sp4n_lapor_url" type="url" value="{{ old('sp4n_lapor_url', $settings['sp4n_lapor_url'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
</div>
<div class="space-y-2">
<label class="block font-label-bold text-label-bold text-on-surface">URL Google Form Pengaduan (halaman Hubungi Kami)</label>
<input name="google_form_url" type="url" value="{{ old('google_form_url', $settings['google_form_url'] ?? '') }}" class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="https://forms.gle/...">
</div>
@include('admin.partials.media-field', [
    'field' => 'sp4n_hero_image',
    'label' => 'Gambar Hero (Halaman SP4N)',
    'value' => $settings['sp4n_hero_image'] ?? null,
    'help' => 'Format: JPG, PNG, WebP, atau GIF. Maksimal 30 MB.',
])
</div>

<div class="px-6 py-4 border-t border-border-subtle flex items-center gap-3">
<button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">save</span>
Simpan Perubahan
</button>
<a href="{{ route('admin.settings') }}" class="px-4 py-2 border border-border-subtle text-on-surface-variant font-label-bold text-label-bold hover:bg-surface-container rounded-lg transition-colors">Batal</a>
</div>

</form>

@endsection