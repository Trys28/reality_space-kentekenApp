@extends('layouts.app')
@section('titel', 'Favorieten')
@php $euro = fn ($b) => $b === null ? 'n.v.t.' : '€ '.number_format($b, 0, ',', '.'); @endphp

@section('inhoud')
<h1>Je favorieten</h1>
<p class="intro">Bewaard op dit apparaat, zonder account. Bedragen zijn van het moment van opslaan.</p>

@forelse ($favorieten as $f)
    <div class="favoriet">
        <a class="plaat plaat-klein" href="{{ route('kenteken.toon', $f->kenteken) }}">
            <span class="plaat-nl" aria-hidden="true">NL</span><span>{{ \App\Services\Kenteken::opmaak($f->kenteken) }}</span>
        </a>
        <div class="favoriet-info">
            <strong>{{ $f->omschrijving ?: 'Onbekend voertuig' }}</strong>
            <span>Verkoop {{ $euro($f->verkoopwaarde) }} · Inkoop {{ $euro($f->inkoopwaarde) }}</span>
        </div>
        <form method="POST" action="{{ route('favorieten.verwijderen', $f->kenteken) }}">
            @csrf @method('DELETE')
            <button class="knop knop-rand knop-klein" type="submit">Verwijder</button>
        </form>
    </div>
@empty
    <div class="kaart leeg">
        <p>Je hebt nog geen favorieten. Zoek een kenteken en klik op ‘Bewaar als favoriet’.</p>
        <a class="knop" href="{{ route('home') }}">Kenteken zoeken</a>
    </div>
@endforelse
@endsection
