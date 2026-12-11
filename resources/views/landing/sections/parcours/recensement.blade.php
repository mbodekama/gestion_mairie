{{-- Étape 01 : illustration conceptuelle du recensement (zones fiscales, repères, fiches). --}}
<div class="lp-visu">
    <div class="lp-visu__entete">
        <span class="lp-visu__titre">@include('landing.partials.icone', ['nom' => 'carte', 'classe' => 'lp-icone lp-icone--s']) Recensement par zone fiscale</span>
        <span class="lp-visu__etiquette">Illustration</span>
    </div>

    {{-- Repère commun en pourcentages : zones, repères, fiches et liaisons restent alignés à toute taille. --}}
    <div class="lp-visu__scene lp-recens">
        <svg class="lp-recens__zones" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path data-v="zone" d="M4 8 30 5 34 40 6 46Z"/>
            <path data-v="zone" class="is-cible" d="M30 5 54 10 52 52 34 40Z"/>
            <path data-v="zone" d="M6 46 34 40 38 94 4 92Z"/>
            <path data-v="zone" class="is-cible" d="M34 40 52 52 54 90 38 94Z"/>
        </svg>
        <span class="lp-recens__zone-nom" style="left: 9%; top: 11%">Zone 1</span>
        <span class="lp-recens__zone-nom" style="left: 37%; top: 14%">Zone 2</span>
        <span class="lp-recens__zone-nom" style="left: 9%; top: 84%">Zone 3</span>
        <span class="lp-recens__zone-nom" style="left: 41%; top: 82%">Zone 4</span>

        <svg class="lp-recens__liens" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path data-v="lien" pathLength="1" d="M44 30C52 30 52 21 60 21"/>
            <path data-v="lien" pathLength="1" d="M45 66C53 66 52 50 60 50"/>
            <path data-v="lien" pathLength="1" d="M22 62C30 80 48 79 60 79"/>
        </svg>

        <span class="lp-recens__pin is-lie" data-v="pin" style="left: 44%; top: 30%"></span>
        <span class="lp-recens__pin is-lie" data-v="pin" style="left: 45%; top: 66%"></span>
        <span class="lp-recens__pin is-lie" data-v="pin" style="left: 22%; top: 62%"></span>
        <span class="lp-recens__pin" data-v="pin" style="left: 18%; top: 27%"></span>
        <span class="lp-recens__pin" data-v="pin" style="left: 27%; top: 79%"></span>

        <div class="lp-recens__fiche" data-v="fiche" style="top: 10%">
            <span class="lp-recens__avatar">@include('landing.partials.icone', ['nom' => 'users', 'classe' => 'lp-icone'])</span>
            <span class="lp-recens__fiche-corps"><b>Contribuable</b><span class="lp-recens__puce">Zone 2</span></span>
        </div>
        <div class="lp-recens__fiche" data-v="fiche" style="top: 39%">
            <span class="lp-recens__avatar">@include('landing.partials.icone', ['nom' => 'dossier', 'classe' => 'lp-icone'])</span>
            <span class="lp-recens__fiche-corps"><b>Établissement</b><span class="lp-recens__puce">Zone 4</span></span>
        </div>
        <div class="lp-recens__fiche" data-v="fiche" style="top: 68%">
            <span class="lp-recens__avatar">@include('landing.partials.icone', ['nom' => 'liste', 'classe' => 'lp-icone'])</span>
            <span class="lp-recens__fiche-corps"><b>Dirigeant</b><span class="lp-recens__puce lp-recens__puce--ok">Rattaché</span></span>
        </div>
    </div>
</div>
