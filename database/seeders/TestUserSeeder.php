<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'test@dsiawards.bj'],
            [
                'name' => 'Utilisateur Test',
                'telephone' => null,
                'statut' => 'Actif',
                'role_id' => '2',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
