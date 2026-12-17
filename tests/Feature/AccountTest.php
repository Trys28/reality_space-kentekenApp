<?php

namespace Tests\Feature;

use App\Models\Favoriet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\FaketRdw;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use FaketRdw, RefreshDatabase;

    private function registratie(array $extra = []): array
    {
        return $extra + [
            'name' => 'Test Gebruiker', 'email' => 'test@example.com',
            'password' => 'geheim-123', 'password_confirmation' => 'geheim-123',
        ];
    }

    public function test_gast_kan_geen_favoriet_bewaren(): void
    {
        $this->fakeRdw();

        $this->post('/favorieten/GZ999X')->assertRedirect('/inloggen');
        $this->get('/favorieten')->assertRedirect('/inloggen');
        $this->assertSame(0, Favoriet::count());
    }

    public function test_gast_ziet_uitgeschakelde_knop_en_inloglink(): void
    {
        $this->fakeRdw();

        $this->get('/kenteken/GZ999X')
            ->assertOk()
            ->assertSee('type="button" disabled', false)
            ->assertSee('/inloggen?kenteken=GZ999X', false)
            ->assertDontSee('href="'.route('favorieten').'"', false);
    }

    public function test_registreren_maakt_account_en_logt_in(): void
    {
        $this->post('/registreren', $this->registratie(['email' => 'Test@Example.com']))->assertRedirect('/');

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('test@example.com', $user->email);
        $this->assertTrue(Hash::check('geheim-123', $user->password));
        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function test_registreren_controleert_invoer(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $this->post('/registreren', $this->registratie())->assertSessionHasErrors('email');
        $this->post('/registreren', $this->registratie(['email' => 'a@example.com', 'password' => 'kort', 'password_confirmation' => 'kort']))
            ->assertSessionHasErrors('password');
        $this->post('/registreren', $this->registratie(['email' => 'a@example.com', 'password_confirmation' => 'iets-anders']))
            ->assertSessionHasErrors(['password' => 'De wachtwoorden zijn niet gelijk.']);

        $this->assertGuest();
        $this->assertSame(1, User::count());
    }

    public function test_fout_wachtwoord_logt_niet_in(): void
    {
        $user = User::factory()->create();

        $this->from('/inloggen')->post('/inloggen', ['email' => $user->email, 'password' => 'verkeerd'])
            ->assertRedirect('/inloggen')
            ->assertSessionHasErrors(['email' => 'Deze gegevens kloppen niet.']);
        $this->assertGuest();
    }

    public function test_inloggen_gaat_terug_naar_de_auto_en_uitloggen_werkt(): void
    {
        $user = User::factory()->create();

        $this->get('/inloggen?kenteken=GZ999X')->assertOk();
        $this->post('/inloggen', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/kenteken/GZ999X');
        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertSee('Weet je zeker dat je wilt uitloggen?');

        $this->post('/uitloggen')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/')->assertDontSee('Weet je zeker dat je wilt uitloggen?');
    }

    public function test_te_veel_inlogpogingen_worden_geblokkeerd(): void
    {
        foreach (range(1, 5) as $poging) {
            $this->post('/inloggen', ['email' => 'a@example.com', 'password' => 'fout'])->assertRedirect();
        }

        $this->post('/inloggen', ['email' => 'a@example.com', 'password' => 'fout'])
            ->assertTooManyRequests()
            ->assertSee('Te veel pogingen');
    }

    public function test_favorieten_van_een_ander_zijn_niet_zichtbaar_of_te_verwijderen(): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        $b->favorieten()->create(['kenteken' => 'GZ999X', 'omschrijving' => 'RENAULT CLIO']);

        $this->actingAs($a)->get('/favorieten')->assertOk()->assertDontSee('GZ-999-X');
        $this->actingAs($a)->delete('/favorieten/GZ999X')->assertRedirect();
        $this->assertSame(1, $b->favorieten()->count());
    }
}
