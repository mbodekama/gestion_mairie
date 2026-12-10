<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LandingService;
use Tests\TestCase;

class LandingTest extends TestCase
{
    // Page sans accès base : pas de RefreshDatabase (les migrations sont propres à PostgreSQL).
    // Les chiffres du bandeau sont fournis par un double du service.

    protected function setUp(): void
    {
        parent::setUp();

        $this->partialMock(LandingService::class, function ($mock) {
            $mock->shouldReceive('chiffres')->andReturn([
                'modules' => 9, 'communes' => 198, 'regions' => 33,
                'districts' => 14, 'departements' => 108, 'sous_prefectures' => 473,
                'permissions' => 78, 'roles' => 9, 'activites' => 101,
            ]);
        });
    }

    public function test_la_page_commerciale_est_publique(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('landing.nom_produit'))
            ->assertSee('Demander une démo')
            ->assertSee('Espace agent')
            ->assertSee(route('login'), false);
    }

    public function test_les_sections_principales_sont_presentes(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="fonctionnalites"', false)
            ->assertSee('id="modules"', false)
            ->assertSee('id="territoire"', false)
            ->assertSee('id="demo"', false)
            ->assertSee('id="developpeur"', false)
            ->assertSee('id="faq"', false)
            ->assertSee('id="demander-demo"', false);
    }

    public function test_le_bandeau_affiche_les_chiffres_reels(): void
    {
        $this->get('/')
            ->assertSee('data-lp-compteur="198"', false)
            ->assertSee('data-lp-compteur="78"', false);
    }

    public function test_un_agent_connecte_voit_le_lien_vers_son_espace(): void
    {
        $this->actingAs(User::factory()->make(['id' => 1]))
            ->get('/')
            ->assertOk()
            ->assertSee('Mon espace')
            ->assertSee(route('dashboard'), false);
    }

    public function test_les_coordonnees_de_contact_sont_masquees_si_absentes(): void
    {
        config(['landing.contact_email' => null]);

        $this->get('/')->assertDontSee('mailto:', false);
    }

    public function test_les_coordonnees_de_contact_sont_affichees_si_renseignees(): void
    {
        config(['landing.contact_email' => 'contact@exemple.ci']);

        $this->get('/')->assertSee('mailto:contact@exemple.ci', false);
    }

    public function test_le_profil_developpeur_pointe_vers_tiktok(): void
    {
        $this->get('/')
            ->assertSee(config('landing.developpeur.nom'))
            ->assertSee(config('landing.developpeur.tiktok_url'), false);
    }
}
