<?php

namespace Tests\Feature;

use App\Mail\Otpconnexion;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UnifiedWebAuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:' . base64_encode(str_repeat('t', 32))]);

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();
            $table->string('statut')->nullable();
            $table->string('role_id')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('user_otps', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('code');
            $table->timestamp('expires_at');
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('token_hash');
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function test_web_login_sends_an_otp_and_verification_creates_a_session(): void
    {
        Mail::fake();

        $user = User::create([
            'name' => 'Web Admin',
            'email' => 'web-admin@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('otp.show'));
        Mail::assertSent(Otpconnexion::class, fn (Otpconnexion $mail) => $mail->hasTo($user->email));

        $otp = DB::table('user_otps')->where('email', $user->email)->first();
        $this->assertNotNull($otp);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp->code);

        $this->post(route('otp.verify'), ['code' => $otp->code])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseMissing('user_otps', ['id' => $otp->id]);
    }

    public function test_verify_otp_page_requires_a_pending_login(): void
    {
        $this->get(route('otp.show'))
            ->assertRedirect(route('login'));
    }

    public function test_password_reset_code_can_be_verified_and_used_once(): void
    {
        Mail::fake();
        $user = User::create([
            'name' => 'Reset User',
            'email' => 'reset-user@example.com',
            'password' => Hash::make('old-pass'),
            'role_id' => '2',
            'statut' => 'Actif',
        ]);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.verify'));

        $code = null;
        Mail::assertSent(PasswordResetCodeMail::class, function (PasswordResetCodeMail $mail) use (&$code, $user) {
            $code = $mail->code;

            return $mail->hasTo($user->email);
        });

        $this->post(route('password.verify.submit'), ['code' => $code])
            ->assertRedirect(route('password.reset'));

        $this->post(route('password.reset.submit'), [
            'password' => 'new-pass',
            'password_confirmation' => 'new-pass',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-pass', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }
}
