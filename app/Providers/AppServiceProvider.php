<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Forcer HTTPS en production (Render, etc.)
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
        // Quota chat : 6 req/jour anonyme, 60 req/min connecte
        RateLimiter::for('chat', function (Request $request) {
            $isGuest = ! $request->user();

            if ($isGuest) {
                return Limit::perDay(6)
                    ->by($request->ip())
                    ->response(function () {
                        return response()->json([
                            'success' => false,
                            'error' => 'quota_exceeded',
                            'message' => 'Vous avez utilise vos 6 questions gratuites du jour. Connectez-vous ou creez un compte pour continuer a explorer le patrimoine Ndab sans limite !',
                            'is_guest' => true,
                        ], 429)->header('Cache-Control', 'no-store, no-cache, must-revalidate');
                    });
            }

            return Limit::perDay(55)
                ->by($request->user()->id)
                ->response(function () {
                    return response()->json([
                        'success' => false,
                        'error' => 'quota_exceeded',
                        'message' => 'Vous avez atteint la limite de 55 questions par jour. Revenez demain pour continuer !',
                        'is_guest' => false,
                    ], 429)->header('Cache-Control', 'no-store, no-cache, must-revalidate');
                });
        });
    }
}
