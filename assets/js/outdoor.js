/* Hotel Kollerhof outdoor guide. Page-local filtering; modal remains shared in main.js. */
(function () {
    'use strict';
    const guide = document.querySelector('[data-outdoor-guide]');
    if (!guide) return;
    const grid = guide.querySelector('[data-outdoor-grid]');
    if (!grid) return;
    const form = guide.querySelector('[data-outdoor-form]');
    const search = guide.querySelector('#okoli-search');
    const categoryButtons = Array.from(guide.querySelectorAll('[data-filter]'));
    const chipButtons = Array.from(guide.querySelectorAll('[data-chip]'));
    const parameters = Array.from(guide.querySelectorAll('[data-outdoor-param]'));
    const count = guide.querySelector('.okfilter__count');
    const empty = guide.querySelector('.okempty');
    const more = guide.querySelector('[data-outdoor-more]');
    const sort = guide.querySelector('[data-outdoor-sort]');
    const activeCount = guide.querySelector('[data-outdoor-active-count]');
    const PAGE_SIZE = 18;
    const preferred = ['cerne-jezero','aquapark-kdyne','ostry','osserbad-lam','velhartice','spicak','zoo-lohberg','uhlavsky-luh','bila-strz','rodel-englmar','localbahnmuseum','aquacur','povydri','waldwipfelweg','pavilon-skla','arber','churpfalzpark','silberberg'];
    const normalize = value => String(value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase().replace(/ß/g, 'ss').replace(/ё/g, 'е');
    const cards = Array.from(grid.querySelectorAll('.okcard')).map((element, index) => ({
        element, index, id: element.dataset.placeId,
        categories: (element.dataset.categories || '').split(' '),
        chips: (element.dataset.chips || '').split(' '),
        text: normalize(element.dataset.search + ' ' + element.querySelector('.okcard__body').textContent),
        name: element.querySelector('.okcard__title').textContent.trim(),
        drive: Number(element.dataset.driveKm),
        walk: element.dataset.walkKm === '' ? null : Number(element.dataset.walkKm),
        kind: element.dataset.walkKind, rain: element.dataset.rain, transport: element.dataset.transport,
        rank: preferred.includes(element.dataset.placeId) ? preferred.indexOf(element.dataset.placeId) : preferred.length + index
    }));
    const defaults = () => ({category:'all', chips:new Set(), query:'', rain:'all', walk:'all', transport:'all', distance:'100', sort:'recommended', limit:PAGE_SIZE});
    let state = defaults();
    const categoryValues = categoryButtons.map(button => button.dataset.filter);
    const chipValues = chipButtons.map(button => button.dataset.chip);

    function readLocation() {
        const url = new URL(window.location.href);
        const category = url.searchParams.get('ok_category') || new URLSearchParams(url.hash.slice(1)).get('kategorie') || 'all';
        if (categoryValues.includes(category)) state.category = category;
        state.query = (url.searchParams.get('ok_q') || '').slice(0, 160);
        state.chips = new Set((url.searchParams.get('ok_chips') || '').split(',').filter(value => chipValues.includes(value)));
        parameters.forEach(select => {
            const value = url.searchParams.get('ok_' + select.dataset.outdoorParam);
            if (value && Array.from(select.options).some(option => option.value === value)) state[select.dataset.outdoorParam] = value;
        });
        const sortValue = url.searchParams.get('ok_sort');
        if (sortValue && Array.from(sort.options).some(option => option.value === sortValue)) state.sort = sortValue;
    }
    function saveLocation() {
        const url = new URL(window.location.href);
        const values = {category:state.category, q:state.query, chips:Array.from(state.chips).join(','), rain:state.rain, walk:state.walk, transport:state.transport, distance:state.distance, sort:state.sort};
        Object.entries(values).forEach(([key,value]) => {
            if (!value || value === 'all' || (key === 'distance' && value === '100') || value === 'recommended') url.searchParams.delete('ok_' + key);
            else url.searchParams.set('ok_' + key, value);
        });
        if (url.hash.startsWith('#kategorie=')) url.hash = '';
        try { window.history.replaceState(null, '', url.pathname + url.search + url.hash); } catch (_) { /* Private browsing may limit history. */ }
    }
    function matches(card, ignoreCategory) {
        if (!ignoreCategory && state.category !== 'all' && !card.categories.includes(state.category)) return false;
        if (Array.from(state.chips).some(chip => !card.chips.includes(chip))) return false;
        if (state.rain !== 'all' && card.rain !== state.rain) return false;
        if (state.transport !== 'all' && card.transport !== state.transport) return false;
        if (card.drive > Number(state.distance)) return false;
        if (state.walk === 'short' && (card.walk === null || card.walk > 3)) return false;
        if (state.walk === 'medium' && (card.walk === null || card.walk <= 3 || card.walk > 8)) return false;
        if (state.walk === 'long' && (card.walk === null || card.walk <= 8)) return false;
        if (['venue','flexible','sport'].includes(state.walk) && card.kind !== state.walk) return false;
        const terms = normalize(state.query.trim()).split(/\s+/).filter(Boolean);
        return terms.every(term => card.text.includes(term));
    }
    function synchronizeControls() {
        search.value = state.query;
        parameters.forEach(select => { select.value = state[select.dataset.outdoorParam]; });
        sort.value = state.sort;
        categoryButtons.forEach(button => {
            const active = button.dataset.filter === state.category;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', String(active));
        });
        chipButtons.forEach(button => {
            const active = state.chips.has(button.dataset.chip);
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', String(active));
        });
        if (activeCount) {
            const total = state.chips.size + ['rain','walk','transport'].filter(key => state[key] !== 'all').length + (state.distance !== '100' ? 1 : 0);
            activeCount.hidden = total === 0;
            activeCount.textContent = String(total);
            activeCount.setAttribute('aria-label', (activeCount.dataset.labelTemplate || '{count}').replace('{count}', String(total)));
        }
    }
    function render(persist = true) {
        const ordered = cards.slice().sort((a,b) => {
            if (state.sort === 'distance') return a.drive - b.drive || a.rank - b.rank;
            if (state.sort === 'name') return a.name.localeCompare(b.name, document.documentElement.lang || 'cs');
            return a.rank - b.rank;
        });
        const matching = ordered.filter(card => matches(card, false));
        const visible = new Set(matching.slice(0, state.limit));
        const fragment = document.createDocumentFragment();
        ordered.forEach(card => { card.element.hidden = !visible.has(card); fragment.appendChild(card.element); });
        grid.appendChild(fragment);
        categoryButtons.forEach(button => {
            const number = button.querySelector('.okfilter__num');
            if (number) number.textContent = String(cards.filter(card => matches(card, true) && (button.dataset.filter === 'all' || card.categories.includes(button.dataset.filter))).length);
        });
        count.textContent = (guide.dataset.countTemplate || 'Zobrazená místa: {shown} z {total}').replace('{shown}', String(visible.size)).replace('{total}', String(matching.length));
        empty.hidden = matching.length !== 0;
        more.hidden = matching.length <= state.limit;
        synchronizeControls();
        if (persist) saveLocation();
    }
    function changed() { state.limit = PAGE_SIZE; render(); }
    function reset(focusSearch) { state = defaults(); render(); if (focusSearch) search.focus({preventScroll:true}); }

    form.addEventListener('submit', event => { event.preventDefault(); changed(); });
    form.addEventListener('reset', event => { event.preventDefault(); reset(false); });
    search.addEventListener('input', () => { state.query = search.value; changed(); });
    categoryButtons.forEach(button => button.addEventListener('click', () => { state.category = button.dataset.filter; changed(); }));
    chipButtons.forEach(button => button.addEventListener('click', () => {
        const chip = button.dataset.chip;
        state.chips.has(chip) ? state.chips.delete(chip) : state.chips.add(chip);
        changed();
    }));
    parameters.forEach(select => select.addEventListener('change', () => { state[select.dataset.outdoorParam] = select.value; changed(); }));
    sort.addEventListener('change', () => { state.sort = sort.value; changed(); });
    guide.querySelectorAll('[data-outdoor-clear]').forEach(button => button.addEventListener('click', () => reset(true)));
    more.addEventListener('click', () => {
        const previouslyVisible = new Set(cards.filter(card => !card.element.hidden));
        state.limit += PAGE_SIZE;
        render();
        const next = Array.from(grid.children).find(element => !element.hidden && !previouslyVisible.has(cards.find(card => card.element === element)));
        if (next) next.focus({preventScroll:true});
    });
    document.querySelectorAll('[data-outdoor-quick]').forEach(button => button.addEventListener('click', () => {
        state = defaults();
        if (button.dataset.outdoorQuick === 'rain') state.rain = 'indoor';
        if (button.dataset.outdoorQuick === 'pools') state.category = 'bazeny';
        if (button.dataset.outdoorQuick === 'walk') state.transport = 'walk';
        if (button.dataset.outdoorQuick === 'family') state.category = 'deti';
        render();
        const heading = guide.querySelector('#ok-guide-title');
        heading.tabIndex = -1;
        heading.focus({preventScroll:true});
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (typeof window.khScrollTo === 'function') {
            const header = document.getElementById('header');
            const top = Math.max(0, guide.getBoundingClientRect().top + window.scrollY - (header ? header.offsetHeight : 84) - 14);
            window.khScrollTo(top, {duration:.9, immediate:reduced});
        } else guide.scrollIntoView({behavior:reduced ? 'auto' : 'smooth',block:'start'});
    }));
    window.addEventListener('popstate', () => { state = defaults(); readLocation(); render(false); });
    window.addEventListener('hashchange', () => { if (window.location.hash.startsWith('#kategorie=')) { state = defaults(); readLocation(); render(false); } });

    // Focus before main.js opens the modal, so closing returns to the full card.
    document.addEventListener('click', event => {
        const card = event.target.closest ? event.target.closest('[data-okmodal-open].okcard') : null;
        if (!card || event.target.closest('a,button,input,select,textarea')) return;
        card.focus({preventScroll:true});
    }, true);
    document.addEventListener('keydown', event => {
        const card = event.target.closest ? event.target.closest('[data-okmodal-open].okcard') : null;
        if (!card || event.target !== card || !['Enter',' '].includes(event.key) || event.repeat) return;
        event.preventDefault();
        card.click();
    });
    readLocation();
    render(false);
    guide.dataset.enhanced = 'true';
})();
