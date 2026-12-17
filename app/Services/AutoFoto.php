<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Zoekt een voorbeeldfoto van een automodel op de Engelse Wikipedia.
 * Alleen merk en model worden verstuurd, nooit het kenteken.
 */
class AutoFoto
{
    private const API = 'https://en.wikipedia.org/w/api.php';

    private const PAUZE = 'autofoto:pauze';

    private const MERKEN = [
        'VW' => 'VOLKSWAGEN',
        'MERCEDES' => 'MERCEDES-BENZ',
        'TESLA MOTORS' => 'TESLA',
        'BMW I' => 'BMW',
    ];

    /** Merken die Wikipedia met hoofdletters schrijft. */
    private const HOOFDLETTERS = ['BMW', 'BYD', 'DS', 'MG', 'SEAT'];

    /** @return array{url: string, titel: string, pagina: string}|null */
    public function zoek(?string $merk, ?string $handelsbenaming): ?array
    {
        $merk = $this->merk((string) $merk);
        $model = $this->model($merk, (string) $handelsbenaming);

        if ($merk === '' || $model === []) {
            return null;
        }

        $sleutel = 'autofoto:'.md5($merk.'|'.implode(' ', $model));
        if ($bewaard = Cache::get($sleutel)) {
            return $bewaard['foto'];
        }
        if (Cache::has(self::PAUZE)) {
            return null;
        }

        try {
            $foto = $this->opPaginanaam($merk, $model) ?? $this->viaZoeken($merk, $model);
            // Ook "niets gevonden" bewaren, zodat we Wikipedia niet steeds opnieuw vragen.
            Cache::put($sleutel, ['foto' => $foto], now()->addDays(7));

            return $foto;
        } catch (Throwable) {
            // Een storing mag de pagina nooit breken. Probeer het over een paar minuten opnieuw.
            Cache::add(self::PAUZE, true, now()->addMinutes(5));

            return null;
        }
    }

    private function merk(string $merk): string
    {
        $merk = strtoupper(Str::squish(Str::ascii($merk)));

        return self::MERKEN[$merk] ?? $merk;
    }

    /** Maakt van de RDW-naam maximaal twee woorden die Wikipedia kent, zoals ['ATTO', '2']. */
    private function model(string $merk, string $naam): array
    {
        $naam = strtoupper(Str::squish(Str::ascii($naam)));
        $naam = trim(preg_replace('/^'.preg_quote($merk, '/').'(?![A-Z])/', '', $naam));

        if ($merk === 'BMW' && preg_match('/^M?([1-8])\d{2}/', $naam, $m)) {
            // 318I -> 3 Series, 220I GRAN TOURER -> 2 Series Active Tourer
            return $m[1] === '2' && str_contains($naam, 'TOURER')
                ? ['2 SERIES', 'ACTIVE TOURER']
                : [$m[1].' SERIES'];
        }
        if ($merk === 'MERCEDES-BENZ' && preg_match('/^([ABCEGSV]) ?(\d{2,3}|-?KLASSE|-?CLASS)\b/', $naam, $m)) {
            return [$m[1].'-CLASS']; // A 160 -> A-Class
        }
        if ($merk === 'MINI' && ($naam === '' || preg_match('/^(ONE|COOPER|JOHN)\b/', $naam))) {
            return ['HATCH'];
        }
        if ($merk === 'FIAT' && preg_match('/^500(?: ?([XL])\b| |$)/', $naam, $m)) {
            // De pagina "Fiat 500" gaat over de klassieker uit 1957.
            return [isset($m[1]) ? '500'.$m[1] : '500 (2007)'];
        }

        $naam = preg_replace('/^([A-Z]) (\d+)/', '$1$2', $naam); // I 30 -> I30
        $naam = preg_replace('/[^A-Z0-9 .!-]/', ' ', $naam);

        return array_slice(preg_split('/\s+/', $naam, -1, PREG_SPLIT_NO_EMPTY), 0, 2);
    }

    /** MODEL 3 en ATTO 2 zijn zonder het tweede woord een andere auto. */
    private function tweedeWoordVerplicht(array $model): bool
    {
        return isset($model[1]) && preg_match('/^([A-Z]|\d{1,2})$/', $model[1]) === 1;
    }

