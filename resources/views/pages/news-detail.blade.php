@extends('layouts.public')

@section('title', ($item->title ?? 'Berita').' - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<!-- Breadcrumbs -->
<nav class="mb-stack-md flex text-on-surface-variant text-label-sm font-label-sm items-center gap-2 pt-stack-lg">
<a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="{{ route('news') }}">Berita</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-primary font-medium line-clamp-1">{{ $item->title }}</span>
</nav>

<article class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl overflow-hidden">
<!-- Header -->
<header class="p-6 md:p-10 border-b border-indigo-subtle">
<div class="flex flex-wrap items-center gap-3 mb-4 text-on-surface-variant">
@if ($item->category)
<span class="font-label-sm text-label-sm bg-surface-container py-1 px-2.5 rounded-full text-primary-container">{{ $item->category }}</span>
@endif
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
<span class="font-label-sm text-label-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
                    {{ $item->created_at->locale('id')->translatedFormat('l, d F Y') }}
</span>
@if ($item->author)
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
<span class="font-label-sm text-label-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">person</span>
                    {{ $item->author->name }}
</span>
@endif
</div>
<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-primary leading-tight">{{ $item->title }}</h1>
@if ($item->excerpt)
<p class="font-body-lg text-body-lg text-on-surface-variant mt-4 max-w-3xl">{{ $item->excerpt }}</p>
@endif
</header>

@if ($img = media_url($item->thumbnail))
<div class="px-6 md:px-10 pt-6">
<div class="rounded-xl overflow-hidden relative aspect-video bg-surface-variant">
<img class="w-full h-full object-cover" src="{{ $img }}" alt="{{ $item->title }}">
</div>
</div>
@endif

<!-- Content -->
<div class="p-6 md:p-10">
<div class="prose prose-slate max-w-none font-body-md text-body-md text-on-surface-variant">
{!! nl2br(e($item->content)) !!}
</div>

<div class="mt-10 pt-6 border-t border-indigo-subtle flex items-center justify-between flex-wrap gap-4">
<a href="{{ route('news') }}" class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-fixed-dim transition-colors">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Kembali ke Berita
</a>
<a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-secondary-fixed-dim transition-colors">
                    Beranda
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</article>

</div>
@endsection
