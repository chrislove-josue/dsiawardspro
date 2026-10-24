<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_accepts_plaintext_password_for_existing_user(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'plain-password',
            'statut' => 'Actif',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'plain-password',
            'captcha' => 'dummy',
        ]);

        $response->assertOk();
        $response->assertJsonFragment(['status' => 'success']);
    }
}
