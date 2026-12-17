@extends('layouts.app')

@section('inhoud')
<section class="held">
    <h1>Wat is deze auto waard?</h1>
    <p class="intro">Vul een Nederlands kenteken in. Wij halen de gegevens op bij de RDW en schatten direct
       de verkoopwaarde en wat Solutores ervoor zou betalen.</p>
    @include('partials.zoekformulier')
</section>

<section class="stappen">
    <div class="stap"><span>1</span><h2>Kenteken invoeren</h2><p>Met of zonder streepjes, hoofdletters maken niet uit.</p></div>
    <div class="stap"><span>2</span><h2>RDW-gegevens</h2><p>Merk, model, bouwjaar, brandstof, APK en tellerstandoordeel.</p></div>
    <div class="stap"><span>3</span><h2>Waardeschatting</h2><p>Verkoop- en inkoopwaarde, met uitleg hoe we eraan komen.</p></div>
</section>
@endsection
