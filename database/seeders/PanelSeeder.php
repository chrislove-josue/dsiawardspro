<?php

namespace Database\Seeders;

use App\Models\Panel;
use Illuminate\Database\Seeder;

class PanelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $panels = [
            [
                'titre' => "L'Intelligence Artificielle au service des territoires : vers une gouvernance publique augmentée",
                'objectif' => "Montrer comment l'IA peut améliorer la décision publique, anticiper les besoins des populations et renforcer l'efficacité des collectivités.",
                'axes_discussion' => [
                    "L'IA est-elle une opportunité réaliste pour les collectivités béninoises ?",
                    "Cas d'usage : santé, fiscalité, agriculture, sécurité, urbanisme.",
                    "Comment valoriser les données publiques ?",
                    "IA générative et administration.",
                    "Les questions d'éthique, de souveraineté et de confiance."
                ],
                'statut' => 'actif'
            ],
            [
                'titre' => "Des infrastructures numériques résilientes pour accélérer le développement des territoires",
                'objectif' => "Mettre en évidence que la qualité des infrastructures constitue la fondation de la transformation numérique.",
                'axes_discussion' => [
                    "Backbone national",
                    "Fibre optique",
                    "Connectivité des communes",
                    "Datacenters",
                    "Cloud souverain",
                    "Énergie et résilience",
                    "Contribution des opérateurs télécoms à la couverture territoriale, à la disponibilité des services numériques et à la résilience des réseaux."
                ],
                'statut' => 'actif'
            ],
            [
                'titre' => "Les e-services publics : rapprocher durablement l'administration du citoyen",
                'objectif' => "Faire le point sur la digitalisation des services publics.",
                'axes_discussion' => [
                    "Dématérialisation",
                    "Portails numériques",
                    "Paiement électronique",
                    "Identité numérique",
                    "Inclusion numérique",
                    "Satisfaction citoyenne"
                ],
                'statut' => 'actif'
            ],
            [
                'titre' => "Cybersécurité, confiance numérique et continuité des services publics : les fondements d'une gouvernance territoriale résiliente",
                'objectif' => "Sensibiliser sur le fait qu'une administration numérique n'est résiliente que si elle est sécurisée.",
                'axes_discussion' => [
                    "Cybersécurité des collectivités",
                    "Protection des données",
                    "Gestion de crise",
                    "Continuité d'activité",
                    "Sensibilisation des agents"
                ],
                'statut' => 'actif'
            ]
        ];

        foreach ($panels as $panel) {
            Panel::create($panel);
        }
    }
}
