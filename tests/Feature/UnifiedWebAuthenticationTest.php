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
        config(['app.key' => 'base64:'.base64_encode(str_repeat('t', 32))]);
        config(['services.recaptcha.site_key' => null]);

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
            ->assertSee('data-sitekey="local-site-key"', false)
            ->assertSee('name="captcha"', false)
            ->assertSee('onLoginCaptcha', false);
    }

    public function test_web_login_accepts_the_captcha_token_sent_by_the_legacy_frontend(): void
    {
        Mail::fake();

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
            'captcha' => 'valid-captcha-token',
        ])->assertRedirect(route('otp.show'));

        Mail::assertSent(Otpconnexion::class, fn (Otpconnexion $mail) => $mail->hasTo($user->email));
    }

    public function test_otp_email_links_use_the_configured_frontend_url(): void
    {
        config(['app.frontend_url' => 'http://127.0.0.1:8000']);

        $html = (new Otpconnexion('web-admin@example.com', '123456'))->render();

        $this->assertStringContainsString('href="http://127.0.0.1:8000"', $html);
        $this->assertStringContainsString('src="http://127.0.0.1:8000/images/Profil.png"', $html);
        $this->assertStringNotContainsString('https://www.dsiawards.bj', $html);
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

    public function test_jury_login_redirects_to_the_jury_dashboard_after_otp_verification(): void
    {
        Mail::fake();

        $jury = User::create([
            'name' => 'Web Jury',
            'email' => 'web-jury@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '3',
            'statut' => 'Actif',
        ]);

        $this->post(route('login.submit'), [
            'email' => $jury->email,
            'password' => 'secret123',
        ])->assertRedirect(route('otp.show'));

        $otp = DB::table('user_otps')->where('email', $jury->email)->first();
        $this->post(route('otp.verify'), ['code' => $otp->code])
            ->assertRedirect(route('jury.dashboard'));

        $this->assertAuthenticatedAs($jury);
    }

    public function test_local_login_displays_otp_when_smtp_is_unavailable_and_allows_verification(): void
    {
        app()->detectEnvironment(static fn () => 'local');
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $user = User::create([
            'name' => 'Local OTP User',
            'email' => 'local-otp@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        Mail::shouldReceive('to')
            ->once()
            ->with($user->email)
            ->andThrow(new \RuntimeException('SMTP unavailable'));

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect(route('otp.show'));

        $otp = DB::table('user_otps')->where('email', $user->email)->first();
        $this->assertNotNull($otp);

        $this->get(route('otp.show'))
            ->assertOk()
            ->assertSee($otp->code)
            ->assertSee('E-mail non envoyé');

        $this->post(route('otp.verify'), ['code' => $otp->code])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_otp_email_failure_does_not_use_the_local_fallback_outside_local_environment(): void
    {
        $user = User::create([
            'name' => 'Non-local OTP User',
            'email' => 'non-local-otp@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        Mail::shouldReceive('to')
            ->once()
            ->with($user->email)
            ->andThrow(new \RuntimeException('SMTP unavailable'));

        $this->from(route('login'))->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('otp_pending_email')
            ->assertSessionMissing('local_otp_code');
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

    public function test_admin_category_pagination_renders_the_current_page_and_controls(): void
    {
        $admin = User::create([
            'name' => 'Category Admin',
            'email' => 'category-pagination@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        foreach (range(1, 11) as $number) {
            DB::table('categories')->insert([
                'nom' => sprintf('Catégorie %02d', $number),
                'prix' => 0,
                'statut' => 'Actif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Affichage de 11 à 11 sur 11 résultats')
            ->assertSee('aria-current="page"', false)
            ->assertSee('Précédent')
            ->assertSee('Suivant')
            ->assertSee('Catégorie 11');
    }

    public function test_admin_member_list_paginates_across_pages(): void
    {
        $admin = User::create([
            'name' => 'Pagination Admin',
            'email' => 'member-pagination-admin@example.com',
            'password' => Hash::make('secret123'),
            'role_id' => '1',
            'statut' => 'Actif',
        ]);

        foreach (range(1, 20) as $number) {
            User::create([
                'name' => 'Member '.$number,
                'email' => 'member-'.$number.'@example.com',
                'password' => Hash::make('secret123'),
                'role_id' => '1',
                'statut' => 'Actif',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.page', 'membres').'?page=2')
            ->assertOk()
            ->assertSee('Affichage de 16 à 21 sur 21 résultats')
            ->assertSee('Member 20')
            ->assertSee('aria-current="page"', false);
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
