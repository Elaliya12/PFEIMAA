<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Chemin vers la route "home" de l'application.
     *
     * Généralement, les utilisateurs sont redirigés ici après authentification.
     *
     * @var string
     */
    public const HOME = '/'; // Changé de '/home' à '/'
    public const ENCADRANT_HOME = '/encadrant/dashboard';
    public const ETUDIANT_HOME = '/etudiant/dashboard';
    public const ADMIN_HOME = '/admin/dashboard';

    /**
     * Définir les liaisons de modèle de route, les filtres de motif, et autres configurations.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configurer les limiteurs de débit pour l'application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}