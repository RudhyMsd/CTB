<footer class="bg-primary w-full relative overflow-hidden">

    {{-- Top accent hairline --}}
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-secondary/70 to-transparent"></div>

    {{-- Soft glow accent --}}
    <div class="absolute -top-24 -right-16 w-96 h-96 rounded-full bg-primary-tint/30 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -bottom-32 -left-16 w-96 h-96 rounded-full bg-secondary/15 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-10 px-4 lg:px-margin-desktop py-12 lg:py-16 max-w-container-max mx-auto">

        <div class="col-span-1 md:col-span-5">
            <div class="flex items-center gap-3 mb-4">
                @if ($logoUrl = media_url($siteSettings['logo'] ?? null))
                    <img src="{{ $logoUrl }}" alt="" class="w-12 h-12 object-contain rounded-xl bg-white/10 p-1">
                @endif
                <div class="font-display-lg text-headline-md text-on-primary">{{ $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat' }}</div>
            </div>
            <p class="font-body-md text-body-md text-on-primary/75 max-w-md mb-6 leading-relaxed">
                {{ $siteSettings['description'] }}
            </p>
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-label-sm text-on-primary/90">
                <span class="material-symbols-outlined text-[16px] text-secondary-fixed">verified</span>
                Sistem Informasi Resmi Pemerintah Kota Tarakan
            </div>
        </div>

        <div class="col-span-1 md:col-span-3">
            <h4 class="font-headline-md text-headline-sm text-on-primary mb-4">Tautan</h4>
            <ul class="space-y-2.5 font-body-md text-body-md text-on-primary/75 text-sm">
                <li><a href="{{ route('about') }}" class="hover:text-white transition-colors inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">arrow_forward</span>Tentang Kami</a></li>
                <li><a href="{{ route('services') }}" class="hover:text-white transition-colors inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">arrow_forward</span>Layanan Publik</a></li>
                <li><a href="{{ route('ppid.documents') }}" class="hover:text-white transition-colors inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">arrow_forward</span>Dokumen Publik</a></li>
                <li><a href="{{ route('news') }}" class="hover:text-white transition-colors inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">arrow_forward</span>Berita Terbaru</a></li>
                <li><a href="{{ route('sp4n') }}" class="hover:text-white transition-colors inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary-fixed">arrow_forward</span>SP4N-LAPOR!</a></li>
            </ul>
        </div>

        <div class="col-span-1 md:col-span-4">
            <h4 class="font-headline-md text-headline-sm text-on-primary mb-4">Kontak &amp; Lokasi</h4>
            <ul class="space-y-3 font-body-md text-body-md text-on-primary/75 text-sm mb-5">
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] mt-0.5 text-secondary-fixed">location_on</span>
                    <span>{{ $siteSettings['address'] }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[18px] text-secondary-fixed">phone</span>
                    <span>{{ $siteSettings['phone'] }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[18px] text-secondary-fixed">mail</span>
                    <a href="mailto:{{ $siteSettings['email'] }}" class="hover:text-white transition-colors">{{ $siteSettings['email'] }}</a>
                </li>
            </ul>
            @if ($maps = $siteSettings['maps_url'] ?? null)
                <div class="rounded-2xl overflow-hidden border border-on-primary/20 shadow-card">
                    <iframe
                        title="Lokasi {{ $siteSettings['site_name'] ?? '' }}"
                        src="{{ $maps }}"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin"
                        class="w-full h-44 border-0"
                    ></iframe>
                </div>
            @endif
        </div>

    </div>

    {{-- Bottom bar --}}
    <div class="relative z-10 border-t border-on-primary/15">
        <div class="max-w-container-max mx-auto px-4 lg:px-margin-desktop py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-label-sm text-on-primary/60">
            <div>© {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat' }}. Seluruh hak cipta dilindungi.</div>
            <div class="inline-flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px]">public</span>
                Dikelola oleh PPID Kecamatan Tarakan Barat
            </div>
        </div>
    </div>

</footer>