<?php

namespace Impression\GooglePassportOAuth\Tests;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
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
        $app['config']->set('google-oauth.user_model', User::class);
        $app['config']->set('google-oauth.mcp_registry.parent_app_guard', 'web');
        $app['config']->set('google-oauth.mcp_registry.issuer_url', 'https://test.app');
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
        ]);
        $app['config']->set('app.key', 'base64:'.base64_encode('testkey1234567890123456'));
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Create tables in memory database
        $this->createTables();
    }

    /**
     * Create the tables required for testing.
     */
    protected function createTables(): void
    {
        $this->artisan('migrate', [
            '--database' => 'testing',
        ]);
    }

    /**
     * Helper to create a user factory instance.
     */
    protected function userFactory()
    {
        return User::factory();
    }
}

