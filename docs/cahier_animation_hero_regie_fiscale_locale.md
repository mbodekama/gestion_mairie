# Cahier d'animation --- Hero de la landing page « Régie Fiscale Locale »

## 1. Objectif

Transformer le premier écran de la landing page en une expérience
visuelle premium, vivante et mémorable, sans nuire à la compréhension du
produit ni à la conversion.

La section actuelle possède déjà une bonne base : un message fort à
gauche, une capture du tableau de bord à droite, deux appels à l'action
et des arguments de réassurance. Il ne faut pas la reconstruire. Il faut
lui donner une mise en scène animée, fluide et maîtrisée.

**Direction artistique :** « Le cockpit fiscal prend vie ».

L'idée est de donner l'impression que le logiciel est un outil moderne,
précis et actif : les textes apparaissent avec assurance, l'interface
semble flotter légèrement dans l'espace, les données du tableau de bord
s'animent et quelques éléments graphiques soulignent les bénéfices du
produit.

Le résultat doit inspirer confiance à une collectivité ou à un
responsable financier. Éviter les animations trop ludiques, les
mouvements brusques et les effets tape-à-l'œil.

------------------------------------------------------------------------

## 2. Bibliothèques recommandées

### Choix principal : GSAP

Utiliser **GSAP** pour orchestrer les animations de la section :

-   `gsap` : animations des textes, cartes, boutons et éléments
    décoratifs.
-   `ScrollTrigger` : animations déclenchées ou rejouées lors du scroll,
    si cela apporte une vraie valeur.
-   `SplitText` uniquement si le projet dispose déjà de la
    licence/plugin approprié. Sinon, découper les mots ou caractères
    avec une petite fonction maison, ou animer les lignes/blocs sans
    dépendance supplémentaire.

GSAP est le meilleur choix ici : les animations sont précises,
synchronisées, faciles à ajuster et adaptées à une landing page
professionnelle.

### Three.js : ne pas l'utiliser pour toute la section

Three.js serait disproportionné pour cette composition. Il peut être
intéressant pour un futur décor 3D très léger, mais il ajouterait du
poids, de la complexité et des contraintes mobiles sans bénéfice
suffisant.

**Recommandation :** GSAP + CSS transforms + éventuellement quelques SVG
animés. Ne pas ajouter Three.js dans cette première version.

------------------------------------------------------------------------

## 3. Mise en scène proposée

La section doit se révéler en plusieurs temps, comme une courte
présentation du logiciel.

### Séquence globale au chargement

Durée indicative : **2,2 à 2,8 secondes**, sans bloquer l'interaction.

1.  Le fond apparaît en fondu très léger.
2.  Le petit badge « Logiciel de fiscalité pour les collectivités de
    Côte d'Ivoire » arrive avec un mouvement vertical discret.
3.  Le grand titre se révèle ligne par ligne, avec un léger décalage
    entre les lignes.
4.  Le trait orange sous « enfin maîtrisée » se dessine de gauche à
    droite.
5.  Le paragraphe apparaît en fondu avec une remontée de quelques
    pixels.
6.  Les boutons arrivent avec un léger effet d'échelle et de
    translation.
7.  Les trois arguments de réassurance apparaissent successivement.
8.  À droite, la maquette du tableau de bord arrive avec une entrée en
    profondeur, puis se stabilise.
9.  Les deux pastilles flottantes (« Barème appliqué automatiquement »
    et « Quittance éditée en PDF ») apparaissent à leur tour.

L'ensemble doit être fluide. Ne pas faire attendre l'utilisateur avant
de pouvoir cliquer sur les boutons.

------------------------------------------------------------------------

## 4. Animations détaillées --- colonne de gauche

### 4.1 Badge supérieur

Élément : « Logiciel de fiscalité pour les collectivités de Côte
d'Ivoire ».

Effet proposé : - apparition en `autoAlpha: 0` vers `autoAlpha: 1` ; -
déplacement vertical de 12 à 18 px vers sa position finale ; - petite
mise à l'échelle de `0.96` à `1` ; - durée autour de 0,55 s ; - easing
`power3.out`.

Le point vert peut avoir une pulsation très discrète, par exemple une
variation d'opacité ou un halo léger. Éviter un clignotement permanent.

### 4.2 Grand titre : révélation ligne par ligne

Texte actuel à conserver :

> La fiscalité de\
> votre commune,\
> enfin maîtrisée.

