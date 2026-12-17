<?php

/*
| Instellingen voor de waardeschatting. Alle percentages staan hier, zodat we
| de formule samen kunnen bijstellen zonder de code aan te passen.
|
| Verkoopwaarde = catalogusprijs, afgeschreven op leeftijd, keer correcties.
| Inkoopwaarde  = verkoopwaarde min marge Solutores, min opknapkosten.
*/

return [
    // Afschrijving per jaar, per leeftijdsfase (tot en met 'tot_jaar').
    'afschrijving' => [
        ['tot_jaar' => 1, 'percentage' => 20],
        ['tot_jaar' => 5, 'percentage' => 12],
        ['tot_jaar' => null, 'percentage' => 8],
    ],

    // Ondergrens: de waarde zakt nooit onder dit deel van de catalogusprijs of dit bedrag.
    'minimum_percentage' => 5,
    'minimum_bedrag' => 500,

    // Correcties (vermenigvuldigers). 1.00 = geen effect.
    'brandstof' => [
        'Elektriciteit' => 0.92,
        'Diesel' => 0.93,
        'LPG' => 0.95,
        'Hybride' => 1.03,
    ],
    'tellerstand' => [
        'Onlogisch' => 0.80,
        'Geen oordeel' => 0.95,
    ],
    'apk_verlopen' => 0.92,
    'open_terugroepactie' => 0.97,
    'ex_taxi' => 0.85,

    // Inkoop: marge van Solutores en vaste opknapkosten.
    'marge_percentage' => 18,
    'opknapkosten' => 350,

    // Bandbreedte die we rond de schatting tonen.
    'bandbreedte_percentage' => 10,
];
