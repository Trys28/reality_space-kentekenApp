<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RdwService
{
    /**
     * Haalt voertuig- en brandstofgegevens op bij de RDW.
     * Geeft null terug als het kenteken niet bestaat.
     *
     * @throws RuntimeException als de RDW niet bereikbaar is
     */
    public function zoek(string $kenteken): ?array
    {
        return Cache::remember(
            "rdw:{$kenteken}",
            now()->addMinutes(config('rdw.cache_minuten')),
            function () use ($kenteken) {
                $voertuig = $this->dataset('voertuigen', $kenteken)[0] ?? null;

                if ($voertuig === null) {
                    return null;
                }

                $voertuig['brandstoffen'] = collect($this->dataset('brandstof', $kenteken))
                    ->sortBy('brandstof_volgnummer')
                    ->values()
                    ->all();

                return $voertuig;
            }
        );
    }

    private function dataset(string $naam, string $kenteken): array
    {
        $url = config('rdw.base_url').'/'.config("rdw.datasets.{$naam}").'.json';

        try {
            $response = Http::timeout(config('rdw.timeout'))
                ->acceptJson()
                ->when(config('rdw.app_token'), fn ($http, $token) => $http->withHeaders(['X-App-Token' => $token]))
                ->get($url, ['kenteken' => $kenteken]);
        } catch (ConnectionException $e) {
            throw new RuntimeException('De RDW is op dit moment niet bereikbaar.', previous: $e);
        }

        if ($response->failed()) {
            throw new RuntimeException('De RDW gaf een foutmelding ('.$response->status().').');
        }

        return $response->json() ?? [];
    }
}
