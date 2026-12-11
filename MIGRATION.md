# Migracija LP Executives — analiza

Izvor istine za sadržaj je WordPress u `wp-sajt/` i SQL dump `wp-sajt/lpexecut_comlpexecutivescomnew.sql` (phpMyAdmin, 10. decembar 2026, MariaDB 11.4). Živi sajt u bazi je `https://lp-executives.com/`.

WordPress je 7.2. Aktivna tema je folder `wp-content/themes/lp-executives` (u `style.css` se zove Resilience, autor Neo Vision, Sage / Acorn / ACF Composer, Tailwind). Prefiks tabela je `wp_`. Jezik sajta je engleski (`WPLANG` prazan). Vremenska zona nije podešena (`timezone_string` prazan, `gmt_offset` 0), pa WordPress radi u UTC. Format datuma je `F j Y`.

U repou već postoji Laravel 13.17 (Livewire starter kit: Blade, Tailwind, Vite, Fortify, Flux). To nije migrirani sajt. Kod za migraciju još nije pisan.

Screenshot folder (`screenshots/`) ne postoji. Stilovi i šabloni stranica jesu u temi, pa je to izvor za izgled, a živi sajt služi za proveru.

Kopije koje nisu živi sajt i ne ulaze u migraciju: teme `ipsum`, `twentytwentyfive`, `twentytwentyfour`, `twentytwentythree`, `twentytwentytwo`, folderi `old_website_backup` i `____/old_website_backup`.

## Dogovoreno sa klijentom (10. decembar 2026)

Instrukcije su date u razgovoru. Kod se ne piše dok se ne zatvore tačke u „Još nije dogovoreno“.

- Izgled se uzima iz teme `wp-sajt/wp-content/themes/lp-executives`: Blade šabloni stranica i sekcija, SCSS, Tailwind (`tailwind.config.js`), fontovi Bebas Neue i Urbanist, `resources/scripts/app.js`. Živi sajt `https://lp-executives.com/` je provera, ne jedini izvor.
- Flamingo se ne uvozi (5640 poruka i 2266 kontakata ostaju u staroj bazi).
- Newsletter se ne pravi. U temi je blok newslettera u `nav-socials.blade.php` već iskomentarisan. Kontakt forma „Get in touch“ ostaje. Adresa primaoca i SMTP se ne vezuju dok klijent sutra ne potvrdi mejl posle migracije sa starog hostinga. Stari zapis u bazi (`v.pavic@lp-executives.com` preko `send.one.com`) ostaje samo kao beleška, ne kao podešavanje novog sajta.
- Stranica `/blog/` ostaje, i stavka menija „Blog“ ostaje. Pet starih URL-ova članaka se ne pravi i ne dobija redirect. Blog kategorije se ne prenose. Profil kompanije je `https://www.linkedin.com/company/l-p-executives/`. LinkedIn feed nije deo današnjeg rada.
- Case studies ostaju sve: lista `/case-studies/`, MyBiotech, Glaass, Qmenta i sekcija na početnoj. Kasnije se odlučuje da li ostaju. URL `/false/` se ne pravi.
- Danas se radi samo početna strana, sekcija po sekcija.
- Botovi: jedini unos na novom sajtu je kontakt forma. Nema komentara i nema javnog mesta na koje bot ostavlja objavu. Forma dobija honeypot i ograničenje broja slanja po IP adresi, dok klijent ne zatraži Turnstile ili reCAPTCHA.

## Još nije dogovoreno

