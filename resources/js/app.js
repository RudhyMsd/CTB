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
// CTB — Photo spotlight on hover
// Any element with [data-spot] gets a soft light that follows the cursor.
// Uses update CSS vars --px/--py (percent) driven by pointermove.
// =========================
(function () {
    var spots = document.querySelectorAll('[data-spot]');
    if (spots.length === 0) return;

    function onMove(el, e) {
        var r = el.getBoundingClientRect();
        var x = ((e.clientX - r.left) / r.width) * 100;
        var y = ((e.clientY - r.top) / r.height) * 100;
        el.style.setProperty('--px', x.toFixed(1) + '%');
        el.style.setProperty('--py', y.toFixed(1) + '%');
    }

    spots.forEach(function (el) {
        el.addEventListener('pointermove', onMove.bind(null, el), { passive: true });
        el.addEventListener('pointerleave', function () {
            el.style.setProperty('--px', '50%');
            el.style.setProperty('--py', '50%');
        });
    });
})();