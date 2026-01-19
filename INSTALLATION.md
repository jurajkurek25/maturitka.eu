# Inštalácia - Maturitka.eu WordPress Plugin

## 🚀 Rýchly štart

### 1. Inštalácia WordPress

Ak ešte nemáte WordPress nainštalovaný:

1. Stiahnite WordPress z https://wordpress.org/download/
2. Rozbaľte do koreňového adresára webstránky
3. Vytvorte databázu MySQL
4. Spustite WordPress inštaláciu cez webový prehliadač
5. Vyplňte údaje k databáze a vytvorte admin účet

### 2. Inštalácia Maturitka Flashcards pluginu

#### Manuálna inštalácia (z tohto repozitára)

1. Skopírujte priečinok `maturitka-flashcards` do `wp-content/plugins/`:

```bash
cp -r maturitka-flashcards /cesta/k/wordpress/wp-content/plugins/
```

2. Prihláste sa do WordPress admin panelu
3. Prejdite na **Pluginy → Nainštalované pluginy**
4. Nájdite "Maturitka Flashcards" a kliknite na **Aktivovať**

#### ZIP inštalácia

1. Zabaľte priečinok `maturitka-flashcards` do ZIP archívu
2. V WordPress admin prejdite na **Pluginy → Pridať nový**
3. Kliknite na **Nahrať plugin**
4. Vyberte ZIP súbor a kliknite **Nainštalovať**
5. Po nainštalovaní kliknite **Aktivovať plugin**

### 3. Prvotné nastavenie

Po aktivácii pluginu:

1. V menu sa objaví nová položka **Flashcards**
2. Vytvorte kategórie: **Flashcards → Kategórie**
   - Napríklad: Gramatika, Literatúra, Slovná zásoba
3. Vytvorte predmety: **Flashcards → Predmety**
   - Napríklad: Slovenčina, Angličtina, Matematika
4. (Voliteľné) Vytvorte úrovne obtiažnosti: **Flashcards → Obtiažnosť**
   - Napríklad: Ľahká, Stredná, Ťažká

### 4. Vytvorenie prvej flashcard

1. Prejdite na **Flashcards → Pridať novú**
2. Zadajte názov (interný, používatelia ho neuvidia priamo)
3. Vyplňte:
   - **Otázka** - Text na prednej strane kartičky
   - **Odpoveď** - Text na zadnej strane
   - **Nápoveda** (voliteľné) - Krátka pomôcka
   - **Vysvetlenie** (voliteľné) - Podrobné vysvetlenie
4. Vpravo vyberte kategóriu, predmet a obtiažnosť
5. Uistite sa, že je začiarknuté **Aktívna kartička**
6. Kliknite **Publikovať**

### 5. Pridanie flashcards na stránku

1. Vytvorte novú stránku alebo upravte existujúcu
2. Vložte shortcode:

```
[maturitka_flashcards]
```

Alebo s parametrami:

```
[maturitka_flashcards subject="2" category="5" limit="30"]
```

3. Publikujte stránku
4. Stránka je pripravená na používanie!

## 🎯 Odporúčané nastavenie pre produkciu

### Vytvorte štruktúru obsahu:

1. **Predmety:**
   - Slovenský jazyk a literatúra (ID: 1)
   - Anglický jazyk (ID: 2)
   - Matematika (ID: 3)
   - História (ID: 4)
   - atď.

2. **Kategórie pre slovenčinu:**
   - Gramatika
   - Literatúra
   - Slohová výchova
   - Pravopis
   - Syntax

3. **Stránky:**
   - `/slovensky-jazyk-flashcards/` → `[maturitka_flashcards subject="1"]`
   - `/anglicky-jazyk-flashcards/` → `[maturitka_flashcards subject="2"]`
   - `/moj-pokrok/` → `[maturitka_flashcards_stats]`

### Nastavenie používateľských rolí:

Pre študentov odporúčame rolu **Subscriber** alebo **Student** (môžete vytvoriť vlastnú).

## 📚 Import ukážkových kartičiek

Môžete vytvoriť hromadný import pomocí WordPress Tools alebo CSV importu.

### Príklad CSV formátu:

```csv
title,question,answer,category,subject,hint,explanation
"Podstatné mená","Čo je podstatné meno?","Slovný druh, ktorý pomenúva osoby, zvieratá, veci, javy.","Gramatika","Slovenčina","Pomenovanie...","Podstatné mená..."
```

## 🔧 Riešenie problémov

### Plugin sa neaktivoval
- Skontrolujte PHP verziu (min. 7.4)
- Skontrolujte WordPress verziu (min. 5.0)

### Kartičky sa nezobrazujú
- Overte, že máte kartičky publikované
- Skontrolujte, či sú označené ako "Aktívne"
- Overte, že ste prihlásený (plugin vyžaduje prihlásenie)

### Databázové tabuľky sa nevytvorili
- Deaktivujte a znova aktivujte plugin
- Skontrolujte databázové práva

## 📞 Podpora

Pre technické otázky a podporu:
- Email: info@maturitka.eu
- Web: https://maturitka.eu

---

**Ďakujeme, že používate Maturitka Flashcards!** 🎓
