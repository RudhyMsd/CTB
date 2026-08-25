@php
    $logoUrl = media_url($siteSettings['logo'] ?? null);
    $siteName = $siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat';

    $directions = [
        ['x' => -180, 'y' => -180, 'r' => -30],
        ['x' => 0,    'y' => -220, 'r' => 15],
        ['x' => 180,  'y' => -180, 'r' => 25],
        ['x' => -220, 'y' => 0,    'r' => -20],
        ['x' => 0,    'y' => 0,    'r' => 0],
        ['x' => 220,  'y' => 0,    'r' => 20],
        ['x' => -180, 'y' => 180,  'r' => 30],
        ['x' => 0,    'y' => 220,  'r' => -15],
        ['x' => 180,  'y' => 180,  'r' => -25],
    ];
@endphp

<div
    id="splash-overlay"
    class="fixed inset-0 z-[80]"
    aria-hidden="true"
>
    {{-- Background --}}
    <div
        id="splash-bg"
        class="splash-bg absolute inset-0 bg-primary flex items-center justify-center splash-bg-in"
    >
        {{-- Blobs mirip hero --}}
        <div class="ctb-blob-a absolute -top-24 -left-20 w-[34rem] h-[34rem] rounded-full bg-primary-tint/45 blur-3xl"></div>
        <div class="ctb-blob-b absolute bottom-0 right-0 w-[30rem] h-[30rem] rounded-full bg-secondary/25 blur-3xl translate-y-1/4"></div>
        <div class="ctb-blob-a absolute top-1/3 right-1/4 w-72 h-72 rounded-full bg-primary-fixed-dim/15 blur-3xl"></div>

        {{-- Center content --}}
        <div
            id="splash-center"
            class="relative z-10 flex flex-col items-center justify-center"
            style="opacity:0"
        >
            {{-- Logo (assembled from 9 pieces) --}}
            <div id="splash-logo" class="relative" style="width:96px; height:96px; opacity:0">
                @if ($logoUrl)
                    @for ($i = 0; $i < 9; $i++)
                        @php
                            $row = intdiv($i, 3);
                            $col = $i % 3;
                            $d = $directions[$i];
                        @endphp
                        <div
                            class="splash-piece absolute"
                            style="
                                width:34%; height:34%;
                                left:{{ $col * 33.33 }}%; top:{{ $row * 33.33 }}%;
                                background-image:url('{{ $logoUrl }}');
                                background-size:300% 300%;
                                background-position:{{ $col * 50 }}% {{ $row * 50 }}%;
                                transform:translate({{ $d['x'] }}px, {{ $d['y'] }}px) rotate({{ $d['r'] }}deg);
                                will-change:transform, opacity;
                            "
                        ></div>
                    @endfor
                @else
                    <span class="material-symbols-outlined text-on-primary drop-shadow-2xl" style="font-size:96px">account_balance</span>
                @endif
            </div>

            {{-- Text --}}
            <div
                id="splash-text"
                class="mt-6 font-display-lg text-on-primary text-center text-xl lg:text-2xl font-semibold tracking-wide"
                style="opacity:0; font-family: 'Poppins', sans-serif"
            >
                <span id="splash-typed"></span><span id="splash-cursor" class="splash-cursor" style="opacity:0"></span>
            </div>
        </div>
    </div>
</div>

<style>
.splash-piece {
    opacity: 0;
    filter: blur(8px);
}
.splash-piece.assembled {
    opacity: 1;
    filter: blur(0px);
}
</style>

<script>
(function () {
    if (sessionStorage.getItem('splashShown')) {
        document.documentElement.classList.add('splash-done');
        var el = document.getElementById('splash-overlay');
        if (el) el.remove();
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        sessionStorage.setItem('splashShown', '1');
        document.documentElement.classList.add('splash-done');
        var el = document.getElementById('splash-overlay');
        if (el) el.remove();
        return;
    }

    var overlay = document.getElementById('splash-overlay');
    if (!overlay) return;

    document.body.style.overflow = 'hidden';

    var splashBg = document.getElementById('splash-bg');
    var splashCenter = document.getElementById('splash-center');
    var splashLogo = document.getElementById('splash-logo');
    var splashText = document.getElementById('splash-text');
    var splashTyped = document.getElementById('splash-typed');
    var splashCursor = document.getElementById('splash-cursor');
    var pieces = document.querySelectorAll('.splash-piece');
    var hasPieces = pieces.length > 0;

    var fullText = '{{ $siteName }}';

    function showCenter() {
        splashCenter.style.transition = 'opacity 0.3s ease';
        splashCenter.style.opacity = '1';
    }

    function assemblePieces(callback) {
        if (!hasPieces) {
            splashLogo.style.opacity = '1';
            callback();
            return;
        }

        splashLogo.style.opacity = '1';

        pieces.forEach(function (piece, i) {
            var delay = i * 80;
            setTimeout(function () {
                piece.style.transition = 'transform 0.5s cubic-bezier(0.34,1.56,0.64,1), opacity 0.4s ease, filter 0.4s ease';
                piece.style.transform = 'translate(0,0) rotate(0deg)';
                piece.classList.add('assembled');
            }, delay);
        });

        var totalAssembleTime = pieces.length * 80 + 500;
        setTimeout(callback, totalAssembleTime);
    }

    function typeText(callback) {
        splashText.style.transition = 'opacity 0.3s ease';
        splashText.style.opacity = '1';
        splashCursor.style.opacity = '1';
        var i = 0;
        var interval = setInterval(function () {
            splashTyped.textContent = fullText.substring(0, i + 1);
            i++;
            if (i >= fullText.length) {
                clearInterval(interval);
                setTimeout(callback, 500);
            }
        }, 55);
    }

    function zoomOut() {
        splashLogo.style.transition = 'transform 2s cubic-bezier(0.22, 1, 0.36, 1)';
        splashLogo.style.transform = 'scale(20)';

        overlay.style.transition = 'opacity 2s cubic-bezier(0.22, 1, 0.36, 1)';
        overlay.style.opacity = '0';

        setTimeout(function () {
            document.documentElement.classList.add('splash-done');
            splashBg.style.transition = 'background-color 0.4s ease';
            splashBg.style.backgroundColor = 'transparent';
        }, 700);

        setTimeout(function () {
            sessionStorage.setItem('splashShown', '1');
            document.body.style.overflow = '';
            overlay.remove();
        }, 2050);
    }

    // Sequence
    setTimeout(function () {
        showCenter();
        setTimeout(function () {
            assemblePieces(function () {
                typeText(function () {
                    zoomOut();
                });
            });
        }, 600);
    }, 400);
})();
</script>
