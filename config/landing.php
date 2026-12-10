<?php

/*
|--------------------------------------------------------------------------
| Page commerciale (landing)
|--------------------------------------------------------------------------
| Paramètres de la page publique « Régie Fiscale Locale » servie sur `/`.
| Voir docs/plan-landing-commerciale.md.
*/

return [

    // Nom commercial du produit affiché sur la page.
    'nom_produit' => 'Régie Fiscale Locale',

    // Accroche courte (navbar mobile, balises meta, pied de page).
    'accroche' => 'La fiscalité locale des collectivités ivoiriennes, pilotée de bout en bout.',

    // Coordonnées de contact commercial (masquées tant qu'elles ne sont pas renseignées).
    'contact_email' => env('LANDING_CONTACT_EMAIL'),
    'contact_whatsapp' => env('LANDING_CONTACT_WHATSAPP'),

    /*
    | Profil du développeur (section « Le développeur »). Source : profil TikTok @mbo.tech.
    */
    'developpeur' => [
        'nom' => "M'BO",
        'titre' => 'Tech Architect',
        'accroche' => "Explore l'IA, maîtrise la technologie et transforme le digital.",
        'tiktok_url' => 'https://www.tiktok.com/@mbo.tech',
        'tiktok_pseudo' => '@mbo.tech',
    ],

    /*
    | Frise « vibe coding » : jalons réels tirés de l'historique git du projet.
    | Mesures du dépôt au 10/12/2026 (hors vendor) : à actualiser lors des évolutions majeures.
    */
    'realisation' => [
        'chiffres' => [
            ['valeur' => '13 jours', 'libelle' => "du premier commit à l'application complète"],
            ['valeur' => '38 000', 'libelle' => 'lignes de code PHP, Blade et JS'],
            ['valeur' => '164', 'libelle' => 'vues et écrans métier'],
        ],
        'jalons' => [
            ['date' => '9 juin', 'titre' => 'Cadrage & fondations', 'desc' => 'Schéma de données, conventions écrites pour les agents IA, socle Laravel.'],
            ['date' => '14 juin', 'titre' => 'Cœur fiscal', 'desc' => 'Référentiel territorial, liquidation par barème, encaissement, quittance PDF.'],
            ['date' => '17 juin', 'titre' => 'Écrans uniformisés', 'desc' => 'Conventions d\'interface, données de démonstration, validation centralisée.'],
            ['date' => '19 juin', 'titre' => 'Pilotage', 'desc' => 'Notifications, statistiques calibrées, campagnes d\'e-mails groupés.'],
            ['date' => '21 juin', 'titre' => 'Sécurité', 'desc' => 'Rôles et permissions par action sur chaque écran sensible.'],
            ['date' => '6 juillet', 'titre' => 'Prêt pour la production', 'desc' => 'Déploiement conteneurisé, messagerie, mise en exploitation.'],
        ],
    ],

];
