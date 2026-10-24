<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\Otpconnexion;
use App\Mail\PasswordResetCodeMail;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->authenticatedRedirect();
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $captchaEnabled = (bool) config('services.recaptcha.site_key');
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'g-recaptcha-response' => [$captchaEnabled ? 'required' : 'nullable', 'string'],
        ]);

        if ($captchaEnabled) {
            $secret = config('services.recaptcha.secret_key');

            if (! $secret) {
                Log::error('Connexion CAPTCHA refusée : RECAPTCHA_SECRET_KEY manquante.');

                return back()->withInput($request->only('email'))
                    ->withErrors(['captcha' => 'Le service CAPTCHA n’est pas configuré. Veuillez contacter l’administrateur.']);
            }

            try {
                $captchaResponse = Http::asForm()->timeout(5)->post(
                    'https://www.google.com/recaptcha/api/siteverify',
                    [
                        'secret' => $secret,
                        'response' => $credentials['g-recaptcha-response'],
                        'remoteip' => $request->ip(),
                    ]
                );
            } catch (\Illuminate\Http\Client\ConnectionException $exception) {
                Log::warning('Vérification reCAPTCHA indisponible.', ['exception' => $exception]);

                return back()->withInput($request->only('email'))
                    ->withErrors(['captcha' => 'La vérification CAPTCHA est temporairement indisponible. Veuillez réessayer.']);
            }

            if (! $captchaResponse->successful() || $captchaResponse->json('success') !== true) {
                return back()->withInput($request->only('email'))
                    ->withErrors(['captcha' => 'Veuillez valider le CAPTCHA avant de continuer.']);
            }
        }

        $email = strtolower(trim($credentials['email']));

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        $storedPassword = $user?->getRawOriginal('password');
        $passwordIsValid = $storedPassword !== null
            && (Hash::check($credentials['password'], $storedPassword)
                || hash_equals($storedPassword, $credentials['password']));

        if (! $user || ! $passwordIsValid) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiant ou mot de passe incorrect.']);
        }

        if ($user->statut === 'Inactif') {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Votre compte est inactif. Veuillez contacter l’administrateur.']);
        }

        $code = (string) random_int(100000, 999999);
        DB::table('user_otps')->updateOrInsert(
            ['email' => $user->email],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(10),
                'updated_at' => now(),
            ]
        );

        try {
            Mail::to($user->email)->send(new Otpconnexion($user->email, $code));
        } catch (\Throwable $exception) {
            Log::error('Échec envoi OTP connexion web', [
                'email' => $user->email,
                'exception' => $exception,
            ]);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Impossible d’envoyer le code OTP. Veuillez réessayer plus tard.']);
        }

        $request->session()->put('otp_pending_email', $user->email);

        return redirect()->route('otp.show')
            ->with('status', 'Code OTP envoyé à votre adresse email.');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->authenticatedRedirect();
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:200'],
            'telephone' => ['required', 'regex:/^\+[0-9]{7,15}$/'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4', 'max:20', 'confirmed'],
        ]);

        $validated['email'] = strtolower(trim($validated['email']));
        $validated['password'] = Hash::make($validated['password']);
        $validated['role_id'] = '2';
        $validated['statut'] = 'Actif';
        unset($validated['password_confirmation']);

        User::create($validated);

        return redirect()->route('login')->with('status', 'Inscription réussie. Vous pouvez vous connecter.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.reset-password.email');
    }

    public function sendPasswordResetCode(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'email']]);
        $email = strtolower(trim($validated['email']));
        $request->session()->put('password_reset_email', $email);
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user) {
            $code = (string) random_int(100000, 999999);
            PasswordResetToken::updateOrCreate(
                ['email' => $email],
                [
                    'token_hash' => Hash::make($code),
                    'expires_at' => now()->addMinutes(15),
                ]
            );

            try {
                Mail::to($email)->send(new PasswordResetCodeMail($email, $code));
            } catch (\Throwable $exception) {
                Log::error('Échec envoi code de réinitialisation', [
                    'email' => $email,
                    'exception' => $exception,
                ]);

                return back()->withInput()
                    ->withErrors(['email' => 'Impossible d’envoyer le code. Veuillez réessayer plus tard.']);
            }
        }

        return redirect()->route('password.verify')
            ->with('status', 'Si cette adresse correspond à un compte, un code de réinitialisation a été envoyé.');
    }

    public function showVerifyPasswordReset(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password.verify', ['email' => $email]);
    }

    public function verifyPasswordResetCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);
        $email = $request->session()->get('password_reset_email');
        $record = $email ? PasswordResetToken::where('email', $email)->first() : null;

        if (! $record || $record->isExpired() || ! Hash::check($validated['code'], $record->token_hash)) {
            return back()->withErrors(['code' => 'Code invalide ou expiré.']);
        }

        $request->session()->put('password_reset_verified', true);

        return redirect()->route('password.reset');
    }

    public function showResetPassword(Request $request): View|RedirectResponse
    {
        if (! $request->session()->get('password_reset_verified')
            || ! $request->session()->get('password_reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password.update');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:4', 'max:20', 'confirmed'],
        ]);
        $email = $request->session()->get('password_reset_email');
        $record = $email ? PasswordResetToken::where('email', $email)->first() : null;

        if (! $email || ! $request->session()->get('password_reset_verified')
            || ! $record || $record->isExpired()) {
            $request->session()->forget(['password_reset_email', 'password_reset_verified']);

            return redirect()->route('password.request')
                ->withErrors(['email' => 'La demande a expiré. Veuillez recommencer.']);
        }

        $user = User::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
        if (! $user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Utilisateur introuvable.']);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();
        $record->delete();
        $request->session()->forget(['password_reset_email', 'password_reset_verified']);

        return redirect()->route('login')->with('status', 'Mot de passe réinitialisé. Vous pouvez vous connecter.');
    }

    public function showOtp(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('otp_pending_email');

        if (! $email) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Veuillez vous reconnecter pour recevoir un code OTP.']);
        }

        return view('auth.verify-otp', ['email' => $email]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);
        $email = $request->session()->get('otp_pending_email');

        if (! $email) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre demande de connexion a expiré. Veuillez recommencer.']);
        }

        $otp = DB::table('user_otps')
            ->whereRaw('LOWER(email) = ?', [strtolower($email)])
            ->where('code', $validated['code'])
            ->where('expires_at', '>', now())
            ->first();

        if (! $otp) {
            return back()->withErrors(['code' => 'Code OTP invalide ou expiré.']);
        }

        $user = User::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
        if (! $user || $user->statut === 'Inactif') {
            return redirect()->route('login')
                ->withErrors(['email' => 'Aucun compte actif correspondant à cette adresse.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('otp_pending_email');
        DB::table('user_otps')->where('id', $otp->id)->delete();

        return $this->authenticatedRedirect()->with('status', 'Connexion réussie.');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('otp_pending_email');
        if (! $email) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre demande de connexion a expiré. Veuillez recommencer.']);
        }

        $user = User::whereRaw('LOWER(email) = ?', [strtolower($email)])
            ->where(function ($query) {
                $query->whereNull('statut')->orWhere('statut', '!=', 'Inactif');
            })
            ->first();

        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Aucun compte actif correspondant à cette adresse.']);
        }

        $code = (string) random_int(100000, 999999);
        DB::table('user_otps')->updateOrInsert(
            ['email' => $user->email],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(10),
                'updated_at' => now(),
            ]
        );

        try {
            Mail::to($user->email)->send(new Otpconnexion($user->email, $code));
        } catch (\Throwable $exception) {
            Log::error('Échec du renvoi OTP web', [
                'email' => $user->email,
                'exception' => $exception,
            ]);

            return back()->withErrors(['code' => 'Impossible de renvoyer le code OTP. Veuillez réessayer plus tard.']);
        }

        return back()->with('status', 'Un nouveau code OTP a été envoyé.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Déconnexion réussie.');
    }

    private function authenticatedRedirect(): RedirectResponse
    {
        if ((string) Auth::user()?->role_id === '1') {
            return redirect()->route('admin.dashboard');
        }

        return (string) Auth::user()?->role_id === '2'
            ? redirect()->route('participant.dashboard')
            : redirect()->route('home');
    }
}
