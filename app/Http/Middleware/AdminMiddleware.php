<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Utiliser l'utilisateur déjà authentifié par JwtMiddleware
            $user = auth()->user();

            if (!$user) {
                Log::error('AdminMiddleware - No authenticated user found');
                return response()->json(['error' => 'Non authentifié'], 401);
            }

            $user_role = Role::find($user->role_id);

            Log::info('AdminMiddleware - Checking user role', [
                'user_id' => $user->id,
                'role_id' => $user->role_id,
                'role_libelle' => $user_role ? $user_role->libelle : null
            ]);

            // Accepter soit role_id=1, soit role_libelle='Admin'
            if (!$user_role || ($user->role_id !== '1' && $user->role_id !== 1 && $user_role->libelle !== 'Admin')) {
                return response()->json(['error' => 'Accès refusé. Administrateur requis'], 403);
            }

        } catch (Exception $e) {
            Log::error('AdminMiddleware - Error', [
                'error' => $e->getMessage(),
                'exception_type' => get_class($e)
            ]);
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        return $next($request);
    }
}
