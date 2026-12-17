<?php

namespace App\Services;

use Carbon\CarbonImmutable;

class Waardebepaling
{
    public function __construct(private ?CarbonImmutable $vandaag = null)
    {
        $this->vandaag ??= CarbonImmutable::today();
    }

    /**
     * Schat verkoop- en inkoopwaarde op basis van RDW-gegevens.
     * Geeft null terug als er geen catalogusprijs bekend is.
     */
    public function bereken(array $voertuig): ?array
    {
        $catalogusprijs = (int) ($voertuig['catalogusprijs'] ?? 0);
        $toelating = $this->datum($voertuig['datum_eerste_toelating'] ?? null);

        if ($catalogusprijs <= 0 || $toelating === null) {
            return null;
        }

        $cfg = config('waardebepaling');
        $leeftijd = max(0, $toelating->diffInDays($this->vandaag) / 365.25);

        $afgeschreven = $this->afschrijven($catalogusprijs, $leeftijd, $cfg['afschrijving']);
        $minimum = max($catalogusprijs * $cfg['minimum_percentage'] / 100, $cfg['minimum_bedrag']);
        $afgeschreven = max($afgeschreven, min($minimum, $catalogusprijs));

        $correcties = $this->correcties($voertuig, $cfg);
        $verkoop = $afgeschreven;
        foreach ($correcties as $c) {
            $verkoop *= $c['factor'];
        }

        $inkoop = max(0, $verkoop * (1 - $cfg['marge_percentage'] / 100) - $cfg['opknapkosten']);
        $band = $cfg['bandbreedte_percentage'] / 100;

        return [
            'catalogusprijs' => $catalogusprijs,
            'leeftijd_jaren' => round($leeftijd, 1),
            'afgeschreven_waarde' => $this->rond($afgeschreven),
            'correcties' => $correcties,
            'verkoopwaarde' => $this->rond($verkoop),
            'verkoop_van' => $this->rond($verkoop * (1 - $band)),
            'verkoop_tot' => $this->rond($verkoop * (1 + $band)),
            'inkoopwaarde' => $this->rond($inkoop),
            'inkoop_van' => $this->rond($inkoop * (1 - $band)),
            'inkoop_tot' => $this->rond($inkoop * (1 + $band)),
            'marge_percentage' => $cfg['marge_percentage'],
            'opknapkosten' => $cfg['opknapkosten'],
        ];
    }

    /** Afschrijving per fase, ook voor gedeeltelijke jaren. */
    private function afschrijven(float $waarde, float $leeftijd, array $fases): float
    {
        $vanaf = 0;
        foreach ($fases as $fase) {
            $tot = $fase['tot_jaar'] ?? INF;
            $jaren = max(0, min($leeftijd, $tot) - $vanaf);
            $waarde *= (1 - $fase['percentage'] / 100) ** $jaren;
            if ($leeftijd <= $tot) {
                break;
            }
            $vanaf = $tot;
        }

        return $waarde;
    }

    private function correcties(array $v, array $cfg): array
    {
        $lijst = [];
        $voeg = function (string $label, ?float $factor) use (&$lijst) {
            if ($factor !== null && $factor != 1.0) {
                $lijst[] = ['label' => $label, 'factor' => $factor];
            }
        };

        $brandstof = self::brandstofType($v['brandstoffen'] ?? []);
        if ($brandstof) {
            $voeg("Brandstof: {$brandstof}", $cfg['brandstof'][$brandstof] ?? null);
        }

        $oordeel = $v['tellerstandoordeel'] ?? null;
        if ($oordeel) {
            $voeg("Tellerstand: {$oordeel}", $cfg['tellerstand'][$oordeel] ?? null);
        }

        $apk = $this->datum($v['vervaldatum_apk'] ?? null);
        if ($apk && $apk->lt($this->vandaag)) {
            $voeg('APK verlopen', $cfg['apk_verlopen']);
        }

        if (($v['openstaande_terugroepactie_indicator'] ?? null) === 'Ja') {
            $voeg('Openstaande terugroepactie', $cfg['open_terugroepactie']);
        }

        if (($v['taxi_indicator'] ?? null) === 'Ja') {
            $voeg('Ex-taxi', $cfg['ex_taxi']);
        }

        return $lijst;
    }

    public static function brandstofType(array $brandstoffen): ?string
    {
        $soorten = collect($brandstoffen)->pluck('brandstof_omschrijving')->filter()->unique()->values();

        if ($soorten->isEmpty()) {
            return null;
        }
        if ($soorten->count() > 1 && $soorten->contains('Elektriciteit')) {
            return 'Hybride';
        }

        return $soorten->first();
    }

    private function datum(?string $waarde): ?CarbonImmutable
    {
        return $waarde && preg_match('/^\d{8}$/', $waarde)
            ? CarbonImmutable::createFromFormat('Ymd', $waarde)->startOfDay()
            : null;
    }

    private function rond(float $bedrag): int
    {
        return (int) (round($bedrag / 50) * 50);
    }
}