Effet recommandé : - conserver exactement la typographie, la taille, les
retours à la ligne et la hiérarchie actuels ; - masquer temporairement
chaque ligne dans un conteneur `overflow: hidden` ; - faire remonter
chaque ligne depuis environ 35 à 45 px sous sa position finale ; -
animer l'opacité simultanément ; - décaler les lignes de 0,12 à 0,18 s.

Le mouvement doit être franc et élégant, pas une animation de machine à
écrire. Le titre doit rester immédiatement lisible et ne pas être
découpé caractère par caractère si cela nuit à la lecture.

**Point important :** respecter les dimensions du titre sur desktop et
mobile. Éviter les changements de hauteur de la section pendant
l'animation.

### 4.3 Trait orange sous « enfin maîtrisée »

C'est un détail graphique important de la composition. Il mérite une
animation dédiée.

Effet proposé : - utiliser le SVG du trait si disponible, ou créer un
SVG fidèle à la forme existante ; - animer `stroke-dasharray` et
`stroke-dashoffset` pour donner l'impression que le trait est dessiné à
la main ; - démarrer juste après l'apparition de la troisième ligne ; -
durée indicative : 0,65 à 0,85 s ; - éventuellement faire apparaître le
second trait avec un léger retard.

Ne pas remplacer le trait par un simple rectangle qui s'étire : garder
son aspect dessiné et légèrement irrégulier.

### 4.4 Paragraphe descriptif

Texte actuel à conserver :

« Recensement, émission des taxes, recouvrement et contrôle fiscal :
Régie Fiscale Locale réunit toute la chaîne fiscale de votre
collectivité dans un seul outil web, sécurisé et traçable. »

Effet : - apparition en fondu ; - translation verticale de 14 px ; -
durée 0,65 s ; - démarrage après le titre et le trait orange.

Animer le paragraphe comme un bloc ou par lignes, mais éviter le
découpage mot par mot qui ralentirait la lecture.

### 4.5 Boutons d'action

Boutons à conserver : - « Demander une démo » - « Voir l'application en
action »

À l'entrée : - apparition avec `autoAlpha` et translation verticale de
10 px ; - léger `scale` de 0.98 à 1 ; - décalage d'environ 0,1 s entre
les deux boutons.

Au survol : - bouton principal : déplacement vertical de 2 à 3 px, ombre
légèrement renforcée et transition douce ; - bouton secondaire : flèche
qui se déplace de 4 à 6 px vers la droite ; - retour doux à l'état
initial à la sortie.

Un effet magnétique très léger peut être testé sur le bouton principal
uniquement, mais il doit être désactivé sur les écrans tactiles et ne
jamais déplacer fortement le bouton. La priorité reste l'accessibilité
et la précision du clic.

### 4.6 Arguments de réassurance

Éléments : - 100 % web, sans installation - Droits d'accès par action -
Quittances et avis en PDF

Effet : - apparition progressive de chaque élément ; - icône de
validation qui passe de `scale: 0.7` à `scale: 1` ; - texte qui arrive
avec une courte translation horizontale ou verticale ; - stagger de 0,1
à 0,14 s.

Ne pas animer ces éléments en boucle. Une animation d'entrée suffit.

------------------------------------------------------------------------

## 5. Animations détaillées --- maquette du tableau de bord

La maquette est l'élément visuel principal à droite. Elle doit donner
envie de découvrir l'application.

### 5.1 Entrée de la maquette

Effet recommandé : - position initiale décalée de 35 à 50 px vers la
droite ; - position initiale légèrement plus basse ; - `autoAlpha: 0`
; - `scale: 0.94` ou `0.96` ; - légère rotation Y de 4 à 6 degrés
maximum, si le rendu reste naturel ; - arrivée à sa position finale avec
`power3.out`.

La perspective doit rester subtile. Il ne faut pas donner l'impression
que la capture d'écran tourne comme une carte de jeu.

Ajouter une ombre douce et diffuse sous la maquette, qui se révèle en
même temps qu'elle.

### 5.2 Flottement permanent très discret

Une fois la maquette installée : - mouvement vertical de 5 à 8 px
maximum ; - durée de 3,5 à 5 s ; - `yoyo: true` et `repeat: -1` ; -
easing `sine.inOut`.

Le flottement doit être presque imperceptible. Il sert à donner de la
vie, pas à attirer constamment l'attention.

Ne pas appliquer simultanément plusieurs rotations ou translations qui
rendraient l'interface instable.

### 5.3 Effet de profondeur au survol

Sur desktop uniquement, au survol de la zone de la maquette : - légère
variation de rotation X/Y en fonction de la position du pointeur ; -
amplitude maximale de 2 à 3 degrés ; - retour progressif au repos à la
sortie.

