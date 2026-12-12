{{-- ============================== Chiffres clés (données réelles) ============================== --}}
@php
    $items = array_filter([
        ['n' => $chiffres['modules'] ?? null,     'icone' => 'couches',  'libelle' => 'Modules',    'desc' => 'modules métier réunis dans un seul outil'],
        ['n' => $chiffres['communes'] ?? null,    'icone' => 'carte',    'libelle' => 'Territoire', 'desc' => "communes de Côte d'Ivoire déjà référencées"],
        ['n' => $chiffres['permissions'] ?? null, 'icone' => 'bouclier', 'libelle' => 'Sécurité',   'desc' => "permissions pour régler l'accès action par action"],
        ['n' => $chiffres['roles'] ?? null,       'icone' => 'users',    'libelle' => 'Équipe',     'desc' => "profils d'agents prêts à l'emploi"],
    ], fn ($i) => ! empty($i['n']));
@endphp
@if (count($items))
    <section class="lp-chiffres" aria-labelledby="chiffres-titre">
        <div class="lp-container">
            <div class="lp-chiffres__entete" data-lp-reveal>
                <h2 id="chiffres-titre" class="lp-chiffres__titre">Nos chiffres clés</h2>
                <p>Chiffres issus de l'application</p>
            </div>

            <ul class="lp-chiffres__liste">
                @foreach ($items as $i)
                    <li data-lp-reveal style="--lp-delai: {{ $loop->index * 0.12 }}s">
                        <div class="lp-chiffre">
                            <p class="lp-chiffre__libelle">
                                @include('landing.partials.icone', ['nom' => $i['icone'], 'classe' => 'lp-icone lp-icone--s'])
                                {{ $i['libelle'] }}
                            </p>
                            {{-- Le décompte est visuel : les lecteurs d'écran reçoivent directement la valeur finale. --}}
                            <p class="lp-chiffre__n">
                                <span aria-hidden="true" data-lp-compteur="{{ $i['n'] }}" data-lp-compteur-delai="{{ $loop->index * 120 }}">{{ number_format($i['n'], 0, ',', ' ') }}</span>
                                <span class="lp-visuel-masque">{{ $i['n'] }}</span>
                            </p>
                            <p class="lp-chiffre__desc">{{ $i['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
