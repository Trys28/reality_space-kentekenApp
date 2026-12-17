<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Kenteken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function toonRegistreren()
    {
        return view('auth.registreren');
    }

    public function registreren(Request $request)
    {
        $this->emailKleineLetters($request);

        $gegevens = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:255|confirmed',
        ], [
            'name.required' => 'Vul je naam in.',
            'name.max' => 'Je naam mag maximaal 255 tekens zijn.',
            'email.required' => 'Vul je e-mailadres in.',
            'email.email' => 'Dit is geen geldig e-mailadres.',
            'email.max' => 'Je e-mailadres mag maximaal 255 tekens zijn.',
            'email.unique' => 'Er is al een account met dit e-mailadres.',
            'password.required' => 'Kies een wachtwoord.',
            'password.min' => 'Je wachtwoord moet minstens 8 tekens zijn.',
            'password.max' => 'Je wachtwoord mag maximaal 255 tekens zijn.',
            'password.confirmed' => 'De wachtwoorden zijn niet gelijk.',
            'string' => 'Deze invoer is ongeldig.',
        ]);

        // Het wachtwoord wordt gehasht door de cast in het User-model.
        $user = User::create($gegevens);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('melding', 'Welkom, '.$user->name.'! Je account is aangemaakt.');
    }

    public function toonInloggen(Request $request)
    {
        // Kom je van een auto? Dan ga je na het inloggen daar weer naartoe.
        $kenteken = Kenteken::normaliseer((string) $request->string('kenteken'));
        if (Kenteken::isGeldig($kenteken)) {
            redirect()->setIntendedUrl(route('kenteken.toon', $kenteken));
        }

        return view('auth.inloggen');
    }

    public function inloggen(Request $request)
    {
        $this->emailKleineLetters($request);

        $gegevens = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Vul je e-mailadres in.',
            'email.email' => 'Dit is geen geldig e-mailadres.',
            'password.required' => 'Vul je wachtwoord in.',
            'string' => 'Deze invoer is ongeldig.',
        ]);

        if (! Auth::attempt($gegevens, $request->boolean('onthoud'))) {
            return back()->withInput($request->only('email', 'onthoud'))
                ->withErrors(['email' => 'Deze gegevens kloppen niet.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function uitloggen(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('melding', 'Je bent uitgelogd.');
    }

    /** Zo maakt het niet uit of iemand hoofdletters in het e-mailadres typt. */
    private function emailKleineLetters(Request $request): void
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower($request->input('email'))]);
        }
    }
}
