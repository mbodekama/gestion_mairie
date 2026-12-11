{{-- ============================== Hero ============================== --}}
@php
    $captureEcran = $landing->image('hero-dashboard-1440.webp');
    $captureEcranPetite = $landing->image('hero-dashboard-720.webp');
@endphp
<section class="lp-hero" aria-labelledby="hero-titre">
    <div class="lp-container lp-hero__inner">

        <div class="lp-hero__texte">
            {{-- Les attributs data-hero servent de points d'accroche à la chorégraphie GSAP (resources/js/landing-hero.js). --}}
            <p class="lp-badge" data-hero="badge">
                <span class="lp-badge__point" aria-hidden="true"></span>
                Logiciel de fiscalité pour les collectivités de Côte d'Ivoire
            </p>

            {{-- Une ligne = un masque : chaque ligne remonte depuis le bas de son masque. --}}
            <h1 id="hero-titre" class="lp-titre-xl lp-hero__titre">
                <span class="lp-hero__masque"><span class="lp-hero__ligne" data-hero="titre-ligne">La <span class="lp-eclat-ancre">fiscalité<svg class="lp-hero__eclat" viewBox="0 0 60 50" aria-hidden="true">
                    <path data-hero="eclat" pathLength="1" d="M8 34 4 18M20 28 22 8M31 32l14-14" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                </svg></span> de</span></span>
                <span class="lp-hero__masque"><span class="lp-hero__ligne" data-hero="titre-ligne">votre commune,</span></span>
                <span class="lp-hero__masque"><span class="lp-hero__ligne" data-hero="titre-ligne">enfin
                    <span class="lp-souligne lp-souligne--trace">maîtrisée<svg class="lp-souligne__trait" viewBox="0 0 200 14" preserveAspectRatio="none" aria-hidden="true"><path data-hero="souligne" pathLength="1" d="M2 9C40 4 90 2 198 6"/><path data-hero="souligne" pathLength="1" d="M8 12c50-4 110-5 170-3"/></svg></span>.</span></span>
            </h1>

            <p class="lp-lead" data-hero="description">
                Recensement, émission des taxes, recouvrement et contrôle fiscal&nbsp;:
                {{ $produit }} réunit toute la chaîne fiscale de votre collectivité
                dans un seul outil web, sécurisé et traçable.
            </p>

            <div class="lp-hero__actions">
                <a href="#demander-demo" class="lp-btn lp-btn--plein lp-btn--lg" data-hero="cta" data-hero-magnetique>Demander une démo</a>
                <a href="#demo" class="lp-btn lp-btn--texte lp-btn--lg lp-btn--fleche" data-hero="cta">
                    Voir l'application en action
                    @include('landing.partials.icone', ['nom' => 'fleche', 'classe' => 'lp-icone lp-icone--s'])
                </a>
            </div>

            <ul class="lp-hero__preuves">
                <li data-hero="preuve">@include('landing.partials.icone', ['nom' => 'valide', 'classe' => 'lp-icone lp-icone--s']) 100&nbsp;% web, sans installation</li>
                <li data-hero="preuve">@include('landing.partials.icone', ['nom' => 'valide', 'classe' => 'lp-icone lp-icone--s']) Droits d'accès par action</li>
                <li data-hero="preuve">@include('landing.partials.icone', ['nom' => 'valide', 'classe' => 'lp-icone lp-icone--s']) Quittances et avis en PDF</li>
            </ul>
        </div>

        {{-- Visuel : écran du tableau de bord. Capture réelle si déposée, sinon maquette en CSS. --}}
        <div class="lp-hero__visuel" aria-hidden="true" data-hero-visuel>
            <div class="lp-hero__halo" data-hero="halo"></div>
            <div class="lp-hero__ombre" data-hero="ombre"></div>

            {{-- Scène (entrée + flottement) > écran (inclinaison de base + profondeur au pointeur). --}}
            <div class="lp-ecran-scene" data-hero="maquette">
            <div class="lp-ecran" data-hero-ecran>
                <div class="lp-ecran__barre"><span></span><span></span><span></span><em>Tableau de bord</em></div>
                @if ($captureEcran)
                    <img src="{{ $captureEcran }}" alt="" class="lp-ecran__capture" width="1440" height="900"
                         @if ($captureEcranPetite) srcset="{{ $captureEcranPetite }} 720w, {{ $captureEcran }} 1440w" @endif
                         sizes="(max-width: 960px) 92vw, 560px" fetchpriority="high" decoding="async">
                @else
                    <div class="lp-maquette">
                        <div class="lp-maquette__menu"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                        <div class="lp-maquette__corps">
                            <div class="lp-maquette__kpis"><b></b><b></b><b></b><b></b></div>
                            <div class="lp-maquette__graphe">
                                @foreach ([38, 52, 45, 63, 58, 72, 66, 80, 74, 88, 83, 95] as $h)
                                    <i style="height: {{ $h }}%"></i>
                                @endforeach
                            </div>
                            <div class="lp-maquette__lignes"><i></i><i></i><i></i></div>
                        </div>
                    </div>
                @endif
            </div>
            </div>

            <div class="lp-pastille-info lp-pastille-info--haut" data-hero="pastille">
                @include('landing.partials.icone', ['nom' => 'calculatrice', 'classe' => 'lp-icone lp-icone--s'])
                Barème appliqué automatiquement
            </div>
            <div class="lp-pastille-info lp-pastille-info--bas" data-hero="pastille">
                @include('landing.partials.icone', ['nom' => 'pdf', 'classe' => 'lp-icone lp-icone--s'])
                Quittance éditée en PDF
            </div>

            <svg class="lp-hero__courbe" viewBox="0 0 320 120" aria-hidden="true">
                <path data-hero="courbe" pathLength="1" d="M4 100C60 110 90 40 150 60s70 50 110 20 30-60 56-70" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </div>
    </div>
</section>
