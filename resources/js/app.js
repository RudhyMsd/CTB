import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// =========================
// CTB — Scroll Reveal
// Reveals `.reveal` elements when they enter the viewport.
// Uses IntersectionObserver (GPU-friendly, no scroll listener) and
// honours prefers-reduced-motion by leaving elements visible.
// =========================
(function () {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = document.querySelectorAll('.reveal');

    if (reduce || targets.length === 0 || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    targets.forEach((el) => observer.observe(el));
})();

// =========================
// CTB — Cursor Glow (desktop)
// A soft radial light that follows the mouse. Disabled on touch devices
// and when the user prefers reduced motion. Uses rAF + translate3d.
// =========================
(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (window.matchMedia('(pointer: coarse)').matches) return;

    var glow = document.createElement('div');
    glow.className = 'ctb-cursor-glow';
    glow.setAttribute('aria-hidden', 'true');
    document.body.appendChild(glow);

    var raf = null;
    var x = window.innerWidth / 2;
    var y = window.innerHeight / 3;

    function move(e) {
        x = e.clientX;
        y = e.clientY;
        if (!raf) {
            raf = requestAnimationFrame(function () {
                glow.style.transform =
                    'translate3d(' + (x - 250) + 'px,' + (y - 250) + 'px,0)';
                raf = null;
            });
        }
    }

    window.addEventListener('mousemove', move, { passive: true });
    glow.style.transform = 'translate3d(' + (x - 250) + 'px,' + (y - 250) + 'px,0)';
})();