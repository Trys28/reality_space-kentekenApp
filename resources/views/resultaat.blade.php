@extends('layouts.app')
@php
    use App\Services\Kenteken;
    $euro = fn ($b) => '€ '.number_format($b, 0, ',', '.');
    $datum = fn ($d) => $d && preg_match('/^\d{8}$/', $d) ? \Carbon\Carbon::createFromFormat('Ymd', $d)->format('d-m-Y') : 'Onbekend';
    $model = Kenteken::omschrijving($v);
@endphp
@section('titel', Kenteken::opmaak($kenteken))

@section('inhoud')
<div class="zoek-klein">@include('partials.zoekformulier')</div>

<section class="resultaat-kop">
    <div class="plaat"><span class="plaat-nl" aria-hidden="true">NL</span><span>{{ Kenteken::opmaak($kenteken) }}</span></div>
    <div>
        <h1>{{ $model ?: 'Onbekend voertuig' }}</h1>
        <p class="sub">{{ $v['voertuigsoort'] ?? '' }} · {{ ucfirst(strtolower($v['eerste_kleur'] ?? '')) }}
            · eerste toelating {{ $datum($v['datum_eerste_toelating'] ?? null) }}</p>
    </div>
    @auth
    <form method="POST" action="{{ route($isFavoriet ? 'favorieten.verwijderen' : 'favorieten.opslaan', $kenteken) }}">
        @csrf
        @if ($isFavoriet) @method('DELETE') @endif
        <button class="knop knop-rand" type="submit">{{ $isFavoriet ? '★ In favorieten' : '☆ Bewaar als favoriet' }}</button>
    </form>
    @else
    <div class="favoriet-gast">
        <button class="knop knop-rand" type="button" disabled aria-describedby="favoriet-uitleg">☆ Bewaar als favoriet</button>
        <p class="klein" id="favoriet-uitleg"><a href="{{ route('login', ['kenteken' => $kenteken]) }}">Log in</a> om auto's als favoriet te bewaren</p>
    </div>
    @endauth
</section>

<div class="overzicht">
<figure class="autofoto">
    @if ($foto)
        <img src="{{ $foto['url'] }}" alt="Voorbeeldfoto van een {{ $model ?: 'auto' }}" loading="lazy" width="800" height="450">
        <figcaption>Voorbeeldfoto via Wikipedia (<a href="{{ $foto['pagina'] }}" target="_blank" rel="noopener">{{ $foto['titel'] }}</a>).
            Kleur, bouwjaar en uitvoering kunnen afwijken.</figcaption>
    @else
        <div class="autofoto-leeg">
            <svg viewBox="0 0 64 32" width="96" height="48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M11 24H6a2 2 0 0 1-2-2v-5a3 3 0 0 1 2.4-2.9L17 12l7-7a4 4 0 0 1 2.8-1.2H38a5 5 0 0 1 3.6 1.5L48 12l8 1.8a5 5 0 0 1 4 4.9V22a2 2 0 0 1-2 2h-4M21 24h22M18 12h29M32 4v8"/>
                <circle cx="16" cy="24" r="5"/><circle cx="48" cy="24" r="5"/>
            </svg>
            <p>Geen voorbeeldfoto gevonden</p>
        </div>
    @endif
</figure>

@if ($schatting)
<section class="waarden">
    <div class="waarde-kaart">
        <h2>Verkoopwaarde</h2>
        <p class="bedrag">{{ $euro($schatting['verkoopwaarde']) }}</p>
        <p class="bereik">tussen {{ $euro($schatting['verkoop_van']) }} en {{ $euro($schatting['verkoop_tot']) }}</p>
    </div>
    <div class="waarde-kaart accent">
        <h2>Inkoopwaarde</h2>
        <p class="bedrag">{{ $euro($schatting['inkoopwaarde']) }}</p>
        <p class="bereik">wat Solutores ongeveer zou bieden</p>
    </div>