Cet effet doit être optionnel et très sobre. Il ne doit pas gêner la
lecture de la capture d'écran ni provoquer de mouvement excessif.

Sur mobile et tablette tactile, conserver uniquement le flottement très
léger, ou le supprimer si les performances le justifient.

### 5.4 Animation interne du tableau de bord

Si la capture est une image aplatie (PNG, WebP, JPG), ne pas prétendre
animer ses graphiques internes : ils font partie de l'image.

Pour aller plus loin, une version future pourrait remplacer la capture
par une composition HTML/CSS reproduisant certains éléments de
l'interface. Dans ce cas, animer uniquement quelques données visibles
: - compteur de recouvrements qui progresse jusqu'à sa valeur ; - courbe
du graphique qui se dessine ; - jauge de progression qui se remplit ; -
cartes de statistiques qui apparaissent successivement.

**Ne pas inventer de nouvelles données métier.** Utiliser uniquement des
valeurs déjà présentes dans la maquette ou des données de démonstration
clairement identifiées.

Pour la première livraison, privilégier l'image existante et ses
animations de présentation. C'est plus rapide, plus fidèle au logiciel
et moins risqué.

------------------------------------------------------------------------

## 6. Pastilles flottantes autour de la maquette

Deux pastilles sont visibles dans la composition :

-   « Barème appliqué automatiquement »
-   « Quittance éditée en PDF »

### Entrée

Chaque pastille : - apparaît avec un fondu ; - arrive depuis un léger
décalage vertical ; - passe de `scale: 0.94` à `1` ; - possède un petit
décalage temporel par rapport à la maquette.

### Animation après l'entrée

On peut donner à chaque pastille un flottement indépendant : - amplitude
verticale de 3 à 5 px ; - durée de 4 à 5 s ; - déphasage entre les deux
pour éviter un mouvement synchronisé.

Ne pas les faire tourner. Ne pas leur donner de rebond excessif.

Les pastilles doivent rester parfaitement lisibles et ne jamais masquer
une partie importante de la maquette.

------------------------------------------------------------------------

## 7. Décor graphique de fond

Le fond clair actuel est adapté à l'identité professionnelle du
logiciel. Il faut le conserver.

Ajouter éventuellement quelques détails très discrets : - halos radiaux
bleu très pâle derrière la maquette ; - une ou deux lignes courbes SVG
fines autour de l'interface ; - petites marques graphiques autour du
titre, comme les traits bleus déjà présents ; - variation de lumière
très lente et presque imperceptible dans le halo principal.

Ces éléments doivent rester secondaires. Éviter les grosses particules,
les étoiles, les confettis, les grilles futuristes trop visibles ou les
fonds 3D chargés.

**Le logiciel et son bénéfice doivent rester les vedettes.**

------------------------------------------------------------------------

## 8. Chronologie GSAP suggérée

Les timings ci-dessous sont indicatifs. Les animations peuvent se
chevaucher pour conserver un rythme naturel.

  Temps indicatif   Élément               Animation
  ----------------- --------------------- -----------------------
  0,00 s            Fond                  Fondu léger
  0,10 s            Badge                 Apparition + remontée
  0,30 s            Titre, ligne 1        Révélation verticale
  0,46 s            Titre, ligne 2        Révélation verticale
  0,62 s            Titre, ligne 3        Révélation verticale
  0,85 s            Trait orange          Tracé SVG
  1,00 s            Paragraphe            Fondu + remontée
  1,20 s            Boutons               Apparition décalée
  1,45 s            Arguments             Stagger
  0,35--1,30 s      Maquette              Entrée en profondeur
  1,20 s            Pastille supérieure   Apparition
  1,45 s            Pastille inférieure   Apparition
  Après l'entrée    Maquette/pastilles    Flottement subtil

L'ordre exact peut être ajusté selon le DOM et le rendu final. Il faut
éviter que tous les éléments bougent en même temps.

------------------------------------------------------------------------

## 9. Architecture d'implémentation recommandée

### 9.1 Identifier clairement les éléments

Ajouter des classes ou attributs dédiés aux éléments à animer, par
exemple :

-   `.hero-badge`
-   `.hero-title-line`
-   `.hero-title-underline`
-   `.hero-description`
-   `.hero-actions`
-   `.hero-trust-item`
-   `.hero-dashboard`
-   `.hero-floating-badge`
-   `.hero-decoration`

Ne pas sélectionner les éléments avec des sélecteurs CSS fragiles
dépendant de leur position dans le DOM.

### 9.2 Utiliser une timeline GSAP