    /** Mogelijke modelnamen, de meest precieze eerst. */
    private function varianten(array $model): array
    {
        $varianten = [implode(' ', $model)];
        if (isset($model[1]) && ! $this->tweedeWoordVerplicht($model)) {
            $varianten[] = $model[0];
        }

        return $varianten;
    }

    /** Exacte paginanamen in één verzoek. Wikipedia volgt zelf doorverwijzingen (BMW i5 -> 5 Series). */
    private function opPaginanaam(string $merk, array $model): ?array
    {
        $merknaam = in_array($merk, self::HOOFDLETTERS, true) ? $merk : Str::title($merk);

        // Paginanamen zijn hoofdlettergevoelig: Kia Rio, Volvo EX30, Hyundai i30.
        $namen = collect($this->varianten($model))
            ->flatMap(fn ($v) => [Str::title($v), $v, Str::lcfirst($v)])
            ->map(fn ($v) => "{$merknaam} {$v}")
            ->unique()->values();

        $query = $this->vraag(['titles' => $namen->implode('|'), 'redirects' => 1]);
        $door = collect([...($query['normalized'] ?? []), ...($query['redirects'] ?? [])])->pluck('to', 'from');
        $paginas = collect($query['pages'] ?? [])->keyBy('title');

        foreach ($namen as $naam) {
            for ($stap = 0; $stap < 3 && $door->has($naam); $stap++) {
                $naam = $door[$naam];
            }
            if ($foto = $this->foto($paginas->get($naam), $merk)) {
                return $foto;
            }
        }

        return null;
    }

    private function viaZoeken(string $merk, array $model): ?array
    {
        foreach ($this->varianten($model) as $variant) {
            $query = $this->vraag(['generator' => 'search', 'gsrsearch' => "{$merk} {$variant}", 'gsrlimit' => 5]);

            // Het model moet als los woord in de titel staan: 208 mag geen 2008 worden.
            $delen = preg_split('/[^A-Z0-9]+/', $variant, -1, PREG_SPLIT_NO_EMPTY);
            $patroon = '/(?<![A-Z0-9])'.implode('[^A-Z0-9]*', $delen).'(?![A-Z0-9])/';

            foreach (collect($query['pages'] ?? [])->sortBy('index') as $pagina) {
                if (preg_match($patroon, strtoupper(Str::ascii($pagina['title'] ?? '')))
                    && $foto = $this->foto($pagina, $merk)) {
                    return $foto;
                }
            }
        }

        return null;
    }

    /** Keurt een pagina goed als het over dit merk gaat, geen overzicht is en een foto heeft. */
    private function foto(?array $pagina, string $merk): ?array
    {
        $titel = $pagina['title'] ?? '';
        $kaal = strtoupper(Str::ascii($titel));
        $url = $pagina['thumbnail']['source'] ?? '';
        $host = (string) parse_url($url, PHP_URL_HOST);

        if (! str_contains($kaal, $merk)
            || in_array($kaal, [$merk, "{$merk} CARS", "{$merk} (MARQUE)"], true)
            || preg_match('/^LIST OF|ENGINE/', $kaal)
            || isset($pagina['pageprops']['disambiguation'])
            || ! str_starts_with($url, 'https://')
            || ! str_ends_with($host, '.wikimedia.org')) {
            return null;
        }

        return [
            'url' => $url,
            'titel' => $titel,
            'pagina' => 'https://en.wikipedia.org/wiki/'.rawurlencode(str_replace(' ', '_', $titel)),
        ];
    }

    private function vraag(array $extra): array
    {
        $antwoord = Http::timeout(5)
            ->withUserAgent('SolutoresKentekencheck/1.0 (schoolproject)')
            ->acceptJson()
            ->get(self::API, $extra + [
                'action' => 'query',
                'prop' => 'pageimages|pageprops',
                'piprop' => 'thumbnail',
                'pithumbsize' => 800,
                'ppprop' => 'disambiguation',
                'format' => 'json',
                'formatversion' => 2,
            ]);

        if ($antwoord->status() === 429) {
            $seconden = min(3600, max(300, (int) $antwoord->header('Retry-After')));
            Cache::put(self::PAUZE, true, now()->addSeconds($seconden));
        }

        return $antwoord->throw()->json('query') ?? [];
    }
}
