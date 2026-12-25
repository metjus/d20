# d20.sk

Slovenský web o Dungeons & Dragons: návody pre začiatočníkov, tvorba postavy, hárok postavy na tlač, tracker súboja, generátory príbehov, NPC, krčiem a pokladov a 3D kocky. SK/EN.

Každá podstránka má vlastnú adresu v slovenčine aj angličtine (kvôli vyhľadávačom). PHP poskladá HTML na serveri, JavaScript potom pridá interaktivitu.

## Adresy

| Stránka | SK | EN |
|---|---|---|
| domov | `/` | `/en/` |
| návody | `/navody/` | `/en/guides/` |
| tvorba postavy | `/tvorba-postavy/` | `/en/character-creator/` |
| tvorba príbehu | `/tvorba-pribehu/` | `/en/story-generator/` |
| kocky | `/kocky/` | `/en/dice-roller/` |
| nástroje (rozcestník) | `/nastroje/` | `/en/tools/` |
| generátor NPC | `/generator-npc/` | `/en/npc-generator/` |
| generátor krčmy | `/generator-krcmy/` | `/en/tavern-generator/` |
| generátor pokladu | `/generator-pokladu/` | `/en/loot-generator/` |
| hárok postavy | `/harok-postavy/` | `/en/character-sheet/` |
| tracker súboja | `/tracker-suboja/` | `/en/combat-tracker/` |
| povolania | `/povolania/` | `/en/classes/` |
| rasy | `/rasy/` | `/en/species/` |
| slovník | `/slovnik/` | `/en/glossary/` |
| ochrana údajov | `/ochrana-osobnych-udajov/` | `/en/privacy/` |
| o projekte | `/o-projekte/` | `/en/about/` |
| kontakt | `/kontakt/` | `/en/contact/` |
| články | `/navody/pravidla-dnd/`, `/navody/kuzla-dnd/`, `/navody/ako-viest-prve-sedenie/`, `/navody/baldurs-gate-3-a-dnd/`, `/navody/jeskyne-a-draci/`, `/navody/kde-hrat-dnd-na-slovensku/`, `/navody/ako-zacat-hrat-dnd/`, `/navody/ktore-povolanie-vybrat/`, `/navody/prirucka-dungeon-mastera/`, `/navody/suboj-v-dnd/`, `/navody/ako-hrat-rolu/`, `/navody/ako-napisat-dobrodruzstvo/` | `/en/guides/dnd-rules-explained/`, `/en/guides/dnd-spells-explained/`, `/en/guides/run-your-first-dnd-session/`, `/en/guides/baldurs-gate-3-to-dnd/`, `/en/guides/dnd-in-czech-and-slovak/`, `/en/guides/find-a-dnd-group/`, `/en/guides/how-to-start-playing-dnd/`, `/en/guides/which-dnd-class-to-play/`, `/en/guides/new-dungeon-master-guide/`, `/en/guides/dnd-combat-guide/`, `/en/guides/how-to-roleplay-in-dnd/`, `/en/guides/write-your-first-adventure/` |

Staré odkazy typu `/#kocky` presmeruje `js/boot.js` na novú adresu.

## Štruktúra

