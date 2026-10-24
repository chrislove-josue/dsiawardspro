<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatistiquesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('statistiques')->insert([
            [
                'key' => 'nombre_participant',
                'description' => 'Nombre total de participants inscrits',
                'value' => 0,
                'unite' => '',
            ],
            [
                'key' => 'montant_total_participation',
                'description' => 'Somme totale des participations payées',
                'value' => 0,
                'unite' => 'FCFA',
            ],
            [
                'key' => 'inscription_gratuite',
                'description' => 'Nombre d\'inscriptions gratuites',
                'value' => 0,
                'unite' => '',
            ],
            [
                'key' => 'inscription_payante',
                'description' => 'Nombre d\'inscriptions payantes',
                'value' => 0,
                'unite' => '',
            ],
        ]);
    }
}
