import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// =========================
// CTB — Smooth Scroll
// Slower, customizable smooth scroll for anchor links
// =========================
(function () {
    const DURATION = 3000;

    function smoothScrollTo(target, duration) {
        const start = window.scrollY;
        const end = target.getBoundingClientRect().top + start - 80;
        const distance = end - start;
        const startTime = performance.now();

        function step(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const ease = progress < 0.5
                ? 2 * progress * progress
                : 1 - Math.pow(-2 * progress + 2, 2) / 2;
            window.scrollTo(0, start + distance * ease);
            if (progress < 1) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    }

    document.addEventListener('click', function (e) {
        const link = e.target.closest('a[href^="#"]');
        if (!link) return;
        const id = link.getAttribute('href');
        if (!id || id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        smoothScrollTo(target, DURATION);
    });
})();

// =========================
// CTB — Scroll Reveal (IntersectionObserver + CSS transition)
// Elemen hanya opacity 0 atau 1, fade via CSS transition
// =========================
(function () {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = document.querySelectorAll('.reveal');

    if (targets.length === 0) return;

    if (reduce || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            entry.target.classList.toggle('revealed', entry.isIntersecting);
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

    targets.forEach((el) => observer.observe(el));
})();