```
index.php, en/…, navody/…   vstupné súbory, každý len zavolá render_page()
404.php                     chybová stránka
inc/bootstrap.php           funkcie t(), url(), render_page(), roll_tables()
partials/                   spoločné časti: layout (head, SEO), hlavička, päta, ikony; board.php a tables.php pre nástenky s tabuľkami
pages/                      obsah jednotlivých stránok
data/site.json              zoznam stránok, ich adresy, skripty, štýly a skupiny textov pre JS; „tools“ je obsah rozcestníka Nástroje
data/texts.json             všetky texty SK/EN vrátane titulkov a popisov pre Google
data/classes.json, species.json, glossary.json   obsah stránok Povolania, Rasy a Slovník
data/articles.json          text a časté otázky pod stránkou (domov, nástroje, návody, kocky, tvorba postavy)
data/posts.json             články SK/EN: nadpis, úvod, text, otázky ako dvojice [SK, EN]. Stránka článku má v site.json typ „post“
                            a rodiča „navody“; šablóna je pages/clanok.php. Nový článok: záznam v posts.json, stránka v site.json,
                            nav/seo texty v texts.json, navody/<adresa>/index.php a en/guides/<adresa>/index.php
data/presets.json, tale.json  časté hody na Kockách, lístky na nástenke Príbehu
data/npc.json, tavern.json   mená a tabuľky generátora NPC a krčmy (krčmár berie mená a povahy z npc.json)
data/loot.json              poklady podľa úrovne, drahokamy, umelecké predmety, kuriozity a 79 magických predmetov zo SRD 5.1
data/skills.json            zručnosti na hárku postavy
data/levels.json            postup na úrovne 1–20 pre 12 povolaní (SRD 5.2): schopnosti, podpovolania zo SRD, rastúce čísla, miesta pre kúzla, skúsenosti
data/combat.json            stavy (conditions) zo SRD 5.2 s vysvetlením a ukážkový súboj pre tracker
css/style.css, css/fonts.css
css/sheet.css               hárok postavy na obrazovke aj pre tlač (načíta ho len stránka hárku)
css/combat.css              tracker súboja (načíta ho len jeho stránka)
js/boot.js                  v <head>: jazyk podľa prehliadača, presmerovanie starých odkazov, prechodová animácia (musí ostať blokujúci, nie async)
js/core.js                  spoločné pomôcky, texty z PHP
js/home.js, guides.js, character.js, story.js, dice.js   logika jednotlivých stránok
js/board.js                 nástenka s lístkami a zámkami (Príbeh, NPC, Krčma); prvý hod robí PHP, tabuľky číta zo stránky
js/npc.js, tavern.js, loot.js, sheet.js   generátory NPC, krčmy a pokladu, výpočty na hárku postavy
js/levelup.js               okno „Postúpiť na vyššiu úroveň“ na hárku: životy, zvýšenie vlastností, schopnosti, kúzla; zapíše ich do hárku
js/combat.js                tracker súboja: poradie, životy, stavy, záchrany proti smrti; súboj sa ukladá v localStorage (d20-combat)
js/site.js                  animácie, prechody, kontaktný formulár (web nepoužíva cookies, preto nemá cookie lištu)
js/data.js                  herné dáta: rasy, povolania, mená, mapa
js/dice3d.js, js/vendor/    3D kocky, three.js r128 (MIT); dice.js ich načíta až po prvom scrollovaní alebo dotyku
php/contact.php, config.php kontaktný formulár
img/                        logo (WebP), favicon, náhľad domovskej stránky pre sociálne siete (og-sk.jpg, og-en.jpg)
img/og/                     náhľad každej stránky pre Facebook, Discord a Reddit (<stránka>-<jazyk>.jpg); bez neho stránka použije img/og-<jazyk>.jpg
build/og.js                 vyrobí img/og/ z názvov a popisov v data/texts.json: `node build/og.js` (Playwright s Chromiom); na webe je /build/ zakázaný
fonts/                      písma (SIL Open Font License), orezané na znaky angličtiny, slovenčiny a češtiny
ads.php                     /ads.txt (prepis v .htaccess) z "adsense" v data/site.json; kým je prázdne, je to 404
sitemap.php                 /sitemap.xml (prepis v .htaccess): všetky stránky z data/site.json s hreflang; lastmod = "updated" stránky, rovnaký dátum ide do dateModified v JSON-LD
partials/related.php        blok „Môže sa ti hodiť“ pod nástrojmi, odkazy podľa "related" v data/site.json
data/articles.json          návod a časté otázky pod nástrojmi (partials/article.php); otázky idú aj do JSON-LD ako FAQPage
robots.txt
```

Nová stránka: pridať záznam do `data/site.json`, obsah do `pages/`, vstupné súbory pre obe adresy, texty `nav.<stránka>` a `seo.<stránka>.title/desc` do `data/texts.json`, odkaz do pätičky (`partials/footer.php`). Náhľad pre sociálne siete vyrobí `node build/og.js`. Do sitemapy sa stránka dostane sama; pri väčšej zmene obsahu treba posunúť jej `updated` v `data/site.json`.

## Nasadenie

Hosting Hostcreators nasadzuje automaticky: každý push do vetvy `main` sa nahrá do `/d20.sk/web/current/`. `.cpanel.yml` sa nepoužíva.

Potrebné je PHP 7.4+ s mbstring a Apache s `.htaccess` (mod_rewrite, mod_expires). Priečinky `inc/`, `partials/`, `pages/` a `data/` nie sú zvonku dostupné.

Formulár posiela správy z hello@d20.sk na hello@d20.sk; „Odpovedať“ v pošte ide priamo návštevníkovi (Reply-To).

Reklama: do `"adsense"` v `data/site.json` vložiť ID vydavateľa (`ca-pub-` + 16 číslic). Tým sa zapne kód AdSense v hlavičke (nie na 404), `/ads.txt`, časť Reklama v ochrane osobných údajov a odkaz „Nastavenia súkromia“ v pätičke. Okno so súhlasom pre EÚ sa nastavuje v AdSense (Súkromie a správy), nie v kóde.
