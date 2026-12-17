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
            <nav class="menu">
                <a href="{{ route('home') }}" @class(['actief' => request()->routeIs('home', 'kenteken.*')])>Kentekencheck</a>
                <a href="{{ route('favorieten') }}" @class(['actief' => request()->routeIs('favorieten')])>Favorieten</a>
                <a href="{{ route('uitleg') }}" @class(['actief' => request()->routeIs('uitleg')])>Hoe wij rekenen</a>
            </nav>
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
