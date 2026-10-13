<?php

namespace Tests\Feature;

use App\Models\ClientSfec;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientSfecTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_client_with_logo_can_be_added_and_is_shown_on_the_sfec_page(): void
    {
        Storage::fake('public');

        $this->actingAs($this->userWithRole())
            ->post(route('clients-sfec.store'), [
                'name' => 'Pharmacie du Centre',
                'secteur' => 'Pharmacie',
                'solution' => 'Factura',
                'logo' => UploadedFile::fake()->image('logo.png', 200, 100),
                'is_published' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('clients-sfec.index'));

        $client = ClientSfec::firstOrFail();
        Storage::disk('public')->assertExists($client->logo);

        $this->get(route('sfec'))
            ->assertOk()
            ->assertSee('Ils nous font confiance')
            ->assertSee('Pharmacie du Centre')
            ->assertSee('Pharmacie')
            ->assertSee('Factura');
    }

    public function test_solution_must_be_one_of_the_topinfo_solutions_and_svg_logos_are_refused(): void
    {
        $this->actingAs($this->userWithRole())
            ->post(route('clients-sfec.store'), [
                'name' => 'X',
                'secteur' => 'Commerce',
                'solution' => 'Autre chose',
                'logo' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors(['solution', 'logo']);

        $this->assertDatabaseCount('clients_sfec', 0);
    }

    public function test_client_without_logo_shows_initials(): void
    {
        $client = ClientSfec::create(['name' => 'Banque Commerciale', 'secteur' => 'Banque', 'solution' => 'T-Connector']);

        $this->assertSame('BC', $client->initials);
        $this->get(route('sfec'))->assertSee('Banque Commerciale');
    }

    public function test_deleting_a_client_removes_its_logo(): void
    {
        Storage::fake('public');
        $user = $this->userWithRole();

        $this->actingAs($user)->post(route('clients-sfec.store'), [
            'name' => 'Hôtel Mayombe',
            'secteur' => 'Hôtellerie',
            'solution' => 'Terminaux TPE',
            'logo' => UploadedFile::fake()->image('logo.jpg'),
            'is_published' => '1',
        ]);

        $client = ClientSfec::firstOrFail();
        $this->actingAs($user)->delete(route('clients-sfec.destroy', $client->id));

        Storage::disk('public')->assertMissing($client->logo);
        $this->assertDatabaseCount('clients_sfec', 0);
    }

    public function test_unpublished_clients_and_empty_section_are_hidden(): void
    {
        ClientSfec::create(['name' => 'Client caché', 'secteur' => 'BTP', 'solution' => 'Factura', 'is_published' => false]);

        $this->get(route('sfec'))
            ->assertOk()
            ->assertDontSee('Client caché')
            ->assertDontSee('Ils nous font confiance');
    }

    public function test_guests_cannot_manage_clients(): void
    {
        $this->get(route('clients-sfec.index'))->assertRedirect(route('login'));
    }
}
