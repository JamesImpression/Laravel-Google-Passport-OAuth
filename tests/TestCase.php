<?php

namespace Impression\GooglePassportOAuth\Tests;

use Impression\GooglePassportOAuth\GoogleOAuthServiceProvider;
use Laravel\Passport\PassportServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app)
    {
        return [
            PassportServiceProvider::class,
            GoogleOAuthServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('google-oauth.google_client_id', 'test-client-id');
        $app['config']->set('google-oauth.google_client_secret', 'test-client-secret');
        $app['config']->set('google-oauth.user_model', 'App\Models\User');
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
        ]);
    }
}
