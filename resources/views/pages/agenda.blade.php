@extends('layouts.public')

@section('title', 'Agenda Kegiatan - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<header class="flex flex-col gap-stack-sm max-w-3xl mb-stack-lg reveal">
<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-primary">Agenda Kegiatan</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">Jadwal kegiatan dan even resmi yang akan dilaksanakan oleh Pemerintah Kecamatan Tarakan Barat.</p>
</header>

@forelse ($items as $index => $item)
<article class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row gap-6 items-start hover:shadow-[0_4px_12px_rgba(0,32,69,0.04)] transition-all duration-300 {{ $index > 0 ? 'mt-gutter' : '' }}">
<!-- Date block -->
<div class="shrink-0 w-full sm:w-24 text-center bg-surface-variant rounded-xl py-4 px-3">
<div class="font-display-lg text-display-lg text-primary leading-none" style="font-size: 2.25rem;">{{ $item->event_date->format('d') }}</div>
<div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mt-1">{{ $item->event_date->locale('id')->translatedFormat('M Y') }}</div>
</div>
<!-- Content -->
<div class="flex-1">
<h2 class="font-headline-md text-headline-md text-primary flex items-start gap-2">
<span class="material-symbols-outlined text-secondary">event</span>
                        {{ $item->title }}
                    </h2>
<div class="flex flex-wrap items-center gap-4 mt-2 font-label-sm text-label-sm text-on-surface-variant">
@if ($item->location)
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">location_on</span>{{ $item->location }}</span>
@endif
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">schedule</span>{{ $item->event_date->locale('id')->translatedFormat('l, d F Y \p\u\k\u\l H:i') }}</span>
</div>
@if ($item->description)
<p class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed">{{ $item->description }}</p>
@endif
</div>
</article>
@empty
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-2xl p-10 text-center">
<span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">event_available</span>
<p class="font-body-md text-body-md text-on-surface-variant mt-4">Belum ada agenda kegiatan untuk saat ini. Silakan kembali lagi nanti.</p>
</div>
@endforelse

</div>
@endsection