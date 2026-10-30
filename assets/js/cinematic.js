/* One scroll clock, cached geometry, and compositor-only photographic dissolves. */
(() => {
    'use strict';
    const root = document.querySelector('[data-scroll-story]');
    if (!root) return;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const stage = root.querySelector('.forest-journey__stage');
    const scenes = [...root.querySelectorAll('[data-journey-chapter]')].map(node => ({
        node, picture: node.querySelector('.forest-journey__image'),
        image: node.querySelector('[data-journey-image]'), copy: node.querySelector('[data-journey-copy]'),
        credit: node.querySelector('.forest-journey__credit'), last: -1
    }));
    const clamp = x => Math.max(0, Math.min(1, x));
    const ease = x => x * x * (3 - 2 * x);
    let start = 0, distance = 1, bottom = 0, active = -1, enabled = false, measureFrame = 0;
    const render = (force = false) => {
        if (!enabled || (document.hidden && !force)) return;
        const y = window.scrollY;
        if (!force && (y < start - innerHeight * 1.5 || y > bottom + innerHeight)) return;
        // Rest at each view; let the landscape move before its next line appears.
        const time = clamp((y - start) / distance) * (scenes.length - 1 + .9) - .45;
        let current = 0;
        scenes.forEach((scene, i) => {
            const enter = i === 0 ? 1 : ease(clamp((time - (i - .72)) / .52));
            const leave = i === scenes.length - 1 ? 0 : ease(clamp((time - (i + .28)) / .52));
            const value = enter + leave;
            if (Math.abs(value - scene.last) > .00001) {
                scene.last = value;
                scene.picture.style.opacity = String(enter);
                scene.image.style.transform = `translate3d(0,${((1 - enter) * 3 - leave * 2).toFixed(3)}%,0) scale(1.045)`;
                const opacity = clamp((enter - .54) / .46) * (1 - clamp(leave / .5));
                scene.copy.style.opacity = String(opacity);
                scene.copy.style.transform = `translate3d(0,${((1 - enter) * 40 - leave * 28).toFixed(2)}px,0)`;
                scene.copy.style.visibility = opacity < .025 ? 'hidden' : 'visible';
                scene.copy.inert = opacity < .025;
                if (scene.credit) scene.credit.style.opacity = String(enter * (1 - leave));
                scene.node.style.visibility = enter > 0 && leave < 1 ? 'visible' : 'hidden';
            }
            if (enter > .54) current = i;
        });
        if (active !== current) {
            active = current;
            scenes.forEach((scene, i) => {
                scene.node.inert = i !== active;
                scene.node.setAttribute('aria-hidden', String(i !== active));
            });
        }
    };
    const measure = () => {
        measureFrame = 0;
        const next = !reduced.matches && innerHeight >= 600;
        if (enabled !== next) {
            enabled = next;
            root.classList.toggle('is-cinematic', enabled);
            active = -1;
            scenes.forEach(scene => {
                scene.last = -1;
                scene.node.inert = false; scene.node.removeAttribute('aria-hidden');
                scene.node.style.visibility = ''; scene.picture.style.opacity = '';
                scene.image.style.transform = ''; scene.copy.style.opacity = '';
                scene.copy.style.transform = ''; scene.copy.style.visibility = ''; scene.copy.inert = false;
                if (scene.credit) scene.credit.style.opacity = '';
            });
        }
        if (enabled) {
            const bounds = root.getBoundingClientRect();
            start = bounds.top + window.scrollY - (parseFloat(getComputedStyle(stage).top) || 0);
            distance = Math.max(1, root.offsetHeight - stage.offsetHeight);
            bottom = start + root.offsetHeight;
            render(true);
        }
    };
    const scheduleMeasure = () => { if (!measureFrame) measureFrame = requestAnimationFrame(measure); };
    window.khOnScroll?.(() => render());
    window.addEventListener('resize', scheduleMeasure, { passive: true });
    window.addEventListener('load', scheduleMeasure, { once: true });
    document.addEventListener('visibilitychange', () => render(true));
    reduced.addEventListener('change', measure);
    if ('ResizeObserver' in window) new ResizeObserver(scheduleMeasure).observe(document.querySelector('main'));
    // Decode before the scene enters, avoiding a first-scroll image upload pause.
    const preload = new IntersectionObserver(entries => {
        if (!entries.some(entry => entry.isIntersecting)) return;
        scenes.forEach(scene => { scene.image.loading = 'eager'; scene.image.decode?.().catch(() => {}); });
        preload.disconnect();
    }, { rootMargin: '100% 0px' });
    preload.observe(root);
    measure();
})();
