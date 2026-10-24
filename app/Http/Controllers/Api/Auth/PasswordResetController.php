<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PasswordResetToken;
use App\Mail\PasswordResetCodeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    // étape 1 : demande de code
    public function forgot(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = strtolower($request->email);
        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json(['message' => "Si l'adresse existe, un email a été envoyé."], 200);
        }

        $code = random_int(100000, 999999);
        $tokenHash = Hash::make((string) $code);

        $expiresAt = Carbon::now()->addMinutes(15);

        // Enregistrer / remplacer l'entrée existante
        PasswordResetToken::updateOrCreate(
            ['email' => $email],
            ['token_hash' => $tokenHash, 'expires_at' => $expiresAt]
        );

        try {
            Mail::to($email)->send(new PasswordResetCodeMail($email, (string) $code));
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Le code a été généré, mais l’email n’a pas pu être envoyé. Veuillez réessayer plus tard.',
                'debug' => $e->getMessage(),
            ], 500);
        }

        return response()->json(['message' => 'Code envoyé si l’adresse existe.'], 200);
    }

    // étape 2 : vérifier le code
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'email' => 'required|email',
        ]);

        $email = strtolower($request->email);
        $code = $request->code;

        $record = PasswordResetToken::where('email', $email)->first();

        if (! $record) {
            return response()->json(['message' => 'Code invalide ou expiré.'], 422);
        }

        if ($record->isExpired()) {
            $record->delete();
            return response()->json(['message' => 'Code expiré.'], 422);
        }

        if (! Hash::check($code, $record->token_hash)) {
            return response()->json(['message' => 'Code invalide.'], 422);
        }

        return response()->json(['message' => 'Code vérifié.'], 200);
    }

    // étape 3 : reset password
    public function reset(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:4',
        ]);

        $email = strtolower($request->email);
        $code = (string) $request->code;

        $record = PasswordResetToken::where('email', $email)->first();
        if (! $record || $record->isExpired() || ! Hash::check($code, $record->token_hash)) {
            return response()->json(['message' => 'Code invalide ou expiré.'], 422);
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return response()->json(['message' => 'Utilisateur introuvable.'], 404);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Supprimer le token
        $record->delete();

        return response()->json(['message' => 'Mot de passe réinitialisé avec succès.'], 200);
    }
}
