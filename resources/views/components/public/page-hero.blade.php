@props([
    'eyebrow' => 'Informasi',
    'title' => '',
    'subtitle' => '',
    'icon' => 'info',
    'crumb' => '',
])

<section class="relative overflow-hidden bg-primary pattern-hero text-on-primary rounded-b-[2rem] lg:rounded-b-[3.5rem]">
    <div class="ctb-blob-b absolute -top-24 right-0 w-80 h-80 bg-secondary/25 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="ctb-blob-a absolute -bottom-24 -left-16 w-80 h-80 bg-primary-tint/40 rounded-full blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 lg:px-margin-desktop max-w-container-max mx-auto py-14 lg:py-20 hero-stagger">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 ring-1 ring-white/20 -rotate-1 mb-6 w-max">
            <span class="material-symbols-outlined text-[16px] text-secondary-fixed">{{ $icon }}</span>
            <span class="font-label-sm text-label-sm text-on-primary/90 uppercase tracking-wider">{{ $eyebrow }}</span>
        </div>

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div>
                <h1 class="font-display-lg-mobile lg:font-display-lg text-display-lg-mobile lg:text-display-lg text-on-primary leading-[1.05] tracking-tight">
                    {!! $title !!}
                </h1>
                @if ($subtitle)
                    <p class="font-body-lg text-body-lg text-on-primary/75 mt-4 max-w-2xl leading-relaxed">{{ $subtitle }}</p>
                @endif
            </div>

            @if ($crumb)
                <nav class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur px-4 py-2 ring-1 ring-white/20 text-label-sm text-on-primary/80 w-max shrink-0">
                    <a href="{{ route('home') }}" class="hover:text-secondary-fixed transition-colors">Beranda</a>
                    <span class="material-symbols-outlined text-[16px] text-on-primary/50">chevron_right</span>
                    <span class="text-secondary-fixed">{{ $crumb }}</span>
                </nav>
            @endif
        </div>
    </div>
</section>
