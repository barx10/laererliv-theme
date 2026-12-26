Laererliv.no — WordPress-tema
Teknisk oversikt

Standalone WordPress-tema (ingen Kadence/Astra-base)
PHP/CSS, ingen byggverktøy eller npm
Deployed på one.com
Repo: https://github.com/barx10/laererliv-theme

Filstruktur
laererliv-theme/
├── assets/js/main.js
├── page-templates/        # Undersidesmaler
├── template-parts/        # Gjenbrukbare delmal-filer
├── 404.php
├── archive.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── search.php
├── single.php
└── style.css
Design

Fonter: Playfair Display (serif/overskrifter) + Outfit (brødtekst, variabel 300 til 500, standard 350). Fontene ligger lokalt i assets/fonts.
Fargevariabler i :root (ikke endre navn):

--ink: #0E0E0C
--paper: #F8F4EE
--cream: #EDE9E1
--forest: #1E3A2F
--gold: #B8965A (bare linjer og flater, for lav kontrast til tekst)
--gold-ink: #7E6029 (gull til vanlig tekst på lys bunn)
--gold-display: #98773A (gull til stor tekst, som kursiv i titler)
--gold-light: #CDAE74 (gull til tekst på mørk grønn bunn)
--footer-bg: #2B3A33 (dempet grønn bunntekst)
--muted: #625E58 (mørket for å nå 4,5:1 mot papiret)
--border: #D8D4CC

Andre variabler: --max-w, --fs-label, --fs-meta, --radius, --dur, --shadow-1, --shadow-2.

Header: fast, 60px høy, z-index 100. Har backdrop-filter, så fixed-elementer inni den (mobilmenyen) må ha eksplisitt høyde.
Footer: dempet grønn (--footer-bg) med gull linje øverst
Mobilmeny: under 640px, fullskjerm med lenker i Playfair. body får klassen menu-open mens den er åpen.
Toppseksjon: velges i Tilpass → Hero / Landingsside → Toppseksjon. «Klassisk» (standard) ligger i index.php, «Ring» i template-parts/hero-ring.php med assets/js/ring.js og klassen hero--ring. Innlegg velges til ringen med metafeltet _laererliv_ring (alltid, aldri eller tomt for automatisk).
Hurtigbuffer: CSS og JS lastes med temaversjonen. Øk Version i style.css ved hver endring.

CSS-struktur: hver komponent har reglene sine samlet på ett sted, med mobilregler i blokkene for 1100px, 1024px og 640px. Ikke legg til overstyringer nederst i filen.

Custom Post Types

nedlastning — meta: _nedlastning_filtype, _nedlastning_filstr, _nedlastning_fil_url, _nedlastning_aar
app — meta: _app_url, _app_emoji
publikasjon — meta: _pub_url, _pub_dato

Taksonomier

nedlastning_kategori → nedlastning
app_kategori → app
pub_kilde → publikasjon

Hjelpefunksjoner

laererliv_har_ring() — er ringen slått på
laererliv_ring_innlegg() — inntil fire innlegg til ringen
laererliv_norsk_dato($post_id) — "22. februar 2026"
laererliv_kort_dato($post_id) — "22. feb 2026"
laererliv_lesetid($post_id) — "X min lesetid"
Laererliv_Nav_Walker — flat nav-walker uten dropdowns

Kjente problemer (arbeid pågår)

Undersider (om, nedlastninger, apper, publikasjoner) viser ikke riktig layout
page.php er minimalistisk og arver ikke alle seksjonsklasser
CSS-endringer på undersider slo ikke igjennom. Overstyringene fra «fase 3» er nå slått sammen med de opprinnelige reglene.

Prioriteringer nå

Bugfikse undersidenes layout og styling
Koble page-templates til korrekte CSS-klasser fra style.css
Verifisere at CPT-metaboxer lagrer og vises korrekt

Arbeidsstil

Én fil om gangen
Forklar kort hva som endres og hvorfor
Ikke introduser nye avhengigheter
Behold alle CSS-klassenavn og variabelnavn som de er
Bruk eksisterende hjelpefunksjoner fremfor nye
