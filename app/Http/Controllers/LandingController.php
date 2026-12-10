<?php

namespace App\Http\Controllers;

use App\Services\LandingService;
use Illuminate\View\View;

/**
 * Page commerciale publique « Régie Fiscale Locale ».
 *
 * Seule page publique de l'application avec le formulaire de demande de démo
 * (exception documentée dans CLAUDE.md). Aucune donnée métier n'y est exposée.
 */
class LandingController extends Controller
{
    public function __invoke(LandingService $landing): View
    {
        return view('landing.index', [
            'produit' => config('landing.nom_produit'),
            'chiffres' => $landing->chiffres(),
            'landing' => $landing,
        ]);
    }
}
