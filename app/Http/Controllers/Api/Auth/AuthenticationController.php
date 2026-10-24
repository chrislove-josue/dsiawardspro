<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\UserRequest;
use App\Mail\Otpconnexion;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthenticationController extends Controller
{
    public function __invoke(LoginRequest $request): JsonResponse
    {
        try {


            $credentials = $request->only('email', 'password');

            $user = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')
                ->select('users.*', DB::raw("COALESCE(roles.libelle, CASE CAST(users.role_id AS CHAR) WHEN '1' THEN 'Admin' WHEN '2' THEN 'User' WHEN '3' THEN 'Jury' ELSE NULL END) as role_libelle"))
                ->where('users.email', $credentials['email'])
                ->first();



            $passwordIsValid = false;
            if ($user) {
                $storedPassword = $user->password;
                $passwordIsValid = Hash::check($credentials['password'], $storedPassword)
                    || ($storedPassword === $credentials['password']);
            }

            if (!$user || !$passwordIsValid) {
                return response()->json([
                    'message' => 'Identifiant ou mot de passe incorrect.',
                ], JsonResponse::HTTP_UNAUTHORIZED);
            }

            if ($user->statut == 'Inactif') {
                return response()->json([
                    'message' => 'Votre compte est inactif. Veuillez contacter l\'administrateur.',
                ], JsonResponse::HTTP_UNAUTHORIZED);
            }

            $code = rand(100000, 999999);
            DB::table('user_otps')->updateOrInsert(
                ['email' => $user->email],
                ['code' => $code, 'expires_at' => now()->addMinutes(10)]
            );

            if (app()->environment('local')) {
                Log::info('OTP connexion (local)', ['email' => $user->email, 'code' => $code]);
            }

            Mail::to($user->email)->send(new Otpconnexion($user->email, (string) $code));


            return response()->json([
                'message' => 'Code OTP envoyé à votre adresse email.',
                'user' => $user,
                'status' => 'success',
            ], JsonResponse::HTTP_OK);




            /*      try {
                $token = JWTAuth::fromUser($user);
            } catch (JWTException $e) {
                Log::error('Erreur lors de la création du token JWT: ' . $e->getMessage());
                return response()->json([
                    'message' => 'Échec de la connexion. Impossible de générer le token.',
                ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
            }


            return response()->json([
                'message' => 'Connexion réussie',
                'token' => $token,
                'user' => $user
            ], JsonResponse::HTTP_OK); */
        } catch (\Exception $e) {
            Log::error(' SQL Erreur lors de la connexion: ' . $e->getMessage() . 'a la line ' . $e->getLine() . 'trace' . $e->getTraceAsString());
            if (strpos($e->getMessage(), 'SQLSTATE[HY000] [2002] Connection refused') !== false) {
                return response()->json([
                    'message' => 'Connexion au serveur impossible. Veuillez contacter l\'administrateur.',
                ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
            } else if (strpos($e->getMessage(), 'SQLSTATE') !== false) {
                return response()->json([
                    'message' => 'Connexion au serveur impossible.',
                ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
            } else {
                Log::error('Serveurs Erreur lors de la connexion: ' . $e->getMessage() . 'a la line ' . $e->getLine());
                return response()->json([
                    'message' => 'Échec de la connexion.',
                ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
            }
        }
    }
    public function login(LoginRequest $request)
    {
        try {
            $credentials = $request->only('email', 'password');
            $email = strtolower(trim($credentials['email']));

            $user = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')
                ->select('users.*', DB::raw("COALESCE(roles.libelle, CASE CAST(users.role_id AS CHAR) WHEN '1' THEN 'Admin' WHEN '2' THEN 'User' WHEN '3' THEN 'Jury' ELSE NULL END) as role_libelle"))
                ->whereRaw('LOWER(users.email) = ?', [$email])
                ->first();

            $passwordIsValid = false;
            if ($user) {
                $storedPassword = $user->getRawOriginal('password') ?? $user->password;
                $passwordIsValid = Hash::check($credentials['password'], $storedPassword)
                    || ($storedPassword === $credentials['password']);
            }

            if (!$user || !$passwordIsValid) {
                return response()->json([
                    'message' => 'Identifiant ou mot de passe incorrect.',
                    'status' => 'error',
                ], JsonResponse::HTTP_UNAUTHORIZED);
            }

            if ($user->statut == 'Inactif') {
                return response()->json([
                    'message' => 'Votre compte est inactif. Veuillez contacter l\'administrateur.',
                    'status' => 'error',
                ], JsonResponse::HTTP_UNAUTHORIZED);
            }

            $code = (string) rand(100000, 999999);
            DB::table('user_otps')->updateOrInsert(
                ['email' => $user->email],
                ['code' => $code, 'expires_at' => now()->addMinutes(10)]
            );

            if (app()->environment('local')) {
                Log::info('OTP connexion (local)', ['email' => $user->email, 'code' => $code]);
            }

            try {
                Mail::to($user->email)->send(new Otpconnexion($user->email, $code));
            } catch (\Exception $e) {
                Log::error('Échec envoi OTP: ' . $e->getMessage(), [
                    'mail_host' => config('mail.mailers.smtp.host'),
                    'mail_port' => config('mail.mailers.smtp.port'),
                    'mail_encryption' => config('mail.mailers.smtp.encryption'),
                    'mail_ehlo_domain' => config('mail.mailers.smtp.local_domain'),
                ]);

                return response()->json([
                    'message' => 'Impossible d\'envoyer le code OTP. Vérifiez la configuration SMTP.',
                    'status' => 'error',
                    'error' => $e->getMessage(),
                ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
            }

            $response = [
                'message' => 'Code OTP envoyé à votre adresse email.',
                'user' => $user,
                'status' => 'success',
            ];

            if (app()->environment('local')) {
                $response['otp_code'] = $code;
                Log::info('OTP connexion (local)', ['email' => $user->email, 'code' => $code]);
            }

            return response()->json($response, JsonResponse::HTTP_OK);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la connexion: ' . $e->getMessage());

            if (str_contains($e->getMessage(), 'SQLSTATE[HY000] [2002]')) {
                return response()->json([
                    'message' => 'Base de données inaccessible. Démarrez MySQL (WAMP) puis réessayez.',
                    'status' => 'error',
                ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
            }

            return response()->json([
                'message' => 'Échec de la connexion.',
                'status' => 'error',
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }






    public function register(UserRequest $request): JsonResponse
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'role_id' => '2',
                'statut' => 'Actif',
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'message' => 'Inscription effectuée avec succès',
                'status' => 'success',
                'user' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 'error',
            ]);
        }
    }
}
