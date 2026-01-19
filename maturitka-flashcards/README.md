# Maturitka Flashcards

WordPress plugin pre inteligentné kartičky s algoritmom spaced repetition (SM-2) na prípravu na maturitu.

## 📋 Funkcie

- ✅ **Custom Post Type** pre flashcards s kompletným admin rozhraním
- ✅ **Spaced Repetition** algoritmus (SuperMemo 2)
- ✅ **Inteligentné opakovanie** - kartičky sa vracajú v optimálnom čase
- ✅ **Kategórie a predmety** - taxonomie pre organizáciu
- ✅ **Shortcodes** na jednoduché vloženie do stránky
- ✅ **Responsive dizajn** - funguje na mobile aj desktop
- ✅ **Interaktívne rozhranie** - flip animácie, progress bar
- ✅ **Štatistiky** - sledovanie pokroku používateľa
- ✅ **Klávesové skratky** - rýchla navigácia

## 🚀 Inštalácia

1. Skopírujte priečinok `maturitka-flashcards` do `wp-content/plugins/`
2. Aktivujte plugin v WordPress admin → Pluginy
3. Prejdite na Flashcards → Pridať novú a začnite vytvárať kartičky

## 📖 Použitie

### Vytvorenie flashcards

1. V admin paneli prejdite na **Flashcards → Pridať novú**
2. Zadajte názov kartičky (interný)
3. Vyplňte:
   - **Otázka** - text na prednej strane kartičky
   - **Odpoveď** - text na zadnej strane
   - **Nápoveda** (voliteľné) - krátka nápoveda
   - **Vysvetlenie** (voliteľné) - podrobné vysvetlenie
4. Priraďte kategóriu, predmet a obtiažnosť
5. Publikujte

### Vloženie na stránku

#### Hlavné rozhranie flashcards

```
[maturitka_flashcards]
```

**S parametrami:**

```
[maturitka_flashcards category="5" subject="10" limit="20" show_stats="yes"]
```

**Parametre:**
- `category` - ID kategórie (zobrazí len kartičky z tejto kategórie)
- `subject` - ID predmetu (zobrazí len kartičky z tohto predmetu)
- `limit` - Maximálny počet kartičiek v relácii (predvolené: 20)
- `show_stats` - Zobrazenie štatistík (yes/no, predvolené: yes)

#### Štatistiky používateľa

```
[maturitka_flashcards_stats]
```

Zobrazí prehľad pokroku aktuálne prihláseného používateľa.

#### Samostatná kartička

```
[maturitka_single_flashcard id="123"]
```

Zobrazí jednu konkrétnu kartičku bez spaced repetition.

### Nájdenie ID kategórie/predmetu

1. Prejdite na **Flashcards → Kategórie** (alebo Predmety)
2. Najaďte myšou na názov
3. V URL uvidíte `tag_ID=X` - to X je ID

## 🎮 Ovládanie

### Myš/Touch
- Klik na "Zobraziť odpoveď" - otočí kartičku
- Klik na hodnotenie (Ľahké/OK/Ťažké) - uloží pokrok a načíta ďalšiu kartičku

### Klávesnica
- **Medzerník** alebo **Enter** - Otočiť kartičku
- **1** - Označiť ako Ťažké
- **2** - Označiť ako OK
- **3** - Označiť ako Ľahké
- **0** - Označiť ako Nesprávne/Nevedel

## 🧠 Ako funguje Spaced Repetition?

Plugin používa algoritmus **SuperMemo 2 (SM-2)**, ktorý optimalizuje intervaly opakovania na základe vášho hodnotenia:

### Hodnotenia:

1. **Ľahké (5)** 🎯
   - Vedel som okamžite
   - Interval sa predĺži výrazne
   - Pre zopakované kartičky: +30% k intervalu

2. **OK (4)** 😊
   - Vedel som po krátkom premýšľaní
   - Štandardný interval podľa algoritmu

3. **Ťažké (3)** 😰
   - Vedel som, ale s veľkou námahou
   - Interval sa skráti: -15%
   - Kartička sa objaví skôr

4. **Nesprávne/Nevedel (0)** ❌
   - Nevedel som alebo som odpovedal zle
   - Pokrok sa resetuje
   - Kartička sa zobrazí znova čoskoro

### Intervaly opakovania:

- **Prvé opakovanie:** 1 deň
- **Druhé opakovanie:** 6 dní
- **Ďalšie opakovania:** predchádzajúci interval × easiness factor

**Easiness factor** sa dynamicky upravuje podľa vašich odpovedí:
- Začína na 2.5
- Zvyšuje sa pri dobrých odpovediach
- Znižuje sa pri slabých odpovediach
- Minimum: 1.3

