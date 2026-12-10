{{-- Logo « Régie Fiscale Locale » : arche de mairie stylisée. $clair = version blanche (fond bleu). --}}
@php($clair = $clair ?? false)
<span class="lp-logo {{ $clair ? 'lp-logo--clair' : '' }}">
    <svg class="lp-logo__mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
        <path d="M4 36V20C4 11.2 11.2 4 20 4s16 7.2 16 16v16h-9V21a7 7 0 0 0-14 0v15H4Z" fill="currentColor"/>
        <circle cx="20" cy="13" r="2.2" fill="var(--lp-accent)"/>
    </svg>
    <span class="lp-logo__texte">{{ config('landing.nom_produit') }}<span class="lp-logo__point">.</span></span>
</span>
