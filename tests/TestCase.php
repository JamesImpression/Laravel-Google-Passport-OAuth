<?php

namespace Impression\GooglePassportOAuth\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User as AuthUser;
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
        $app['config']->set('auth.providers.users.model', User::class);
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

        // Create users table
        $this->app['db']->connection('testing')->getSchemaBuilder()->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Helper to create a user factory instance.
     */
    protected function userFactory()
    {
        return User::factory();
    }
}

/**
 * Test User model.
 */
class User extends AuthUser
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'users';

    protected $fillable = ['name', 'email', 'password'];

    protected static function newFactory()
    {
        return \Illuminate\Database\Eloquent\Factories\Factory::guessFactoryClasses($class = static::class)
            ->define(function () {
                return [
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                    'password' => bcrypt('password'),
                ];
            });
    }
}


