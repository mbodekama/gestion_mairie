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
    public const STATUT_SANS_SUITE = 'SANS_SUITE';

    /** Statuts dans l'ordre du cycle de suivi commercial. */
    public const STATUTS = [
        self::STATUT_NOUVELLE, self::STATUT_EN_COURS, self::STATUT_TRAITEE, self::STATUT_SANS_SUITE,
    ];

    protected $casts = [
        'consentement' => 'boolean',
        'consenti_le'  => 'datetime',
    ];

    /** Libellé lisible d'un code statut. */
    public static function libelleStatut(?string $statut): string
    {
        return match ($statut) {
            self::STATUT_NOUVELLE   => 'Nouvelle',
            self::STATUT_EN_COURS   => 'En cours',
            self::STATUT_TRAITEE    => 'Traitée',
            self::STATUT_SANS_SUITE => 'Sans suite',
            default                 => (string) $statut,
        };
    }

    /** Couleur Bootstrap du badge d'un code statut. */
    public static function couleurStatut(?string $statut): string
    {
        return match ($statut) {
            self::STATUT_NOUVELLE => 'primary',
            self::STATUT_EN_COURS => 'warning',
            self::STATUT_TRAITEE  => 'success',
            default               => 'secondary',
        };
    }

    /** Liste statut => libellé, pour les listes déroulantes. */
    public static function libellesStatuts(): array
    {
        return collect(self::STATUTS)->mapWithKeys(fn ($s) => [$s => self::libelleStatut($s)])->all();
    }

    /** Nombre de demandes pas encore prises en charge (badge du menu). */
    public static function nombreNouvelles(): int
    {
        return self::where('statut', self::STATUT_NOUVELLE)->count();
    }

    public function statutLibelle(): string
    {
        return self::libelleStatut($this->statut);
    }

    public function statutCouleur(): string
    {
        return self::couleurStatut($this->statut);
    }

    /** Agent ayant fait la dernière mise à jour du suivi. */
    public function modifiePar(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
