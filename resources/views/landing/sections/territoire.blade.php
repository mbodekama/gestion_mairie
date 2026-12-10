{{-- ============================== Territoire : carte de Côte d'Ivoire ============================== --}}
@php
    // Positions en % de la carte (projection des coordonnées GPS des villes).
    $pastilles = [
        ['img' => 'pastille-lagune.png',    'ville' => 'Abidjan',      'x' => 75.4, 'y' => 84.1, 'grande' => true],
        ['img' => 'pastille-mairie.png',    'ville' => 'Daloa',        'x' => 35.5, 'y' => 60.3, 'grande' => false],
        ['img' => 'pastille-marche.png',    'ville' => 'Bouaké',       'x' => 58.7, 'y' => 47.6, 'grande' => false],
        ['img' => 'pastille-boutiques.png', 'ville' => 'Korhogo',      'x' => 48.9, 'y' => 19.8, 'grande' => false],
        ['img' => 'pastille-village.png',   'ville' => 'Man',          'x' => 17.5, 'y' => 52.0, 'grande' => false],
    ];
    $points = [
        ['x' => 32.4, 'y' => 93.6], ['x' => 54.6, 'y' => 61.2], ['x' => 17.3, 'y' => 19.1],
        ['x' => 95.2, 'y' => 42.1], ['x' => 83.7, 'y' => 62.6], ['x' => 43.7, 'y' => 72.0],
    ];
    $niveaux = array_filter([
        ['n' => $chiffres['districts'] ?? null,        'l' => 'Districts'],
        ['n' => $chiffres['regions'] ?? null,          'l' => 'Régions'],
        ['n' => $chiffres['departements'] ?? null,     'l' => 'Départements'],
        ['n' => $chiffres['sous_prefectures'] ?? null, 'l' => 'Sous-préfectures'],
        ['n' => $chiffres['communes'] ?? null,         'l' => 'Communes'],
    ], fn ($i) => ! empty($i['n']));
@endphp
<section class="lp-section" id="territoire" aria-labelledby="territoire-titre">
    <div class="lp-container lp-territoire">
        <div class="lp-carte" data-lp-reveal aria-hidden="true">
            <img src="{{ asset('assets/landing/img/carte-ci.webp') }}" alt="" class="lp-carte__fond" width="489" height="511" loading="lazy">
            @foreach ($points as $p)
                <span class="lp-carte__point" style="left: {{ $p['x'] }}%; top: {{ $p['y'] }}%"></span>
            @endforeach
            @foreach ($pastilles as $p)
                @php($img = $landing->image($p['img']))
                <span class="lp-carte__pastille {{ $p['grande'] ? 'lp-carte__pastille--grande' : '' }}"
                      style="left: {{ $p['x'] }}%; top: {{ $p['y'] }}%; --lp-delai: {{ $loop->index * 0.6 }}s">
                    @if ($img)
                        <img src="{{ $img }}" alt="" width="160" height="160" loading="lazy">
                    @endif
                    <em>{{ $p['ville'] }}</em>
                </span>
            @endforeach
        </div>

        <div class="lp-territoire__texte" data-lp-reveal style="--lp-delai:.1s">
            <h2 id="territoire-titre" class="lp-titre-l">Du district à la zone fiscale, tout le territoire est déjà là.</h2>
            <p class="lp-lead">
                Le découpage administratif complet de la Côte d'Ivoire est intégré&nbsp;:
                chaque contribuable et chaque établissement est localisé précisément.
                {{ $produit }} se déploie dans n'importe quelle commune, sans saisie préalable du territoire.
            </p>
            @if (count($niveaux))
                <ul class="lp-niveaux">
                    @foreach ($niveaux as $n)
                        <li><strong>{{ number_format($n['n'], 0, ',', ' ') }}</strong><span>{{ $n['l'] }}</span></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>
