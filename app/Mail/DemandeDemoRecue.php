<?php

namespace App\Mail;

use App\Models\DemandeDemo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notification au contact commercial d'une nouvelle demande de démonstration.
 *
 * Mise en file (ShouldQueue) : le visiteur n'attend pas l'envoi SMTP.
 * « Répondre à » pointe vers le prospect pour une réponse directe.
 * Aucun e-mail n'est envoyé au prospect lui-même (le formulaire public ne doit
 * pas pouvoir servir à expédier des messages vers une adresse arbitraire).
 */
class DemandeDemoRecue extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public DemandeDemo $demande) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: sprintf('Demande de démo %s — %s', $this->demande->numero, $this->demande->collectivite),
            replyTo: [new Address($this->demande->email, $this->demande->nom)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.demande-demo');
    }
}
