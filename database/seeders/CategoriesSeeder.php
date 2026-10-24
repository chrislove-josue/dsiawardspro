<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'DSI Innovant',
            'Administration Territoriale Intelligente',
            'Cybersécurité des Territoires',
            'Inclusion Numérique et Accès Équitable aux Services',
            'ESN et Innovation Numérique pour les Communes et Collectivités',
            'Leadership Féminin et Inclusion Numérique',
            'Production de Contenu Numérique',
            'Territoires Connectés et Villes Intelligentes',
            'Gouvernance Locale par la Donnée',
            'Transition Écologique et Développement Durable',
            'Prix Coup de Cœur du Public',
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'nom' => $category,
                'statut' => 'Actif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
