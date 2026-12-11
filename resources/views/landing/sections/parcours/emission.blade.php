{{-- Étape 02 : illustration d'une liquidation. Valeurs d'exemple, cohérentes entre elles
     (600 000 annuels × prorata 9/12 = 450 000), signalées comme telles. --}}
<div class="lp-visu lp-visu--emission">
    {{-- Avis d'imposition en arrière-plan --}}
    <div class="lp-emission__avis" data-v="avis">
        <span class="lp-emission__avis-titre">@include('landing.partials.icone', ['nom' => 'pdf', 'classe' => 'lp-icone lp-icone--s']) Avis d'imposition</span>
        <i></i><i></i><i></i><i></i>
    </div>

    <div class="lp-emission__panneau">
        <div class="lp-visu__entete">
            <span class="lp-visu__titre">@include('landing.partials.icone', ['nom' => 'calculatrice', 'classe' => 'lp-icone lp-icone--s']) Liquidation · Patente</span>
            <span class="lp-visu__etiquette">Exemple de démonstration</span>
        </div>

        <dl class="lp-emission__params">
            <div data-v="ligne"><dt>Tranche de chiffre d'affaires</dt><dd>Tranche du barème</dd></div>
            <div data-v="ligne"><dt>Périodicité</dt><dd>Annuelle</dd></div>
            <div data-v="ligne"><dt>Zone fiscale</dt><dd>Zone 2</dd></div>
            <div data-v="ligne"><dt>Montant annuel</dt><dd>600 000 FCFA</dd></div>
            <div data-v="ligne"><dt>Prorata temporis</dt><dd>9 / 12 mois</dd></div>
        </dl>

        <div class="lp-emission__calcul">
            <span>Application du barème</span>
            <span class="lp-emission__barre"><i data-v="barre"></i></span>
        </div>

        <div class="lp-emission__montant" data-v="montant">
            <span>Montant liquidé</span>
            <strong>450 000 <small>FCFA</small></strong>
        </div>
    </div>
</div>
