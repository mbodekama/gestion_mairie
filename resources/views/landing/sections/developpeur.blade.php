{{-- ============================== Le développeur ============================== --}}
@php
    $dev = config('landing.developpeur');
    $photo = $landing->image('dev-photo.jpg');
    $methode = [
        ['titre' => 'Cadrer le métier', 'desc' => "Règles fiscales, schéma de données et conventions sont écrits avant la première ligne de code."],
        ['titre' => 'Piloter les agents IA', 'desc' => "Les agents produisent le code sous des règles strictes : montants exacts, permissions, traçabilité."],
        ['titre' => 'Vérifier chaque livraison', 'desc' => "Relecture, tests automatisés et revue de sécurité avant toute mise en production."],
    ];
    $bulles = ['Agents IA', 'Laravel 13', 'PostgreSQL', 'Sécurité', 'PDF'];
@endphp
<section class="lp-section" id="developpeur" aria-labelledby="dev-titre">
    <div class="lp-container lp-dev">
        <div class="lp-dev__visuel" data-lp-reveal aria-hidden="true">
            <div class="lp-dev__photo">
                @if ($photo)
                    <img src="{{ $photo }}" alt="" width="480" height="480" loading="lazy">
                @endif
            </div>
            @foreach ($bulles as $b)
                <span class="lp-dev__bulle lp-dev__bulle--{{ $loop->iteration }}">{{ $b }}</span>
            @endforeach
            <span class="lp-dev__tiktok">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48Z"/></svg>
            </span>
            <svg class="lp-dev__courbe" viewBox="0 0 300 120"><path d="M10 20c40 70 120 90 170 50s60-40 110 10" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>

        <div class="lp-dev__texte" data-lp-reveal style="--lp-delai:.1s">
            <p class="lp-surtitre">Le développeur</p>
            <h2 id="dev-titre" class="lp-titre-l">{{ $dev['nom'] }}, <span class="lp-souligne">{{ $dev['titre'] }}</span></h2>
            <p class="lp-lead">
                {{ $produit }} est conçu et développé par {{ $dev['nom'] }}, architecte logiciel
                spécialisé dans le développement augmenté par l'intelligence artificielle.
                <em>{{ $dev['accroche'] }}</em>
            </p>

            <ol class="lp-methode">
                @foreach ($methode as $m)
                    <li>
                        <span class="lp-methode__n">{{ $loop->iteration }}</span>
                        <div>
                            <strong>{{ $m['titre'] }}</strong>
                            <span>{{ $m['desc'] }}</span>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="lp-dev__actions">
                <a href="#demander-demo" class="lp-btn lp-btn--plein">Travailler avec {{ $dev['nom'] }}</a>
                <a href="{{ $dev['tiktok_url'] }}" class="lp-btn lp-btn--contour" target="_blank" rel="noopener">
                    Suivre {{ $dev['tiktok_pseudo'] }} sur TikTok
                </a>
            </div>
        </div>
    </div>
</section>
