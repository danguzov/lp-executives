# LP Executives — plan migracije

Izvor: `wp-sajt/` (kod) i `wp-sajt/lpexecut_comlpexecutivescomnew.sql`.
Živi sajt: https://lp-executives.com/
Analiza: `MIGRATION.md`

Status: danas samo početna, sekcija po sekcija. `/blog/` ostaje bez pet starih URL-ova članaka. Sve case study stranice ostaju za kasnije. Mejl forme se ne vezuje dok klijent ne potvrdi adresu.

Posle svake tačke ažurirati `MIGRATION.md` i stati na pregled.

## 1. Analiza

Urađeno. Rezultat je `MIGRATION.md`: stranice, tipovi sadržaja, taksonomije, meni, widgeti, URL-ovi, forme, shortcode, custom polja, SEO, treći servisi, cron i predlog Laravel strukture.

## 2. Pravila i postavka

Laravel (već 13.17 u repou), Blade, Tailwind, Vite. Admin panel se ne pravi. Cursor rules:

- dizajn i sadržaj moraju biti isti kao na originalu, bez izmena na svoju ruku
- čist Laravel kod, Blade komponente, bez dupliranja
- bez N+1 upita
- posle svake faze ažurirati `MIGRATION.md` i stati na pregled

## 3. Baza i sadržaj

Migracije i modeli po `MIGRATION.md`, obične tabele umesto `wp_postmeta`. Artisan komanda za import iz WP baze, bezbedna za više pokretanja.

Preneti stranice osim `/case-studies/`, medije, ACF meni i globalne opcije, custom polja, SEO. `/blog/` ostaje. Pet blog članaka, blog kategorije, tagovi, Flamingo i newsletter se ne prenose. Tri pojedinačne studije čekaju odluku.

Na kraju ispisati uporedni broj zapisa u WP i Laravelu.

## 4. Dizajn

Izgled iz teme `wp-sajt/wp-content/themes/lp-executives` (šabloni, SCSS, Tailwind, fontovi, skripte). Provera na https://lp-executives.com/. Širine 360, 768, 1024, 1440 i 1920, bez horizontalnog skrola. Meni (overlay), Swiper i animacije (GSAP, Matter.js, Spline).

Redosled: početna, Services, About us, Contact Us, Blog (`/blog/`), Privacy Policy, 404. Lista `/case-studies/` se ne pravi. Pojedinačni blog članak se ne pravi.

## 5. Funkcionalnosti

Kontakt forma Get in touch (validacija i zaštita od botova). Primalac mejla ostaje prazan dok klijent ne potvrdi adresu posle migracije mejlova. Newsletter se ne pravi. GA4 `G-MR3TTBGQD2`, LinkedIn, Spline scene. Admin panel samo ako zatreba za ručni unos LinkedIn objava. Testovi za formu, glavne rute i import.

## 6. SEO

Svi stari URL-ovi iz `MIGRATION.md` ostaju isti. Gde to nije moguće, 301. Title, description, canonical, Open Graph i schema. `sitemap.xml`, `robots.txt`, 404. Test koji proverava svaki stari URL.

## 7. Optimizacija i bezbednost

WebP, srcset, lazy loading, minifikovan CSS/JS, keš upita i stranica, indeksi. Ukloniti nepotrebne biblioteke. Cilj Lighthouse 90+ na mobilnom. CSRF, XSS, upload i rate limiting na kontakt formi.

## 8. Završna provera

Uporediti novi sajt sa originalom, stranicu po stranicu. Prvo lista razlika, pokvarenih linkova i nedostajućih funkcija, pa tek onda ispravke. Na kraju `DEPLOY.md` sa produkcijom i povratom na stari sajt.
