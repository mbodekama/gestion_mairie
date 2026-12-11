{{-- Étape 03 : illustration du suivi d'un règlement. Valeurs d'exemple cohérentes avec
     l'étape 02 : reste dû = 450 000 émis − 300 000 réglés = 150 000. --}}
<div class="lp-visu">
    <div class="lp-visu__entete">
        <span class="lp-visu__titre">@include('landing.partials.icone', ['nom' => 'recu', 'classe' => 'lp-icone lp-icone--s']) Suivi du recouvrement</span>
        <span class="lp-visu__etiquette">Exemple de démonstration</span>
    </div>

    <div class="lp-recouv">
        {{-- Quittance PDF --}}
        <div class="lp-recouv__quittance" data-v="quittance">
            <span class="lp-recouv__pdf">@include('landing.partials.icone', ['nom' => 'pdf', 'classe' => 'lp-icone'])</span>
            <b>Quittance</b>
            <i></i><i></i>
            <span class="lp-recouv__quittance-montant">300 000 <small>FCFA</small></span>
            <span class="lp-recouv__quittance-pied">Éditée en PDF</span>
        </div>

        {{-- Chaîne émission → règlement --}}
        <div class="lp-recouv__chaine">
            <span class="lp-recouv__noeud" data-v="noeud"><em>Émission</em> 450 000</span>
            <svg class="lp-recouv__lien" viewBox="0 0 10 40" preserveAspectRatio="none">
                <path data-v="lien" pathLength="1" d="M5 0V40"/>
            </svg>
            <span class="lp-recouv__noeud lp-recouv__noeud--regle" data-v="noeud"><em>Règlement</em> 300 000</span>

            <span class="lp-recouv__statut" data-v="statut">Règlement partiel</span>

            <div class="lp-recouv__solde" data-v="solde">
                <span>Reste dû <strong>150 000 FCFA</strong></span>
                <span class="lp-recouv__jauge"><i data-v="jauge"></i></span>
            </div>
        </div>

        {{-- Piste d'événements --}}
        <ol class="lp-recouv__piste">
            <li data-v="evenement">Émission mise en recouvrement</li>
            <li data-v="evenement">Règlement encaissé et rattaché</li>
            <li data-v="evenement">Quittance éditée, reste dû mis à jour</li>
        </ol>
    </div>
</div>
