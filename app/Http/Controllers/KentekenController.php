<?php

namespace App\Http\Controllers;

use App\Services\AutoFoto;
use App\Services\Kenteken;
use App\Services\RdwService;
use App\Services\Waardebepaling;
use Illuminate\Http\Request;
use RuntimeException;

class KentekenController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function zoek(Request $request)
    {
        $request->validate(['kenteken' => 'required|string|max:12'], [
            'kenteken.required' => 'Vul een kenteken in.',
        ]);

        $kenteken = Kenteken::normaliseer($request->input('kenteken'));

        if (! Kenteken::isGeldig($kenteken)) {
            return back()->withInput()->withErrors(['kenteken' => 'Dit is geen geldig Nederlands kenteken.']);
        }

        return redirect()->route('kenteken.toon', $kenteken);
    }

    public function toon(Request $request, string $kenteken, RdwService $rdw, Waardebepaling $waarde, AutoFoto $autoFoto)
    {
        $kenteken = Kenteken::normaliseer($kenteken);
        abort_unless(Kenteken::isGeldig($kenteken), 404);

        try {
            $voertuig = $rdw->zoek($kenteken);
        } catch (RuntimeException $e) {
            return view('home', ['fout' => $e->getMessage().' Probeer het later opnieuw.', 'kenteken' => $kenteken]);
        }

        if ($voertuig === null) {
            return view('home', [
                'fout' => 'Kenteken '.Kenteken::opmaak($kenteken).' is niet gevonden bij de RDW.',
                'kenteken' => $kenteken,
            ]);
        }

        return view('resultaat', [
            'kenteken' => $kenteken,
            'v' => $voertuig,
            'foto' => $autoFoto->zoek($voertuig['merk'] ?? null, $voertuig['handelsbenaming'] ?? null),
            'brandstof' => Waardebepaling::brandstofType($voertuig['brandstoffen']),
            'schatting' => $waarde->bereken($voertuig),
            'isFavoriet' => (bool) $request->user()?->favorieten()->where('kenteken', $kenteken)->exists(),
        ]);
    }

    public function uitleg()
    {
        return view('uitleg', ['cfg' => config('waardebepaling')]);
    }
}
