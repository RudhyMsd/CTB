@extends('layouts.public')

@section('title', 'Struktur Organisasi - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<section class="pt-stack-lg mb-stack-lg">
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-4">Struktur Organisasi</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">
Bagan struktur kelembagaan dan hierarki Kecamatan Tarakan Barat.
</p>
</section>

<section class="col-span-4 md:col-span-12 mb-stack-lg">
<div class="max-w-5xl mx-auto rounded-xl overflow-hidden border border-indigo-subtle border-t-[3px] border-t-secondary shadow-sm bg-surface-container-lowest">
<div class="px-6 py-4 border-b border-indigo-subtle bg-surface-container-high/40">
<h2 class="font-headline-lg text-headline-lg text-primary text-center">Struktur Organisasi</h2>
</div>
@if ($struktur = media_url($siteSettings['struktur_organisasi_image'] ?? null))
<div class="p-6 md:p-10">
<img class="w-full object-contain" src="{{ $struktur }}" alt="Struktur Organisasi {{ $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat' }}" style="max-height:600px">
</div>
@else
<div class="p-16 flex flex-col items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[96px] text-primary-fixed-dim mb-4">account_tree</span>
<p class="font-body-md text-body-md">Gambar struktur organisasi belum diunggah.</p>
</div>
@endif
</div>
</section>

<section class="col-span-4 md:col-span-12 mb-stack-lg">
<div class="max-w-6xl mx-auto">
<div class="text-center mb-8">
<h2 class="font-headline-lg text-headline-lg text-primary">Daftar Pejabat</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-2">Pejabat struktural Kecamatan Tarakan Barat.</p>
</div>
@if ($pejabats->isNotEmpty())
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-gutter">
@foreach ($pejabats as $p)
<article class="bg-surface-container-lowest border border-indigo-subtle rounded-xl overflow-hidden shadow-sm hover-lift flex flex-col h-full">
<div class="aspect-[3/4] w-full overflow-hidden bg-surface-container-high" style="aspect-ratio: 3/4">
@if ($p->image)
<img class="w-full h-full object-cover object-top" src="{{ media_url($p->image) }}" alt="{{ $p->nama }}">
@else
<div class="w-full h-full flex items-center justify-center">
<span class="material-symbols-outlined text-[64px] text-primary-fixed-dim">person</span>
</div>
@endif
</div>
<div class="p-4 text-center flex-1 flex flex-col justify-center min-h-[112px]">
<h3 class="font-body-lg text-body-lg text-on-surface font-semibold">{{ $p->nama }}</h3>
<p class="font-label-bold text-label-bold text-primary mt-0.5">{{ $p->jabatan }}</p>
@if ($p->pangkat_golongan)
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5">{{ $p->pangkat_golongan }}</p>
@endif
@if ($p->nip)
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">NIP. {{ $p->nip }}</p>
@endif
</div>
</article>
@endforeach
</div>
@else
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-12 text-center text-on-surface-variant">
<span class="material-symbols-outlined text-[64px] text-primary-fixed-dim mb-2 inline-block">groups</span>
<p class="font-body-md text-body-md">Belum ada data pejabat.</p>
</div>
@endif
</div>
</section>

</div>
@endsection