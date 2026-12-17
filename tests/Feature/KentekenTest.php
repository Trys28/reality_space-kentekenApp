<?php

namespace Tests\Feature;

use App\Models\Favoriet;
use App\Services\Kenteken;
use App\Services\Waardebepaling;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KentekenTest extends TestCase
{
    use RefreshDatabase;

    private function fakeRdw(bool $gevonden = true): void
    {
        $voertuig = [
            'kenteken' => 'GZ999X', 'merk' => 'RENAULT', 'handelsbenaming' => 'CLIO',
            'voertuigsoort' => 'Personenauto', 'catalogusprijs' => '20000',
            'datum_eerste_toelating' => now()->subYears(3)->format('Ymd'),
            'vervaldatum_apk' => now()->addYear()->format('Ymd'), 'tellerstandoordeel' => 'Logisch',
        ];

        Http::fake([
            'opendata.rdw.nl/resource/m9d7-ebf2.json*' => Http::response($gevonden ? [$voertuig] : []),
            'opendata.rdw.nl/resource/8ys7-d773.json*' => Http::response([
                ['brandstof_volgnummer' => '1', 'brandstof_omschrijving' => 'Benzine'],
            ]),
        ]);
    }

    public function test_kenteken_normaliseren_en_opmaken(): void
    {
        $this->assertSame('GZ999X', Kenteken::normaliseer(' gz-999 x '));
        $this->assertSame('GZ-999-X', Kenteken::opmaak('GZ999X'));
        $this->assertSame('AB-12-34', Kenteken::opmaak('AB1234'));
        $this->assertSame('12-34-AB', Kenteken::opmaak('1234AB'));
        $this->assertFalse(Kenteken::isGeldig('ABCDEF'));
    }

    public function test_zoeken_stuurt_door_naar_resultaat(): void
    {
        $this->post('/zoeken', ['kenteken' => 'gz-999-x'])->assertRedirect('/kenteken/GZ999X');
        $this->post('/zoeken', ['kenteken' => 'onzin'])->assertSessionHasErrors('kenteken');
    }

    public function test_resultaat_toont_gegevens_en_waarden(): void
    {
        $this->fakeRdw();

        $this->get('/kenteken/GZ999X')
            ->assertOk()
            ->assertSee('RENAULT CLIO')
            ->assertSee('Verkoopwaarde')
            ->assertSee('Inkoopwaarde');
    }

    public function test_onbekend_kenteken(): void
    {
        $this->fakeRdw(false);

        $this->get('/kenteken/ZZ999Z')->assertOk()->assertSee('niet gevonden bij de RDW');
    }

    public function test_rdw_storing_geeft_nette_melding(): void
    {
        Http::fake(['*' => Http::response('fout', 500)]);

        $this->get('/kenteken/GZ999X')->assertOk()->assertSee('foutmelding');
    }

    public function test_favoriet_opslaan_en_verwijderen(): void
    {
        $this->fakeRdw();

        $this->post('/favorieten/GZ999X')->assertRedirect();
        $this->assertSame(1, Favoriet::count());
        $id = Favoriet::first()->bezoeker_id;

        $this->withCookie('solutores_bezoeker', $id)->get('/favorieten')->assertSee('GZ-999-X');
        $this->withCookie('solutores_bezoeker', $id)->delete('/favorieten/GZ999X')->assertRedirect();
        $this->assertSame(0, Favoriet::count());
    }

    public function test_waardeberekening(): void
    {
        $vandaag = CarbonImmutable::create(2026, 12, 17);
        $w = new Waardebepaling($vandaag);

        $basis = [
            'catalogusprijs' => '20000',
            'datum_eerste_toelating' => '20231217', // precies 3 jaar
            'brandstoffen' => [['brandstof_omschrijving' => 'Benzine']],
        ];

        // 20000 * 0,80 * 0,88^2 = 12390,4 -> afgerond op 50
        $r = $w->bereken($basis);
        $this->assertSame(12400, $r['verkoopwaarde']);
        // 12390,4 * 0,82 - 350 = 9810,1
        $this->assertSame(9800, $r['inkoopwaarde']);

        $r = $w->bereken($basis + ['tellerstandoordeel' => 'Onlogisch', 'vervaldatum_apk' => '20260101']);
        $this->assertCount(2, $r['correcties']);
        $this->assertSame(9100, $r['verkoopwaarde']); // 12390,4 * 0,80 * 0,92

        $this->assertNull($w->bereken(['datum_eerste_toelating' => '20200101']));
    }
}
