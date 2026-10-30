/* Native vertical parallax and automatic photographic dissolves. */
(() => {
    'use strict';
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const clamp = (value, min = 0, max = 1) => Math.max(min, Math.min(max, value));
    const play = video => { const promise = video.play(); if (promise) promise.catch(() => {}); };
    const saveData = !!navigator.connection?.saveData;
    const language = document.querySelector('.language-select');
    if (language) {
        document.addEventListener('click', event => { if (!language.contains(event.target)) language.open = false; });
        document.addEventListener('keydown', event => { if (event.key === 'Escape' && language.open) { language.open = false; language.querySelector('summary').focus(); } });
    }
    if ('IntersectionObserver' in window && !reduced.matches) {
        const reveal = new IntersectionObserver(entries => entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-arriving'); reveal.unobserve(entry.target);
        }), { threshold: .08 });
        document.querySelectorAll('.kh-reveal').forEach(item => reveal.observe(item));
    }
    const welcome = document.querySelector('[data-welcome]');
    if (welcome) {
        let seen = false;
        try { seen = sessionStorage.getItem('kh_welcome_v2') === '1'; } catch (_) {}
        if (!seen && !reduced.matches && !saveData && !location.hash && scrollY < 100) {
            try { sessionStorage.setItem('kh_welcome_v2', '1'); } catch (_) {}
            document.body.append(welcome);
            welcome.hidden = false; welcome.classList.add('is-playing');
            document.dispatchEvent(new Event('kh:scroll-lock'));
            const video = welcome.querySelector('video');
            video.src = video.dataset.src; play(video);
            const skip = welcome.querySelector('[data-welcome-skip]');
            const blocked = [...document.querySelectorAll('header,main,footer')];
            const previousInert = blocked.map(element => element.inert);
            blocked.forEach(element => { element.inert = true; });
            const overflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            skip.focus({ preventScroll: true });
            let closed = false;
            const dismiss = () => {
                if (closed) return;
                closed = true; welcome.classList.add('is-leaving');
                blocked.forEach((element, i) => { element.inert = previousInert[i]; });
                document.body.style.overflow = overflow;
                document.dispatchEvent(new Event('kh:scroll-release'));
                if (document.activeElement === skip) { skip.blur(); }
                setTimeout(() => { video.pause(); welcome.remove(); }, 950);
            };
            skip.addEventListener('click', dismiss);
            document.addEventListener('keydown', event => { if (event.key === 'Escape') dismiss(); });
            window.addEventListener('wheel', dismiss, { once: true, passive: true });
            video.addEventListener('error', dismiss, { once: true });
            reduced.addEventListener('change', () => { if (reduced.matches) dismiss(); });
            setTimeout(dismiss, 3800);
        } else welcome.remove();
    }
    const menu = document.querySelector('#navmenu');
    const menuVideo = menu?.querySelector('[data-menu-video]');
    if (menuVideo) {
        const update = () => {
            if (menu.classList.contains('is-open') && !reduced.matches && !saveData && !document.hidden) {
                if (!menuVideo.src) menuVideo.src = menuVideo.dataset.src;
                play(menuVideo);
            } else menuVideo.pause();
        };
        new MutationObserver(update).observe(menu, { attributes:true, attributeFilter:['class'] });
        document.addEventListener('visibilitychange', update); reduced.addEventListener('change', update);
    }
    document.querySelectorAll('[data-image-deck]').forEach(deck => {
        const images = [...deck.children].filter(element => element.tagName === 'IMG');
        if (images.length < 2) return;
        let active = 0, visible = false, timer = 0;
        const count = deck.querySelector('[data-deck-count]');
        const show = index => {
            active = (index + images.length) % images.length;
            images.forEach((img, i) => { img.classList.toggle('is-active', i === active); img.setAttribute('aria-hidden', String(i !== active)); });
            if (count) count.textContent = `${String(active + 1).padStart(2, '0')} / ${String(images.length).padStart(2, '0')}`;
        };
        const schedule = () => {
            clearTimeout(timer);
            if (!visible || reduced.matches || document.hidden) return;
            timer = setTimeout(() => { show(active + 1); schedule(); }, Number(deck.dataset.deckInterval) || 5600);
        };
        const manual = direction => { show(active + direction); schedule(); };
        deck.querySelector('[data-deck-prev]')?.addEventListener('click', () => manual(-1));
        deck.querySelector('[data-deck-next]')?.addEventListener('click', () => manual(1));
        document.addEventListener('visibilitychange', schedule); reduced.addEventListener('change', schedule);
        if ('IntersectionObserver' in window) new IntersectionObserver(entries => { visible = entries[0].isIntersecting; schedule(); }, {threshold:.1}).observe(deck);
        else { visible = true; schedule(); }
        show(0);
    });
    // Videos are ambient: only run while visible, with no intrusive playback chrome.
    document.querySelectorAll('[data-ambient-video]').forEach(video => {
        let visible = false;
        const update = () => {
            if (visible && !reduced.matches && !saveData && !document.hidden) {
                if (!video.src && video.dataset.src) video.src = video.dataset.src;
                play(video);
            } else video.pause();
        };
        video.addEventListener('playing', () => video.classList.add('is-playing'));
        video.addEventListener('error', () => video.classList.remove('is-playing'));
        new IntersectionObserver(entries => { visible = entries[0].isIntersecting; update(); }, {threshold:.08}).observe(video);
        document.addEventListener('visibilitychange', update); reduced.addEventListener('change', update);
    });
    const gallery = document.querySelector('[data-gallery-grid]');
    if (gallery) {
        const filters = [...document.querySelectorAll('[data-gallery-filter]')];
        const photos = [...gallery.querySelectorAll('[data-category]')];
        const count = document.querySelector('[data-gallery-count]');
        filters.forEach(button => button.addEventListener('click', () => {
            const category = button.dataset.galleryFilter;
            filters.forEach(filter => filter.setAttribute('aria-pressed', String(filter === button)));
            photos.forEach(photo => { photo.hidden = category !== 'all' && photo.dataset.category !== category; });
            if (count) count.textContent = String(photos.filter(photo => !photo.hidden).length);
            if (!reduced.matches && gallery.animate) gallery.animate([{opacity:.5,transform:'translateY(10px)'},{opacity:1,transform:'translateY(0)'}],{duration:360,easing:'ease-out'});
        }));
    }
    const workspace = document.querySelector('[data-booking-workspace]');
    if (workspace) {
        const tabs = [...workspace.querySelectorAll('[data-booking-tab]')];
        const panels = [...workspace.querySelectorAll('[data-booking-panel]')];
        const tablist = tabs[0]?.parentElement;
        tablist?.setAttribute('role', 'tablist');
        const activate = (key, focus = false) => {
            tabs.forEach((tab, i) => {
                const selected = tab.dataset.bookingTab === key;
                tab.classList.toggle('is-active', selected);
                if (selected) tab.setAttribute('aria-current','true'); else tab.removeAttribute('aria-current');
                tab.id = `booking-tab-${i}`; tab.setAttribute('role','tab');
                tab.setAttribute('aria-selected', String(selected)); tab.tabIndex = selected ? 0 : -1;
                tab.setAttribute('aria-controls', tab.hash.slice(1));
                if (selected && focus) tab.focus();
            });
            panels.forEach(panel => {
                panel.hidden = panel.dataset.bookingPanel !== key; panel.setAttribute('role','tabpanel');
                panel.setAttribute('aria-labelledby', tabs.find(tab => tab.dataset.bookingTab === panel.dataset.bookingPanel)?.id || '');
                if (!panel.hidden && !reduced.matches) panel.animate([{opacity:.25,transform:'translateY(12px)'},{opacity:1,transform:'translateY(0)'}],{duration:450,easing:'ease-out'});
            });
            workspace.dataset.bookingActive = key;
        };
        tabs.forEach((tab, i) => {
            tab.addEventListener('click', event => { event.preventDefault(); event.stopPropagation(); activate(tab.dataset.bookingTab); history.replaceState(null,'',tab.hash); });
            tab.addEventListener('keydown', event => {
                if (!['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
                event.preventDefault(); const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length-1 : (i + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
                activate(tabs[next].dataset.bookingTab,true); history.replaceState(null,'',tabs[next].hash);
            });
        });
        const fromHash = () => location.hash === '#formular-akce' ? 'event' : location.hash === '#formular' ? 'accommodation' : workspace.dataset.bookingActive || 'accommodation';
        activate(fromHash()); window.addEventListener('hashchange', () => activate(fromHash()));
    }
    const openAnchorDetail = () => {
        if (!location.hash) return;
        let target; try { target = document.getElementById(decodeURIComponent(location.hash.slice(1))); } catch (_) { return; }
        if (target instanceof HTMLDetailsElement) target.open = true;
        document.querySelectorAll('.stay-choice-input').forEach(input => { if (input.getAttribute('aria-controls') === target?.id) input.checked = true; });
    };
    document.addEventListener('click', event => {
        const link = event.target.closest('a[href*="#"]');
        if (!link) return;
        const url = new URL(link.href,location.href);
        if (url.origin !== location.origin || url.pathname !== location.pathname) return;
        let target; try { target = document.getElementById(decodeURIComponent(url.hash.slice(1))); } catch (_) { return; }
        if (target instanceof HTMLDetailsElement) target.open = true;
        document.querySelectorAll('.stay-choice-input').forEach(input => { if (input.getAttribute('aria-controls') === target?.id) input.checked = true; });
    },true);
    openAnchorDetail(); window.addEventListener('hashchange',openAnchorDetail);
})();
