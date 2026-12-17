<?php

namespace App\Services;

class Kenteken
{
    /** Maakt invoer als "gz-999-x" of "gz 999 x" tot "GZ999X". */
    public static function normaliseer(string $invoer): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $invoer));
    }

    public static function isGeldig(string $kenteken): bool
    {
        return (bool) preg_match('/^[A-Z0-9]{6}$/', $kenteken)
            && preg_match('/[A-Z]/', $kenteken)
            && preg_match('/[0-9]/', $kenteken);
    }

    /** Zet streepjes op de plek waar letters en cijfers wisselen (sidecodes). */
    public static function opmaak(string $kenteken): string
    {
        preg_match_all('/[A-Z]+|[0-9]+/', $kenteken, $m);
        $groepen = $m[0];

        // Sidecodes als AB-12-34 en 12-34-AB: deel de groep van vier op.
        if (count($groepen) === 2) {
            $groepen = collect($groepen)
                ->flatMap(fn ($g) => strlen($g) === 4 ? str_split($g, 2) : [$g])
                ->all();
        }

        return implode('-', $groepen);
    }

    /** "BYD ATTO 2" in plaats van "BYD BYD ATTO 2" als het merk al in de naam zit. */
    public static function omschrijving(array $voertuig): string
    {
        $merk = $voertuig['merk'] ?? '';
        $naam = $voertuig['handelsbenaming'] ?? '';

        return str_starts_with(strtoupper($naam), strtoupper($merk)) ? $naam : trim("$merk $naam");
    }
}
