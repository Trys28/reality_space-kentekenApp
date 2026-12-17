# Solutores Kentekencheck

Een kleine Laravel-webapp voor Solutores: vul een Nederlands kenteken in, de app haalt de
voertuiggegevens op bij de RDW (Open Data) en schat de **verkoopwaarde** en de **inkoopwaarde**.

## Functies
- Kenteken zoeken (met of zonder streepjes) via RDW Open Data
- Voertuiggegevens: merk, model, brandstof, APK, tellerstandoordeel, enz.
- Waardeschatting met stap-voor-stap uitleg (pagina "Hoe wij rekenen")
- Favorieten bewaren zonder account (anonieme cookie)

## Installeren
Je hebt PHP 8.3+ en Composer nodig (bijvoorbeeld via [Laravel Herd](https://herd.laravel.com)). npm is niet nodig.

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate         # maakt database/database.sqlite aan
php artisan serve
```
Open daarna http://localhost:8000.

Optioneel: zet een gratis app-token van opendata.rdw.nl in `RDW_APP_TOKEN` in `.env` voor hogere limieten.

## Waar zit wat
| Onderdeel | Bestand |
|---|---|
| Routes | `routes/web.php` |
| RDW-koppeling | `app/Services/RdwService.php`, `config/rdw.php` |
| Waardeformule | `app/Services/Waardebepaling.php` |
| **Instellingen formule** | `config/waardebepaling.php` |
| Kenteken opmaak/controle | `app/Services/Kenteken.php` |
| Pagina's | `resources/views/` |
| Huisstijl | `public/css/solutores.css`, `public/images/` |
| Tests | `tests/Feature/KentekenTest.php` (`php artisan test`) |

## De formule in het kort
1. Start met de catalogusprijs uit de RDW.
2. Afschrijving: 20% het eerste jaar, 12% per jaar t/m jaar 5, daarna 8% per jaar (minimaal 5% of € 500).
3. Correcties voor brandstof, tellerstandoordeel, verlopen APK, open terugroepactie en ex-taxi.
4. Inkoopwaarde = verkoopwaarde − 18% marge − € 350 opknapkosten.

Alle percentages staan in `config/waardebepaling.php` en zijn makkelijk aan te passen.
