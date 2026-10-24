<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgrammesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programmes = [
            [
                'periode' => '30 JUIL',
                'title' => 'LANCEMENT OFFICIEL',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '30 JUIL > 15 SEP',
                'title' => 'OUVERTURE DES CANDIDATURES',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '16 SEP > 4 OCT',
                'title' => 'PRÉSÉLECTION DES DOSSIERS',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '5 OCT',
                'title' => 'PUBLICATION DES CANDIDATS RETENUS',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '6 OCT > 15 NOV',
                'title' => 'PITCHS DES CANDIDATS',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '21 NOV',
                'title' => 'ACTIVITÉS RÉCRÉATIVES',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '27 NOV',
                'title' => 'ACTIVITÉS INTELLECTUELLES ET EXPOSITIONS',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '28 NOV',
                'title' => 'RENCONTRE AVEC LES ÉTUDIANTS',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'periode' => '28 NOV',
                'title' => 'SOIRÉE DE GALA',
                'statut' => 'A venir',
                'prix_solo' => 0,
                'prix_couple' => 0,
                'afficher_sur' => 'Oui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($programmes as $programme) {
            DB::table('programmes')->insert($programme);
        }
    }
}
