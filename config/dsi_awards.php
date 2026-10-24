<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DSI AWARDS BÉNIN 2026 - Configuration du moteur d'analyse
    |--------------------------------------------------------------------------
    |
    | Configuration centralisée pour le système d'analyse automatique
    | des candidatures DSI Awards 2026.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Version de l'analyse
    |--------------------------------------------------------------------------
    */
    'version' => '2026.2',

    /*
    |--------------------------------------------------------------------------
    | Les six critères officiels de présélection
    |--------------------------------------------------------------------------
    */
    'criteria' => [
        'impact' => [
            'key' => 'impact',
            'label' => 'Impact potentiel / démontré',
            'weight' => 25,
            'description' => 'Portée, bénéficiaires, résultats mesurables',
            'fields' => ['impact', 'beneficiaires', 'resultats', 'indicateurs'],
            'search_terms' => [
                'bénéficiaires', 'usagers', 'utilisateurs', 'citoyens', 'population',
                'territoire', 'commune', 'département', 'région',
                'amélioration', 'réduction', 'augmentation', 'optimisation',
                'délai', 'coût', 'accès', 'qualité', 'performance',
                'résultats', 'indicateurs', 'avant/après', 'quantitatif', 'chiffres',
                'mesurable', 'vérifiable', 'données',
            ],
        ],
        'innovation' => [
            'key' => 'innovation',
            'label' => 'Caractère innovant',
            'weight' => 20,
            'description' => 'Nouveauté, originalité, rupture par rapport aux solutions existantes',
            'fields' => ['titreProjet', 'presentation', 'etapes', 'resultats', 'partenaires'],
            'search_terms' => [
                'nouveau', 'nouvelle', 'innovation', 'innovant',
                'automatisation', 'automatiser', 'transformation numérique',
                'intelligence artificielle', 'IA', 'machine learning',
                'plateforme', 'interopérabilité', 'digitalisation',
                'amélioration significative', 'solution adaptée',
                'contexte territorial', 'technologie', 'architecture',
            ],
        ],
        'feasibility' => [
            'key' => 'feasibility',
            'label' => 'Faisabilité technique et opérationnelle',
            'weight' => 15,
            'description' => 'Réalisme, ressources, plan d\'action',
            'fields' => ['etapes', 'partenaires', 'dateDebut', 'dateFin', 'presentation'],
            'search_terms' => [
                'plan d\'action', 'calendrier', 'planning', 'étapes',
                'ressources', 'équipe', 'budget', 'financement',
                'technologies', 'infrastructures', 'partenaires',
                'risques', 'dépendances', 'état réel',
            ],
        ],
        'evidence' => [
            'key' => 'evidence',
            'label' => 'Preuves matérielles',
            'weight' => 15,
            'description' => 'Documents, démonstrations, indicateurs chiffrés',
            'fields' => ['fichierProjet', 'indicateurs', 'resultats', 'lienSiteWeb', 'lienVideoDemo'],
            'search_terms' => [
                'document', 'fichier', 'preuve', 'démonstration',
                'capture', 'témoignage', 'lien', 'site web', 'vidéo',
                'indicateur', 'chiffre', 'donnée', 'statistique',
            ],
        ],
        'originality' => [
            'key' => 'originality',
            'label' => 'Originalité',
            'weight' => 10,
            'description' => 'Approche unique, créativité, différenciation',
            'fields' => ['titreProjet', 'presentation', 'partenaires'],
            'search_terms' => [
                'original', 'originalité', 'approche originale',
                'adaptation locale', 'contexte béninois', 'contexte territorial',
                'combinaison', 'modèle organisationnel', 'mode de prestation',
                'réponse spécifique', 'créatif', 'unique',
            ],
        ],
        'reproducibility' => [
            'key' => 'reproducibility',
            'label' => 'Reproductibilité / potentiel de déploiement',
            'weight' => 15,
            'description' => 'Scalabilité, transférabilité, durabilité',
            'fields' => ['etapes', 'beneficiaires', 'resultats', 'partenaires'],
            'search_terms' => [
                'déploiement', 'autre commune', 'autre territoire',
                'architecture réutilisable', 'processus reproductible',
                'modèle transférable', 'coûts raisonnables', 'documentation',
                'dépendance limitée', 'changement d\'échelle', 'scalabilité',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Seuils de décision
    |--------------------------------------------------------------------------
    */
    'thresholds' => [
        'jury_review' => 50,      // Score minimum pour examen du jury
        'clarification' => 35,    // Score minimum pour clarification
        'category_alignment' => [
            'very_low' => 2,
            'low' => 4,
            'correct' => 6,
            'good' => 8,
            'very_good' => 9,
            'excellent' => 10,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Qualité textuelle - Seuils de mots
    |--------------------------------------------------------------------------
    */
    'text_quality' => [
        'very_weak' => 10,      // < 10 mots
        'weak' => 30,          // 10-29 mots
        'medium' => 60,        // 30-59 mots
        'good' => 100,         // 60-99 mots
        'very_good' => 100,    // 100+ mots
    ],

    /*
    |--------------------------------------------------------------------------
    | Qualité documentaire - Composition du score
    |--------------------------------------------------------------------------
    */
    'document_quality' => [
        'completeness' => 20,
        'precision' => 20,
        'coherence' => 20,
        'indicators' => 15,
        'evidence' => 15,
        'technical_info' => 10,
        'total' => 100,
    ],

    /*
    |--------------------------------------------------------------------------
    | Profils des 11 catégories
    |--------------------------------------------------------------------------
    */
    'categories' => [
        'DSI Innovant' => [
            'type' => 'completed_project', // Projet abouti
            'concepts' => [
                'transformation numérique', 'système d\'information', 'innovation',
                'digitalisation', 'performance', 'automatisation', 'technologie',
                'architecture', 'services numériques', 'modernisation',
            ],
        ],
        'Administration Territoriale Intelligente' => [
            'type' => 'completed_project',
            'concepts' => [
                'administration', 'collectivité', 'commune', 'service public',
                'citoyen', 'dématérialisation', 'services administratifs',
                'territoire', 'gouvernance', 'efficacité administrative',
            ],
        ],
        'Cybersécurité des Territoires' => [
            'type' => 'completed_project',
            'concepts' => [
                'cybersécurité', 'sécurité informatique', 'risque', 'menace',
                'vulnérabilité', 'protection des données', 'résilience',
                'continuité', 'audit', 'supervision', 'incident', 'infrastructure',
            ],
        ],
        'Inclusion Numérique et Accès Équitable aux Services' => [
            'type' => 'completed_project',
            'concepts' => [
                'inclusion', 'accessibilité', 'fracture numérique', 'zones rurales',
                'personnes vulnérables', 'formation', 'accès', 'services numériques',
                'égalité', 'connectivité',
            ],
        ],
        'ESN et Innovation Numérique pour les Communes et Collectivités' => [
            'type' => 'completed_project',
            'concepts' => [
                'ESN', 'entreprise', 'commune', 'collectivité', 'solution numérique',
                'prestataire', 'service', 'innovation', 'transformation', 'territoire',
            ],
        ],
        'Leadership Féminin et Inclusion Numérique' => [
            'type' => 'completed_project',
            'concepts' => [
                'femme', 'femmes', 'leadership', 'équipe féminine', 'inclusion',
                'égalité', 'autonomisation', 'compétences numériques',
                'entrepreneuriat féminin', 'mentorat',
            ],
        ],
        'Production de Contenu Numérique' => [
            'type' => 'completed_project',
            'concepts' => [
                'contenu', 'créateur', 'créatrice', 'éducation', 'culture',
                'science', 'information', 'média', 'vidéo', 'formation',
                'connaissance', 'contenu numérique',
            ],
        ],
        'Territoires Connectés et Villes Intelligentes' => [
            'type' => 'promising_project', // Projet prometteur
            'concepts' => [
                'ville intelligente', 'smart city', 'IoT', 'capteurs', 'mobilité',
                'infrastructure', 'éclairage', 'transport', 'stationnement',
                'environnement', 'équipements publics', 'territoire connecté',
            ],
        ],
        'Gouvernance Locale par la Donnée' => [
            'type' => 'promising_project',
            'concepts' => [
                'données', 'data', 'tableau de bord', 'dashboard', 'cartographie',
                'SIG', 'intelligence artificielle', 'Business Intelligence', 'BI',
                'indicateurs', 'pilotage', 'décision', 'planification',
            ],
        ],
        'Transition Écologique et Développement Durable' => [
            'type' => 'promising_project',
            'concepts' => [
                'environnement', 'climat', 'développement durable', 'déchets',
                'recyclage', 'énergie', 'eau', 'émissions', 'ressources naturelles',
                'écologie', 'empreinte carbone', 'transition écologique',
            ],
        ],
        'Prix Coup de Cœur du Public' => [
            'type' => 'public_choice', // Vote du public uniquement
            'concepts' => [
                'citoyen', 'public', 'utilité', 'impact', 'engagement',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Statuts automatiques
    |--------------------------------------------------------------------------
    */
    'statuses' => [
        'sufficient' => 'DOSSIER SUFFISAMMENT DOCUMENTÉ POUR EXAMEN DU JURY',
        'clarification' => 'EXAMEN NÉCESSAIRE — ÉLÉMENTS À CLARIFIER',
        'incomplete' => 'DOSSIER INCOMPLET / NON CONFORME EN L\'ÉTAT',
        'public_choice' => 'Catégorie destinée au vote du public',
    ],

    /*
    |--------------------------------------------------------------------------
    | Exigences pour projets aboutis (catégories 1-7)
    |--------------------------------------------------------------------------
    */
    'completed_project_requirements' => [
        'results_available' => true,
        'beneficiaries_identified' => true,
        'impact_demonstrable' => true,
        'evidence_available' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Champs pour l'analyse de cohérence
    |--------------------------------------------------------------------------
    */
    'consistency_checks' => [
        'date_comparison' => ['dateDebut', 'dateFin'],
        'impact_beneficiaries' => ['impact', 'beneficiaires'],
        'results_indicators' => ['resultats', 'indicateurs'],
    ],
];
