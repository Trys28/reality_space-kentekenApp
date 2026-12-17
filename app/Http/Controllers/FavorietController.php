<?php

namespace App\Http\Controllers;

use App\Services\Kenteken;
use App\Services\RdwService;
use App\Services\Waardebepaling;
use Illuminate\Http\Request;

class FavorietController extends Controller
{
    public function index(Request $request)
    {
        return view('favorieten', [
            'favorieten' => $request->user()->favorieten()->latest()->get(),
        ]);
    }

    public function opslaan(Request $request, string $kenteken, RdwService $rdw, Waardebepaling $waarde)
    {
        $kenteken = Kenteken::normaliseer($kenteken);
        abort_unless(Kenteken::isGeldig($kenteken), 404);

        $voertuig = $rdw->zoek($kenteken);
        abort_if($voertuig === null, 404);
        $schatting = $waarde->bereken($voertuig);

        $request->user()->favorieten()->updateOrCreate(
            ['kenteken' => $kenteken],
            [
                'omschrijving' => Kenteken::omschrijving($voertuig),
                'verkoopwaarde' => $schatting['verkoopwaarde'] ?? null,
                'inkoopwaarde' => $schatting['inkoopwaarde'] ?? null,
            ]
        );

        return back()->with('melding', Kenteken::opmaak($kenteken).' is toegevoegd aan je favorieten.');
    }

    public function verwijderen(Request $request, string $kenteken)
    {
        $kenteken = Kenteken::normaliseer($kenteken);

        $request->user()->favorieten()->where('kenteken', $kenteken)->delete();

        return back()->with('melding', Kenteken::opmaak($kenteken).' is verwijderd uit je favorieten.');
    }
}
