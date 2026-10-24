<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Essayer de parser le token depuis le header Authorization
            $token = $request->header('Authorization');
            
            // Log pour debug (aucun secret ni en-tête d'authentification)
            \Log::info('JWT Middleware - Token received', [
                'has_token' => !empty($token),
                'method' => $request->method(),
                'path' => $request->path(),
                'ip' => $request->ip(),
            ]);

            if (!$token) {
                return response()->json(['error' => 'Token non trouvé dans les headers'], 401);
            }

            // Forcer l'utilisation du token Bearer
            $user = JWTAuth::setToken(str_replace('Bearer ', '', $token))->authenticate();
            
            \Log::info('JWT Middleware - User authenticated', [
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);

        } catch (Exception $e) {
            \Log::error('JWT Middleware - Authentication failed', [
                'error' => $e->getMessage(),
                'exception_type' => get_class($e)
            ]);

            if ($e instanceof TokenInvalidException) {
                return response()->json(['error' => 'Token invalide'], 401);
            } elseif ($e instanceof TokenExpiredException) {
                return response()->json(['error' => 'Token expiré'], 401);
            } else {
                return response()->json(['error' => 'Token non trouvé ou invalide: ' . $e->getMessage()], 401);
            }
        }
        return $next($request);
    }
}
