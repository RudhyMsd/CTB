<aside class="w-[260px] h-screen fixed left-0 top-0 bg-sidebar-navy login-motif text-on-primary flex flex-col py-stack-lg z-20">

    {{-- Brand Dashboard Header --}}
    @if (auth()->user()->role === 'user')
    <div class="px-gutter mb-2 flex items-center gap-3 min-w-0 pb-stack-md border-b border-on-primary/10 cursor-default">
        <span class="material-symbols-outlined text-on-primary">dashboard</span>
        <span class="font-headline-sm text-headline-sm text-on-primary font-bold truncate">Dashboard</span>
    </div>
    @else
    <a href="{{ route('admin.dashboard') }}" class="px-gutter mb-2 flex items-center justify-between gap-3 min-w-0 pb-stack-md border-b border-on-primary/10 group cursor-pointer">
        <div class="flex items-center gap-3 min-w-0">
            <span class="material-symbols-outlined text-on-primary">dashboard</span>
            <span class="font-headline-sm text-headline-sm text-on-primary font-bold truncate group-hover:text-on-primary/80">Dashboard</span>
        </div>
        <span class="material-symbols-outlined text-on-primary/50 text-[18px] group-hover:text-on-primary/80">arrow_forward</span>
    </a>
    @endif

    @php
        $role = auth()->user()->role;
        $navItems = [
            ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.berita.index', 'routes' => ['admin.berita.*'], 'roles' => ['user', 'admin', 'super_admin']],
            ['label' => 'Pejabat', 'icon' => 'badge', 'route' => 'admin.pejabat.index', 'routes' => ['admin.pejabat.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Slide Banner', 'icon' => 'view_carousel', 'route' => 'admin.slide-banner.index', 'routes' => ['admin.slide-banner.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Kelurahan', 'icon' => 'location_city', 'route' => 'admin.kelurahan.index', 'routes' => ['admin.kelurahan.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Galeri Foto', 'icon' => 'gallery_thumbnail', 'route' => 'admin.galeri.index', 'routes' => ['admin.galeri.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Agenda', 'icon' => 'event', 'route' => 'admin.agenda.index', 'routes' => ['admin.agenda.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Dokumen PPID', 'icon' => 'description', 'route' => 'admin.dokumen-ppid.index', 'routes' => ['admin.dokumen-ppid.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Pesan Masuk', 'icon' => 'mail', 'route' => 'admin.pesan-masuk.index', 'routes' => ['admin.pesan-masuk.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Permohonan Info', 'icon' => 'task_alt', 'route' => 'admin.permohonan-info.index', 'routes' => ['admin.permohonan-info.*'], 'roles' => ['admin', 'super_admin']],
            ['label' => 'Manajemen Admin', 'icon' => 'admin_panel_settings', 'route' => 'admin.manajemen-admin.index', 'routes' => ['admin.manajemen-admin.*'], 'roles' => ['super_admin']],
            ['label' => 'Log Aktivitas', 'icon' => 'history_edu', 'route' => 'admin.activity', 'roles' => ['super_admin']],
            ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'admin.settings', 'roles' => ['super_admin']],
        ];
        $visible = array_values(array_filter($navItems, fn ($item) => in_array($role, $item['roles'], true)));
    @endphp

    {{-- Main Navigation --}}
    <nav class="flex-1 overflow-y-auto px-stack-sm space-y-1">
        @foreach ($visible as $item)
            @php
                $patterns = $item['routes'] ?? [$item['route']];
                $active = request()->routeIs(...$patterns);
            @endphp
            <a
                href="{{ route($item['route']) }}"
                class="flex items-center gap-3 px-4 py-3 rounded-DEFAULT font-label-bold text-label-bold transition-colors cursor-pointer
                    {{ $active
                        ? 'border-l-4 border-on-tertiary-container bg-primary-container text-on-primary-container active:opacity-80'
                        : 'text-on-primary/70 hover:text-on-primary hover:bg-primary-container/20 active:opacity-80' }}"
            >
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ $active ? 1 : 0 }};">
                    {{ $item['icon'] }}
                </span>
                {{ $item['label'] }}
            </a>

            @if ($item['label'] === 'Pejabat' && in_array($role, ['admin', 'super_admin'], true))
                @php $layananActive = request()->routeIs('admin.layanan.*') || request()->routeIs('admin.formulir.*'); @endphp
                <div class="layanan-group">
                    <button
                        type="button"
                        class="layanan-toggle w-full flex items-center justify-between gap-3 px-4 py-3 rounded-DEFAULT font-label-bold text-label-bold transition-colors cursor-pointer text-left
                            {{ $layananActive ? 'border-l-4 border-on-tertiary-container bg-primary-container text-on-primary-container' : 'text-on-primary/70 hover:text-on-primary hover:bg-primary-container/20' }}"
                        aria-expanded="{{ $layananActive ? 'true' : 'false' }}"
                    >
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ $layananActive ? 1 : 0 }};">support_agent</span>
                            Layanan
                        </span>
                        <span class="material-symbols-outlined text-[18px] layanan-chevron" style="transform: {{ $layananActive ? 'rotate(180deg)' : 'none' }}">expand_more</span>
                    </button>
                    <div class="layanan-sub {{ $layananActive ? '' : 'hidden' }}">
                        @php
                            $subs = [
                                ['label' => 'Info Layanan', 'route' => 'admin.layanan.index', 'patterns' => ['admin.layanan.*']],
                                ['label' => 'Download Formulir', 'route' => 'admin.formulir.index', 'patterns' => ['admin.formulir.*']],
                            ];
                        @endphp
                        @foreach ($subs as $sub)
                            @php $subActive = request()->routeIs(...$sub['patterns']); @endphp
                            <a href="{{ route($sub['route']) }}" class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-DEFAULT font-label-bold text-label-bold transition-colors {{ $subActive ? 'text-on-primary bg-primary-container text-on-primary-container' : 'text-on-primary/70 hover:text-on-primary hover:bg-primary-container/20' }}">
                                {{ $sub['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </nav>

    {{-- Footer Navigation --}}
    <div class="px-stack-sm mt-auto pt-stack-md border-t border-on-primary/10 space-y-1">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-DEFAULT font-label-bold text-label-bold text-status-error hover:bg-status-error/10 transition-colors cursor-pointer active:opacity-80">
                <span class="material-symbols-outlined">logout</span>
                Keluar
            </button>
        </form>
    </div>

</aside>

<script>
    (function () {
        var group = document.querySelector('.layanan-group');
        if (!group) return;

        var toggle = group.querySelector('.layanan-toggle');
        var sub = group.querySelector('.layanan-sub');
        var chevron = group.querySelector('.layanan-chevron');

        toggle.addEventListener('click', function () {
            var isOpen = !sub.classList.contains('hidden');
            sub.classList.toggle('hidden');
            chevron.style.transform = isOpen ? 'none' : 'rotate(180deg)';
            toggle.setAttribute('aria-expanded', String(!isOpen));
        });
    })();
</script>