1. LinkedIn na `/blog/`, kasnije. Admin može da čuva ručno dodate „Embed this post“ objave. Automatski feed preko LinkedIn API-ja ne radimo, jer [uslovi](https://learn.microsoft.com/en-us/linkedin/marketing/restricted-use-cases) to zabranjuju na sajtu kompanije.

## Tema

Stranice i case study koriste `index.blade.php`: ACF flexible polje `flexible_content`. Blog (stranica za postove) koristi `home.blade.php`. Pojedinačan post koristi `single-post.blade.php`. 404 koristi `404.blade.php`. Nema `front-page`, `page`, `single-case_study` ni `search` blade šablona.

Meni nije WordPress meni. Header i footer čitaju ACF options grupu `navigation`. Komentari se u šablonima ne iscrtavaju.

Fontovi su lokalni, u `resources/fonts/`: Bebas Neue (naslovi) i Urbanist (tekst, više težina i italic). Boje u `tailwind.config.js`: `blue-marguerite` (500 = `#6c63ff`) i `mine-shaft`.

Front-end biblioteke u `resources/scripts/app.js`: Swiper, GSAP (ScrollTrigger, Draggable), Matter.js, Fitty, jQuery. Animacije scena dolaze sa Spline-a (URL-ovi u custom poljima).

## Pluginovi

Aktivni, iz opcije `active_plugins`:

| Plugin | Verzija u kodu | Uloga na sajtu |
| --- | --- | --- |
| Advanced Custom Fields PRO | 6.3.11 | Sav sadržaj stranica, postova, opcija i korisnički avatar |
| Contact Form 7 | 6.1.6 | Dve forme |
| Flamingo | 2.6.3 | Čuva poslate forme |
| Rank Math SEO | 1.0.284 | Title, description, sitemap, schema, attachment redirect |
| WPCode Lite (`insert-headers-and-footers`) | 2.3.7 | Jedan objavljen snippet: Google Analytics |
| AddToAny | 1.8.18 | Shortcode na pojedinačnom postu |
| WP Mail SMTP | 4.9.0 | Slanje mejla preko SMTP-a |
| UpdraftPlus | 1.26.13 | Dnevni backup, admin |
| Duplicate Page | 4.5.9 | Admin alat |
| Better Search Replace | 1.4.11 | Admin alat |
| Imunify Security | 4.2.0 | Hosting zaštita |

`w3-total-cache` je u `wp-content/plugins`, ali nije u `active_plugins`.

Na javni sajt utiču ACF, Contact Form 7, Rank Math, WPCode snippet, AddToAny i WP Mail SMTP. Ostalo je admin ili hosting i ne prenosi se kao funkcija sajta.

## Tipovi sadržaja

Objavljeno:

| Tip | Broj | Napomena |
| --- | --- | --- |
| `page` | 7 | Flexible layout, osim bloga |
| `post` | 5 | Blog, flexible blokovi u postu |
| `case_study` | 3 | Isti flexible layout kao stranice. URL prefiks `case-studies` |
| `attachment` | 129 | Medijateka |
| `wpcf7_contact_form` | 2 | Newsletter i Get in touch |
| `wpcode` | 1 objavljen, 2 draft | Draftovi su ugrađeni primeri plugina i nisu na sajtu |
| `flamingo_inbound` | 5640 | Poslate forme |
| `flamingo_contact` | 2266 | Kontakti iz formi |
| `revision` | 260 | Revizije, ne prenose se |
| `wp_navigation` | 1 | Blok navigacija, tema je ne koristi |
| `wp_global_styles` | 2 | Block theme stilovi, tema ih ne koristi za izgled |

Nema tagova (`post_tag` ne postoji u `wp_terms`). Nema custom post tipa osim `case_study`. ACF grupe polja nisu snimljene u bazi kao `acf-field-group`; definicije su PHP fajlovi u `app/Fields` i `app/Options`.

Svi objavljeni zapisi su autora korisnika `admin` (ID 1).

## Stranice

Početna strana je statička (`show_on_front = page`, `page_on_front = 2`). Stranica za postove je ID 21 (`page_for_posts`). Permalink struktura je `/%postname%/`, sa kosom crtom na kraju. `posts_per_page` je 8. Sticky post je ID 1.

`get_in_touch_section` na stranici i case study: `display` (cela sekcija), `hide_header` (forma ostaje, naslov se krije) ili `hide_section`.

| ID | URL | Naslov | Sekcije, redom | Get in touch |
| --- | --- | --- | --- | --- |
| 2 | `/` (slug u bazi: `sample-page`) | LP Executives | hero `default`, landing, steps_counter, steps_progress_bar (marker `services`), steps_progress_bar, cta_buttons, animation, testimonials, case_studies, become_a_partner, industries | display |
| 3 | `/privacy-policy/` | Privacy Policy | page_default_hero, page_default_content | hide_section |
| 11 | `/services/` | Services | hero `animated`, text_block, animation, cta_icons, cta_buttons | display |
| 14 | `/case-studies/` | Case Studies | hero `case_study_listing`, case_studies, testimonials, cta_buttons | display |
| 16 | `/about-us/` | About us | page_default_hero, faq, cta_icons, become_a_partner, team, cta_buttons | display |
| 18 | `/contact-us/` | Contact Us | hero `contact` | hide_header |
| 21 | `/blog/` | Blog | Nema flexible layout. Polja `hero` i `posts_fields` (naslov, opis, Spline pozadina, pretraga, kategorije) | nije posebno podešeno na ovoj stranici; globalna sekcija ide iz footera |

Blog hero: naslov „Resources & insights“, opis „The latest industry news, interviews, technologies, and resources.“, pozadina `https://prod.spline.design/K7UsbIUZzI1LFqhX/scene.splinecode`. Tekst prazne pretrage: „No posts found“. Kategorije: „Filed under“. Placeholder pretrage: „Search“.

### Case study

| ID | URL | Naslov | Kategorija | Sekcije |
| --- | --- | --- | --- | --- |
| 27 | `/case-studies/mybiotech/` | MyBiotech | Biotech/Life Sciences | hero `case_study_post`, steps_progress_bar, testimonials, accomplishments, cta_buttons, related |
| 223 | `/case-studies/glaass/` | Glaass | Contech | hero `case_study_post`, steps_progress_bar, accomplishments, testimonials, cta_buttons, related |
| 224 | `/case-studies/qmenta/` | Qmenta | Medtech | hero `case_study_post`, steps_progress_bar, accomplishments, testimonials, cta_buttons, related |

Sva tri imaju excerpt i isti featured image (attachment 266). `get_in_touch_section` je `display`. MyBiotech ima `invert_logo_color = yes`.

### Blog postovi

Svi imaju isti raspored blokova: `content_block`, `quote_block`, `content_block`, `content_block`. Kategorija Contech. Prvi post ima i Research. Featured image postoji. Excerpt u bazi je prazan. Sticky je samo prvi.

| ID | URL | Naslov | Datum | Kategorije |
| --- | --- | --- | --- | --- |
| 1 | `/why-sales-outsourcing-can-boost-your-business-growth/` | Why Sales Outsourcing Can Boost Your Business Growth | 2024-11-12 | Contech, Research |
| 304 | `/how-to-choose-the-right-sales-outsourcing-partner/` | How to Choose the Right Sales Outsourcing Partner | 2024-11-25 | Contech |
| 306 | `/the-role-of-technology-in-sales-outsourcing/` | The Role of Technology in Sales Outsourcing | 2024-11-25 | Contech |
| 308 | `/common-sales-outsourcing-mistakes-and-how-to-avoid-them/` | Common Sales Outsourcing Mistakes and How to Avoid Them | 2024-11-25 | Contech |
| 659 | `/the-future-of-sales-outsourcing-trends-to-watch/` | The Future of Sales Outsourcing: Trends to Watch | 2025-01-16 | Contech |

Na postu se prikazuju i: `author_intro`, `date_intro`, `table_of_contents_headline`, `newsletter_headline`, grupa `related_articles` (naslov, opis, izabrani postovi, CTA, prikaz autora). AddToAny shortcode je u šablonu, tri puta (uvod, telo, dno).

## Taksonomije

| Taksonomija | Termini | Gde se vidi |
| --- | --- | --- |
| `category` | Contech (`contech`, 5), Research (`research`, 1). Podrazumevana kategorija je Contech (ID 8) | Blog filter i oznaka na kartici. Archive rewrite: `/category/{slug}/` |
| `case_study_category` | Biotech/Life Sciences, Contech, Medtech | Ime kategorije na kartici case study. Rewrite u bazi je `case study categories/{slug}/` (sa razmakom). U šablonu kategorija nije link |
| `flamingo_inbound_channel` | Contact Form 7, Get in touch | Samo Flamingo |
| `wpcode_*`, `wp_theme` | Plugin/tema meta | Ne ide na javni sajt |

`category_base` i `tag_base` su prazni, pa važe WordPress podrazumevani prefiksi `category` i `tag`. Tagova nema.

## Meni i widgeti

WordPress meni (`nav_menu`) ne postoji. `theme_mods_lp-executives` ima prazan `nav_menu_locations`. Registrovani sidebar ne postoji. `sidebars_widgets` ima samo neaktivne block widgete (`block-2` … `block-6`). Tema ih ne iscrtava.

Navigacija je ACF options `navigation`:

- Logo: attachment 10, `2024/11/lp-logo.svg`
- Contact dugme: naslov „Contact Us“, URL `/contact-us/`
- Footer tekst: „Let’s Link.“
- LinkedIn tekst: „Follow Us On“
- LinkedIn: `https://www.linkedin.com/company/l-p-executives/`
- Newsletter tekst: „Stay connected with us“
- Newsletter shortcode: `[contact-form-7 id='1a5a556' title='Newsletter']`

Stavke menija, tačno onako kako su u bazi:

| # | Naslov | URL |
| --- | --- | --- |
| 1 | Home | ` http://lp-executives.com/ ` (razmaci i `http`, ne `https`) |
| 2 | Our Services | `/#services` |
| 3 | Testimonials | `/#testimonials` |
| 4 | About us | `/about-us/` |
| 5 | Blog | `/blog/` |
| 6 | Contact Us | `/contact-us/` |

Isti linkovi se ponavljaju u footeru. Meni je overlay (dugme hamburger / close), na svim širinama, ne klasičan desktop red linkova. Hash link zatvara meni.

## Globalne sekcije (ACF options)

**Get in touch** (footer, pre podnožja): naslov „Get in touch“, shortcode `[contact-form-7 id="d1361ed" title="Get in touch"]`, 4 slike lokacija u marquee (attachment ID-jevi u `options_get_in_touch_locations_*`).

**Testimonials** (options, 11 stavki): naslov „TESTIMONIALS“. Imena: Dr. David Corr, Barbara Puklavec, Roux Visser, Lachlan Knight, Sava Zxivanovich, Fluicell AB, Collaborative Drug Discovery, k12NET, Ilan Sagy, Darius Mellentin, Dejan Todorovic. CTA polja u options su prazna. Pojedine stranice imaju sopstveni testimonial repeater u flexible sekciji; tamo je prvi CTA ka `http://lp-executives.com/case-studies/glaass/`, ostali `#`.

**Partners** (options): repeater `partner` ima 19 stavki, repeater `partners` ima 15. Logo je attachment ID, uz checkbox `is_dark`.

**404** (nema WP stranice, sadržaj je u options):

- Desktop slika 355 `2024/11/404desktop.svg`, mobilna 356 `2024/11/404mobile.svg`
- „Go back“, „Go home“
- Get in touch na 404: `hide_section`
- Linkovi: Services `http://lp-executives.com/#services/`, Blog `http://lp-executives.com/blog/`, Contact Us `http://lp-executives.com/contact-us/`

## URL-ovi koji treba da ostanu

Kanonski sadržaj:

- `https://lp-executives.com/`
- `https://lp-executives.com/privacy-policy/`
- `https://lp-executives.com/services/`
- `https://lp-executives.com/case-studies/`
- `https://lp-executives.com/about-us/`
- `https://lp-executives.com/contact-us/`
- `https://lp-executives.com/blog/`
- pet post URL-ova i tri case study URL-a iz tabela iznad
- `/category/contech/`
- `/category/research/`
- `/#services`, `/#testimonials`

Sistemski, iz Rank Math i rewrite pravila:

- `/sitemap_index.xml`, `/sitemap.xml` (oboje vode na sitemap index)
- `/{type}-sitemap.xml` za post, page, case_study, category (attachment i tag sitemap su isključeni)
- `/feed/`, feedovi po zapisu
- `/author/admin/`, `/author/nvt-dev/`, `/author/vladimir/`, `/author/milos/` (Rank Math: `noindex`)
- `/search/{upit}/` (Rank Math: `noindex`). Dizajnirana pretraga je AJAX na `/blog/`, a `search.blade.php` ne postoji
- paginacija bloga `/blog/page/{n}/`. Uz 8 po strani i 5 postova, druga strana nema poseban sadržaj
- datumski arhivi su isključeni (`disable_date_archives = on`)
- attachment permalink vodi na početnu: Rank Math `attachment_redirect_urls = on`, cilj `https://lp-executives.com`
- fajlovi medijateke ostaju pod `/wp-content/uploads/YYYY/MM/...` dok se u tački 7 ne odluči drugačija putanja; do tada interni URL-ovi slika moraju da rade

`/false/` postoji samo kao rewrite posledica stringa `'false'` u temi. Nije u listi stranica. Vidi pitanje 4.

Nisam slao HTTP zahteve ka živom sajtu, pa status kodovi (301 sa `/sample-page/` na `/`, i slično) nisu mereni. U WordPressu je početna URL `/` jer je `page_on_front` stranica 2.

## Forme

Nema reCAPTCHA, Turnstile, Akismet ni honeypot plugina. `wpcf7` opcija nema ključeve za captcha. `_additional_settings` je prazan na obe forme. Zaštita od spama na starom sajtu je samo podrazumevano ponašanje Contact Form 7.

### Newsletter

- ID 23, hash `1a5a556`, shortcode u footeru
- Polje: obavezan email `[email* your-email autocomplete:email placeholder '@gmail.com']`, submit „Subscribe“
- Mail aktivan. Subject: `[_site_title] Newsletter subscription`. Sender: `[_site_title] <noreply@lp-executives.com>`. Recipient: `v.pavic@lp-executives.com`. Reply-To: `[your-email]`. Plain text. Mail 2 (kopija pošiljaocu) je isključen
- Telo mejla i dalje pominje `[your-name]` i `[your-message]`, kojih u formi nema

### Get in touch

- ID 29, hash `d1361ed`, shortcode u globalnoj sekciji
- Polja: name (obavezno), email (obavezno), company, phone, message, acceptance ka `/privacy-policy`
- U HTML-u forme stoji višak `</span>` u labeli Company
- Mail aktivan. Subject: `[_site_title] - Get in touch form notification`. Sender: `[_site_title] <no-reply@lp-executives.com>`. Recipient: `v.pavic@lp-executives.com`. Reply-To: `[your-email]`. `exclude_blank = true`. Mail 2 isključen
- Poruke validacije su standardne CF7 poruke na engleskom

Slanje ide preko WP Mail SMTP:

- mailer `smtp`, host `send.one.com`, port `465`, encryption `ssl`, autotls uključen
- from `no-reply@lp-executives.com`, from name `LP Executives`, from email force uključen
- nalog `no-reply@lp-executives.com`
- lozinka ostaje u opciji `wp_mail_smtp` i ne upisuje se u ovaj dokument

## Shortcode

U sadržaju stranica, postova i case study nema shortcode-ova. Sadržaj je u ACF poljima.

Shortcode koji tema poziva:

| Shortcode | Gde |
| --- | --- |
| `[contact-form-7 id='1a5a556' title='Newsletter']` | ACF options, footer |
| `[contact-form-7 id="d1361ed" title="Get in touch"]` | ACF options, sekcija Get in touch |
| `[addtoany]` | `single-post.blade.php`, tri mesta |

AddToAny nema sačuvanu listu servisa (widget opcija je prazna), pa važi podrazumevani skup dugmadi plugina. Rank Math HTML sitemap je uključen kao shortcode, ali taj shortcode nije ubačen ni u jednu stranicu.

## Custom polja

Definicije: `app/Fields/Layout.php`, `PageSettings.php`, `Blog.php`, `SinglePost.php`, `User.php`, `app/Options/Options.php`.

**Stranica i case study**

- `flexible_content` — sekcije: hero, page_default_hero, page_default_content, landing, steps_counter, steps_progress_bar, cta_buttons, cta_icons, animation, testimonials, case_studies, become_a_partner, industries, text_block, accomplishments, related, faq, team
- `invert_logo_color` (checkbox)
- `get_in_touch_section` (`display` / `hide_header` / `hide_section`)

Hero tipovi koji se stvarno koriste: `default` (početna), `animated` (services), `contact` (contact), `case_study_post`, `case_study_listing`.

**Blog stranica:** grupe `hero` i `posts_fields`.

**Post:** `single_post_flexible_content` (`content_block`, `quote_block`), `author_intro`, `date_intro`, `table_of_contents_headline`, `newsletter_headline`, grupa `related_articles`.

**Korisnik:** `acf_avatar` (URL slike). Popunjen je samo kod korisnika ID 1 (attachment 395).

**Options:** `navigation`, `get_in_touch`, `404`, `testimonials`, `partners`.

Spline i fajlovi vezani za sekcije (da ostanu u importu):

- Početna landing link: `https://my.spline.design/rainbowchaincopy-375831adc3b370a393c593f10f796392/`
- Početna animacija: `https://prod.spline.design/LEWtMX-42hBUJo9I/scene.splinecode` i `https://my.spline.design/squarechipsfallinginplace-18c324d2a1de998d4169df3908dfd5e2/`
- Services animacija: `https://prod.spline.design/Vx3GBr7AYRLg3i1P/scene.splinecode`
- Blog hero: `https://prod.spline.design/K7UsbIUZzI1LFqhX/scene.splinecode`

Industrije na početnoj imaju 10 stavki (cdmo's, cros, Financial Technology, Biotechnology, Property Technology, Drug Discovery SaaS & AI tools, Construction Technology, MedTech, Software Development, Retail Technology). Link svake je `#`, uz fajl animacije iz medijateke.

## Funkcije teme koje sajt stvarno radi

- Overlay meni (otvaranje, zatvaranje, zatvaranje na hash link, `overflow-hidden` na body)
- Fitty na naslovima koji imaju klasu `fit-to-width` (Get in touch naslov)
- Swiper u testimonials
- GSAP ScrollTrigger / Draggable i Matter.js u animiranim sekcijama (hero animated, industries, landing)
- Blog: AJAX `POST /wp-admin/admin-ajax.php` sa `action=filter_posts`, parametri `page`, `search`, `category`. Kategorije su ID termina. Sticky postovi su izdvojeni iznad liste i ne ulaze u AJAX rezultate. Paginacija je 8
- Tabela sadržaja na postu prati naslove pri skrolu
- AddToAny na postu
- Newsletter i Get in touch forme
- 404 stranica iz ACF options
- SVG upload je dozvoljen filterom teme

Pretraga nije posebna stranica. Forma na blogu ima `method="get"` i `name="s"`, a skripta je preuzima i šalje na AJAX.

## SEO

Rank Math moduli uključeni u opciji (deo njih nema šta da radi na ovom sajtu, npr. WooCommerce, BuddyPress, bbPress, Web Stories): link-counter, analytics, seo-analysis, sitemap, rich-snippet, woocommerce, buddypress, bbpress, acf, web-stories, content-ai, instant-indexing, role-manager, local-seo, ai-visibility.

Sajt je javan (`blog_public = 1`). Nema fizičkog `robots.txt` u rootu WordPressa. Title separator je `-`.

Podrazumevani šabloni:

| Tip | Title | Description | Robots | Schema |
| --- | --- | --- | --- | --- |
| Početna | `%sitename% %page% %sep% %sitedesc%` | prazno, dok postoji ručni override | index | Organization / company |
| Post | `%title% %sep% %sitename%` | `%excerpt%` | index | Article / BlogPosting |
| Page | `%title% %sep% %sitename%` | `%excerpt%` | index | Article |
| Case study | `%title% %sep% %sitename%` | `%excerpt%` | index | isključeno |
| Category | `%term% %sep% %sitename%` | `%term_description%` | index | |
| Tag | | | noindex (tagova nema) | |
| Author | `%name% %sep% %sitename% %page%` | | noindex | |
| Search | `%search_query% %page% %sep% %sitename%` | | noindex | |
| 404 | `Page Not Found %sep% %sitename%` | | | |
| Attachment | | | noindex, permalink redirect na početnu | |

Ručni Rank Math title i description postoje samo na tri stranice:

| Stranica | Title | Description |
| --- | --- | --- |
| `/` | LP-Executives \| Global Sales Experts & Deal Strategists | LP-Executives helps businesses secure high-value deals with expert sales strategies and transparent negotiations. No gimmicks—just results-driven success. |
| `/about-us/` | LP-Executives \| Global Sales Consultancy Since 2017 | LP-Executives is a global sales consultancy, specializing in high-value negotiations and strategic deal-making. Transparent and results-driven. |
| `/contact-us/` | Contact LP-Executives \| Let's Link | Get in touch with LP-Executives for expert sales consultancy and strategic deal-making. Let’s build long-term partnerships that drive real success. |

U bazi je početni title sa HTML entitetom `&amp;`. Nema posebnih `rank_math_canonical_url`, Facebook ili Twitter override polja po zapisu. Canonical pravi Rank Math iz permalinka.

Open Graph podrazumevana slika: `https://lp-executives.com/wp-content/uploads/2024/11/Hero.svg` (attachment 39). Twitter card: `summary_large_image`.

Knowledge graph: tip company, ime `LP-Executives`, logo `https://lp-executives.com/wp-content/uploads/2024/11/lp-logo.svg`, URL `https://lp-executives.com`. Organization description počinje sa „Founded in 2017, LP-Executives is a global sales consultancy…“. Local business tip je Organization. Telefon i legal name nemaju unetu vrednost, samo prazan tip polja. Radno vreme u podešavanjima je ponedeljak–nedelja 09:00–17:00 (subota i nedelja su odsečeni u pregledu serijalizovanog niza, ali dani postoje u nizu). Breadcrumbs su isključeni. Spoljašnji linkovi se otvaraju u novom prozoru. Nofollow na spoljašnje linkove je isključen.

Sitemap: 200 stavki po strani, slike uključene, featured image u sitemapu isključen, autori uključeni, post/page/case_study/category uključeni, attachment i tag i `case_study_category` isključeni.

Nema tabele redirekcija Rank Math Pro. Modul redirekcija ima cron `rank_math/redirection/clean_trashed`, ali posebne liste redirekcija nema. Jedina SEO redirekcija iz podešavanja je attachment → početna, kod 301.

IndexNow opcija postoji. Ključ se ne prepisuje u ovaj dokument.

## Treći servisi

- Google Analytics 4, measurement ID `G-MR3TTBGQD2`, u WPCode snippetu ID 752 (`site_wide_header`, HTML, auto insert). Nema Google Tag Manager kontejnera
- Spline scene (URL-ovi iznad)
- LinkedIn kompanija u footeru
- AddToAny (učitava svoj script na postu)
- SMTP `send.one.com`
- Nema Facebook pixela, Hotjar-a, Microsoft Clarity-ja, cookie banera, Google mape na stranicama, reCAPTCHA

## Cron

Javni sajt ne zavisi od ovih poslova. Beleže se da se ne prenose kao Laravel schedule, osim ako kasnije zatreba backup ili čišćenje formi.

| Hook | Ritam | Izvor |
| --- | --- | --- |
| `flamingo_hourly_cron_job` | na sat | Flamingo |
| `flamingo_daily_cron_job` | dnevno | Flamingo |
| `updraft_backup`, `updraft_backup_database` | dnevno | UpdraftPlus |
| `updraftplus_clean_temporary_files` | dva puta dnevno | UpdraftPlus |
| `rank_math/links/internal_links` | dnevno | Rank Math |
| `rank_math/redirection/clean_trashed` | dnevno | Rank Math |
| `rank_math/content-ai/update_prompts` | dnevno | Rank Math |
| `wpcode_usage_tracking_cron` | nedeljno | WPCode |
| `acf_update_site_health_data` | nedeljno | ACF |
| `action_scheduler_run_queue` | svaki minut | Action Scheduler |
| `WPEngineSecurityAuditor_Scans_scheduler` | dva puta dnevno | ostatak WP Engine |
| ostali `wp_*` | sat / dan / nedelja | WordPress core |

Action Scheduler istorija u dump-u je uglavnom `wp_mail_smtp_admin_notifications_update`, `wp_mail_smtp_summary_report_email` i čišćenje samog scheduler-a.

## Mediji i korisnici

Medijateka: 129 attachment zapisa. Po MIME tipu: SVG 53, PNG 40, WebP 12, JPEG 11, GIF 11, MP4 2. Na disku `wp-content/uploads` ima oko 121 MB i 377 fajlova (uključuje izvedene veličine i foldere `rank-math`, `wpcf7_uploads`, `wpcode`). Godine foldera: 2024, 2025, 2026.

Komentari: 1427 na čekanju, 1 odobren, 1 trackback na čekanju. Tema nema šablon za komentare, podrazumevani status novih je `open`, moderacija je isključena. Registracija korisnika je isključena.

Korisnici, svi administrator. Lozinke se ne uvoze (WordPress hash nije Laravel hash).

| ID | Login | Nicename | Email | Ime |
| --- | --- | --- | --- | --- |
| 1 | admin | admin | dev-email@wpengine.local | Vladimir Pavic |
| 2 | nvt.dev | nvt-dev | office@neovision.dev | neo vision |
| 3 | vladimir | vladimir | v.pavic@lp-executives.com | vladimir |
| 4 | milos | milos | milosb793@gmail.com | milos |

`admin_email` opcija je `dev-email@wpengine.local`. Forme ne šalju na tu adresu; recipient je `v.pavic@lp-executives.com`.

## Predlog Laravel strukture

Obične tabele, bez `postmeta` ključ-vrednost modela. Flexible sekcije ostaju kao uređena lista, jer je to model sadržaja (redosled i tip sekcije), a ne EAV.

- `pages` — slug, title, status, šablon (`home`, `flexible`, `blog`), SEO kolone ili `seo_meta`
- `page_sections` — `page_id`, `position`, `layout`, `data` (JSON po layoutu iz `Layout.php`)
- `case_studies` — slug, title, excerpt, featured media. Ostaju dok klijent ne kaže drugačije. Blog postovi se ne uvoze
- `case_study_sections` — isti layoutovi kao `page_sections`
- `case_study_categories`, pivot ka case study. Blog kategorije se ne uvoze
- `media` — disk putanja, mime, alt, originalni WP ID da import bude ponovljiv
- `seo_meta` — polimorfno: title, description, robots, canonical, og image. Globalni Rank Math defaulti u `settings`
- `redirects` — attachment → `/`, i svaki stari URL koji u tački 6 ne može da ostane isti
- `settings` — JSON grupe: navigation, get_in_touch, not_found, testimonials, partners

Flamingo i newsletter se ne uvoze. Kontakt forma šalje mejl i ne čuva poruke u bazi.

Rute prate stare putanje stranica. Blog članci i njihov filter se ne prave. Kontakt forma je Laravel ruta sa validacijom, mejlom i zaštitom od botova.

Admin panela nema. Izmene teksta na stranicama posle importa rade se u kodu.

Import: `php artisan wp:import` čita SQL dump, upisuje po originalnom WP ID-ju, briše i ponovo piše samo uvezene zapise, može da se pokrene više puta. Na kraju ispisuje broj WP vs Laravel zapisa.

Postojeći Livewire starter (login, settings, dashboard, welcome) nije deo ovog sajta i ne pretvara se u admin.

## Faze

Poklapa se sa `plan.md`. Posle svake faze se dopunjava ovaj dokument i staje se na pregled.

1. Analiza — ovaj dokument.
2. Pravila i postavka. Cursor rules: dizajn i sadržaj kao original, Blade komponente, bez N+1. Laravel, Blade, Tailwind, Vite. Bez admin panela.
3. Migracije, modeli, `wp:import`. Stranice, case study, mediji, meni (kao settings), custom polja, SEO. Bez blog postova, blog kategorija, Flaminga i newslettera. Uporedni broj zapisa.
4. Dizajn iz teme `lp-executives`, provera na živom sajtu. Širine 360, 768, 1024, 1440, 1920. Redosled: početna, services, case studies (ostaju dok se ne vidi sa klijentom), about, contact, stranica umesto bloga, privacy, 404. Pojedinačni blog post se ne pravi.
5. Kontakt forma (validacija, mejl, zaštita od botova), GA4, LinkedIn link, Spline. AddToAny otpada zajedno sa blog postovima. Testovi za formu, glavne rute i import.
6. Isti URL-ovi, 301 gde stari URL ne može da ostane, title/description/canonical/OG/schema, `sitemap.xml`, `robots.txt`, 404. Test svakog starog URL-a iz liste iznad.
7. WebP i srcset, lazy loading, minifikacija, keš, indeksi, Lighthouse 90+ na mobilnom, CSRF, XSS, upload i rate limit na kontakt formi.
8. Lista razlika pre ispravki, zatim `DEPLOY.md`.

## Šta se ne prenosi

Revizije, neaktivni widgeti, prazan WP meni, `wp_navigation`, `wp_global_styles`, draft WPCode snippeti, Duplicate Page, Better Search Replace, UpdraftPlus, Imunify, neaktivni W3 Total Cache, Action Scheduler istorija, WP Engine cron, WordPress lozinke, SMTP lozinka u repou, komentari, Flamingo poruke i kontakti, newsletter, pet blog postova, blog kategorije, AddToAny.
