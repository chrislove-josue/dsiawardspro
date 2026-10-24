<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Otpconnexion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;

class OptController extends Controller
{
    public function resendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($validated['email']));
        $genericResponse = [
            'status' => 'success',
            'message' => 'Si un compte actif est associé à cette adresse, un nouveau code sera envoyé.',
        ];

        $user = User::whereRaw('LOWER(email) = ?', [$email])
            ->where(function ($query) {
                $query->whereNull('statut')->orWhere('statut', '!=', 'Inactif');
            })
            ->first();

        if (!$user) {
            return response()->json($genericResponse);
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
        } catch (\Throwable $e) {
            Log::error('Échec du renvoi OTP', [
                'email' => $user->email,
                'exception' => $e,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Impossible d’envoyer le code OTP. Veuillez réessayer plus tard.',
            ], 500);
        }

        return response()->json($genericResponse);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string',
        ]);

        $email = strtolower(trim($request->email));

        $record = DB::table('user_otps')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->where('code', $request->code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) {
            return response()->json([
                'status' => 'error',
                'message' => 'Code OTP invalide ou expiré.',
            ], 422);
        }

        $user = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', DB::raw("COALESCE(roles.libelle, CASE CAST(users.role_id AS CHAR) WHEN '1' THEN 'Admin' WHEN '2' THEN 'User' WHEN '3' THEN 'Jury' ELSE NULL END) as role_libelle"))
            ->whereRaw('LOWER(users.email) = ?', [$email])
            ->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Aucun utilisateur correspondant à cet email n’a été trouvé.',
            ], 404);
        }

        try {
            $token = JWTAuth::fromUser($user);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Impossible de générer le token d’authentification.',
            ], 500);
        }

        return response()->json([
            'message' => 'Vérification OTP réussie',
            'status' => 'success',
            'token' => $token,
            'user' => $user,
        ]);
    }
}
