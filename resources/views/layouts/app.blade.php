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
                        <form method="POST" action="{{ route('logout') }}">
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
</body>
</html>
