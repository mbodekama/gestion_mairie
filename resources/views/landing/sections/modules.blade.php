{{-- ============================== Modules métier ============================== --}}
@php
    $modules = [
        ['img' => 'module-contribuables.png',   'icone' => 'users',     'titre' => 'Contribuables & établissements', 'desc' => "Personnes physiques et morales, dirigeants et établissements, avec recherche multicritère."],
        ['img' => 'module-parametrage.png',     'icone' => 'reglages',  'titre' => 'Paramétrage fiscal',            'desc' => "Natures de taxe, barèmes par tranche de CA, taxe foncière par zone, périodicités, exercices."],
        ['img' => 'module-emission.png',        'icone' => 'recu',      'titre' => 'Émission & recouvrement',        'desc' => "Liquidation par établissement, encaissement des règlements, édition des quittances."],
        ['img' => 'module-dossiers.png',        'icone' => 'dossier',   'titre' => 'Dossiers administratifs',        'desc' => "Cycle de vie des dossiers fiscaux et circulation entre services, avec historique."],
        ['img' => 'module-convocations.png',    'icone' => 'courrier',  'titre' => 'Convocations & courriers',       'desc' => "Convocations imprimables et campagnes d'e-mails groupés vers les contribuables."],
        ['img' => 'module-controle.png',        'icone' => 'balance',   'titre' => 'Contrôle & exonérations',        'desc' => "Contrôle fiscal, constats, redressements, sanctions et exonérations."],
        ['img' => 'module-territoire.png',      'icone' => 'carte',     'titre' => 'Référentiel territorial',        'desc' => "Découpage administratif complet de la Côte d'Ivoire, jusqu'à la zone fiscale."],
        ['img' => 'module-administration.png',  'icone' => 'bouclier',  'titre' => 'Administration & sécurité',      'desc' => "Agents, comptes, rôles et permissions, journal de connexion, piste d'audit."],
        ['img' => 'module-pilotage.png',        'icone' => 'graphique', 'titre' => 'Pilotage & éditions',            'desc' => "Objectifs de recouvrement, statistiques, rapports et éditions PDF."],
    ];
@endphp
<section class="lp-section lp-section--teinte" id="modules" aria-labelledby="modules-titre">
    <div class="lp-container">
        <div class="lp-entete" data-lp-reveal>
            <h2 id="modules-titre" class="lp-titre-l">{{ count($modules) }} modules pour toute la fiscalité locale</h2>
            <p>Pensés avec les agents de terrain, du guichet au service financier.</p>
        </div>

        <div class="lp-modules">
            @foreach ($modules as $m)
                @php($img = $landing->image($m['img']))
                <article class="lp-module" data-lp-reveal style="--lp-delai: {{ ($loop->index % 3) * 0.08 }}s">
                    {{-- Socle : l'icône est le sujet principal, le texte vient dessous. --}}
                    <div class="lp-module__socle" aria-hidden="true">
                        @if ($img)
                            <img src="{{ $img }}" alt="" class="lp-module__img" width="256" height="256" loading="lazy" decoding="async">
                        @else
                            <span class="lp-module__icone">@include('landing.partials.icone', ['nom' => $m['icone']])</span>
                        @endif
                    </div>
                    <div class="lp-module__texte">
                        <h3>{{ $m['titre'] }}</h3>
                        <p>{{ $m['desc'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
