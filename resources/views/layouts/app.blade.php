<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titel', 'Kentekencheck') · Solutores</title>
    <link rel="icon" href="{{ asset('images/icoon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/solutores.css') }}">
</head>
<body>
    <header class="kop">
        <div class="container kop-inhoud">
            <a href="{{ route('home') }}" class="merk" aria-label="Solutores, naar de startpagina">
                <img src="{{ asset('images/logo-kop.png') }}" alt="Solutores Software Developers">
            </a>
            <div class="kop-rechts">
                <nav class="menu" aria-label="Hoofdmenu">
                    <a href="{{ route('home') }}" @class(['actief' => request()->routeIs('home', 'kenteken.*')])>Kentekencheck</a>
                    @auth
                        <a href="{{ route('favorieten') }}" @class(['actief' => request()->routeIs('favorieten')])>Favorieten</a>
                    @endauth
                    <a href="{{ route('uitleg') }}" @class(['actief' => request()->routeIs('uitleg')])>Hoe wij rekenen</a>
                </nav>
                <div class="account">
                    @auth
                        <span class="account-naam" title="{{ auth()->user()->name }}">Hallo {{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" id="uitlog-formulier">
                            @csrf
                            <button type="submit" class="uitloggen">Uitloggen</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" @class(['actief' => request()->routeIs('login')])>Inloggen</a>
                        <a href="{{ route('register') }}" @class(['actief' => request()->routeIs('register')])>Registreren</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        @if (session('melding'))
            <p class="melding" role="status">{{ session('melding') }}</p>
        @endif

        @yield('inhoud')
    </main>

    <footer class="voet">
        <div class="container">
            <p>Voertuiggegevens: <a href="https://opendata.rdw.nl" target="_blank" rel="noopener">RDW Open Data</a>.
               Waarden zijn schattingen en geen bindend bod.</p>
            <p>&copy; {{ date('Y') }} Solutores · Software Developers</p>
        </div>
    </footer>

    @auth
        {{-- Zonder JavaScript logt de knop in de kop direct uit. --}}
        <dialog class="venster" id="uitlog-venster" aria-labelledby="uitlog-titel" aria-describedby="uitlog-waarschuwing">
            <div class="venster-inhoud">
                <h2 id="uitlog-titel">Weet je zeker dat je wilt uitloggen?</h2>
                <p class="waarschuwing" id="uitlog-waarschuwing"><strong>Let op:</strong> bewaar je e-mailadres en wachtwoord goed.
                    Er is nog geen 'wachtwoord vergeten'-optie, dus als je ze kwijtraakt, krijg je je account moeilijk terug.</p>
                <div class="venster-knoppen">
                    <button type="button" class="knop knop-rand" id="uitlog-annuleren" autofocus>Annuleren</button>
                    <button type="submit" class="knop knop-rood" id="uitlog-bevestigen" form="uitlog-formulier">Ja, uitloggen</button>
                </div>
            </div>
        </dialog>
        <script>
            (() => {
                const venster = document.getElementById('uitlog-venster');
                const bevestigen = document.getElementById('uitlog-bevestigen');
                if (! venster.showModal) return;

                document.getElementById('uitlog-formulier').addEventListener('submit', (e) => {
                    if (e.submitter === bevestigen) return;
                    e.preventDefault();
                    venster.showModal();
                });
                document.getElementById('uitlog-annuleren').addEventListener('click', () => venster.close());
                // Een klik op het venster zelf (niet op de inhoud) is een klik op de achtergrond.
                venster.addEventListener('click', (e) => { if (e.target === venster) venster.close(); });
            })();
        </script>
    @endauth
</body>
</html>
