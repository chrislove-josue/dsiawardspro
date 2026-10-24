<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dsiawards.bj'],
            [
                'name' => 'Administrateur',
                'telephone' => null,
                'statut' => 'Actif',
                'role_id' => '1',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
