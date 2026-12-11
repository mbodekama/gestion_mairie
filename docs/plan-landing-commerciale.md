# Plan — Landing page commerciale « Régie Fiscale Locale »

> Référence de design : `docs/design/landing_design.mp4` (maquette de démonstration
> « Campty »). On reprend le **style**, jamais la marque ni les contenus.

## Objectif

Transformer la page d'accueil (`/`, aujourd'hui `resources/views/welcome.blade.php`)
en **page commerciale** qui :

1. vend l'application **Régie Fiscale Locale** à d'autres collectivités ;
2. montre que le développeur en charge est **à la pointe du vibe coding**
   (développement assisté par agents IA, encadré par des conventions).

## Décisions validées

| Sujet | Décision |
|---|---|
| Cible principale | Autres mairies (maires, secrétaires généraux, services financiers) |
| Hébergement | Sur `/` dans cette application Laravel (remplace `welcome.blade.php`) |
| Preuve « vibe code » | Frise de réalisation + démo vidéo, et bloc profil développeur |
| Appel à l'action principal | « Demander une démo » (formulaire) |
| Nom du produit | Régie Fiscale Locale |
| Profil développeur | Repris du profil TikTok du développeur (lien à fournir) |
| Témoignages | **Aucun** : pas de témoignage, pas de fausse référence |

## Direction visuelle (issue de la maquette)

- Page claire, aérée, fond blanc à léger dégradé bleu-gris ; grands rayons d'arrondi.
- Palette : **bleu roi** `#1457D6` (bandeau chiffres, pied de page, accents),
  **anthracite** (titres, boutons principaux), **orange** en accent
  (soulignement « coup de crayon », petits traits décoratifs).
- Typographie sans-serif géométrique (type *Outfit*) : titres très gras sur 2-3 lignes,
  textes courants fins et gris.
- Boutons « pilule » pleins noirs / contour ; champs arrondis à bouton intégré ;
  ombres douces.
- Traits dessinés à la main, courbes fines reliant les sections.
- Animations : apparition fondu + glissement au défilement, éléments flottants
  (respect de `prefers-reduced-motion`).

## Structure de la page

| # | Bloc de la maquette | Adaptation |
|---|---|---|
| 1 | Navbar (Login / Register) | Logo + liens (Fonctionnalités · Démo · Le développeur · FAQ) ; bouton contour **« Espace agent »**, bouton plein **« Demander une démo »**. Pas d'inscription libre. |
| 2 | Hero + smartphone | Titre 3 lignes avec mot souligné orange (ex. « La fiscalité de votre commune, enfin **maîtrisée** ») ; CTA démo + « Voir la démo » ; visuel = vraie capture du tableau de bord (laptop + téléphone). |
| 3 | Bandeau bleu de chiffres | Chiffres **réels** : 9 modules, nb de permissions/rôles, régions/communes du référentiel, 100 % web. |
| 4 | Atouts 3 colonnes | **Refondu en « Le parcours fiscal »** (`docs/refonte_section_parcours_fiscal.md`) : panneau bleu nuit, 3 étapes alternées reliées par un fil conducteur au défilement, garanties en bandeau typographique. |
| 5 | Carte + pastilles | Carte de Côte d'Ivoire en pointillés, pastilles sur les communes : « Déployable dans toute collectivité ». |
| 6 | (nouveau) | Grille des 9 modules métier, restylée. |
| 7 | Communauté | **Démo vidéo** de l'application + **frise du vibe coding** (du premier commit du 09/06/2026 à aujourd'hui, jalons réels tirés de l'historique git). |
| 8 | Témoignages | Remplacé par le **profil développeur** : photo, nom/marque, méthode (agents IA encadrés par conventions, tests, revue sécurité), stack, liens. |
| 9 | FAQ + e-mail | FAQ (hébergement, sécurité, multi-collectivité, formation) + **formulaire de demande de démo**. |
| 10 | Footer bleu | Logo, liens, contact, version. |

## Mise en œuvre technique

- **Route / contrôleur** : `LandingController` sur `/` ; layout dédié
  `resources/views/layouts/landing.blade.php` ; une vue partielle par section dans
  `resources/views/landing/`.
- **Styles** : entrée Vite dédiée `resources/css/landing.css` (variables CSS de la
  palette). Le thème Falcon n'est **pas** chargé sur cette page.
- **Scripts** : `resources/js/landing.js` (révélations au défilement via
  `IntersectionObserver`, lecture de la vidéo à la demande).
- **Formulaire « Demander une démo »** :
  - migration + table `demande_demo` (nom, collectivité, fonction, téléphone,
    e-mail, message, consentement, `created_at`, `updated_at`) et modèle avec
    `protected $table` ;
  - validation par `DemandeDemoRequest` ; CSRF, `throttle`, champ « pot de miel » ;
  - logique dans un service (`DemandeDemoService`) ;
  - notification e-mail via la file existante (worker Redis, maildev en dev) ;
  - ✅ backoffice : écran « Demandes de démo » (Administration & Système), liste filtrable + export Excel,
    fiche avec statut et note interne, permissions `DEMANDE_DEMO_CONSULTER` / `DEMANDE_DEMO_TRAITER`.
- **Visuels** : captures réelles sur données de démo ; carte CI pointillée (image WebP générée depuis le contour officiel) ;
  vidéo de démo courte (MP4/WebM, chargement différé, image d'aperçu).
- **SEO / partage** : balises meta, image Open Graph, Lighthouse > 90.
- **Tests** (`php artisan test`) : affichage de la page, validation du formulaire,
  mise en file de l'e-mail, limitation de débit.

## Lots

0. **Cadrage** : exception dans `CLAUDE.md` ; collecte des contenus ; vidéo de
   référence rangée dans `docs/design/`.
1. ✅ **Fondations** : layout, variables de style, navbar, footer, route.
2. ✅ **Sections** : hero, chiffres, atouts, modules, FAQ (contenu définitif).
3. ✅ **Visuels** : captures, carte, vidéo de démo, frise.
4. ✅ **Formulaire de démo** : base, validation, service, e-mail, tests.
5. ✅ **Finitions** : animations, responsive, accessibilité, performance.
   - ✅ Hero animé au GSAP (`resources/js/landing-hero.js`), selon
     `docs/cahier_animation_hero_regie_fiscale_locale.md` (phases 1 et 2 ; phase 3 non engagée).
   - ✅ Section « Le parcours fiscal » (`resources/js/landing-parcours.js`, GSAP + ScrollTrigger).
6. **Recette** sur `sys-gestion.localhost`, puis commit.

## Contenus à fournir

- [x] Nom du produit : Régie Fiscale Locale
- [x] Profil TikTok du développeur : @mbo.tech (photo, nom affiché, bio intégrés)
- [x] Adresse e-mail destinataire des demandes de démo : renseignée en production (`LANDING_CONTACT_EMAIL`) ; WhatsApp non fourni
- [x] Témoignages : aucun
