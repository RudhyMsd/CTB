<header x-data="{ open: false }" class="fixed top-0 left-0 w-full z-50">

    <nav class="bg-surface/90 backdrop-blur-xl w-full border-b-2 border-primary/10 shadow-sm">

        <div class="flex items-center h-16 lg:h-[72px] px-4 lg:px-margin-desktop max-w-container-max mx-auto">

            {{-- Logo --}}
            <a
                href="{{ route('home') }}"
                class="font-display-lg text-lg lg:text-headline-md font-bold text-primary flex items-center gap-2 min-w-0"
            >
                @if ($logoUrl = media_url($siteSettings['logo'] ?? null))
                    <img
                        src="{{ $logoUrl }}"
                        alt="{{ $siteSettings['site_name'] ?? '' }}"
                        class="w-auto shrink-0 object-contain"
                        style="height:50px"
                    >
                @else
                    <span
                        class="material-symbols-outlined shrink-0"
                        data-icon="account_balance"
                    >account_balance</span>
                @endif

                <span class="flex flex-col justify-center leading-tight">
                    @php $name = $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'; [$firstName, $restName] = $parts = preg_split('/\s+/', $name, 2) + [1 => '']; @endphp
                    <span class="font-label-bold text-label-bold">{{ $firstName }}</span>
                    <span class="text-sm lg:text-base font-label-bold">{{ ($restName ?? '') ?: $name }}</span>
</span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center gap-4" style="margin-left:auto">

                <a
                    href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }} pb-1 font-label-bold text-label-bold transition-colors"
                >
                    Beranda
                </a>

                <div class="relative" x-data="{ profilOpen: false }" @mouseenter="profilOpen = true" @mouseleave="profilOpen = false">
<button type="button" class="pb-1 font-label-bold text-label-bold transition-colors flex items-center gap-1 {{ request()->routeIs('about','visiMisi','struktur.organisasi','kelurahan') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}" :aria-expanded="profilOpen.toString()">
Profil
<span class="material-symbols-outlined text-[18px]" :style="profilOpen ? 'transform: rotate(180deg)' : ''">expand_more</span>
</button>
<div x-show="profilOpen" x-transition x-cloak class="absolute left-0 top-full pt-2 w-52">
<div class="bg-surface shadow-lg rounded-xl border border-indigo-subtle p-2 space-y-1">
<a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('about') ? 'text-primary bg-primary/5' : '' }}">Tentang Kami</a>
<a href="{{ route('visiMisi') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('visiMisi') ? 'text-primary bg-primary/5' : '' }}">Visi &amp; Misi</a>
<a href="{{ route('struktur.organisasi') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('struktur.organisasi') ? 'text-primary bg-primary/5' : '' }}">Struktur Organisasi</a>
<a href="{{ route('kelurahan') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('kelurahan') ? 'text-primary bg-primary/5' : '' }}">Daftar Kelurahan</a>
</div>
</div>
</div>

                <div class="relative" x-data="{ layananOpen: false }" @mouseenter="layananOpen = true" @mouseleave="layananOpen = false">
<button type="button" class="pb-1 font-label-bold text-label-bold transition-colors flex items-center gap-1 {{ request()->routeIs('services','service.detail','formulir') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}" :aria-expanded="layananOpen.toString()">
Layanan
<span class="material-symbols-outlined text-[18px]" :style="layananOpen ? 'transform: rotate(180deg)' : ''">expand_more</span>
</button>
<div x-show="layananOpen" x-transition x-cloak class="absolute left-0 top-full pt-2 w-52">
<div class="bg-surface shadow-lg rounded-xl border border-indigo-subtle p-2 space-y-1">
<a href="{{ route('services') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('services','service.detail') ? 'text-primary bg-primary/5' : '' }}">Info Layanan</a>
<a href="{{ route('formulir') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('formulir') ? 'text-primary bg-primary/5' : '' }}">Download Formulir</a>
</div>
</div>
</div>

                <div class="relative" x-data="{ infoOpen: false }" @mouseenter="infoOpen = true" @mouseleave="infoOpen = false">
                    <button
                        type="button"
                        class="pb-1 font-label-bold text-label-bold transition-colors flex items-center gap-1 {{ request()->routeIs('news','news.detail','agenda','galeri') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                        :aria-expanded="infoOpen.toString()"
                    >
                        Informasi
                        <span class="material-symbols-outlined text-[18px]" :style="infoOpen ? 'transform: rotate(180deg)' : ''">expand_more</span>
                    </button>
                    <div
                        x-show="infoOpen"
                        x-transition
                        x-cloak
                        class="absolute left-0 top-full pt-2 w-48"
                    >
                        <div class="bg-surface shadow-lg rounded-xl border border-indigo-subtle p-2 space-y-1">
                            <a href="{{ route('news') }}"
                               class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('news','news.detail') ? 'text-primary bg-primary/5' : '' }}">
                                Berita
                            </a>
                            <a href="{{ route('agenda') }}"
                               class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('agenda') ? 'text-primary bg-primary/5' : '' }}">
                                Agenda
                            </a>
                            <a href="{{ route('galeri') }}"
                               class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('galeri') ? 'text-primary bg-primary/5' : '' }}">
                                Galeri
                            </a>
                        </div>
                    </div>
                </div>

                <div class="relative" x-data="{ ppidOpen: false }" @mouseenter="ppidOpen = true" @mouseleave="ppidOpen = false">
