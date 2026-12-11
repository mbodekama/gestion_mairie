<?php

namespace App\Services;

use App\Mail\DemandeDemoRecue;
use App\Models\DemandeDemo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Enregistrement des demandes de démonstration et notification du contact commercial.
 */
class DemandeDemoService
{
    public function __construct(private AuditService $audit) {}

    /**
     * Enregistre la demande, lui attribue son numéro et prévient le contact commercial.
     *
     * @param  array{nom: string, collectivite: string, fonction?: ?string, telephone: string, email: string, message?: ?string}  $donnees
     */
    public function enregistrer(array $donnees, ?string $adresseIp = null): DemandeDemo
    {
        $demande = DB::transaction(function () use ($donnees, $adresseIp): DemandeDemo {
            $demande = DemandeDemo::create([
                'nom'          => $donnees['nom'],
                'collectivite' => $donnees['collectivite'],
                'fonction'     => $donnees['fonction'] ?? null,
                'telephone'    => $donnees['telephone'],
                'email'        => $donnees['email'],
                'message'      => $donnees['message'] ?? null,
                'consentement' => true,
                'consenti_le'  => now(),
                'statut'       => DemandeDemo::STATUT_NOUVELLE,
                'adresse_ip'   => $adresseIp,
            ]);

            // Numéro dérivé de la clé technique : unique sans verrou de compteur.
            $demande->numero = sprintf('DEM-%s-%06d', $demande->created_at->format('Y'), $demande->id);
            $demande->save();

            return $demande;
        });

        $this->notifier($demande);

        return $demande;
    }

    /**
     * Met à jour le suivi commercial d'une demande (statut, note interne) et le trace dans l'audit.
     *
     * @param  array{statut: string, note_interne?: ?string}  $donnees
     */
    public function traiter(DemandeDemo $demande, array $donnees): DemandeDemo
    {
        return DB::transaction(function () use ($demande, $donnees): DemandeDemo {
            $avant = $demande->only(['statut', 'note_interne']);

            $demande->fill([
                'statut'       => $donnees['statut'],
                'note_interne' => $donnees['note_interne'] ?? null,
                'updated_by'   => auth()->id(),
            ]);

            if ($demande->isDirty(['statut', 'note_interne'])) {
                $demande->save();
                $this->audit->enregistrer(
                    'demande_demo',
                    $demande->id,
                    'UPDATE',
                    $avant,
                    $demande->only(['statut', 'note_interne']) + ['_evenement' => "Suivi de la demande de démo {$demande->numero}"],
                );
            }

            return $demande;
        });
    }

    /**
     * Notification e-mail (mise en file). Un échec d'envoi ne doit pas faire perdre la demande,
     * déjà enregistrée : il est journalisé.
     */
    private function notifier(DemandeDemo $demande): void
    {
        $destinataire = config('landing.contact_email');
        if (! $destinataire) {
            return;
        }

        try {
            Mail::to($destinataire)->queue(new DemandeDemoRecue($demande));
        } catch (Throwable $e) {
            Log::error('Notification de demande de démo non envoyée', [
                'demande' => $demande->numero,
                'erreur'  => $e->getMessage(),
            ]);
        }
    }
}
