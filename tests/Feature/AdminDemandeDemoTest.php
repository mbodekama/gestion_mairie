<?php

namespace Tests\Feature;

use App\Http\Controllers\Administration\DemandeDemoController;
use App\Http\FiltreDataForm\DemandeDemoFiltreForm;
use App\Http\Requests\TraiterDemandeDemoRequest;
use App\Models\DemandeDemo;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class AdminDemandeDemoTest extends TestCase
{
    // Sans base (migrations propres à PostgreSQL) : on vérifie la protection des routes,
    // les permissions déclarées et les règles de validation.

    public function test_les_ecrans_exigent_une_authentification(): void
    {
        $this->get(route('administration.demandes-demo.index'))->assertRedirect(route('login'));
        $this->get(route('administration.demandes-demo.show', 1))->assertRedirect(route('login'));
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->put(route('administration.demandes-demo.update', 1), ['statut' => 'TRAITEE'])
            ->assertRedirect(route('login'));
    }

    public function test_chaque_action_est_protegee_par_une_permission(): void
    {
        $permissions = collect(DemandeDemoController::middleware())
            ->mapWithKeys(fn ($m) => [$m->middleware => $m->only]);

        $this->assertSame(['index', 'show', 'export'], $permissions['can:DEMANDE_DEMO_CONSULTER']);
        $this->assertSame(['update'], $permissions['can:DEMANDE_DEMO_TRAITER']);
    }

    public function test_le_statut_doit_appartenir_au_cycle_de_suivi(): void
    {
        $regles = (new TraiterDemandeDemoRequest())->rules();

        $this->assertTrue(Validator::make(['statut' => DemandeDemo::STATUT_EN_COURS, 'note_interne' => 'Rappeler lundi'], $regles)->passes());
        $this->assertTrue(Validator::make(['statut' => 'PIRATE'], $regles)->fails());
        $this->assertTrue(Validator::make([], $regles)->fails());
        $this->assertTrue(Validator::make(['statut' => 'TRAITEE', 'note_interne' => str_repeat('a', 5001)], $regles)->fails());
    }

    public function test_le_filtre_refuse_un_statut_inconnu(): void
    {
        $regles = DemandeDemoFiltreForm::regles();

        $this->assertTrue(Validator::make(['statut' => 'SANS_SUITE'], $regles)->passes());
        $this->assertTrue(Validator::make(['statut' => "'; DROP TABLE"], $regles)->fails());
    }

    public function test_libelles_et_couleurs_des_statuts(): void
    {
        $this->assertSame(
            ['NOUVELLE' => 'Nouvelle', 'EN_COURS' => 'En cours', 'TRAITEE' => 'Traitée', 'SANS_SUITE' => 'Sans suite'],
            DemandeDemo::libellesStatuts(),
        );
        $this->assertSame('primary', DemandeDemo::couleurStatut('NOUVELLE'));
        $this->assertSame('secondary', DemandeDemo::couleurStatut('SANS_SUITE'));
    }
}
