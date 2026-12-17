<?php

namespace App\Http\Controllers;

use App\Models\Favoriet;
use App\Services\Kenteken;
use App\Services\RdwService;
use App\Services\Waardebepaling;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class FavorietController extends Controller
{
    private const COOKIE = 'solutores_bezoeker';

    /** Anonieme bezoekers-id, één jaar bewaard in een cookie. */
    public static function bezoekerId(): string
    {
        $id = request()->cookie(self::COOKIE);

        if (! $id || ! Str::isUuid($id)) {
            $id = request()->attributes->get(self::COOKIE) ?? (string) Str::uuid();
            request()->attributes->set(self::COOKIE, $id);
            Cookie::queue(self::COOKIE, $id, 60 * 24 * 365);
        }

        return $id;
    }

    public function index()
    {
        return view('favorieten', [
            'favorieten' => Favoriet::where('bezoeker_id', self::bezoekerId())->latest()->get(),
        ]);
    }

    public function opslaan(string $kenteken, RdwService $rdw, Waardebepaling $waarde)
    {
        $kenteken = Kenteken::normaliseer($kenteken);
        abort_unless(Kenteken::isGeldig($kenteken), 404);

        $voertuig = $rdw->zoek($kenteken);
        abort_if($voertuig === null, 404);
        $schatting = $waarde->bereken($voertuig);

        Favoriet::updateOrCreate(
            ['bezoeker_id' => self::bezoekerId(), 'kenteken' => $kenteken],
            [
                'omschrijving' => Kenteken::omschrijving($voertuig),
                'verkoopwaarde' => $schatting['verkoopwaarde'] ?? null,
                'inkoopwaarde' => $schatting['inkoopwaarde'] ?? null,
            ]
        );

        return back()->with('melding', Kenteken::opmaak($kenteken).' is toegevoegd aan je favorieten.');
    }

    public function verwijderen(string $kenteken)
    {
        $kenteken = Kenteken::normaliseer($kenteken);

        Favoriet::where('bezoeker_id', self::bezoekerId())->where('kenteken', $kenteken)->delete();

        return back()->with('melding', Kenteken::opmaak($kenteken).' is verwijderd uit je favorieten.');
    }
}