Créer une timeline principale pour l'entrée de la section. Regrouper les
animations dans une fonction ou un hook propre au framework déjà utilisé
par le projet.

Exemple conceptuel (à adapter à la structure réelle du projet) :

``` js
const ctx = gsap.context(() => {
  const tl = gsap.timeline({
    defaults: { ease: "power3.out" }
  });

  tl.from(".hero-badge", {
    autoAlpha: 0,
    y: 16,
    scale: 0.97,
    duration: 0.55
  })
  .from(".hero-title-line", {
    yPercent: 110,
    autoAlpha: 0,
    duration: 0.72,
    stagger: 0.15
  }, "-=0.18")
  .from(".hero-description", {
    autoAlpha: 0,
    y: 14,
    duration: 0.6
  }, "-=0.15")
  .from(".hero-actions", {
    autoAlpha: 0,
    y: 12,
    duration: 0.55
  }, "-=0.18")
  .from(".hero-trust-item", {
    autoAlpha: 0,
    y: 8,
    duration: 0.4,
    stagger: 0.1
  }, "-=0.12")
  .from(".hero-dashboard", {
    autoAlpha: 0,
    x: 42,
    y: 18,
    scale: 0.95,
    rotateY: -4,
    duration: 1
  }, 0.25)
  .from(".hero-floating-badge", {
    autoAlpha: 0,
    y: 12,
    scale: 0.96,
    duration: 0.5,
    stagger: 0.16
  }, "-=0.35");
});

// Dans un composant React, Vue ou équivalent, nettoyer le contexte
// au démontage selon les conventions du framework.
```

Ce code est un point de départ, pas un composant à coller sans
adaptation. Il faut notamment : - vérifier que les sélecteurs
correspondent au DOM réel ; - créer les wrappers nécessaires pour
révéler les lignes du titre ; - animer le trait SVG séparément ; -
nettoyer les animations et ScrollTriggers au démontage ; - éviter de
créer plusieurs timelines lors des rerenders.

### 9.3 Gestion des animations infinies

Le flottement doit être créé après l'entrée de la maquette, dans une
timeline ou une animation distincte.

Prévoir une référence permettant de mettre en pause ou de supprimer les
animations lorsque le composant est démonté ou lorsque les animations
sont désactivées.

------------------------------------------------------------------------

## 10. Responsive : adapter les effets, pas seulement réduire les dimensions

### Desktop

-   Activer l'ensemble de la séquence d'entrée.
-   Conserver le flottement de la maquette et des pastilles.
-   Autoriser le léger effet de profondeur au pointeur.
-   Garder les deux colonnes et leur équilibre actuel.

### Tablette

-   Réduire les amplitudes de déplacement.
-   Désactiver l'effet de profondeur au pointeur si la tablette est
    tactile.
-   Vérifier que les pastilles ne se chevauchent pas avec le texte.

### Mobile

-   Respecter l'ordre naturel : badge, titre, paragraphe, boutons,
    arguments, puis maquette.
-   Réduire les translations à 8--15 px.
-   Supprimer la rotation 3D et l'effet magnétique.
-   Réduire le flottement ou le désactiver.
-   Éviter les animations qui modifient la hauteur du document.
-   Vérifier que les boutons restent visibles et faciles à toucher.
-   Ne pas masquer la maquette sous la ligne de flottaison si elle est
    essentielle à la compréhension du produit.

------------------------------------------------------------------------

## 11. Performance et accessibilité --- exigences obligatoires

Une landing page doit rester rapide. Les animations ne doivent jamais
dégrader le chargement ou la navigation.

1.  Animer principalement `transform` et `opacity`, plutôt que `top`,
    `left`, `width`, `height` ou des propriétés qui provoquent des
    recalculs de mise en page.
2.  Éviter les filtres lourds, les flous animés de grande surface et les
    ombres recalculées en permanence.
3.  Ne pas charger Three.js pour cette section.
4.  Utiliser `will-change` uniquement sur les éléments réellement
    animés, et le retirer si nécessaire après l'animation.
5.  Précharger ou optimiser l'image du tableau de bord si elle est
    visible immédiatement.
6.  Respecter `prefers-reduced-motion`. Si l'utilisateur préfère réduire
    les animations, afficher directement les éléments ou utiliser
    uniquement des fondus très légers.
7.  Ne jamais cacher définitivement le contenu si GSAP ne se charge pas
    ou si JavaScript est désactivé. Le contenu doit rester lisible par
    défaut ; l'état masqué ne doit être appliqué qu'au moment où
    l'animation est effectivement initialisée.
