/* =============================================================================
   Hotel Kollerhof – animations.js
   Vkusné animace přes GSAP + ScrollTrigger (self-hostované, CSP 'self').
   - Spustí se POUZE pokud je GSAP k dispozici a uživatel nemá zapnutý
     prefers-reduced-motion. Jinak nedělá nic – reveal řeší main.js
     (IntersectionObserver) nebo statické CSS. Web vždy funguje i bez GSAP.
   - Veškerý obsah je viditelný i bez JS (nic neskrýváme natvrdo v CSS).
   - Animujeme pouze transform a opacity. Žádný scroll-jacking.
   ========================================================================== */

(function () {
    "use strict";

    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduce || !window.gsap || !window.ScrollTrigger) return;

    var gsap = window.gsap;

    try {
        gsap.registerPlugin(window.ScrollTrigger);

        // Signál pro main.js, aby nespouštěl vlastní IntersectionObserver reveal.
        document.documentElement.classList.add("gsap-on");

        /* Levý identitní panel zůstává staticky viditelný (žádné skrývání) –
           kritický obsah nikdy nesmí záviset na doběhnutí animace. */

        /* --- Obecný reveal: prvky s .reveal jemně vyjedou při vstupu
               (kromě stagger kontejnerů – ty řešíme přes jejich potomky). --- */
        gsap.utils.toArray(".reveal").forEach(function (el) {
            if (el.classList.contains("reveal--stagger")) return;
            gsap.fromTo(
                el,
                { opacity: 0, y: 26 },
                {
                    opacity: 1, y: 0,
                    duration: 0.7, ease: "power2.out",
                    scrollTrigger: { trigger: el, start: "top 88%", once: true }
                }
            );
        });

        /* --- .reveal--media: obrázek dojede z mírného zvětšení (scale na 1). --- */
        gsap.utils.toArray(".reveal--media img").forEach(function (img) {
            gsap.fromTo(
                img,
                { scale: 1.04 },
                {
                    scale: 1, duration: 1.0, ease: "power2.out",
                    scrollTrigger: { trigger: img, start: "top 90%", once: true }
                }
            );
        });

        /* --- .reveal--stagger: potomci se odhalí postupně (stagger). --- */
        gsap.utils.toArray(".reveal--stagger").forEach(function (cont) {
            var kids = gsap.utils.toArray(cont.children);
            if (!kids.length) return;
            gsap.set(cont, { opacity: 1, y: 0 }); // kontejner zviditelnit (base .reveal ho skrývá)
            gsap.set(kids, { opacity: 0, y: 20 });
            window.ScrollTrigger.batch(kids, {
                start: "top 88%", once: true,
                onEnter: function (batch) {
                    gsap.to(batch, {
                        opacity: 1, y: 0,
                        duration: 0.6, ease: "power2.out",
                        stagger: 0.08, overwrite: true
                    });
                }
            });
        });

        /* --- Landing: kapitoly domu se odhalují se stagger efektem --- */
        var chapters = gsap.utils.toArray(".chapter");
        if (chapters.length) {
            gsap.set(chapters, { opacity: 0, y: 36 });
            window.ScrollTrigger.batch(".chapter", {
                start: "top 86%",
                once: true,
                onEnter: function (batch) {
                    gsap.to(batch, {
                        opacity: 1, y: 0,
                        duration: 0.6, ease: "power2.out",
                        stagger: 0.12, overwrite: true
                    });
                }
            });
        }

        /* Po načtení obrázků přepočítat pozice triggerů (obrázky mění layout). */
        window.addEventListener("load", function () { window.ScrollTrigger.refresh(); });

    } catch (err) {
        /* Pojistka: kdyby cokoli selhalo, nikdy nenecháme obsah skrytý. */
        document.documentElement.classList.remove("gsap-on");
        try { gsap.set(".reveal, .reveal--stagger > *, .reveal--media img, .chapter", { clearProps: "opacity,transform" }); } catch (e) {}
        var hidden = document.querySelectorAll(".reveal");
        for (var i = 0; i < hidden.length; i++) { hidden[i].classList.add("visible"); }
    }
})();
