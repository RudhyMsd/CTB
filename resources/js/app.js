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