{{-- Barre de navigation de la page commerciale --}}
@php
    $liens = [
        ['ancre' => '#fonctionnalites', 'libelle' => 'Fonctionnalités'],
        ['ancre' => '#demo',            'libelle' => 'Démo'],
        ['ancre' => '#developpeur',     'libelle' => 'Le développeur'],
        ['ancre' => '#faq',             'libelle' => 'FAQ'],
    ];
@endphp
<header class="lp-nav" data-lp-nav>
    <div class="lp-container lp-nav__inner">
        <a href="{{ route('landing') }}" class="lp-nav__brand" aria-label="{{ config('landing.nom_produit') }} — accueil">
            @include('landing.partials.logo')
        </a>

        <button type="button" class="lp-nav__toggle" data-lp-nav-toggle
                aria-controls="lp-nav-menu" aria-expanded="false" aria-label="Ouvrir le menu">
            <span></span><span></span><span></span>
        </button>

        <div class="lp-nav__menu" id="lp-nav-menu" data-lp-nav-menu>
            <nav aria-label="Navigation principale">
                <ul class="lp-nav__liens">
                    @foreach ($liens as $lien)
                        <li><a href="{{ $lien['ancre'] }}" class="lp-nav__lien">{{ $lien['libelle'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="lp-nav__actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="lp-btn lp-btn--contour">Mon espace</a>
                @else
                    <a href="{{ route('login') }}" class="lp-btn lp-btn--contour">Espace agent</a>
                @endauth
                <a href="#demander-demo" class="lp-btn lp-btn--plein">Demander une démo</a>
            </div>
        </div>
    </div>
</header>
