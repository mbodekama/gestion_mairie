<?php

namespace App\Http\Requests;

use App\Models\DemandeDemo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Mise à jour du suivi d'une demande de démo (statut + note interne).
 * L'autorisation DEMANDE_DEMO_TRAITER est vérifiée par le middleware de la route.
 */
class TraiterDemandeDemoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['note_interne' => filled($this->note_interne) ? trim($this->note_interne) : null]);
    }

    public function rules(): array
    {
        return [
            'statut'       => ['required', 'string', Rule::in(DemandeDemo::STATUTS)],
            'note_interne' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in'       => 'Le statut choisi est invalide.',
            'note_interne.max' => 'La note interne ne peut dépasser 5 000 caractères.',
        ];
    }
}
