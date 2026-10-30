/* =============================================================================
   Hotel Kollerhof – main.js
   Čistý JavaScript bez knihoven (žádné jQuery, žádný inline JS, žádné video).
   Moduly:
     A) Mobilní menu (otevření/zavření, Escape, focus trap, zámek scrollu)
     B) Sticky header (tmavší pozadí po scrollu)
     C) Reveal animace (IntersectionObserver, respektuje reduced-motion)
     D) Aktivní položka v menu podle scrollu (scrollspy)
     E) Galerie – lightbox (prev/next, Escape, swipe, přístupné ovládání)
     F) Frontend validace formuláře (chyby pod poli, žádné alerty)
   ========================================================================== */

(function () {
    "use strict";

    var uiMessages = {};
    try { uiMessages = JSON.parse((document.getElementById('kh-translations') || {}).textContent || '{}'); } catch (error) {}
    function uiText(message) { return uiMessages[message] || message; }

    var prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    function getFocusable(container) {
        return Array.prototype.slice.call(
            container.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), ' +
                'select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )
        ).filter(function (el) {
            return el.offsetParent !== null || el === document.activeElement;
        });
    }

    /* Lenis instance (nastaví modul S); sdílí ji lockScroll/unlockScroll. */
    var khLenis = null;
    // Share Lenis' current frame with photographic stories; no second animation clock.
    var scrollSubscribers = new Set();
    var nativeScrollFrame = 0;
    function notifyScroll() { scrollSubscribers.forEach(function (render) { render(window.scrollY); }); }
    window.khOnScroll = function (render) {
        scrollSubscribers.add(render);
        return function () { scrollSubscribers.delete(render); };
    };
    window.addEventListener('scroll', function () {
        if (khLenis || nativeScrollFrame) return;
        nativeScrollFrame = requestAnimationFrame(function () { nativeScrollFrame = 0; notifyScroll(); });
    }, { passive: true });
    window.khScrollTo = function (top, options) {
        options = options || {};
        if (khLenis) {
            if (options.immediate) khLenis.resize();
            khLenis.scrollTo(top, { immediate: !!options.immediate, duration: options.duration || .9 });
        } else window.scrollTo({ top: top, behavior: options.immediate || window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    };

    function anyOverlayOpen() {
        return !!document.querySelector(".navmenu.is-open, .lightbox.is-open, .okmodal.is-open");
    }

    function lockScroll() {
        document.body.classList.add("no-scroll");
        document.documentElement.classList.add("no-scroll");
        if (khLenis) khLenis.stop();
    }
    function unlockScroll() {
        if (!anyOverlayOpen()) {
            document.body.classList.remove("no-scroll");
            document.documentElement.classList.remove("no-scroll");
            if (khLenis) khLenis.start();
        }
    }

    function slice(nodeList) { return Array.prototype.slice.call(nodeList); }

    /* =========================================================================
       S) LENIS – MĚKKÝ SCROLL (jen desktop ≥1024 px, ne reduced-motion)
          Scrolluje skutečný dokument (žádný transform), takže position:sticky, kotvy
          i fixní header fungují. Pod overlayem (menu/lightbox/modal) se zastaví
          přes lockScroll/unlockScroll. Na mobilu/při reduced-motion = nativní.
       ====================================================================== */
    (function smoothScroll() {
        var DESKTOP = window.matchMedia("(min-width: 1024px)");
        var reducedQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
        var GAP = 14;
        var rafId = null, onGsap = false;

        function headerOffset() {
            var h = document.getElementById("header");
            return (h ? h.offsetHeight : 84) + GAP;
        }
        function shouldRun() {
            return DESKTOP.matches && !reducedQuery.matches && !!window.Lenis;
        }
        function tickGsap(time) { if (khLenis) khLenis.raf(time * 1000); }
        function raf(t) { if (!khLenis) return; khLenis.raf(t); rafId = window.requestAnimationFrame(raf); }

        function setup() {
            if (khLenis || !shouldRun()) return;
            khLenis = new window.Lenis({ lerp: 0.115, wheelMultiplier: 1, smoothWheel: true, syncTouch: false });
            khLenis.on('scroll', notifyScroll);
            if (window.gsap && window.gsap.ticker) {
                if (window.ScrollTrigger) khLenis.on("scroll", window.ScrollTrigger.update);
                window.gsap.ticker.add(tickGsap);
                window.gsap.ticker.lagSmoothing(0);
                onGsap = true;
            } else {
                rafId = window.requestAnimationFrame(raf);
            }
            // Pokud je při startu otevřený overlay (úvodní opona), začni zastavený.
            if (anyOverlayOpen() || document.body.classList.contains("no-scroll")) khLenis.stop();
        }
        function teardown() {
            if (!khLenis) return;
            if (onGsap && window.gsap && window.gsap.ticker) { window.gsap.ticker.remove(tickGsap); window.gsap.ticker.lagSmoothing(500, 33); onGsap = false; }
            if (rafId) { window.cancelAnimationFrame(rafId); rafId = null; }
            khLenis.destroy();
            khLenis = null;
        }
        function syncEnv() { shouldRun() ? setup() : teardown(); }

        /* Kotvy: same-page #id i stranka.php#id (jen pokud je to aktuální stránka). */
        function sameDocHash(a) {
            var raw = a.getAttribute("href");
            if (!raw) return null;
            if (raw.charAt(0) === "#") return raw;
            var i = raw.indexOf(".php#");
            if (i === -1) return null;
            var page = raw.slice(0, i + 4);
            var here = location.pathname.split("/").pop() || "index.php";
            return (page === here) ? raw.slice(i + 4) : null;
        }
        document.addEventListener("click", function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            var a = e.target.closest ? e.target.closest("a[href]") : null;
            if (!a || a.target === "_blank") return;
            var hash = sameDocHash(a);
            if (hash === null) return;
            if (hash === "#" || hash === "") { e.preventDefault(); return; }
            var target = document.getElementById(hash.slice(1));
            if (!target) return;
            e.preventDefault();
            if (khLenis) khLenis.scrollTo(target, { offset: -headerOffset(), duration: 0.85 });
            else target.scrollIntoView();
            if (a.classList.contains('skip-link')) {
                target.setAttribute('tabindex', '-1');
                target.focus({ preventScroll: true });
            }
            if (history.replaceState) history.replaceState(null, "", hash);
        });

        function scrollToInitialHash() {
            if (!location.hash || location.hash === "#") return;
            var target = document.getElementById(location.hash.slice(1));
            if (!target) return;
            if (khLenis) khLenis.scrollTo(target, { offset: -headerOffset(), immediate: true });
            else window.scrollTo(0, target.getBoundingClientRect().top + window.pageYOffset - headerOffset());
        }

        syncEnv();
        window.requestAnimationFrame(scrollToInitialHash);
        window.addEventListener("load", scrollToInitialHash);
        if (DESKTOP.addEventListener) DESKTOP.addEventListener("change", syncEnv);
        else if (DESKTOP.addListener) DESKTOP.addListener(syncEnv);
        reducedQuery.addEventListener("change", syncEnv);

        // Úvodní opona (forest.js) neprochází přes lockScroll/unlockScroll – po jejím
        // zmizení musíme Lenis ručně obnovit, jinak by zůstal zastavený.
        document.addEventListener("kh:scroll-release", unlockScroll);
        document.addEventListener("kh:scroll-lock", lockScroll);
    })();

    /* =========================================================================
       A) CELOOBRAZOVKOVÉ MENU (navmenu)
          Otevírá tlačítko #menu-toggle i jakýkoli prvek [data-open-menu].
          Při najetí na odkaz se mění náhledový obrázek na pozadí menu.
       ====================================================================== */
    (function fullscreenMenu() {
        var toggle = document.getElementById("menu-toggle");
        var menu = document.getElementById("navmenu");
        if (!toggle || !menu) return;

        var closeBtn = document.getElementById("navmenu-close");
        var links = Array.prototype.slice.call(menu.querySelectorAll(".navmenu__link"));
        var lastFocused = null;

        function openMenu() {
            lastFocused = document.activeElement;
            menu.inert = false;
            menu.classList.add("is-open");
            menu.setAttribute("aria-hidden", "false");
            toggle.setAttribute("aria-expanded", "true");
            toggle.setAttribute("aria-label", uiText("Zavřít menu"));
            lockScroll();
            var f = getFocusable(menu);
            if (f.length) f[0].focus();
            document.addEventListener("keydown", onKeydown);
        }

        function closeMenu() {
            menu.inert = true;
            menu.classList.remove("is-open");
            menu.setAttribute("aria-hidden", "true");
            toggle.setAttribute("aria-expanded", "false");
            toggle.setAttribute("aria-label", uiText("Otevřít menu"));
            unlockScroll();
            document.removeEventListener("keydown", onKeydown);
            if (lastFocused) lastFocused.focus();
        }

        function onKeydown(e) {
            if (e.key === "Escape") { closeMenu(); return; }
            if (e.key === "Tab") {
                var f = getFocusable(menu);
                if (!f.length) return;
                var first = f[0];
                var last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault(); last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault(); first.focus();
                }
            }
        }

        toggle.addEventListener("click", function () {
            if (menu.classList.contains("is-open")) closeMenu();
            else openMenu();
        });

        // Další spouštěče (např. tlačítko v heru)
        document.querySelectorAll("[data-open-menu]").forEach(function (el) {
            el.addEventListener("click", openMenu);
        });

        if (closeBtn) closeBtn.addEventListener("click", closeMenu);

        // Klik na odkaz menu zavře (navigace probíhá)
        links.forEach(function (link) {
            link.addEventListener("click", closeMenu);
        });
    })();

    /* =========================================================================
       B) STICKY HEADER
       ====================================================================== */
    (function stickyHeader() {
        var header = document.getElementById("header");
        if (!header) return;
        var lastScrolled = null;
        function onScroll() {
            var scrolled = window.scrollY > 40;
            if (scrolled === lastScrolled) return;
            lastScrolled = scrolled;
            header.classList.toggle("scrolled", scrolled);
        }
        onScroll();
        window.addEventListener("scroll", onScroll, { passive: true });
    })();

    /* =========================================================================
       C) REVEAL ANIMACE
       ====================================================================== */
    (function reveal() {
        var items = document.querySelectorAll(".reveal");
        if (!items.length) return;

        // Pokud reveal řídí GSAP (animations.js), tento modul nic nedělá.
        if (document.documentElement.classList.contains("gsap-on")) return;

        if (prefersReducedMotion || !("IntersectionObserver" in window)) {
            items.forEach(function (el) { el.classList.add("visible"); });
            return;
        }

        var observer = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
        );
        items.forEach(function (el) { observer.observe(el); });
    })();

    /* =========================================================================
       D) SCROLLSPY – aktivní položka v menu podle scrollu
       ====================================================================== */
    (function scrollSpy() {
        var links = document.querySelectorAll(".nav__link[data-section]");
        if (!links.length || !("IntersectionObserver" in window)) return;

        var map = {};
        links.forEach(function (link) {
            var id = link.getAttribute("data-section");
            if (document.getElementById(id)) map[id] = link;
        });

        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    var id = entry.target.id;
                    if (!map[id]) return;
                    if (entry.isIntersecting) {
                        links.forEach(function (l) { l.classList.remove("is-active"); });
                        map[id].classList.add("is-active");
                    }
                });
            },
            { rootMargin: "-45% 0px -50% 0px", threshold: 0 }
        );

        Object.keys(map).forEach(function (id) {
            var section = document.getElementById(id);
            if (section) observer.observe(section);
        });
    })();

    /* =========================================================================
       E) GALERIE – LIGHTBOX (pouze obrázky)
       ====================================================================== */
    (function lightbox() {
        var items = document.querySelectorAll(".gallery__item, .mosaic__item");
        var box = document.getElementById("lightbox");
        if (!items.length || !box) return;

        var stage = document.getElementById("lightbox-stage");
        var caption = document.getElementById("lightbox-caption");
        var btnClose = document.getElementById("lightbox-close");
        var btnPrev = document.getElementById("lightbox-prev");
        var btnNext = document.getElementById("lightbox-next");
        if (!stage || !btnClose || !btnPrev || !btnNext) return; // neúplný markup: neaktivovat

        var data = Array.prototype.map.call(items, function (item) {
            var img = item.querySelector("img");
            var cap = item.getAttribute("data-caption") || "";
            return {
                // alt drží popisek jen pro přístupnost obrázku; v lightboxu se text NEzobrazuje
                alt: (img && img.alt) || cap || "",
                src: item.getAttribute("data-src") || (img ? img.getAttribute("src") : "")
            };
        });

        var allData = data.slice();
        var current = 0;
        var lastFocused = null;

        function render(index) {
            current = (index + data.length) % data.length;
            var d = data[current];
            stage.innerHTML = "";
            if (d.src) {
                var img = document.createElement("img");
                img.src = d.src;
                img.alt = d.alt;
                stage.appendChild(img);
            }
            // Žádné automatické popisky v lightboxu – jen fotka a ovládání.
            if (caption) { caption.textContent = (current + 1) + " / " + data.length + " — " + d.alt; caption.hidden = false; }
        }

        function open(index) {
            lastFocused = document.activeElement;
            var visibleItems = Array.prototype.filter.call(items, function (item) { return item.getClientRects().length > 0; });
            data = visibleItems.map(function (item) { return allData[Array.prototype.indexOf.call(items, item)]; });
            render(Math.max(0, visibleItems.indexOf(items[index])));
            box.inert = false;
            box.classList.add("is-open");
            box.setAttribute("aria-hidden", "false");
            lockScroll();
            btnClose.focus();
            document.addEventListener("keydown", onKeydown);
        }

        function close() {
            box.inert = true;
            box.classList.remove("is-open");
            box.setAttribute("aria-hidden", "true");
            unlockScroll();
            document.removeEventListener("keydown", onKeydown);
            if (lastFocused) lastFocused.focus();
        }

        function onKeydown(e) {
            if (e.key === "Escape") { close(); return; }
            if (e.key === "ArrowLeft") { render(current - 1); return; }
            if (e.key === "ArrowRight") { render(current + 1); return; }
            if (e.key === "Tab") { // focus-trap (zavřít / předchozí / další)
                var f = getFocusable(box);
                if (!f.length) return;
                var first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        }

        items.forEach(function (item, i) {
            item.addEventListener("click", function (event) {
                if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
                event.preventDefault();
                open(i);
            });
        });
        btnClose.addEventListener("click", close);
        btnPrev.addEventListener("click", function () { render(current - 1); });
        btnNext.addEventListener("click", function () { render(current + 1); });
        box.addEventListener("click", function (e) { if (e.target === box) close(); });

        var startX = 0;
        box.addEventListener("touchstart", function (e) {
            startX = e.changedTouches[0].clientX;
        }, { passive: true });
        box.addEventListener("touchend", function (e) {
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) render(current + (dx < 0 ? 1 : -1));
        }, { passive: true });
    })();

    /* =========================================================================
       F) FRONTEND VALIDACE FORMULÁŘE
          (Backend validuje znovu – frontendu nikdy nevěříme samostatně.)
       ====================================================================== */
    (function formValidation() {
        var forms = slice(document.querySelectorAll("form[data-validate]"));
        if (!forms.length) return;

        var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        function setError(field, message) {
            var group = field.closest(".form__group");
            if (!group) return;
            var existing = group.querySelector(".form__error");
            if (!existing) {
                existing = document.createElement("span");
                existing.className = "form__error";
                existing.setAttribute("role", "alert");
                group.appendChild(existing);
            }
            existing.textContent = uiText(message);
            field.setAttribute("aria-invalid", "true");
        }
        function clearError(field) {
            var group = field.closest(".form__group");
            if (!group) return;
            var existing = group.querySelector(".form__error");
            if (existing) existing.textContent = "";
            field.removeAttribute("aria-invalid");
        }

        function validateField(form, field) {
            var name = field.name;
            var value = (field.value || "").trim();
            switch (name) {
                case "name":
                    if (!value) return "Vyplňte prosím jméno a příjmení.";
                    if (value.length < 2) return "Jméno je příliš krátké.";
                    return "";
                case "email":
                    if (!value) return "Vyplňte prosím e-mail.";
                    if (!emailRe.test(value)) return "Zadejte prosím platný e-mail.";
                    return "";
                case "phone":
                    if (!value) return "Vyplňte prosím telefon.";
                    if (value.replace(/\D/g, "").length < 6) return "Zadejte prosím platné telefonní číslo.";
                    return "";
                case "arrival":
                    if (!value) return "Vyberte prosím datum příjezdu.";
                    return "";
                case "departure":
                    if (!value) return "Vyberte prosím datum odjezdu.";
                    var arr = form.querySelector('[name="arrival"]');
                    if (arr && arr.value && value <= arr.value) return "Datum odjezdu musí být po datu příjezdu.";
                    return "";
                case "guests":
                    if (!value || parseInt(value, 10) < 1) return "Zadejte prosím počet osob (alespoň 1).";
                    return "";
            }
            // Obecné povinné pole (selecty typu akce / ubytování / stravování apod.)
            if (field.required && !value) {
                return field.tagName.toLowerCase() === "select" ? "Vyberte prosím možnost." : "Vyplňte prosím toto pole.";
            }
            return "";
        }

        forms.forEach(function (form) {
            var fields = slice(form.querySelectorAll("input, select, textarea"));
            fields.forEach(function (field) {
                if (field.name === "website" || field.type === "hidden") return;
                field.addEventListener("blur", function () {
                    if (field.name === "consent") return;
                    var msg = validateField(form, field);
                    if (msg) setError(field, msg); else clearError(field);
                });
                field.addEventListener("input", function () {
                    if (field.getAttribute("aria-invalid") === "true" && !validateField(form, field)) clearError(field);
                });
            });

            form.addEventListener("submit", function (e) {
                var firstInvalid = null;
                fields.forEach(function (field) {
                    if (field.name === "website" || field.type === "hidden" || field.name === "consent") return;
                    var msg = validateField(form, field);
                    if (msg) { setError(field, msg); if (!firstInvalid) firstInvalid = field; }
                    else clearError(field);
                });
                var consent = form.querySelector('[name="consent"]');
                if (consent && !consent.checked) {
                    setError(consent, "Pro odeslání je nutný souhlas se zpracováním osobních údajů.");
                    if (!firstInvalid) firstInvalid = consent;
                } else if (consent) {
                    clearError(consent);
                }
                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({ behavior: prefersReducedMotion ? "auto" : "smooth", block: "center" });
                } else {
                    var btn = form.querySelector(".form__submit");
                    if (btn) { btn.disabled = true; btn.style.opacity = "0.7"; }
                }
            });
        });
    })();

    /* =========================================================================
       G) PŘECHOD NA REVÍR
          Klik na "Revír" v menu spustí celoobrazovkovou animaci (kreslení
          parohů) a teprve poté přejde na revir.php. Při reduced-motion se
          přechod přeskočí a odkaz funguje normálně.
       ====================================================================== */
    (function deerGate() {
        var gate = document.getElementById("deer-gate");
        if (!gate || prefersReducedMotion) return;
        var link = document.querySelector('.navmenu__link[href="revir.php"]');
        if (!link) return;

        link.addEventListener("click", function (e) {
            e.preventDefault();
            gate.classList.add("is-active");
            gate.setAttribute("aria-hidden", "false");
            document.body.classList.add("no-scroll");
            window.setTimeout(function () { window.location.href = "revir.php"; }, 2100);
        });
    })();

    /* =========================================================================
       J) HOVER IMAGE CYCLING
          Prvek [data-hover-gallery] s polem fotek: při najetí myší (nebo focusu
          karty) se obrázky plynule střídají crossfade efektem; po odjetí se
          zastaví a zůstane poslední snímek. Jen myš (hover+fine), ne reduced-motion.
       ====================================================================== */
    (function hoverGallery() {
        if (prefersReducedMotion) return;
        if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;

        slice(document.querySelectorAll("[data-hover-gallery]")).forEach(initOne);

        function initOne(root) {
            var list;
            try { list = JSON.parse(root.getAttribute("data-hover-gallery")); }
            catch (e) { return; }
            if (!Array.isArray(list) || list.length < 2) return;

            var base = root.querySelector(".hover-gallery__base");
            var top = root.querySelector(".hover-gallery__top");
            if (!base || !top) return;

            var i = 0, timer = null, warmed = false, busy = false;
            var focusEl = root.closest("a, button") || root;

            function warm() {
                if (warmed) return;
                warmed = true;
                list.forEach(function (src) { var im = new Image(); im.src = src; });
            }

            function step() {
                if (busy) return;
                busy = true;
                var n = (i + 1) % list.length;
                var src = list[n];
                var settled = false, fallback = null;
                top.src = src;
                var done = function (e) {
                    if (e && e.propertyName && e.propertyName !== "opacity") return;
                    if (settled) return; // proběhne jen jednou (transitionend NEBO fallback)
                    settled = true;
                    if (fallback) window.clearTimeout(fallback);
                    top.removeEventListener("transitionend", done);
                    base.src = src; // commit – tohle je nově „poslední snímek"
                    var t = top.style.transition;
                    top.style.transition = "none";
                    top.style.opacity = "0";
                    void top.offsetHeight; // reflow, pak vrátit přechod
                    top.style.transition = t;
                    i = n;
                    busy = false;
                };
                top.addEventListener("transitionend", done);
                fallback = window.setTimeout(done, 900); // pojistka, kdyby transitionend nepřišel
                var reveal = function () { top.style.opacity = "1"; };
                if (top.decode) { top.decode().then(reveal).catch(reveal); }
                else { reveal(); }
            }

            function start() { if (timer) return; warm(); timer = window.setInterval(step, 1500); }
            function stop() { if (timer) { window.clearInterval(timer); timer = null; } }

            root.addEventListener("mouseenter", start);
            root.addEventListener("mouseleave", stop);
            focusEl.addEventListener("focus", start);
            focusEl.addEventListener("blur", stop);
        }
    })();

    /* =========================================================================
       I) KOLLERHOF BĚHEM DNE (sticky scrollytelling)
          Lepkavý obraz crossfade mění podle kroku, který je u středu viewportu.
          Sticky se zapne jen na desktopu (≥901px) a mimo reduced-motion; jinak
          zůstane statický skládaný fallback (každý krok má vlastní fotku).
       ====================================================================== */
    (function dayStory() {
        var root = document.querySelector("[data-day-story]");
        if (!root) return;
        var steps = slice(root.querySelectorAll("[data-story-step]"));
        var images = slice(root.querySelectorAll(".day-story__image"));
        if (steps.length < 2 || images.length !== steps.length) return;
        if (prefersReducedMotion || !("IntersectionObserver" in window)) return; // skládaný fallback zůstává

        var mq = window.matchMedia("(min-width: 901px)");
        var io = null;

        function setActive(i) {
            images.forEach(function (im, n) { im.classList.toggle("is-active", n === i); });
            steps.forEach(function (st, n) { st.classList.toggle("is-current", n === i); });
        }

        function enable() {
            if (io) return;
            root.classList.add("is-ready");
            io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) setActive(steps.indexOf(en.target));
                });
            }, { rootMargin: "-45% 0px -45% 0px", threshold: 0 });
            steps.forEach(function (s) { io.observe(s); });
        }

        function disable() {
            if (io) { io.disconnect(); io = null; }
            root.classList.remove("is-ready");
            setActive(0);
        }

        function sync() { mq.matches ? enable() : disable(); }
        sync();
        if (mq.addEventListener) mq.addEventListener("change", sync);
        else if (mq.addListener) mq.addListener(sync);
    })();

    /* =========================================================================
       K) FILTR MÍST (okoli.php)
          Tlačítka [data-filter] přepínají viditelnost karet [data-categories].
          aria-pressed, aria-live počet, deep-link přes #kategorie=.
       ====================================================================== */
    (function placeFilter() {
        var grid = document.querySelector("[data-okgrid]");
        if (!grid) return;
        var bar = document.querySelector(".okfilter");
        var btns = bar ? slice(bar.querySelectorAll(".okfilter__btn")) : [];
        var chipBtns = slice(document.querySelectorAll(".okchip"));
        var cards = slice(grid.querySelectorAll(".okcard"));
        var count = document.querySelector(".okfilter__count");
        var empty = document.querySelector(".okempty");
        var search = document.getElementById("okoli-search");
        var moreBtn = document.querySelector("[data-okmore]");
        var situations = slice(document.querySelectorAll("[data-okto]"));
        var LIMIT = 12;

        var activeFilter = "all", activeChips = [], query = "", expanded = false;

        function searchText(value) {
            return value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }

        function cardMatches(c) {
            if (activeFilter !== "all") {
                var cats = (c.getAttribute("data-categories") || "").split(/\s+/);
                if (cats.indexOf(activeFilter) === -1) return false;
            }
            if (activeChips.length) {
                var chips = (c.getAttribute("data-chips") || "").split(/\s+/);
                for (var i = 0; i < activeChips.length; i++) {
                    if (chips.indexOf(activeChips[i]) === -1) return false;
                }
            }
            if (query && searchText((c.getAttribute("data-search") || "") + " " + c.textContent).indexOf(query) === -1) return false;
            return true;
        }

        function apply() {
            var isDefault = (activeFilter === "all" && !activeChips.length && !query);
            var matched = 0;
            cards.forEach(function (c) {
                var ok = cardMatches(c);
                if (ok) matched++;
                // Ve výchozím stavu (bez filtru/hledání) ukaž jen prvních 12, dokud uživatel nerozbalí.
                var visible = ok && (!isDefault || expanded || matched <= LIMIT);
                c.hidden = !visible;
            });
            btns.forEach(function (b) {
                var on = b.getAttribute("data-filter") === activeFilter;
                b.classList.toggle("is-active", on);
                b.setAttribute("aria-pressed", on ? "true" : "false");
            });
            var limited = isDefault && !expanded && matched > LIMIT;
            if (count) {
                count.textContent = uiText(limited ? "Zobrazená místa: {shown} z {total}" : "Zobrazená místa: {total}")
                    .replace('{shown}', String(LIMIT)).replace('{total}', String(matched));
            }
            if (empty) empty.hidden = matched !== 0;
            if (moreBtn) moreBtn.hidden = !limited;
        }

        function syncChipButtons() {
            chipBtns.forEach(function (b) {
                var on = activeChips.indexOf(b.getAttribute("data-chip")) > -1;
                b.classList.toggle("is-active", on);
                b.setAttribute("aria-pressed", on ? "true" : "false");
            });
        }

        btns.forEach(function (b) {
            b.addEventListener("click", function () {
                activeFilter = b.getAttribute("data-filter");
                apply();
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, "",
                        activeFilter === "all" ? window.location.pathname + window.location.search : "#kategorie=" + activeFilter);
                }
            });
        });

        chipBtns.forEach(function (b) {
            b.addEventListener("click", function () {
                var slug = b.getAttribute("data-chip");
                var idx = activeChips.indexOf(slug);
                if (idx > -1) activeChips.splice(idx, 1); else activeChips.push(slug);
                syncChipButtons();
                apply();
            });
        });

        if (search) {
            search.addEventListener("input", function () { query = searchText(search.value.trim()); apply(); });
        }
        if (moreBtn) {
            moreBtn.addEventListener("click", function () { expanded = true; apply(); });
        }

        // Dlaždice „podle situace" nastaví filtr / štítek a sjedou k průvodci.
        situations.forEach(function (s) {
            s.addEventListener("click", function () {
                var f = s.getAttribute("data-filter");
                var ch = s.getAttribute("data-chip");
                activeChips = ch ? [ch] : [];
                activeFilter = f || "all";
                query = "";
                if (search) search.value = "";
                syncChipButtons();
                apply();
                var target = document.getElementById("pruvodce");
                if (!target) return;
                if (khLenis) {
                    var h = document.getElementById("header");
                    khLenis.scrollTo(target, { offset: -((h ? h.offsetHeight : 84) + 14), duration: 0.85 });
                } else {
                    target.scrollIntoView();
                }
            });
        });

        function fromHash() {
            var m = /#kategorie=([\w-]+)/.exec(window.location.hash);
            return (m && btns.some(function (b) { return b.getAttribute("data-filter") === m[1]; })) ? m[1] : "all";
        }
        activeFilter = fromHash();
        apply();
        window.addEventListener("hashchange", function () { activeFilter = fromHash(); apply(); });
    })();

    /* =========================================================================
       L) DETAIL VÝLETU – MODÁLNÍ PANEL (okoli.php)
          Otevře sdílený #okoli-modal a naklonuje do něj detail z karty (template).
          Focus-trap, Escape, klik mimo, zamknutí scrollu (+ Lenis stop).
       ====================================================================== */
    (function placeModal() {
        var modal = document.getElementById("okoli-modal");
        if (!modal) return;

        var dialog = modal.querySelector(".okmodal__dialog");
        var bodyEl = modal.querySelector(".okmodal__body");
        var titleEl = modal.querySelector(".okmodal__title");
        var catEl = modal.querySelector(".okmodal__cat");
        var mediaEl = modal.querySelector(".okmodal__media");
        var lastFocused = null;

        function open(card) {
            lastFocused = document.activeElement;
            var t = card.querySelector(".okcard__title");
            titleEl.textContent = t ? t.textContent : "";
            var c = card.querySelector(".okcard__cat");
            if (c) { catEl.textContent = c.textContent.trim(); catEl.hidden = false; } else { catEl.hidden = true; }

            mediaEl.innerHTML = "";
            var img = card.querySelector(".okcard__img");
            if (img) {
                var ni = document.createElement("img");
                ni.className = "okmodal__img";
                ni.src = img.currentSrc || img.src;
                ni.alt = img.alt || "";
                mediaEl.appendChild(ni);
                mediaEl.hidden = false;
            } else {
                var ph = card.querySelector(".img-placeholder");
                if (ph) { mediaEl.appendChild(ph.cloneNode(true)); mediaEl.hidden = false; }
                else mediaEl.hidden = true;
            }

            bodyEl.innerHTML = "";
            var tpl = card.querySelector(".okcard__tpl");
            if (tpl && "content" in tpl) bodyEl.appendChild(tpl.content.cloneNode(true));

            modal.classList.add("is-open");
            modal.setAttribute("aria-hidden", "false");
            lockScroll();
            bodyEl.scrollTop = 0;
            var f = getFocusable(dialog);
            (f[0] || dialog).focus();
            document.addEventListener("keydown", onKeydown);
        }

        function close() {
            modal.classList.remove("is-open");
            modal.setAttribute("aria-hidden", "true");
            bodyEl.innerHTML = "";
            mediaEl.innerHTML = "";
            unlockScroll();
            document.removeEventListener("keydown", onKeydown);
            if (lastFocused) lastFocused.focus();
        }

        function onKeydown(e) {
            if (e.key === "Escape") { close(); return; }
            if (e.key === "Tab") {
                var f = getFocusable(dialog);
                if (!f.length) return;
                var first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        }

        // Delegace na dokument – funguje pro doporučené i pro plný průvodce.
        document.addEventListener("click", function (e) {
            var btn = e.target.closest ? e.target.closest("[data-okmodal-open]") : null;
            if (!btn) return;
            var card = btn.closest(".okcard");
            if (card) open(card);
        });
        modal.addEventListener("click", function (e) {
            if (e.target.closest && e.target.closest("[data-okmodal-close]")) close();
        });
    })();
})();


