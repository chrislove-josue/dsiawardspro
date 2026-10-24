<?php

namespace Tests\Feature;

use App\Mail\Otpconnexion;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UnifiedWebAuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(str_repeat('t', 32))]);
        config(['services.recaptcha.site_key' => null, 'services.recaptcha.secret_key' => null]);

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

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('prix')->nullable();
            $table->string('statut');
            $table->timestamps();
        });
    }

    public function test_home_and_login_pages_render_as_laravel_views(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('L’innovation mérite d’être célébrée.');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Mot de passe oublié ?');
    }

    public function test_login_page_renders_recaptcha_when_configured(): void
    {
        config(['services.recaptcha.site_key' => 'local-site-key']);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('class="g-recaptcha"', false)
            ->assertSee('data-sitekey="local-site-key"', false);
    }

    public function test_web_login_verifies_recaptcha_before_sending_an_otp(): void
    {
        Mail::fake();
        Http::fake([
            'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);
        config([
            'services.recaptcha.site_key' => 'local-site-key',
            'services.recaptcha.secret_key' => 'local-secret-key',
        ]);

        $user = User::create([
            'name' => 'Web Admin',
            'email' => 'web-admin@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
            'g-recaptcha-response' => 'valid-captcha-token',
        ])->assertRedirect(route('otp.show'));

        Http::assertSent(fn ($request) => $request->url() === 'https://www.google.com/recaptcha/api/siteverify'
            && $request['secret'] === 'local-secret-key'
            && $request['response'] === 'valid-captcha-token');
        Mail::assertSent(Otpconnexion::class, fn (Otpconnexion $mail) => $mail->hasTo($user->email));
    }

    public function test_web_login_rejects_invalid_recaptcha_before_authentication(): void
    {
        Mail::fake();
        Http::fake([
            'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false]),
        ]);
        config([
            'services.recaptcha.site_key' => 'local-site-key',
            'services.recaptcha.secret_key' => 'local-secret-key',
        ]);

        $user = User::create([
            'name' => 'Web Admin',
            'email' => 'web-admin@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        $this->from(route('login'))->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
            'g-recaptcha-response' => 'invalid-captcha-token',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('captcha');

        Mail::assertNothingSent();
    }

    public function test_web_login_fails_closed_when_recaptcha_secret_is_missing(): void
    {
        Mail::fake();
        Http::fake();
        config([
            'services.recaptcha.site_key' => 'local-site-key',
            'services.recaptcha.secret_key' => null,
        ]);

        $user = User::create([
            'name' => 'Web Admin',
            'email' => 'web-admin@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        $this->from(route('login'))->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
            'g-recaptcha-response' => 'valid-captcha-token',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('captcha');

        Http::assertNothingSent();
        Mail::assertNothingSent();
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
        $this->get(route('otp.show'))->assertOk()->assertSee($user->email);

        $otp = DB::table('user_otps')->where('email', $user->email)->first();
        $this->assertNotNull($otp);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp->code);

        $this->post(route('otp.verify'), ['code' => $otp->code])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseMissing('user_otps', ['id' => $otp->id]);
    }

    public function test_verify_otp_page_requires_a_pending_login(): void
    {
        $this->get(route('otp.show'))
            ->assertRedirect(route('login'));
    }

    public function test_registration_creates_an_active_participant_account(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'New Participant',
            'telephone' => '+22998765432',
            'email' => 'new-participant@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'name' => 'New Participant',
            'email' => 'new-participant@example.com',
            'telephone' => '+22998765432',
            'role_id' => '2',
            'statut' => 'Actif',
        ]);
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

    public function test_admin_can_manage_categories_in_the_blade_application(): void
    {
        $admin = User::create([
            'name' => 'Category Admin',
            'email' => 'category-admin@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Catégories existantes');

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'nom' => 'Innovation numérique',
                'prix' => 500,
                'statut' => 'Actif',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'nom' => 'Innovation numérique',
            'prix' => 500,
            'statut' => 'Actif',
        ]);
    }

    public function test_non_admin_cannot_open_the_admin_category_page(): void
    {
        $participant = User::create([
            'name' => 'Participant',
            'email' => 'participant@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '2',
            'statut' => 'Actif',
        ]);

        $this->actingAs($participant)
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }
}
