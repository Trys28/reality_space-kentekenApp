@extends('layouts.app')
@section('titel', 'Te veel pogingen')

@section('inhoud')
<section class="kaart kaart-smal">
    <h1>Te veel pogingen</h1>
    <p>Je hebt te vaak achter elkaar geprobeerd in te loggen. Wacht een minuut en probeer het opnieuw.</p>
    <a class="knop" href="{{ route('login') }}">Terug naar inloggen</a>
</section>
@endsection
