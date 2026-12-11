{{-- ============================== Le parcours fiscal (ex-« atouts ») ==============================
     Narration en trois étapes reliées par un fil conducteur, puis bandeau des garanties.
     Chorégraphie : resources/js/landing-parcours.js (GSAP + ScrollTrigger).
     Les visualisations sont des illustrations conceptuelles (aria-hidden) : aucune donnée réelle,
     les montants sont explicitement signalés comme exemples. --}}
@php
    $etapes = [
        [
            'numero' => '01',
            'nom' => 'Recensement maîtrisé',
            'titre' => 'Tout commence par une connaissance précise du terrain.',
            'texte' => 'Contribuables, établissements et dirigeants sont recensés, localisés et rattachés à leur zone fiscale.',
            'resultat' => 'Chaque contribuable rattaché à sa zone fiscale',
            'visu' => 'recensement',
        ],
        [
            'numero' => '02',
            'nom' => 'Émission automatique',
            'titre' => 'Le bon montant, selon le bon barème.',
            'texte' => "Chaque taxe est calculée selon son barème : tranche de chiffre d'affaires, périodicité, zone et prorata.",
            'resultat' => 'Taxe liquidée et mise en recouvrement',
            'visu' => 'emission',
        ],
        [
            'numero' => '03',
            'nom' => 'Recouvrement traçable',
            'titre' => 'Chaque règlement laisse une trace.',
            'texte' => 'Chaque règlement est rattaché à son émission, la quittance est éditée et le reste dû reste à jour.',
            'resultat' => 'Reste dû toujours à jour',
            'visu' => 'recouvrement',
        ],
    ];
    $garanties = [
        ['icone' => 'calculatrice', 'titre' => 'Calculs exacts', 'desc' => "Montants en précision décimale, sans erreur d'arrondi."],
        ['icone' => 'cadenas', 'titre' => 'Sécurité par action', 'desc' => 'Chaque agent ne fait que ce que son rôle autorise.'],
        ['icone' => 'bouclier', 'titre' => "Piste d'audit", 'desc' => 'Créations, modifications et suppressions tracées.'],
        ['icone' => 'couches', 'titre' => 'Évolutif', 'desc' => 'Architecture prête pour plusieurs collectivités.'],
    ];
@endphp
<section class="lp-parcours" id="fonctionnalites" aria-labelledby="parcours-titre" data-parcours>
    <div class="lp-container">

        {{-- ---------- Zone 1 : introduction éditoriale ---------- --}}
        <header class="lp-parcours__intro" data-parcours-intro>
            <div class="lp-parcours__intro-titre">
                <p class="lp-parcours__kicker" data-p="kicker">La chaîne fiscale, de bout en bout</p>
                <h2 id="parcours-titre" class="lp-parcours__titre">
                    <span class="lp-parcours__masque"><span class="lp-parcours__ligne" data-p="titre-ligne">Chaque étape compte.</span></span>
                    <span class="lp-parcours__masque"><span class="lp-parcours__ligne lp-parcours__ligne--accent" data-p="titre-ligne">Aucune ne vous échappe.</span></span>
                </h2>
            </div>
            <div class="lp-parcours__intro-texte">
                <p data-p="intro-texte">Du recensement du contribuable jusqu'à l'encaissement, chaque opération est structurée, suivie et reliée à la suivante.</p>
                <p class="lp-parcours__compteur" data-p="intro-texte"><span>01</span><i aria-hidden="true"></i><span>03</span> étapes</p>
            </div>
            <span class="lp-parcours__trait" data-p="trait" aria-hidden="true"></span>
        </header>

        {{-- ---------- Zone 2 : le parcours ---------- --}}
        <ol class="lp-parcours__etapes" data-parcours-etapes>
            {{-- Fil conducteur : fond, progression synchronisée au défilement, curseur lumineux. --}}
            <li class="lp-parcours__rail" data-p="rail" aria-hidden="true">
                <span class="lp-parcours__rail-actif" data-p="rail-actif"></span>
                <span class="lp-parcours__curseur" data-p="rail-curseur"></span>
            </li>

            @foreach ($etapes as $e)
                <li class="lp-etape {{ $loop->even ? 'lp-etape--inverse' : '' }}" data-p="etape">
                    <span class="lp-etape__marqueur" data-p="marqueur" aria-hidden="true">{{ $e['numero'] }}</span>

                    <div class="lp-etape__copie" data-p="copie">
                        <span class="lp-etape__numero" aria-hidden="true">{{ $e['numero'] }}</span>
                        <p class="lp-etape__nom"><span class="lp-visuel-masque">Étape {{ $e['numero'] }} : </span>{{ $e['nom'] }}</p>
                        <h3 class="lp-etape__titre">{{ $e['titre'] }}</h3>
                        <p class="lp-etape__texte">{{ $e['texte'] }}</p>
                        <p class="lp-etape__resultat">
                            @include('landing.partials.icone', ['nom' => 'valide', 'classe' => 'lp-icone lp-icone--s'])
                            {{ $e['resultat'] }}
                        </p>
                    </div>

                    <div class="lp-etape__visu" data-p="visu" data-visu="{{ $e['visu'] }}" aria-hidden="true">
                        @include('landing.sections.parcours.'.$e['visu'])
                    </div>
                </li>
            @endforeach
        </ol>

        {{-- ---------- Zone 3 : les garanties, en bandeau typographique ---------- --}}
        <div class="lp-garanties-bande" data-parcours-garanties>
            <p class="lp-garanties-bande__kicker" data-p="garantie-kicker">Les garanties sous le capot</p>
            <ul class="lp-garanties-bande__liste">
                @foreach ($garanties as $g)
                    <li class="lp-garanties-bande__item" data-p="garantie">
                        @include('landing.partials.icone', ['nom' => $g['icone'], 'classe' => 'lp-icone lp-garanties-bande__icone'])
                        <strong>{{ $g['titre'] }}</strong>
                        <span>{{ $g['desc'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
