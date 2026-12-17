@extends('layouts.app')
@section('titel', 'Registreren')

@section('inhoud')
<section class="kaart kaart-smal">
    <h1>Registreren</h1>
    <p class="sub">Met een account kun je auto's als favoriet bewaren.</p>
    <form method="POST" action="{{ route('register') }}" class="formulier">
        @csrf
        <div class="veld">
            <label for="name">Naam</label>
            <input id="name" name="name" type="text" autocomplete="name" maxlength="255" required autofocus
                   value="{{ old('name') }}" @error('name') aria-invalid="true" aria-describedby="name-fout" @enderror>
            @error('name') <p class="veld-fout" id="name-fout" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="veld">
            <label for="email">E-mailadres</label>
            <input id="email" name="email" type="email" autocomplete="username" maxlength="255" required
                   value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="email-fout" @enderror>
            @error('email') <p class="veld-fout" id="email-fout" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="veld">
            <label for="password">Wachtwoord <span class="hint">(minstens 8 tekens)</span></label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required
                   @error('password') aria-invalid="true" aria-describedby="password-fout" @enderror>
            @error('password') <p class="veld-fout" id="password-fout" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="veld">
            <label for="password_confirmation">Herhaal wachtwoord</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
        </div>
        <button class="knop" type="submit">Account maken</button>
    </form>
    <p class="klein">Heb je al een account? <a href="{{ route('login') }}">Inloggen</a></p>
</section>
@endsection
