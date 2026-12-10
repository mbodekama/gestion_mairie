<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation du formulaire public « Demander une démo » de la page commerciale.
 *
 * Les champs anti-robot (pot de miel `site_web`, horodatage chiffré `jeton`) ne sont
 * pas validés ici : ils sont contrôlés par le contrôleur, qui fait semblant d'accepter
 * les envois suspects pour ne rien apprendre aux robots.
 */
class DemandeDemoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Formulaire public (exception documentée dans CLAUDE.md).
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect(['nom', 'collectivite', 'fonction', 'telephone', 'email', 'message'])
            ->mapWithKeys(fn ($champ) => [$champ => is_string($this->input($champ)) ? trim($this->input($champ)) : $this->input($champ)])
            ->all());
    }

    public function rules(): array
    {
        return [
            'nom'          => ['required', 'string', 'max:120'],
            'collectivite' => ['required', 'string', 'max:150'],
            'fonction'     => ['nullable', 'string', 'max:120'],
            'telephone'    => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 .\-()]{6,28}$/'],
            'email'        => ['required', 'email:rfc', 'max:150'],
            'message'      => ['nullable', 'string', 'max:2000'],
            'consentement' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'          => 'Indiquez votre nom.',
            'collectivite.required' => 'Indiquez votre collectivité.',
            'telephone.required'    => 'Indiquez un numéro de téléphone.',
            'telephone.regex'       => 'Ce numéro de téléphone ne semble pas valide.',
            'email.required'        => 'Indiquez votre adresse e-mail.',
            'email.email'           => 'Cette adresse e-mail ne semble pas valide.',
            'message.max'           => 'Votre message ne doit pas dépasser 2 000 caractères.',
            'consentement.accepted' => 'Votre accord est nécessaire pour que nous puissions vous recontacter.',
        ];
    }

    /** En cas d'erreur, revenir directement sur le formulaire. */
    protected function getRedirectUrl(): string
    {
        return route('landing').'#demander-demo';
    }
}
