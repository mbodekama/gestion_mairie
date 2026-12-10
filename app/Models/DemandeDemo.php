<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Demande de démonstration déposée par un prospect sur la page commerciale.
 */
class DemandeDemo extends Model
{
    protected $table = 'demande_demo';

    protected $guarded = ['id'];

    public const STATUT_NOUVELLE = 'NOUVELLE';
    public const STATUT_EN_COURS = 'EN_COURS';
    public const STATUT_TRAITEE  = 'TRAITEE';

    protected $casts = [
        'consentement' => 'boolean',
        'consenti_le'  => 'datetime',
    ];

    /** Libellé lisible du statut. */
    public function statutLibelle(): string
    {
        return match ($this->statut) {
            self::STATUT_NOUVELLE => 'Nouvelle',
            self::STATUT_EN_COURS => 'En cours',
            self::STATUT_TRAITEE  => 'Traitée',
            default               => (string) $this->statut,
        };
    }
}
