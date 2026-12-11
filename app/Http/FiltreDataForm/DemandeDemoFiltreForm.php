<?php

namespace App\Http\FiltreDataForm;

use App\Models\DemandeDemo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DemandeDemoFiltreForm extends FiltreDataForm
{
    public function __construct(
        public readonly ?string $recherche = null,
        public readonly ?string $statut    = null,
        public readonly ?string $dateDu    = null,
        public readonly ?string $dateAu    = null,
    ) {}

    public static function regles(): array
    {
        return [
            'recherche' => ['nullable', 'string', 'max:128'],
            'statut'    => ['nullable', 'string', 'in:' . implode(',', DemandeDemo::STATUTS)],
            'date_du'   => ['nullable', 'date_format:d/m/Y'],
            'date_au'   => ['nullable', 'date_format:d/m/Y', 'after_or_equal:date_du'],
        ];
    }

    public static function fromRequest(Request $request): static
    {
        static::valider($request);

        return new static(
            recherche: $request->input('recherche'),
            statut:    $request->input('statut'),
            dateDu:    static::parseDate($request->input('date_du')),
            dateAu:    static::parseDate($request->input('date_au')),
        );
    }

    public function appliquer(Builder $query): Builder
    {
        if (filled($this->recherche)) {
            $terme = "%{$this->recherche}%";
            $query->where(function (Builder $q) use ($terme) {
                $q->where('nom', 'ilike', $terme)
                  ->orWhere('collectivite', 'ilike', $terme)
                  ->orWhere('email', 'ilike', $terme)
                  ->orWhere('numero', 'ilike', $terme);
            });
        }

        if (filled($this->statut)) {
            $query->where('statut', $this->statut);
        }

        if (filled($this->dateDu)) {
            $query->whereDate('created_at', '>=', $this->dateDu);
        }

        if (filled($this->dateAu)) {
            $query->whereDate('created_at', '<=', $this->dateAu);
        }

        return $query;
    }
}
