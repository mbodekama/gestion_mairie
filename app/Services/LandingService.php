<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Données de la page commerciale publique.
 *
 * N'expose que des chiffres de catalogue (référentiel, sécurité), jamais de donnée
 * métier d'une collectivité (contribuables, montants…).
 */
class LandingService
{
    /** Dossier public des illustrations de la page commerciale. */
    public const DOSSIER_IMAGES = 'assets/landing/img';

    /** Nombre de modules métier présentés sur la page. */
    public const NB_MODULES = 9;

    /**
     * Chiffres clés du bandeau, lus en base et mis en cache une heure.
     * En cas d'indisponibilité de la base, la page s'affiche sans les chiffres concernés.
     *
     * @return array<string, int|null>
     */
    public function chiffres(): array
    {
        if (is_array($enCache = Cache::get('landing.chiffres'))) {
            return $enCache;
        }

        $chiffres = [
            'modules' => self::NB_MODULES,
            'communes' => $this->compter('commune'),
            'regions' => $this->compter('region'),
            'districts' => $this->compter('district'),
            'departements' => $this->compter('departement'),
            'sous_prefectures' => $this->compter('sous_prefecture'),
            'permissions' => $this->compter('permissions'),
            'roles' => $this->compter('roles'),
            'activites' => $this->compter('activite'),
        ];

        // On ne met en cache qu'un jeu complet : une panne passagère ne doit pas figer des trous.
        if (! in_array(null, $chiffres, true)) {
            Cache::put('landing.chiffres', $chiffres, now()->addHour());
        }

        return $chiffres;
    }

    /**
     * URL d'une illustration si le fichier a été déposé, sinon null
     * (la vue affiche alors un visuel de repli dessiné en code).
     */
    public function image(string $fichier): ?string
    {
        // La version WebP optimisée est préférée au fichier d'origine (PNG/JPG) si elle existe.
        $candidats = [preg_replace('/\.(png|jpe?g)$/i', '.webp', $fichier), $fichier];

        foreach (array_unique($candidats) as $nom) {
            $chemin = self::DOSSIER_IMAGES.'/'.$nom;
            if (is_file(public_path($chemin))) {
                // Version = date du fichier : nginx met les images en cache 30 jours,
                // une image remplacée sous le même nom doit donc changer d'URL.
                return asset($chemin).'?v='.filemtime(public_path($chemin));
            }
        }

        return null;
    }

    private function compter(string $table): ?int
    {
        try {
            return DB::table($table)->count();
        } catch (Throwable) {
            return null;
        }
    }
}
