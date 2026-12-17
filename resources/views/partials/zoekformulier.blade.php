<form method="POST" action="{{ route('kenteken.zoek') }}" class="zoek">
    @csrf
    <label for="kenteken" class="verborgen">Kenteken</label>
    <div class="plaat plaat-invoer">
        <span class="plaat-nl" aria-hidden="true">NL</span>
        <input id="kenteken" name="kenteken" type="text" inputmode="text" autocomplete="off"
               maxlength="12" placeholder="AB-123-C" required {{ isset($v) ? '' : 'autofocus' }}
               value="{{ old('kenteken', isset($fout, $kenteken) ? \App\Services\Kenteken::opmaak($kenteken) : '') }}">
    </div>
    <button type="submit" class="knop">Controleer</button>
</form>
@error('kenteken')
    <p class="fout" role="alert">{{ $message }}</p>
@enderror
@isset($fout)
    <p class="fout" role="alert">{{ $fout }}</p>
@endisset
