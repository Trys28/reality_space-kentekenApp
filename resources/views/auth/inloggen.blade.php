@extends('layouts.app')
@section('titel', 'Inloggen')

@section('inhoud')
<section class="kaart kaart-smal">
    <h1>Inloggen</h1>
    <form method="POST" action="{{ route('login') }}" class="formulier">
        @csrf
        <div class="veld">
            <label for="email">E-mailadres</label>
            <input id="email" name="email" type="email" autocomplete="username" required autofocus
                   value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="email-fout" @enderror>
            @error('email') <p class="veld-fout" id="email-fout" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="veld">
            <label for="password">Wachtwoord</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   @error('password') aria-invalid="true" aria-describedby="password-fout" @enderror>
            @error('password') <p class="veld-fout" id="password-fout" role="alert">{{ $message }}</p> @enderror
        </div>
        <label class="vinkje"><input type="checkbox" name="onthoud" value="1" @checked(old('onthoud'))> Onthoud mij</label>
        <button class="knop" type="submit">Inloggen</button>
    </form>
    <p class="klein">Nog geen account? <a href="{{ route('register') }}">Registreren</a></p>
</section>
@endsection
