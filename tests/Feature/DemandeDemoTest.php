<?php

namespace Tests\Feature;

use App\Services\DemandeDemoService;
use App\Services\LandingService;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

/**
 * Formulaire public « Demander une démo ».
 * Sans base de données (migrations propres à PostgreSQL) : le service d'enregistrement est simulé.
 */
class DemandeDemoTest extends TestCase
{
    private $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->partialMock(LandingService::class, fn ($m) => $m->shouldReceive('chiffres')->andReturn([]));
        $this->service = $this->mock(DemandeDemoService::class);
    }

    private function donnees(array $surcharge = []): array
    {
        return array_merge([
            'nom'          => 'Awa Koné',
            'collectivite' => 'Mairie de Test',
            'fonction'     => 'Secrétaire générale',
            'telephone'    => '+225 07 00 00 00 02',
            'email'        => 'awa@exemple.ci',
            'message'      => 'Bonjour',
            'consentement' => '1',
            'jeton'        => Crypt::encryptString((string) (now()->timestamp - 30)),
        ], $surcharge);
    }

    public function test_une_demande_valide_est_enregistree(): void
    {
        $this->service->shouldReceive('enregistrer')->once()
            ->withArgs(fn ($d) => $d['email'] === 'awa@exemple.ci' && ! isset($d['jeton']));

        $this->post(route('demande-demo.store'), $this->donnees())
            ->assertRedirect(route('landing').'#demander-demo')
            ->assertSessionHas('demande_demo_ok');
    }

    public function test_les_champs_obligatoires_et_le_consentement_sont_controles(): void
    {
        $this->service->shouldNotReceive('enregistrer');

        $this->post(route('demande-demo.store'), $this->donnees([
            'nom' => '', 'email' => 'pas-un-mail', 'telephone' => 'abc', 'consentement' => null,
        ]))
            ->assertRedirect(route('landing').'#demander-demo')
            ->assertSessionHasErrors(['nom', 'email', 'telephone', 'consentement']);
    }

    public function test_le_pot_de_miel_ignore_l_envoi_sans_le_signaler(): void
    {
        $this->service->shouldNotReceive('enregistrer');

        $this->post(route('demande-demo.store'), $this->donnees(['site_web' => 'http://spam']))
            ->assertSessionHas('demande_demo_ok');
    }

    public function test_un_envoi_trop_rapide_ou_sans_jeton_est_ignore(): void
    {
        $this->service->shouldNotReceive('enregistrer');

        $this->post(route('demande-demo.store'), $this->donnees(['jeton' => Crypt::encryptString((string) now()->timestamp)]))
            ->assertSessionHas('demande_demo_ok');
        $this->post(route('demande-demo.store'), $this->donnees(['jeton' => 'falsifie']))
            ->assertSessionHas('demande_demo_ok');
    }

    public function test_le_message_de_succes_remplace_le_formulaire(): void
    {
        $this->withSession(['demande_demo_ok' => true])
            ->get('/')
            ->assertSee('Merci, votre demande est bien reçue')
            ->assertDontSee('name="jeton"', false);
    }
}