## 📊 Štatistiky

Plugin sleduje:
- **Celkom kartičiek** - koľko kartičiek je v systéme
- **Precvičené** - koľko kartičiek ste už videli
- **Na opakovanie dnes** - koľko kartičiek je naplánovaných na dnes
- **Zvládnuté** - kartičky s 5+ opakovaniami a EF ≥ 2.5
- **Celkom opakovaní** - koľkokrát ste precvičovali
- **Úspešnosť** - % správnych odpovedí

## 🎨 Prispôsobenie

### CSS

Štýly môžete prispôsobiť v súbore `assets/css/flashcards.css` alebo pridaním vlastných CSS pravidiel do vašej témy:

```css
/* Zmena hlavnej farby */
.maturitka-flashcard-btn-primary {
    background: linear-gradient(135deg, #your-color-1 0%, #your-color-2 100%);
}

/* Zmena veľkosti kartičky */
.maturitka-flashcard-front,
.maturitka-flashcard-back {
    min-height: 600px;
}
```

### Preklady

Plugin je pripravený na preklady. Všetky texty používajú text domain `maturitka-flashcards`.

## 🗂️ Štruktúra súborov

```
maturitka-flashcards/
├── maturitka-flashcards.php    # Hlavný súbor pluginu
├── includes/
│   ├── class-custom-post-type.php   # Custom post type a taxonomie
│   ├── class-database.php           # Databázové operácie
│   ├── class-spaced-repetition.php  # SM-2 algoritmus
│   ├── class-shortcodes.php         # Shortcodes
│   ├── class-ajax-handlers.php      # AJAX handlery
│   └── class-admin.php              # Admin rozhranie
├── assets/
│   ├── css/
│   │   ├── flashcards.css          # Frontend štýly
│   │   └── admin.css               # Admin štýly
│   └── js/
│       ├── flashcards.js           # Frontend JavaScript
│       └── admin.js                # Admin JavaScript
└── README.md                        # Táto dokumentácia
```

## 🔧 Technické detaily

### Databáza

Plugin vytvára tabuľku `wp_maturitka_flashcard_progress` s nasledujúcimi stĺpcami:

- `user_id` - ID používateľa
- `flashcard_id` - ID kartičky
- `easiness_factor` - Easiness factor (1.3 - ∞)
- `repetition_number` - Počet úspešných opakovaní
- `interval_days` - Interval do ďalšieho opakovania
- `next_review_date` - Dátum ďalšieho opakovania
- `last_reviewed` - Dátum posledného opakovania
- `last_quality` - Posledné hodnotenie (0-5)
- `total_reviews` - Celkový počet opakovaní
- `correct_reviews` - Počet správnych odpovedí

### AJAX Endpointy

- `maturitka_rate_flashcard` - Uloženie hodnotenia kartičky
- `maturitka_get_next_cards` - Načítanie ďalších kartičiek
- `maturitka_get_stats` - Získanie štatistík používateľa
- `maturitka_reset_progress` - Reset pokroku

### Custom Post Type

- **Post Type:** `maturitka_flashcard`
- **Taxonomie:**
  - `flashcard_category` (hierarchical) - Kategórie
  - `flashcard_subject` (non-hierarchical) - Predmety
  - `flashcard_difficulty` (non-hierarchical) - Obtiažnosť

## 🤝 Príklad použitia

### Stránka pre slovenský jazyk:

```html
<h1>Slovenský jazyk - Flashcards</h1>
<p>Precvič si látku zo slovenčiny pomocou inteligentných kartičiek.</p>

[maturitka_flashcards subject="2" limit="30"]

<h2>Tvoj pokrok</h2>
[maturitka_flashcards_stats]
```

### Stránka s konkrétnou témou:

```html
<h1>Gramatika - Slovné druhy</h1>

[maturitka_flashcards category="15" subject="2" limit="20"]
```

## 📝 Changelog

### Version 1.0.0
- Iniciálne vydanie
- Custom post type pre flashcards
- SM-2 spaced repetition algoritmus
- Shortcodes pre vloženie na stránku
- Responsive dizajn
- Štatistiky a tracking pokroku

## 👨‍💻 Autor

**Maturitka.eu**
- Website: https://maturitka.eu

## 📄 Licencia

GPL v2 or later

## 💡 Podpora

Pre otázky a podporu kontaktujte: info@maturitka.eu

---

**Verzia:** 1.0.0
**Vyžaduje WordPress:** 5.0+
**Testované do:** 6.4
**Vyžaduje PHP:** 7.4+
