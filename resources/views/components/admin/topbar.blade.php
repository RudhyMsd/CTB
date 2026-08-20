<header class="fixed top-0 right-0 w-[calc(100%-260px)] h-[64px] bg-surface-container-lowest border-b border-border-subtle flex items-center justify-between px-margin-page z-40">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-4 text-on-surface-variant font-body-sm text-body-sm">
        <button class="lg:hidden text-on-surface-variant hover:text-primary transition-colors cursor-pointer">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <span>Tarakan Barat Admin</span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-primary font-semibold font-body-sm">{{ $title ?? 'Dashboard' }}</span>
    </div>

    {{-- Trailing Actions --}}
    <div class="flex items-center gap-stack-md">
        <div class="relative">
            <button id="activityBell" type="button" class="p-2 text-on-surface-variant hover:text-primary transition-colors cursor-pointer rounded-full hover:bg-surface-container-low relative" title="Log Aktivitas Terbaru">
                <span class="material-symbols-outlined">notifications</span>
                @if ($hasUnread)
                    <span id="unreadDot" class="absolute top-1.5 right-1.5 w-2 h-2 bg-status-error rounded-full"></span>
                @endif
            </button>

            {{-- Recent Activity Dropdown --}}
            <div id="activityDropdown" class="hidden absolute right-0 top-[calc(100%+8px)] w-[360px] max-w-[calc(100vw-24px)] bg-surface-container-lowest border border-border-subtle rounded-lg shadow-lg overflow-hidden z-50">
                <div class="flex items-center justify-between px-4 py-3 border-b border-border-subtle bg-surface-container-low">
                    <span class="font-label-bold text-label-bold text-on-surface">Log Aktivitas Terbaru</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $recentLogs->count() }} terakhir</span>
                </div>
                <ul class="divide-y divide-border-subtle max-h-[320px] overflow-y-auto">
                    @forelse ($recentLogs as $log)
                    <li class="px-4 py-3 hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-start gap-3">
                            @php
                                $icons = ['create' => ['add_circle', 'text-primary'], 'update' => ['edit', 'text-secondary'], 'delete' => ['delete', 'text-status-error'], 'read' => ['visibility', 'text-on-surface-variant']];
                                $ic = $icons[$log->action] ?? ['history', 'text-on-surface-variant'];
                            @endphp
                            <span class="material-symbols-outlined text-[18px] {{ $ic[1] }} shrink-0">{{ $ic[0] }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-body-sm font-body-sm text-on-surface line-clamp-2">{{ $log->description }}</p>
                                <div class="flex items-center gap-2 mt-1 text-[11px] text-on-surface-variant">
                                    <span class="font-medium">{{ $log->author?->name ?? 'System' }}</span>
                                    <span>•</span>
                                    <span class="uppercase">{{ str_replace('_', ' ', $log->module) }}</span>
                                    <span>•</span>
                                    <span>{{ $log->created_at?->diffForHumans() ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="px-4 py-8 text-center text-on-surface-variant font-body-sm text-body-sm">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
                @if (auth()->user()->role === 'super_admin')
                <a href="{{ route('admin.activity') }}" class="block text-center py-2.5 border-t border-border-subtle font-label-bold text-label-bold text-primary hover:bg-surface-container-low transition-colors">
                    Lihat Semua Log
                </a>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3 border-l border-border-subtle pl-gutter">
            <div class="hidden md:flex flex-col text-right">
                <span class="font-label-bold text-label-bold text-on-surface leading-none">{{ auth()->user()->name ?? 'Administrator' }}</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</span>
            </div>
            <img
                class="w-8 h-8 rounded-full object-cover border border-border-subtle"
                alt="{{ auth()->user()->name ?? 'Administrator' }}"
                src="{{ media_url(\App\Models\Setting::allAsArray()['logo'] ?? null) ?? 'data:image/svg+xml;utf8,'.rawurlencode('<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"32\" height=\"32\"><circle cx=\"16\" cy=\"16\" r=\"16\" fill=\"#0b2347\"/><text x=\"16\" y=\"21\" font-size=\"13\" fill=\"#fff\" text-anchor=\"middle\" font-family=\"sans-serif\">A</text></svg>') }}"
            >
        </div>
    </div>

</header>

<script>
    (function () {
        var bell = document.getElementById('activityBell');
        var dropdown = document.getElementById('activityDropdown');
        var dot = document.getElementById('unreadDot');

        if (!bell || !dropdown) return;

        bell.addEventListener('click', function (event) {
            event.stopPropagation();
            dropdown.classList.toggle('hidden');

            if (!dot) return;

            // Mark notifications as read once the dropdown is opened.
            dot.classList.add('hidden');
            fetch('{{ route('admin.notifications.read') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            }).catch(function () {
                dot.classList.remove('hidden');
            });
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    })();
</script>