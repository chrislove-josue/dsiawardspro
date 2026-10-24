<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Force une réponse JSON pour toutes les routes /api/*.
     *
     * Sans cela, une erreur de validation (ex. /api/verify-otp avec un champ
     * manquant) déclenchait une redirection 302 vers "/" : le client recevait la
     * page d'accueil Laravel au lieu d'un JSON 422 exploitable, et le message
     * d'erreur réel était masqué.
     */
    protected function shouldReturnJson($request, Throwable $e)
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return true;
        }

        return parent::shouldReturnJson($request, $e);
    }
}