8.  Tester les performances sur un téléphone Android de gamme moyenne.
9.  Éviter les animations infinies inutiles et mettre en pause les
    animations lorsque la page est masquée si cela est pertinent.
10. Garder un contraste suffisant pour le texte et les boutons.

------------------------------------------------------------------------

## 12. Ce qu'il ne faut surtout pas faire

-   Ne pas transformer la section en scène de jeu vidéo.
-   Ne pas faire tourner fortement la capture du tableau de bord.
-   Ne pas utiliser un effet machine à écrire sur tout le titre.
-   Ne pas faire rebondir les boutons en permanence.
-   Ne pas multiplier les particules et les éléments flottants.
-   Ne pas animer simultanément tous les éléments avec la même
    amplitude.
-   Ne pas faire défiler automatiquement le contenu ou déclencher une
    animation qui retarde l'accès au CTA.
-   Ne pas modifier les textes, les couleurs, les dimensions, le logo ou
    la structure sans nécessité.
-   Ne pas inventer des chiffres ou des indicateurs dans la maquette.
-   Ne pas ajouter une dépendance lourde uniquement pour obtenir un
    effet décoratif.

------------------------------------------------------------------------

## 13. Ordre de réalisation conseillé

### Phase 1 --- Impact immédiat

À réaliser en priorité : 1. Timeline d'entrée du badge, du titre et du
paragraphe. 2. Trait orange qui se dessine. 3. Entrée élégante de la
maquette. 4. Apparition des CTA et des arguments. 5. Entrée des deux
pastilles.

Cette phase doit déjà produire une différence visuelle importante.

### Phase 2 --- Donner de la vie

1.  Flottement subtil de la maquette.
2.  Flottement indépendant des pastilles.
3.  Hover du bouton principal et déplacement de la flèche.
4.  Léger effet de profondeur au pointeur sur desktop.
5.  Halo de fond et lignes SVG discrètes.

### Phase 3 --- Option évolutive

Si le résultat le justifie et si le temps le permet : - transformer une
partie de la capture en véritable composition HTML/CSS ; - animer la
courbe du graphique et quelques indicateurs ; - synchroniser ces
animations avec la présentation de la maquette.

Ne lancer cette phase que si elle reste fidèle à l'application réelle et
n'alourdit pas la page.

------------------------------------------------------------------------

## 14. Critères de validation

La modification sera considérée comme réussie si :

-   le premier écran capte immédiatement l'attention sans être agressif
    ;
-   le titre reste le point focal principal ;
-   le trait orange se dessine naturellement ;
-   la maquette semble flotter avec élégance et reste parfaitement
    lisible ;
-   les pastilles sont visibles sans masquer le tableau de bord ;
-   les boutons restent immédiatement identifiables et fonctionnels ;
-   l'animation complète est fluide et ne donne aucune impression de
    lenteur ;
-   le rendu mobile est soigné ;
-   le contenu reste visible si les animations ne peuvent pas s'exécuter
    ;
-   aucune régression n'affecte les liens, les boutons, le menu ou le
    responsive.

------------------------------------------------------------------------

## 15. Instruction finale à Claude

Interviens directement dans le projet existant et adapte cette
proposition à sa stack réelle.

**Avant de coder :** 1. Identifie le framework, le système de styles et
la structure exacte de la landing page. 2. Repère le composant ou le
fichier qui contient cette première section. 3. Identifie l'image
actuelle du tableau de bord et les éléments graphiques déjà disponibles.
4. Vérifie si GSAP est déjà installé. S'il ne l'est pas, ajoute
uniquement les dépendances nécessaires.

**Pendant l'implémentation :** - conserve la composition, les textes,
les couleurs, la typographie et l'identité visuelle existants ; -
privilégie GSAP pour la chorégraphie des animations ; - adapte les
sélecteurs et le cycle de vie au framework réel ; - implémente les
variantes desktop, tablette et mobile ; - respecte
`prefers-reduced-motion` ; - ne crée pas de dépendance à Three.js ; -
garde une solution de repli sans animation.

**Après l'implémentation :** - vérifie le rendu réel dans le navigateur
; - contrôle les chevauchements, les débordements et les changements de
hauteur ; - teste les CTA et les liens ; - vérifie le rendu mobile ; -
ajuste les durées et les décalages pour obtenir une animation premium,
rapide et cohérente.

Le résultat attendu n'est pas une accumulation d'effets. C'est une
**entrée en scène élégante et maîtrisée**, qui donne immédiatement
l'impression que Régie Fiscale Locale est un logiciel moderne, fiable et
professionnel.