<button type="button" class="pb-1 font-label-bold text-label-bold transition-colors flex items-center gap-1 {{ request()->routeIs('ppid','ppid.documents','ppid.profil','ppid.permohonan','ppid.status') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}" :aria-expanded="ppidOpen.toString()">
PPID
<span class="material-symbols-outlined text-[18px]" :style="ppidOpen ? 'transform: rotate(180deg)' : ''">expand_more</span>
</button>
<div x-show="ppidOpen" x-transition x-cloak class="absolute left-0 top-full pt-2 w-56">
<div class="bg-surface shadow-lg rounded-xl border border-indigo-subtle p-2 space-y-1">
<a href="{{ route('ppid.profil') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.profil') ? 'text-primary bg-primary/5' : '' }}">Profil PPID</a>
<a href="{{ route('ppid.documents') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.documents') ? 'text-primary bg-primary/5' : '' }}">Dokumen Publik</a>
<div class="my-1 border-t border-indigo-subtle"></div>
<a href="{{ route('ppid.permohonan') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.permohonan') ? 'text-primary bg-primary/5' : '' }}">Permohonan Info</a>
<a href="{{ route('ppid.status') }}" class="block px-3 py-2 rounded-lg font-label-bold text-label-bold text-on-surface-variant hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.status') ? 'text-primary bg-primary/5' : '' }}">Cek Status</a>
</div>
</div>
</div>

                <a
                    href="{{ route('sp4n') }}"
                    class="{{ request()->routeIs('sp4n') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }} pb-1 font-label-bold text-label-bold transition-colors"
                >
                    SP4N-LAPOR!
                </a>

                <a
                    href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }} pb-1 font-label-bold text-label-bold transition-colors"
                >
                    Hubungi Kami
                </a>

            </div>

            {{-- Action / Mobile Menu --}}
            <div class="flex items-center gap-2 ml-3 shrink-0">

                {{-- Mobile Menu Button --}}
                <button
                    type="button"
                    @click="open = !open"
                    class="lg:hidden flex items-center justify-center w-10 h-10 rounded-lg text-primary hover:bg-primary/10 transition-colors"
                    aria-label="Buka menu"
                    :aria-expanded="open.toString()"
                >
                    <span
                        class="material-symbols-outlined"
                        x-text="open ? 'close' : 'menu'"
                    >menu</span>
                </button>

            </div>

        </div>

        {{-- Mobile Navigation --}}
        <div
            x-show="open"
            x-transition
            x-cloak
            class="lg:hidden border-t border-primary/10 bg-surface shadow-lg"
        >
            <div class="px-4 py-4 flex flex-col gap-1">

                <div class="px-3 pt-1 font-label-bold text-label-bold text-on-surface-variant/80">Profil</div>
<a
                    href="{{ route('about') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('about') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Tentang Kami
                </a>
<a
                    href="{{ route('visiMisi') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('visiMisi') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Visi &amp; Misi
                </a>
<a
                    href="{{ route('struktur.organisasi') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('struktur.organisasi') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Struktur Organisasi
                </a>
<a
                    href="{{ route('kelurahan') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('kelurahan') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Daftar Kelurahan
                </a>

                <div class="px-3 pt-1 font-label-bold text-label-bold text-on-surface-variant/80">Layanan</div>
<a
                    href="{{ route('services') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('services','service.detail') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Info Layanan
                </a>
<a
                    href="{{ route('formulir') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('formulir') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Download Formulir
                </a>

                <div class="px-3 pt-1 font-label-bold text-label-bold text-on-surface-variant/80">Informasi</div>
<a
                    href="{{ route('news') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('news','news.detail') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Berita
                </a>
<a
                    href="{{ route('agenda') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('agenda') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Agenda
                </a>
<a
                    href="{{ route('galeri') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('galeri') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Galeri
                </a>

                <div class="px-3 pt-1 font-label-bold text-label-bold text-on-surface-variant/80">PPID</div>
<a
                    href="{{ route('ppid.profil') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.profil') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Profil PPID
                </a>
<a
                    href="{{ route('ppid.documents') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.documents') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Dokumen Publik
                </a>
<div class="my-1 mx-3 border-t border-primary/10"></div>
<a
                    href="{{ route('ppid.permohonan') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.permohonan') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Permohonan Info
                </a>
<a
                    href="{{ route('ppid.status') }}"
                    class="px-3 py-3 pl-6 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors {{ request()->routeIs('ppid.status') ? 'text-primary bg-primary/5' : '' }}"
                >
                    Cek Status
                </a>

                <a
                    href="{{ route('sp4n') }}"
                    class="px-3 py-3 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors"
                >
                    SP4N-LAPOR!
                </a>

                <a
                    href="{{ route('contact') }}"
                    class="px-3 py-3 rounded-lg font-label-bold text-on-surface hover:bg-primary/5 hover:text-primary transition-colors"
                >
                    Hubungi Kami
                </a>

            </div>
        </div>

    </nav>

</header>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>