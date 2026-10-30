# Hotel Kollerhof – web

Profesionální, responzivní a bezpečný web horského hotelu na Šumavě.
Čisté PHP (bez frameworku), vanilla JavaScript (bez jQuery), lineární SVG ikony, žádná emoji.

## Struktura

```
index.php              Úvodní stránka (hero, ubytování, restaurace, sauna, galerie, okolí, kontakt)
rezervace.php          Rezervační/poptávkový formulář + zpracování POST
revir.php              Samostatná stránka o loveckém revíru
includes/
  config.php           Načtení .env, nastavení prostředí
  security.php         Session, CSRF, bezpečnostní hlavičky, CSP, rate limiting
  functions.php        e(), validace, sanitizace, knihovna SVG ikon
  mailer.php           Odeslání e-mailu přes PHPMailer/SMTP (+ fallback log)
  booking-process.php  Validace a zpracování formuláře
  booking-form.php     Sdílená šablona formuláře
  header.php / footer.php
assets/css/style.css   Kompletní styly (teplé dřevo + les)
assets/js/main.js      Menu, sticky header, reveal, lightbox, video, validace
assets/img, assets/video   Místo pro fotky a video
database/inquiries.sql Tabulka pro budoucí ukládání poptávek
.htaccess              Bezpečnostní pravidla Apache
.env.example           Vzor konfigurace (zkopíruj na .env)
```

## Instalace

1. **PHPMailer** (pro reálné odesílání e-mailů):
   ```
   composer install
   ```
   Bez Composeru web funguje, ale poptávky se jen zalogují do `logs/inquiries.log`
   (dokud nedoplníte PHPMailer + SMTP).

2. **Konfigurace:**
   ```
   cp .env.example .env
   ```
   Vyplňte `APP_SECRET` (náhodný řetězec) a SMTP údaje.
   Heslo SMTP patří POUZE do `.env`, nikdy do kódu ani Gitu.

3. Spusťte na PHP serveru (Apache + PHP 8.0+).

## Co je potřeba ještě doplnit (placeholdery v kódu)

- **Fotky** – nahraďte `[MÍSTO PRO FOTO]` reálnými obrázky (`assets/img/`).
  V galerii lze fotkám přidat `data-src="assets/img/...jpg"` (lightbox je pak zobrazí).
- **Hero foto/video** – `.hero__media` v CSS (řádek s komentářem) + `assets/video/hero-video.mp4`.
- **Informace o revíru** – `revir.php` (rozloha, druhy zvěře, lov, ceník, kontakt).
- **Sauna** – cena, provozní doba, kapacita (`index.php`, sekce Sauna).
- **Sociální sítě** – odkazy v `footer.php`.
- **Otevírací doba** – dle potřeby.
- **Ceník** – ověřte ceny (původní platnost od 1. 7. 2023).

## Produkční checklist

```
[ ] zapnout HTTPS (a v .htaccess odkomentovat přesměrování + HSTS)
[ ] APP_ENV=production (vypne display_errors, chyby jen do logu)
[ ] nastavit SMTP přes ověřený e-mail hotelu
[ ] nastavit silné heslo SMTP (pouze v .env)
[ ] neukládat .env do Gitu
[ ] nastavit správná práva souborů (.env nečitelné z webu)
[ ] otestovat formulář (validace + odeslání)
[ ] otestovat odeslání e-mailu
[ ] otestovat mobil (375 px i landscape)
[ ] otestovat rychlost webu
[ ] zkontrolovat CSP v konzoli prohlížeče (žádné blokované zdroje)
```

## Bezpečnost (přehled implementovaného)

- Validace a sanitizace na frontendu i backendu, escapování výstupu (`e()`).
- CSRF token, honeypot, časová kontrola (min. 3 s), rate limiting (session).
- Ochrana proti mail header injection (čištění jednořádkových polí).
- Bezpečná session (HttpOnly, SameSite=Strict, Secure přes HTTPS).
- Bezpečnostní hlavičky + realistická Content Security Policy.
- `.htaccess` zakazuje výpis složek a přístup k citlivým souborům.
- Žádný inline JS, žádné `eval`, žádné veřejné API klíče.
```
