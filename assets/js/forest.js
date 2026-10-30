/* =============================================================================
   Hotel Kollerhof – forest.js
   Filmová atmosférická scéna lesa (signature prvek). Čistý JS, žádné knihovny,
   žádný WebGL/3D/canvas – pozadím je reálné video (assets/video/forest.mp4),
   stylované a překryté v forest.css. CSP 'self' OK (media-src 'self').

   Moduly:
     1) forestVideo  – řízení video pozadí každé scény .forest
                       (autoplay jen kde to dává smysl; mobil/úspora dat/
                        reduced-motion -> jen fallback obrázek, video se nestahuje)
     2) introCurtain – úvodní opona #intro před landing page (1x za session)

   Respektuje prefers-reduced-motion: video se nepouští, zůstane klidný fallback;
   úvodní opona se vůbec nezobrazí.
   ========================================================================== */

(function () {
    "use strict";

    var prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    /* =========================================================================
       1) VIDEO POZADÍ – reálné atmosférické video scény .forest
       ====================================================================== */
    (function forestVideo() {
        var videos = Array.prototype.slice.call(
            document.querySelectorAll(".forest__video")
        );
        if (!videos.length) return;

        var smallScreen = window.matchMedia("(max-width: 640px)").matches;
        var saveData = !!(navigator.connection && navigator.connection.saveData);

        // Kdy video vůbec nestahovat (zůstane jen fallback obrázek):
        //  - uživatel chce omezené animace
        //  - malý mobil (výkon / data)
        //  - režim úspory dat
        var skipVideo = prefersReducedMotion || smallScreen || saveData;

        function playSafe(v) {
            // Pojistka k atributu autoplay; tichý fallback, když prohlížeč blokuje.
            var p = v.play();
            if (p && typeof p.catch === "function") p.catch(function () {});
        }

        function disable(v) {
            try {
                v.pause();
                // Odstraní <source> i src, aby se těžké video vůbec nestáhlo.
                while (v.firstChild) v.removeChild(v.firstChild);
                v.removeAttribute("src");
                v.load();
            } catch (e) {}
            v.classList.add("forest__video--off");
        }

        // Deer-gate: filmový přechod do šumavského lesa. Video spustíme od začátku
        // až při aktivaci brány (klik na „Revír") a necháme ho ve smyčce (loop).
        // Přednačteme ho už při otevření menu, aby naběhlo plynule.
        function setupGateVideo(v, gate) {
            var started = false;
            function start() {
                if (started) return;
                started = true;
                try { v.currentTime = 0; } catch (e) {}
                playSafe(v);
            }

            var link = document.querySelector('.navmenu__link[href="revir.php"]');
            if (link) link.addEventListener("click", start, { passive: true });

            if (window.MutationObserver) {
                // Pojistka: spustit, jakmile brána dostane třídu is-active.
                var moGate = new MutationObserver(function () {
                    if (gate.classList.contains("is-active")) start();
                });
                moGate.observe(gate, { attributes: true, attributeFilter: ["class"] });

                // Přednačtení videa při otevření menu (uživatel se chystá klikat).
                var menu = document.getElementById("navmenu");
                if (menu) {
                    var moMenu = new MutationObserver(function () {
                        if (menu.classList.contains("is-open")) {
                            try { v.preload = "auto"; v.load(); } catch (e) {}
                            moMenu.disconnect();
                        }
                    });
                    moMenu.observe(menu, { attributes: true, attributeFilter: ["class"] });
                }
            }
        }

        videos.forEach(function (v) {
            if (skipVideo) { disable(v); return; }
            var gate = v.closest && v.closest(".deer-gate");
            if (gate) { setupGateVideo(v, gate); return; }
            // Viditelné scény (úvodní opona, hero revíru) – přehrát hned.
            playSafe(v);
        });
    })();

    /* =========================================================================
       2) ÚVODNÍ OPONA (#intro) – před landing page, jednou za session
       ====================================================================== */
    (function introCurtain() {
        var intro = document.getElementById("intro");
        if (!intro) return;

        var seen = false;
        try { seen = !!sessionStorage.getItem("kh_intro_seen"); } catch (e) {}

        // Reduced-motion nebo už viděno -> oponu vůbec nezobrazíme.
        if (prefersReducedMotion || seen) {
            intro.parentNode && intro.parentNode.removeChild(intro);
            return;
        }
        try { sessionStorage.setItem("kh_intro_seen", "1"); } catch (e) {}

        var HOLD = 2700;   // jak dlouho scéna drží, než se opona zvedne
        var FADE = 900;    // doba zhasnutí opony
        var done = false;

        document.body.classList.add("no-scroll");
        intro.setAttribute("aria-hidden", "true");

        window.requestAnimationFrame(function () {
            intro.classList.add("is-on");
        });

        function dismiss() {
            if (done) return;
            done = true;
            intro.classList.add("is-leaving");
            document.body.classList.remove("no-scroll");
            // Signál pro main.js, ať po zmizení opony obnoví Lenis (opona neprochází
            // přes lockScroll/unlockScroll, jinak by zůstal zastavený = mrtvý scroll).
            document.dispatchEvent(new CustomEvent("kh:scroll-release"));
            window.setTimeout(function () {
                if (intro.parentNode) intro.parentNode.removeChild(intro);
            }, FADE);
        }

        var timer = window.setTimeout(dismiss, HOLD);

        // Možnost přeskočit (tlačítko, klik, Escape, scroll).
        var skip = intro.querySelector(".intro__skip");
        if (skip) skip.addEventListener("click", function () { window.clearTimeout(timer); dismiss(); });
        intro.addEventListener("click", function () { window.clearTimeout(timer); dismiss(); });
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape" && !done) { window.clearTimeout(timer); dismiss(); }
        });
        window.addEventListener("wheel", function () {
            if (!done) { window.clearTimeout(timer); dismiss(); }
        }, { passive: true, once: true });
    })();
})();
