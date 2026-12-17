<?php

namespace Tests\Feature;

use App\Services\AutoFoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\FaketRdw;
use Tests\TestCase;

class AutoFotoTest extends TestCase
{
    use FaketRdw, RefreshDatabase;

    private function pagina(string $titel, array $extra = []): array
    {
        return $extra + ['title' => $titel, 'index' => 1, 'thumbnail' => ['source' => 'https://upload.wikimedia.org/foto.jpg']];
    }

    public function test_gevonden_foto_staat_op_de_pagina_met_bijschrift(): void
    {
        $this->fakeRdw(wikipedia: [$this->pagina('Renault Clio')]);

        $this->get('/kenteken/GZ999X')->assertOk()
            ->assertSee('https://upload.wikimedia.org/foto.jpg')
            ->assertSee('Voorbeeldfoto via Wikipedia')
            ->assertSee('https://en.wikipedia.org/wiki/Renault_Clio');

        // Alleen merk en model gaan naar Wikipedia, niet het kenteken.
        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'wikipedia') && ! str_contains($r->url(), 'GZ999X'));
    }

    public function test_geen_foto_toont_plaatshouder(): void
    {
        $this->fakeRdw();

        $this->get('/kenteken/GZ999X')->assertOk()->assertSee('Geen voorbeeldfoto gevonden');
    }

    public function test_ander_merk_model_of_overzicht_wordt_geweigerd(): void
    {
        Http::fake(['*' => Http::response(['query' => ['pages' => [
            $this->pagina('Peugeot 2008'), $this->pagina('Toyota 208'), $this->pagina('Peugeot'),
            $this->pagina('Peugeot 208 (disambiguation)', ['pageprops' => ['disambiguation' => '']]),
        ]]])]);

        $this->assertNull((new AutoFoto)->zoek('PEUGEOT', '208'));
    }

    public function test_rdw_namen_worden_wikipedia_namen(): void
    {
        $verwacht = [
            ['BMW', '318I', 'BMW 3 Series'],
            ['MERCEDES-BENZ', 'A 160', 'Mercedes-Benz A-Class'],
            ['HYUNDAI', 'I 30', 'Hyundai i30'],
            ['BYD', 'BYD ATTO 2  DM-I', 'BYD Atto 2'],
            ['CITROEN', 'CITROEN C1', 'Citroën C1'],
            ['AUDI', 'A3 SPORTBACK', 'Audi A3'],
            ['FIAT', '500', 'Fiat 500 (2007)'],
            ['FIAT', '500 X', 'Fiat 500X'],
        ];
        Http::fake(['*' => Http::response(['query' => ['pages' => array_map(fn ($v) => $this->pagina($v[2]), $verwacht)]])]);

        foreach ($verwacht as [$merk, $naam, $titel]) {
            $this->assertSame($titel, (new AutoFoto)->zoek($merk, $naam)['titel'] ?? null, "$merk $naam");
        }
    }

    public function test_storing_breekt_de_pagina_niet_en_pauzeert(): void
    {
        Http::fake(['*' => Http::response('te druk', 429)]);

        $this->assertNull((new AutoFoto)->zoek('RENAULT', 'CLIO'));
        $this->assertNull((new AutoFoto)->zoek('VOLVO', 'EX30'));
        Http::assertSentCount(1);
    }

    public function test_resultaat_wordt_bewaard(): void
    {
        Http::fake(['*' => Http::response(['query' => ['pages' => [$this->pagina('Renault Clio')]]])]);

        (new AutoFoto)->zoek('RENAULT', 'CLIO');
        (new AutoFoto)->zoek('RENAULT', 'CLIO');
        Http::assertSentCount(1);
    }
}
