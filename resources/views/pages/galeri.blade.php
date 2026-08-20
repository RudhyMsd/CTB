@extends('layouts.public')

@section('title', 'Galeri Foto - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<header class="flex flex-col gap-stack-sm max-w-3xl reveal">
<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-primary">Galeri Foto</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">Dokumentasi kegiatan dan momen dari berbagai program serta agenda Pemerintah Kecamatan Tarakan Barat.</p>
</header>

<!-- Category Filters -->
<div class="flex flex-wrap items-center gap-2 mt-stack-md pb-stack-md border-b border-indigo-subtle/50">
<a class="font-label-sm text-label-sm px-4 py-2 rounded-full {{ ! request('kategori') ? 'bg-primary text-on-primary border border-primary' : 'bg-surface-container-lowest text-on-surface-variant border border-indigo-subtle hover:border-secondary hover:text-secondary' }} transition-all shadow-sm" href="{{ route('galeri') }}">
                Semua
            </a>
@foreach ($categories as $cat)
<a class="font-label-sm text-label-sm px-4 py-2 rounded-full {{ request('kategori') === $cat ? 'bg-primary text-on-primary border border-primary' : 'bg-surface-container-lowest text-on-surface-variant border border-indigo-subtle hover:border-secondary hover:text-secondary' }} transition-all" href="{{ route('galeri', ['kategori' => $cat]) }}">
                {{ $cat }}
            </a>
@endforeach
</div>

<!-- Gallery Grid -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter mt-stack-lg">
@forelse ($items as $item)
<figure class="group relative rounded-2xl overflow-hidden bg-surface-container-lowest border border-indigo-subtle aspect-square">
@if ($img = media_url($item->image))
<a href="{{ $img }}" target="_blank" rel="noopener" class="block w-full h-full">
<img class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105" loading="lazy" src="{{ $img }}" alt="{{ $item->title }}">
</a>
@else
<div class="w-full h-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">photo</span>
</div>
@endif
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-5">
<div>
@if ($item->category)
<span class="font-label-sm text-label-sm bg-surface-tint text-on-primary px-2 py-0.5 rounded uppercase tracking-wider">{{ $item->category }}</span>
@endif
@if ($item->title)
<h3 class="font-label-bold text-label-bold text-white mt-2">{{ $item->title }}</h3>
@endif
@if ($item->caption)
<p class="font-body-md text-body-md text-white/90 line-clamp-2 mt-1">{{ $item->caption }}</p>
@endif
</div>
</div>
</figure>
@empty
<div class="sm:col-span-2 lg:col-span-3 bg-surface-container-lowest border border-indigo-subtle rounded-2xl p-10 text-center">
<span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">photo_library</span>
<p class="font-body-md text-body-md text-on-surface-variant mt-4">Belum ada galeri untuk ditampilkan.</p>
</div>
@endforelse
</section>

</div>
@endsection