{{-- ============================== Atouts : la chaîne fiscale ============================== --}}
@php
    $atouts = [
        ['img' => 'atout-recensement.png', 'icone' => 'liste', 'teinte' => 'bleu',
         'titre' => 'Recensement maîtrisé',
         'desc' => "Contribuables, établissements et dirigeants recensés et localisés jusqu'à la zone fiscale."],
        ['img' => 'atout-emission.png', 'icone' => 'calculatrice', 'teinte' => 'orange',
         'titre' => 'Émission automatique',
         'desc' => "Chaque taxe est calculée selon son barème : tranche de chiffre d'affaires, périodicité, zone, prorata."],
        ['img' => 'atout-recouvrement.png', 'icone' => 'recu', 'teinte' => 'vert',
         'titre' => 'Recouvrement traçable',
         'desc' => "Chaque règlement est rattaché à son émission, la quittance est éditée et le reste dû toujours à jour."],
    ];
    $garanties = [
        ['icone' => 'calculatrice', 'titre' => 'Calculs exacts', 'desc' => 'Montants en précision décimale, sans erreur d\'arrondi.'],
        ['icone' => 'cadenas', 'titre' => 'Sécurité par action', 'desc' => 'Chaque agent ne fait que ce que son rôle autorise.'],
        ['icone' => 'bouclier', 'titre' => 'Piste d\'audit', 'desc' => 'Créations, modifications et suppressions tracées.'],
        ['icone' => 'couches', 'titre' => 'Évolutif', 'desc' => 'Architecture prête pour plusieurs collectivités.'],
    ];
@endphp
<section class="lp-section" id="fonctionnalites" aria-labelledby="atouts-titre">
    <div class="lp-container">
        <div class="lp-atouts">
            <div class="lp-atouts__intro" data-lp-reveal>
                <svg class="lp-trait" viewBox="0 0 40 30" aria-hidden="true"><path d="M6 22 2 10M16 16 18 2M26 20l10-10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                <h2 id="atouts-titre" class="lp-titre-l">Toute la chaîne fiscale, d'un seul outil.</h2>
                <p>Du recensement du contribuable jusqu'à l'encaissement, chaque étape est couverte et reliée à la suivante.</p>
            </div>

            @foreach ($atouts as $a)
                @php($img = $landing->image($a['img']))
                <article class="lp-atout" data-lp-reveal style="--lp-delai: {{ 0.1 + $loop->index * 0.1 }}s">
                    @if ($img)
                        <img src="{{ $img }}" alt="" class="lp-atout__img" width="96" height="96" loading="lazy">
                    @else
                        <span class="lp-tuile lp-tuile--{{ $a['teinte'] }}">@include('landing.partials.icone', ['nom' => $a['icone']])</span>
                    @endif
                    <h3>{{ $a['titre'] }}</h3>
                    <p>{{ $a['desc'] }}</p>
                </article>
            @endforeach
        </div>

        <ul class="lp-garanties">
            @foreach ($garanties as $g)
                <li class="lp-garantie" data-lp-reveal style="--lp-delai: {{ $loop->index * 0.08 }}s">
                    @include('landing.partials.icone', ['nom' => $g['icone']])
                    <div>
                        <strong>{{ $g['titre'] }}</strong>
                        <span>{{ $g['desc'] }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
