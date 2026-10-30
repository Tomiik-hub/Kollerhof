/* Native document scroll, full-screen photographs and an equal manual mode. */
(() => {
    'use strict';
    const tour = document.querySelector('[data-gallery-tour]');
    if (!tour) return;
    const stage = tour.querySelector('[data-tour-stage]');
    const slides = [...tour.querySelectorAll('[data-tour-slide]')];
    const selectors = [...tour.querySelectorAll('[data-tour-goto]')];
    const modes = [...tour.querySelectorAll('[data-tour-mode]')];
    const previous = tour.querySelector('[data-tour-prev]');
    const next = tour.querySelector('[data-tour-next]');
    const counter = tour.querySelector('[data-tour-count]');
    const heading = tour.querySelector('[data-tour-current-title]');
    const caption = tour.querySelector('[data-tour-current-caption]');
    const captionBlock = tour.querySelector('.gallery-tour__caption');
    const announcement = tour.querySelector('[data-tour-announcement]');
    if (!stage || slides.length < 2 || !previous || !next) return;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const clamp = (value, min = 0, max = 1) => Math.max(min, Math.min(max, value));
    const ease = value => value * value * (3 - 2 * value);
    const records = slides.map((slide, i) => {
        slide.style.zIndex = String(i + 1);
        return {
            slide, image: slide.querySelector('img'),
            title: slide.querySelector('[data-tour-title]').textContent.trim(),
            caption: slide.querySelector('[data-tour-caption]').textContent.trim()
        };
    });
    // Six local album images total about 1.4 MB; decode before their first dissolve.
    records.forEach(({ image }) => { if (image.decode) image.decode().catch(() => {}); });
    let mode = 'manual', active = -1, frame = 0, nearby = true;
    let start = 0, distance = 1, lastTimeline = -1, lastBase = -1;
    let navigationTarget = null, navigationTimer = 0, captionAnimation;
    const canScroll = () => !reduced.matches && innerHeight >= 560 && CSS.supports('position', 'sticky');
    const scrollTo = (top, immediate = false) => {
        if (typeof window.khScrollTo === 'function') window.khScrollTo(Math.max(0, top), { immediate, duration: .85 });
        else window.scrollTo({ top: Math.max(0, top), behavior: immediate || reduced.matches ? 'instant' : 'smooth' });
    };
    // All layout measurements stay outside the animation frame used for scrolling.
    const measure = () => {
        start = tour.getBoundingClientRect().top + scrollY;
        distance = Math.max(1, tour.offsetHeight - stage.offsetHeight);
        lastTimeline = -1;
    };
    const select = (index, announce = false) => {
        index = Math.round(clamp(index, 0, records.length - 1));
        if (index !== active) {
            const animate = active !== -1 && !reduced.matches && !document.hidden;
            active = index;
            records.forEach((record, i) => {
                record.slide.classList.toggle('is-active', i === active);
                record.slide.setAttribute('aria-hidden', String(i !== active));
            });
            selectors.forEach((button, i) => button.setAttribute('aria-pressed', String(i === active)));
            counter.textContent = String(active + 1).padStart(2, '0') + ' / ' + String(records.length).padStart(2, '0');
            heading.textContent = records[active].title;
            caption.textContent = records[active].caption;
            previous.disabled = active === 0;
            next.disabled = active === records.length - 1;
            captionAnimation?.cancel();
            if (animate && captionBlock.animate) {
                captionAnimation = captionBlock.animate(
                    [{ opacity: .25, transform: 'translate3d(0,7px,0)' }, { opacity: 1, transform: 'translate3d(0,0,0)' }],
                    { duration: 360, easing: 'cubic-bezier(.2,.7,.2,1)' }
                );
            }
        }
        if (announce) announcement.textContent = counter.textContent + ': ' + records[active].caption;
    };
    const render = () => {
        frame = 0;
        if (mode !== 'scroll' || document.hidden || !nearby) return;
        const timeline = clamp((scrollY - start) / distance) * (records.length - 1);
        if (Math.abs(lastTimeline - timeline) < .0001) return;
        lastTimeline = timeline;
        const base = Math.min(records.length - 1, Math.floor(timeline));
        const upcoming = Math.min(records.length - 1, base + 1);
        // A brief still moment precedes each dissolve. Only two photo layers are active.
        const blend = ease(clamp((timeline - base - .24) / .68));
        if (base !== lastBase) {
            lastBase = base;
            records.forEach((record, i) => {
                const visible = i === base || i === upcoming;
                record.slide.classList.toggle('is-layer', visible);
                record.slide.style.visibility = visible ? 'visible' : 'hidden';
                if (!visible) {
                    record.slide.style.opacity = '0';
                    record.image.style.transform = '';
                }
            });
        }
        records[base].slide.style.opacity = '1';
        records[base].image.style.transform = 'scale(' + (1.018 + blend * .015) + ')';
        if (upcoming !== base) {
            records[upcoming].slide.style.opacity = String(blend);
            records[upcoming].image.style.transform = 'scale(' + (1.045 - blend * .027) + ')';
        }
        select(blend > .5 ? upcoming : base);
    };
    const requestRender = () => { if (!frame) frame = requestAnimationFrame(render); };
    const refresh = () => { measure(); requestRender(); };
    const setMode = (requested, preserve = true) => {
        const selectedMode = requested === 'scroll' && canScroll() ? 'scroll' : 'manual';
        modes.forEach(button => { button.disabled = button.dataset.tourMode === 'scroll' && !canScroll(); });
        if (mode === selectedMode && tour.classList.contains('is-ready')) return;
        const before = tour.getBoundingClientRect();
        const beforeY = scrollY, beforeHeight = tour.offsetHeight;
        const beforeStageTop = stage.getBoundingClientRect().top;
        const sectionTop = before.top + beforeY;
        mode = selectedMode;
        navigationTarget = null;
        clearTimeout(navigationTimer);
        captionAnimation?.cancel();
        tour.dataset.mode = mode;
        tour.classList.add('is-ready');
        records.forEach(record => {
            record.slide.classList.remove('is-layer');
            record.slide.style.opacity = '';
            record.slide.style.visibility = '';
            record.image.style.transform = '';
        });
        modes.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.tourMode === mode)));
        lastBase = -1;
        measure();
        if (preserve) {
            if (before.bottom <= 0) scrollTo(beforeY + tour.offsetHeight - beforeHeight, true);
            else if (before.top < innerHeight && before.bottom > 0) {
                scrollTo(mode === 'manual' ? sectionTop - beforeStageTop : start + distance * Math.max(0, active) / (records.length - 1), true);
            }
        }
        render();
    };
    const goTo = index => {
        index = Math.round(clamp(index, 0, records.length - 1));
        if (mode === 'manual') { select(index, true); return; }
        navigationTarget = index;
        clearTimeout(navigationTimer);
        navigationTimer = setTimeout(() => { navigationTarget = null; }, 1100);
        scrollTo(start + distance * index / (records.length - 1));
        announcement.textContent = String(index + 1).padStart(2, '0') + ' / ' + records.length + ': ' + records[index].caption;
    };
    previous.addEventListener('click', () => goTo((navigationTarget ?? active) - 1));
    next.addEventListener('click', () => goTo((navigationTarget ?? active) + 1));
    selectors.forEach((button, i) => {
        button.addEventListener('click', () => goTo(i));
        button.addEventListener('keydown', event => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const target = event.key === 'Home' ? 0 : event.key === 'End' ? records.length - 1 : clamp(i + (event.key === 'ArrowRight' ? 1 : -1), 0, records.length - 1);
            selectors[target].focus({ preventScroll: true });
            goTo(target);
        });
    });
    modes.forEach(button => button.addEventListener('click', () => setMode(button.dataset.tourMode)));
    window.addEventListener('wheel', () => { navigationTarget = null; }, { passive: true });
    window.addEventListener('touchstart', () => { navigationTarget = null; }, { passive: true });
    window.addEventListener('resize', () => {
        if (mode === 'scroll' && !canScroll()) setMode('manual');
        modes.forEach(button => { button.disabled = button.dataset.tourMode === 'scroll' && !canScroll(); });
        refresh();
    });
    reduced.addEventListener('change', () => {
        if (reduced.matches) captionAnimation?.cancel();
        setMode(reduced.matches ? 'manual' : mode);
        refresh();
    });
    document.addEventListener('visibilitychange', requestRender);
    window.addEventListener('load', refresh, { once: true });
    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(refresh);
        observer.observe(stage); observer.observe(tour);
    }
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            nearby = entries[0].isIntersecting;
            tour.classList.toggle('is-near', nearby);
            if (nearby) { lastTimeline = -1; requestRender(); }
        }, { rootMargin: '100px' });
        observer.observe(tour);
    } else tour.classList.add('is-near');
    const bindScroll = () => {
        // main.js follows this defer script; subscribe once it has installed the shared clock.
        if (typeof window.khOnScroll === 'function') window.khOnScroll(render);
        else window.addEventListener('scroll', requestRender, { passive: true });
        refresh();
        if (location.hash === '#fotografie') {
            requestAnimationFrame(() => document.getElementById('fotografie')?.scrollIntoView({ behavior: 'instant', block: 'start' }));
        }
    };
    tour.querySelectorAll('[data-tour-controls]').forEach(control => { control.hidden = false; });
    select(0);
    setMode(canScroll() ? 'scroll' : 'manual', false);
    if (document.readyState === 'complete') bindScroll();
    else document.addEventListener('DOMContentLoaded', bindScroll, { once: true });
})();
