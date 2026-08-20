@extends('layouts.public')

@section('title', 'Daftar Kelurahan - '.($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))

@section('content')

<div class="max-w-container-max mx-auto px-margin-desktop">
<section class="mb-stack-lg">
<div class="relative rounded-xl overflow-hidden p-8 bg-surface-container border border-indigo-subtle">
<div>
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-4">Daftar Kelurahan</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">
Kelurahan yang berada dalam wilayah Kecamatan Tarakan Barat beserta informasi kontak.
</p>
</div>
</div>
</section>

<section class="col-span-4 md:col-span-12 mb-stack-lg">
@forelse ($kelurahan as $kel)
<div class="flex flex-col md:flex-row gap-gutter bg-surface-container-lowest border border-indigo-subtle rounded-xl shadow-sm overflow-hidden mb-stack-md">
<div class="md:w-64 md:shrink-0 h-48 md:h-auto relative">
@if ($img = media_url($kel->image))
<img class="w-full h-full object-cover" src="{{ $img }}" alt="{{ $kel->name }}">
@else
<div class="w-full h-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[64px] text-primary-fixed-dim">location_city</span>
</div>
@endif
</div>
<div class="p-6 flex flex-col justify-center flex-1">
<h2 class="font-headline-md text-headline-md text-primary mb-2">{{ $kel->name }}</h2>
@if ($kel->description)
<p class="font-body-md text-body-md text-on-surface-variant mb-4">{{ $kel->description }}</p>
@endif
<div class="space-y-2">
@if ($kel->address)
<p class="flex items-start gap-2 text-body-sm text-on-surface-variant"><span class="material-symbols-outlined text-[18px] mt-0.5">location_on</span>{{ $kel->address }}</p>
@endif
@if ($kel->phone)
<p class="flex items-center gap-2 text-body-sm text-on-surface-variant"><span class="material-symbols-outlined text-[18px]">call</span>{{ $kel->phone }}</p>
@endif
@if ($kel->email)
<p class="flex items-center gap-2 text-body-sm text-on-surface-variant"><span class="material-symbols-outlined text-[18px]">mail</span>{{ $kel->email }}</p>
@endif
</div>
</div>
</div>
@empty
<div class="bg-surface-container-lowest border border-indigo-subtle rounded-xl p-8 text-center text-on-surface-variant">Belum ada data kelurahan.</div>
@endforelse
</section>

</div>
@endsection