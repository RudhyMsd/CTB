<footer class="bg-primary w-full relative">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter px-margin-desktop py-stack-lg max-w-container-max mx-auto overflow-hidden relative z-10">
        <div class="col-span-1 md:col-span-6">
            <div class="font-display-lg text-headline-lg text-on-primary mb-4">{{ $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat' }}</div>
            <p class="font-body-md text-body-md text-on-primary/80 max-w-md mb-6">{{ $siteSettings['description'] }}</p>
            <div class="font-body-md text-body-md text-on-primary/60 text-sm">© {{ date('Y') }} {{ $siteSettings['site_name'] }}. Seluruh Hak Cipta Dilindungi.</div>
        </div>
        <div class="col-span-1 md:col-span-3">
            <h4 class="font-label-bold text-label-bold text-on-primary mb-4 uppercase tracking-wider">Kontak</h4>
            <ul class="space-y-3 font-body-md text-body-md text-on-primary/80 text-sm">
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] mt-0.5">location_on</span><span>{{ $siteSettings['address'] }}</span></li>
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">phone</span><span>{{ $siteSettings['phone'] }}</span></li>
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">mail</span><span>{{ $siteSettings['email'] }}</span></li>
            </ul>
        </div>
        <div class="col-span-1 md:col-span-3">
            <h4 class="font-label-bold text-label-bold text-on-primary mb-4 uppercase tracking-wider">Lokasi Kantor</h4>
            @if ($maps = $siteSettings['maps_url'] ?? null)
            <div class="rounded-lg overflow-hidden border border-on-primary/20">
                <iframe title="Lokasi {{ $siteSettings['site_name'] ?? '' }}" src="{{ $maps }}" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin" class="w-full h-40 border-0"></iframe>
            </div>
            @endif
        </div>
    </div>
</footer>