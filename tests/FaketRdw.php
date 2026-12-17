<?php

namespace Tests;

use Illuminate\Support\Facades\Http;

trait FaketRdw
{
    private function fakeRdw(bool $gevonden = true, array $wikipedia = []): void
    {
        $voertuig = [
            'kenteken' => 'GZ999X', 'merk' => 'RENAULT', 'handelsbenaming' => 'CLIO',
            'voertuigsoort' => 'Personenauto', 'catalogusprijs' => '20000',
            'datum_eerste_toelating' => now()->subYears(3)->format('Ymd'),
            'vervaldatum_apk' => now()->addYear()->format('Ymd'), 'tellerstandoordeel' => 'Logisch',
        ];

        Http::preventStrayRequests();
        Http::fake([
            'en.wikipedia.org/*' => Http::response(['query' => ['pages' => $wikipedia]]),
            'opendata.rdw.nl/resource/m9d7-ebf2.json*' => Http::response($gevonden ? [$voertuig] : []),
            'opendata.rdw.nl/resource/8ys7-d773.json*' => Http::response([
                ['brandstof_volgnummer' => '1', 'brandstof_omschrijving' => 'Benzine'],
            ]),
        ]);
    }
}
