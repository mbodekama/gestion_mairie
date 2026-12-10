<?php

namespace App\Http\Controllers;

use App\Http\Requests\DemandeDemoRequest;
use App\Services\DemandeDemoService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/**
 * Réception du formulaire public « Demander une démo ».
 */
class DemandeDemoController extends Controller
{
    /** Délai minimal (secondes) entre l'affichage du formulaire et son envoi. */
    private const DELAI_MINIMUM = 3;

    public function store(DemandeDemoRequest $request, DemandeDemoService $service): RedirectResponse
    {
        $retour = redirect()->to(route('landing').'#demander-demo');

        if ($this->estSuspect($request)) {
            // On simule un succès : le robot ne doit pas savoir qu'il a été repéré.
            Log::notice('Demande de démo ignorée (anti-robot)', ['ip' => $request->ip()]);

            return $retour->with('demande_demo_ok', true);
        }

        $service->enregistrer($request->validated(), $request->ip());

        return $retour->with('demande_demo_ok', true);
    }

    private function estSuspect(DemandeDemoRequest $request): bool
    {
        if (filled($request->input('site_web'))) {
            return true;
        }

        try {
            $affiche = (int) Crypt::decryptString((string) $request->input('jeton'));
        } catch (DecryptException) {
            return true;
        }

        return now()->timestamp - $affiche < self::DELAI_MINIMUM;
    }
}
