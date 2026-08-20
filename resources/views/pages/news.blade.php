@extends('layouts.public')

@section('title', 'Berita - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<!-- Page Header -->
<header class="flex flex-col gap-stack-sm max-w-3xl reveal">
<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-primary">Berita &amp; Informasi Publik</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">Kumpulan kabar terbaru, pengumuman resmi, dan liputan kegiatan dari lingkungan Pemerintah Kecamatan Tarakan Barat.</p>
</header>

<!-- Filters & Search Toolbar -->
<form method="GET" action="{{ route('news') }}" class="mt-stack-md flex flex-col md:flex-row justify-between items-start md:items-center gap-stack-md py-stack-sm border-b border-indigo-subtle/50 pb-stack-md">
<!-- Category Filters -->
<div class="flex flex-wrap items-center gap-2">
<a class="font-label-sm text-label-sm px-4 py-2 rounded-full {{ ! request('kategori') ? 'bg-primary text-on-primary border border-primary' : 'bg-surface-container-lowest text-on-surface-variant border border-indigo-subtle hover:border-secondary hover:text-secondary' }} transition-all shadow-sm" href="{{ route('news', ['q' => request('q')]) }}">
                    Semua Berita
                </a>
@foreach ($categories as $cat)
<a class="font-label-sm text-label-sm px-4 py-2 rounded-full {{ request('kategori') === $cat ? 'bg-primary text-on-primary border border-primary' : 'bg-surface-container-lowest text-on-surface-variant border border-indigo-subtle hover:border-secondary hover:text-secondary' }} transition-all" href="{{ route('news', ['kategori' => $cat, 'q' => request('q')]) }}">
                    {{ $cat }}
                </a>
@endforeach
</div>
<!-- Search Bar -->
<div class="flex gap-2 w-full md:w-auto min-w-[280px]">
<div class="relative flex-1">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined icon-stroke text-on-surface-variant">search</span>
</div>
<input name="q" value="{{ request('q') }}" class="w-full pl-10 pr-4 py-2.5 bg-surface-container-lowest border border-indigo-subtle rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all placeholder:text-outline-variant" placeholder="Cari berita atau pengumuman..." type="text"/>
</div>
<button type="submit" class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-bold text-label-bold hover:bg-primary-container transition-colors">Cari</button>
</div>
</form>

@if ($featured)
<!-- Featured News (Bento-style Asymmetric Layout) -->
<section class="mt-stack-md grid grid-cols-1 lg:grid-cols-12 gap-0 rounded-2xl overflow-hidden bg-surface-container-lowest border border-indigo-subtle transition-all duration-300 hover:shadow-[0_4px_12px_rgba(0,32,69,0.04)] group">
<!-- Featured Image Area -->
<div class="lg:col-span-8 relative h-64 sm:h-80 lg:h-[480px] overflow-hidden bg-surface-variant">
@if ($img = media_url($featured->thumbnail))
<div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-105" style="background-image: url('{{ $img }}')"></div>
@else
<div class="absolute inset-0 bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[96px] text-primary-fixed-dim">image</span>
</div>
@endif
<div class="absolute top-6 left-6 z-10 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1.5 rounded-full border border-indigo-subtle flex items-center gap-2 shadow-sm">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Sorotan Utama</span>
</div>
</div>
<!-- Featured Content Area -->
<div class="lg:col-span-4 p-6 lg:p-8 flex flex-col justify-center border-t lg:border-t-0 lg:border-l border-indigo-subtle bg-surface-container-lowest relative overflow-hidden">
<div class="flex flex-col gap-stack-md z-10">
<div class="flex items-center gap-3 text-on-surface-variant">
@if ($featured->category)
<span class="font-label-sm text-label-sm bg-surface-container py-1 px-2 rounded text-primary-container">{{ $featured->category }}</span>
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
@endif
<span class="font-label-sm text-label-sm">{{ $featured->created_at->locale('id')->translatedFormat('d F Y') }}</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-primary leading-tight group-hover:text-secondary transition-colors duration-200">
<a href="{{ route('news.detail', $featured->slug) }}">{{ $featured->title }}</a>
</h2>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">{{ $featured->excerpt }}</p>
<div class="pt-stack-sm">
<a class="inline-flex items-center gap-2 font-label-bold text-label-bold text-secondary hover:text-on-secondary-container transition-colors" href="{{ route('news.detail', $featured->slug) }}">
                            Baca Selengkapnya
                            <span class="material-symbols-outlined icon-stroke text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</div>
</section>
@endif

<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter mt-stack-lg">
@forelse ($items as $item)
<article class="bg-surface-container-lowest rounded-2xl border border-indigo-subtle overflow-hidden flex flex-col group transition-all duration-300 hover:shadow-[0_4px_12px_rgba(0,32,69,0.04)] hover:-translate-y-1 relative">
<!-- Top Accent Line -->
<div class="absolute top-0 left-0 w-full h-[3px] bg-secondary opacity-0 group-hover:opacity-100 transition-opacity z-10"></div>
<a href="{{ route('news.detail', $item->slug) }}" class="flex flex-col flex-grow">
<div class="relative aspect-video overflow-hidden bg-surface-variant">
@if ($img = media_url($item->thumbnail))
<img class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105" src="{{ $img }}" alt="{{ $item->title }}">
@else
<div class="w-full h-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">image</span>
</div>
@endif
@if ($item->category)
<div class="absolute top-4 left-4 bg-surface-container-lowest/90 backdrop-blur-sm px-2 py-1 rounded border border-indigo-subtle/50">
<span class="font-label-sm text-label-sm text-secondary">{{ $item->category }}</span>
</div>
@endif
</div>
<div class="p-6 flex flex-col flex-grow gap-stack-sm">
<div class="font-label-sm text-label-sm text-outline flex items-center gap-2">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
                        {{ $item->created_at->locale('id')->translatedFormat('d F Y') }}
                    </div>
<h3 class="font-headline-md text-headline-md text-primary line-clamp-2 group-hover:text-secondary transition-colors">
                        {{ $item->title }}
                    </h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3 mt-1 flex-grow">
                        {{ $item->excerpt }}
                    </p>
</div>
</a>
</article>
@empty
<p class="md:col-span-3 font-body-md text-body-md text-on-surface-variant">Tidak ada berita yang cocok dengan pencarian.</p>
@endforelse
</section>

</div>
@endsection
