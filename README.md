# Solutores Kentekencheck

<p align="center">
  <img src="public/images/logo.png" alt="Solutores Software Developers" width="420">
</p>

## Groep

**ROC Amstellant - AA Software Developer 25B**
- Aaron
- Ruzgar
- Stefan
- Zaland
- Trystan

## Het project

Solutores Kentekencheck is een Nederlandstalige webapplicatie, gebouwd met PHP en Laravel, voor het fictieve bedrijf Solutores. Je vult een Nederlands kenteken in, met of zonder streepjes, en de app haalt de voertuiggegevens live op bij RDW Open Data: merk, model, bouwjaar, brandstof, APK-datum en tellerstandoordeel.

Op basis van die gegevens schat de app twee bedragen. De **verkoopwaarde** gaat uit van de catalogusprijs, met afschrijving op leeftijd en correcties voor onder andere brandstof, tellerstand en APK. De **inkoopwaarde** is wat Solutores zou bieden: de verkoopwaarde min marge en opknapkosten. Elke berekening wordt stap voor stap uitgelegd.

Met een optioneel account kun je auto's als favoriet bewaren. Zonder account kun je alles opzoeken, maar niets opslaan. Alle percentages van de formule staan in `config/waardebepaling.php` en zijn eenvoudig aan te passen.

## Installatie

**Nodig:** PHP 8.2 of hoger (bijvoorbeeld via XAMPP) en [Composer](https://getcomposer.org). Zet in `php.ini` deze extensies aan: `pdo_sqlite`, `sqlite3`, `zip`, `fileinfo`, `openssl`, `mbstring` en `curl`.

```bash
git clone https://github.com/Trys28/reality_space-kentekenApp.git
cd reality_space-kentekenApp
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate           # maakt database/database.sqlite aan (kies "yes")
php artisan serve
```

Open daarna http://127.0.0.1:8000.

Optioneel: vraag een gratis app-token aan op [opendata.rdw.nl](https://opendata.rdw.nl) en zet het in `RDW_APP_TOKEN` in `.env` voor hogere limieten.

Tests draaien: `php artisan test`
