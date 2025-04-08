<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Keycloak\Provider as KeycloakProvider;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Schema;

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
        Schema::defaultStringLength(191);
        Socialite::extend('keycloak', function ($app) {
            $config = $app['config']['services.keycloak'];

            // Fetch the current request
            $request = $app['request'];

            // Fetch the event dispatcher
            $dispatcher = $app['events'];

            // Add missing parameters like client_secret and redirect_url
            $clientId = $config['client_id'];
            $clientSecret = $config['client_secret'] ?? null; // Use null if client secret is not provided
            $redirectUrl = $config['redirect'];

            // Pass all 4 parameters to the KeycloakProvider constructor
            return new KeycloakProvider(
                $request,         // The current HTTP request
                $clientId,        // The Keycloak client ID
                $clientSecret,    // The Keycloak client secret
                $redirectUrl,     // The redirect URL
                []                // Guzzle configuration (optional)
            );
        });
    }
}
