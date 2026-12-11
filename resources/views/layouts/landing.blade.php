<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('landing.nom_produit').' — Logiciel de fiscalité locale pour les collectivités')</title>
    <meta name="description" content="@yield('description', config('landing.accroche'))">
    <meta name="theme-color" content="#1457D6">

    <link rel="canonical" href="{{ url('/') }}">

    {{-- Partage sur les réseaux sociaux (Open Graph / Twitter) --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('landing.nom_produit') }}">
    <meta property="og:title" content="{{ config('landing.nom_produit') }} — Logiciel de fiscalité locale pour les collectivités">
    <meta property="og:description" content="{{ config('landing.accroche') }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:image" content="{{ asset('assets/landing/img/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Aperçu de {{ config('landing.nom_produit') }} : la fiscalité de votre commune, enfin maîtrisée.">
    <meta name="twitter:card" content="summary_large_image">

    @include('partials.favicons')

    {{-- Police auto-hébergée : préchargement des graisses visibles dès le premier écran. --}}
    <link rel="preload" href="{{ asset('assets/landing/fonts/outfit-latin-700-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/landing/fonts/outfit-latin-300-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    {{-- Active les animations d'apparition avant le premier rendu (évite un clignotement). --}}
    {{-- Hero : masque les éléments animés le temps que GSAP pose ses états de départ.
         Filet de sécurité : tout réapparaît au bout de 2,5 s si le script ne s'exécute pas. --}}
    <script>
        (function (h) {
            h.classList.add('lp-js');
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            h.classList.add('lp-hero-attente');
            setTimeout(function () { h.classList.remove('lp-hero-attente'); }, 2500);
        })(document.documentElement);
    </script>

    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>

<body class="lp">
    <a class="lp-skip" href="#contenu">Aller au contenu</a>

    <div class="lp-shell">
        @include('landing.partials.navbar')

        <main id="contenu">
            @yield('content')
        </main>

        @include('landing.partials.footer')
    </div>
</body>

</html>
