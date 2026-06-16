<?php

namespace Impression\GooglePassportOAuth\Tests;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User as AuthUser;
use Impression\GooglePassportOAuth\GoogleOAuthServiceProvider;
use Impression\GooglePassportOAuth\Tests\Database\Factories\UserFactory;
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
        $app['config']->set('app.cipher', 'AES-256-CBC');
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('app.key_length', 32);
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
        $schema = $this->app['db']->connection('testing')->getSchemaBuilder();

        // Create users table
        $schema->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Create mcp_oauth_connections table
        $schema->create('mcp_oauth_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('connection_name')->comment('User-friendly name for this MCP OAuth connection');
            $table->json('protected_resource_metadata')->nullable()->comment('PRM endpoints and scope information');
            $table->string('authorization_server_url')->comment('OAuth 2.1 authorization server endpoint');
            $table->string('callback_url')->comment('Redirect URI for this organization');
            $table->string('oauth_client_id')->nullable()->comment('Optional static OAuth 2.1 client ID');
            $table->text('oauth_client_secret')->nullable()->comment('Encrypted optional static OAuth 2.1 client secret');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index(['user_id', 'status']);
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
    use HasFactory;

    protected $table = 'users';

    protected $fillable = ['name', 'email', 'password'];

    protected static function newFactory()
    {
        return UserFactory::new();
    }
}
