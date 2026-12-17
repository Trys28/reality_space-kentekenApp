@extends('layouts.app')
@section('titel', 'Hoe wij rekenen')
@php $pct = fn ($f) => ($f < 1 ? '−' : '+').round(abs(1 - $f) * 100).'%'; @endphp

@section('inhoud')
<h1>Hoe wij rekenen</h1>
<p class="intro">Onze schatting gebruikt alleen openbare RDW-gegevens. Kilometerstand, schade en opties kennen we niet,
   dus de echte waarde kan afwijken. Daarom tonen we ook een bandbreedte van ±{{ $cfg['bandbreedte_percentage'] }}%.</p>

<section class="kaart">
    <h2>1. Start: de catalogusprijs</h2>
    <p>De nieuwprijs inclusief btw en bpm, zoals de RDW die registreert.</p>
</section>

<section class="kaart">
    <h2>2. Afschrijving op leeftijd</h2>
    <ul>
        @php $vanaf = 0; @endphp
        @foreach ($cfg['afschrijving'] as $fase)
            <li>{{ $fase['tot_jaar'] ? "Jaar ".($vanaf + 1)." t/m {$fase['tot_jaar']}" : "Na jaar {$vanaf}" }}:
                {{ $fase['percentage'] }}% per jaar</li>
            @php $vanaf = $fase['tot_jaar']; @endphp
        @endforeach
    </ul>
    <p>De waarde zakt nooit onder {{ $cfg['minimum_percentage'] }}% van de catalogusprijs of € {{ $cfg['minimum_bedrag'] }}.</p>
</section>

<section class="kaart">
    <h2>3. Correcties</h2>
    <ul>
        @foreach ($cfg['brandstof'] as $soort => $f)<li>Brandstof {{ strtolower($soort) }}: {{ $pct($f) }}</li>@endforeach
        @foreach ($cfg['tellerstand'] as $oordeel => $f)<li>Tellerstand ‘{{ strtolower($oordeel) }}’: {{ $pct($f) }}</li>@endforeach
        <li>APK verlopen: {{ $pct($cfg['apk_verlopen']) }}</li>
        <li>Openstaande terugroepactie: {{ $pct($cfg['open_terugroepactie']) }}</li>
        <li>Ex-taxi: {{ $pct($cfg['ex_taxi']) }}</li>
    </ul>
    <p>Het resultaat is de <strong>verkoopwaarde</strong>: wat de auto ongeveer opbrengt bij verkoop.</p>
</section>

<section class="kaart">
    <h2>4. Inkoopwaarde</h2>
    <p>Wat Solutores zou bieden: de verkoopwaarde min {{ $cfg['marge_percentage'] }}% marge en
       € {{ $cfg['opknapkosten'] }} opknapkosten.</p>
</section>
@endsection
