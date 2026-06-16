<?php

namespace Impression\GooglePassportOAuth;

use Illuminate\Support\ServiceProvider;
use Impression\GooglePassportOAuth\Services\GoogleTokenValidator;
use Impression\GooglePassportOAuth\Services\UserSyncResolver;

class GoogleOAuthServiceProvider extends ServiceProvider
{
    /**
     * Register services in the container.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/google-oauth.php',
            'google-oauth'
        );

        $this->registerServices();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->publishConfig();
        $this->publishMigrations();
        $this->registerRoutes();
    }

    /**
     * Register service bindings.
     */
    protected function registerServices(): void
    {
        $this->app->singleton(GoogleTokenValidator::class, function ($app) {
            return new GoogleTokenValidator(
                config('google-oauth.google_client_id'),
                config('google-oauth.google_client_secret')
            );
        });

        $this->app->singleton(UserSyncResolver::class, function ($app) {
            return new UserSyncResolver(
                config('google-oauth.user_model'),
                config('google-oauth.column_mapping'),
                config('google-oauth.domain_whitelist')
            );
        });
    }

    /**
     * Publish configuration.
     */
    protected function publishConfig(): void
    {
        $this->publishes([
            __DIR__.'/../config/google-oauth.php' => config_path('google-oauth.php'),
        ], 'google-oauth-config');
    }

    /**
     * Publish migrations.
     */
    protected function publishMigrations(): void
    {
        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'google-oauth-migrations');
    }

    /**
     * Register routes.
     */
    protected function registerRoutes(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/oauth.php');
    }
}
