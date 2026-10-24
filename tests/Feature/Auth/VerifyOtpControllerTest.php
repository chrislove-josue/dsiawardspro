<?php

namespace Tests\Feature\Auth;

use App\Mail\Otpconnexion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VerifyOtpControllerTest extends TestCase
{
    public function test_it_resends_an_otp_to_the_user_email(): void
    {
        Mail::fake();

        $email = 'otp-resend-' . now()->timestamp . '-' . random_int(1000, 9999) . '@example.com';
        $user = User::create([
            'name' => 'OTP Resend User',
            'email' => $email,
            'password' => bcrypt('password123'),
            'role_id' => 2,
            'statut' => 'Actif',
        ]);

        $response = $this->postJson('/api/resend-otp', ['email' => $user->email]);

        $response->assertOk()
            ->assertJsonPath('status', 'success');

        Mail::assertSent(Otpconnexion::class, function (Otpconnexion $mail) use ($user) {
            return $mail->hasTo($user->email)
                && preg_match('/^\d{6}$/', $mail->code) === 1;
        });

        $otp = DB::table('user_otps')->where('email', $user->email)->first();
        $this->assertNotNull($otp);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp->code);
    }

    public function test_it_returns_a_clear_error_when_the_user_for_the_otp_is_not_found(): void
    {
        DB::table('user_otps')->insert([
            'email' => 'missing@example.com',
            'code' => '123456',
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson('/api/verify-otp', [
            'email' => 'missing@example.com',
            'code' => '123456',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'status' => 'error',
                'message' => 'Aucun utilisateur correspondant à cet email n’a été trouvé.',
            ]);
    }

    public function test_it_verifies_otp_for_a_user_even_without_a_matching_role_row(): void
    {
        $email = 'role-missing-' . now()->timestamp . '-' . random_int(1000, 9999) . '@example.com';

        $user = User::create([
            'name' => 'Test User',
            'email' => $email,
            'password' => bcrypt('password123'),
            'role_id' => 999,
            'statut' => 'Actif',
        ]);

        DB::table('user_otps')->insert([
            'email' => $user->email,
            'code' => '123456',
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson('/api/verify-otp', [
            'email' => $user->email,
            'code' => '123456',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('user.email', $user->email);
    }
}