</section>
@else
<p class="fout">Voor dit voertuig heeft de RDW geen catalogusprijs of bouwdatum, dus we kunnen geen waarde schatten.</p>
@endif
</div>

@if ($schatting)
<section class="kaart">
    <h2>Zo komen we eraan</h2>
    <table class="berekening">
        <tr><td>Catalogusprijs (nieuw)</td><td>{{ $euro($schatting['catalogusprijs']) }}</td></tr>
        <tr><td>Na afschrijving ({{ number_format($schatting['leeftijd_jaren'], 1, ',', '') }} jaar oud)</td><td>{{ $euro($schatting['afgeschreven_waarde']) }}</td></tr>
        @foreach ($schatting['correcties'] as $c)
            <tr><td>{{ $c['label'] }}</td><td>{{ $c['factor'] < 1 ? '−' : '+' }}{{ round(abs(1 - $c['factor']) * 100) }}%</td></tr>
        @endforeach
        <tr class="totaal"><td>Verkoopwaarde</td><td>{{ $euro($schatting['verkoopwaarde']) }}</td></tr>
        <tr><td>Marge Solutores</td><td>−{{ $schatting['marge_percentage'] }}%</td></tr>
        <tr><td>Opknapkosten</td><td>−{{ $euro($schatting['opknapkosten']) }}</td></tr>
        <tr class="totaal"><td>Inkoopwaarde</td><td>{{ $euro($schatting['inkoopwaarde']) }}</td></tr>
    </table>
    <p class="klein"><a href="{{ route('uitleg') }}">Meer over hoe wij rekenen</a></p>
</section>
@endif

<section class="kaart">
    <h2>RDW-gegevens</h2>
    <dl class="gegevens">
        <div><dt>Merk</dt><dd>{{ $v['merk'] ?? 'Onbekend' }}</dd></div>
        <div><dt>Model</dt><dd>{{ $v['handelsbenaming'] ?? 'Onbekend' }}</dd></div>
        <div><dt>Carrosserie</dt><dd>{{ ucfirst($v['inrichting'] ?? 'Onbekend') }}</dd></div>
        <div><dt>Brandstof</dt><dd>{{ $brandstof ?? 'Onbekend' }}</dd></div>
        <div><dt>Eerste toelating</dt><dd>{{ $datum($v['datum_eerste_toelating'] ?? null) }}</dd></div>
        <div><dt>APK geldig tot</dt><dd>{{ $datum($v['vervaldatum_apk'] ?? null) }}</dd></div>
        <div><dt>Tellerstandoordeel</dt><dd>{{ $v['tellerstandoordeel'] ?? 'Onbekend' }}</dd></div>
        <div><dt>Zitplaatsen</dt><dd>{{ $v['aantal_zitplaatsen'] ?? 'Onbekend' }}</dd></div>
        <div><dt>Leeggewicht</dt><dd>{{ isset($v['massa_ledig_voertuig']) ? number_format($v['massa_ledig_voertuig'], 0, ',', '.').' kg' : 'Onbekend' }}</dd></div>
        <div><dt>Cilinderinhoud</dt><dd>{{ isset($v['cilinderinhoud']) ? number_format($v['cilinderinhoud'], 0, ',', '.').' cc' : 'n.v.t.' }}</dd></div>
        <div><dt>Energielabel</dt><dd>{{ $v['zuinigheidsclassificatie'] ?? 'Onbekend' }}</dd></div>
        <div><dt>Verzekerd (WAM)</dt><dd>{{ $v['wam_verzekerd'] ?? 'Onbekend' }}</dd></div>
        <div><dt>Terugroepactie open</dt><dd>{{ $v['openstaande_terugroepactie_indicator'] ?? 'Onbekend' }}</dd></div>
        <div><dt>Ex-taxi</dt><dd>{{ $v['taxi_indicator'] ?? 'Onbekend' }}</dd></div>
    </dl>
</section>
@endsection
