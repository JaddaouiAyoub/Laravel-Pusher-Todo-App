<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request; // <-- À AJOUTER
use Illuminate\Auth\AuthenticationException; // <-- À AJOUTER
use Tymon\JWTAuth\Exceptions\TokenInvalidException; // <-- À AJOUTER
use Tymon\JWTAuth\Exceptions\TokenExpiredException; // <-- À AJOUTER

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        
        $middleware->redirectGuestsTo(function (Request $request) {
            
            // Si c'est une requête API ou qui attend du JSON...
            if ($request->is('api/*') || $request->expectsJson()) {
                // ...ne pas rediriger. Retourner null lève
                // l'AuthenticationException que votre bloc "withExceptions" va attraper.
                return null;
            }

            // Pour toutes les autres requêtes (web), rediriger vers 'login'
            return route('login');
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Gère le cas "Token manquant" (lance AuthenticationException)
        $exceptions->renderable(function (AuthenticationException $e, Request $request) {
            // Vérifie si c'est une requête API
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => 'Non authentifié (Token manquant ou invalide).'
                    ], 
                    401 // 401 Unauthorized
                );
            }
        });

        // Gère le cas "Token invalide"
        $exceptions->renderable(function (TokenInvalidException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => 'Token invalide.'
                    ], 
                    401
                );
            }
        });

        // Gère le cas "Token expiré"
        $exceptions->renderable(function (TokenExpiredException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(
                    [
                        'status' => 'error',
                        'message' => 'Token expiré.'
                    ], 
                    401
                );
            }
        });
    })->create();
