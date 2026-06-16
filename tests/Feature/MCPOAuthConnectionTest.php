<?php

namespace Impression\GooglePassportOAuth\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Impression\GooglePassportOAuth\Database\Factories\MCPOAuthConnectionFactory;
use Impression\GooglePassportOAuth\Models\MCPOAuthConnection;
use Impression\GooglePassportOAuth\Tests\TestCase;

class MCPOAuthConnectionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test displaying confirmation page with existing connections.
     */
    public function test_show_confirmation_page()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        // Create some existing connections
        MCPOAuthConnection::factory()
            ->count(2)
            ->create(['user_id' => $user->id]);

        $response = $this->getJson('/oauth/mcp/confirm', [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'issuer_url',
                'discovery_endpoint',
                'existing_connections' => [
                    '*' => ['id', 'name', 'authorization_server_url', 'callback_url', 'status'],
                ],
            ])
            ->assertJsonCount(2, 'existing_connections');
    }

    /**
     * Test confirmation page returns empty connections for new user.
     */
    public function test_confirmation_page_empty_for_new_user()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        $response = $this->getJson('/oauth/mcp/confirm', [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(200)
            ->assertJsonCount(0, 'existing_connections');
    }

    /**
     * Test storing a new MCP OAuth connection.
     */
    public function test_store_mcp_oauth_connection()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        $payload = [
            'connection_name' => 'Acme Corp OAuth',
            'authorization_server_url' => 'https://auth.acme.com/oauth/authorize',
            'callback_url' => 'https://acme.com/oauth/callback',
            'protected_resource_metadata' => [
                'scopes' => ['openid', 'profile'],
                'endpoints' => [
                    'userinfo' => 'https://api.acme.com/userinfo',
                ],
            ],
            'oauth_client_id' => 'acme-client-123',
            'oauth_client_secret' => 'acme-secret-456',
        ];

        $response = $this->postJson('/oauth/mcp/connections', $payload, [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'connection' => ['id', 'name', 'authorization_server_url', 'callback_url', 'status'],
                'issuer_url',
                'discovery_endpoint',
            ]);

        // Verify connection was stored
        $this->assertDatabaseHas('mcp_oauth_connections', [
            'user_id' => $user->id,
            'connection_name' => 'Acme Corp OAuth',
            'authorization_server_url' => 'https://auth.acme.com/oauth/authorize',
            'callback_url' => 'https://acme.com/oauth/callback',
        ]);
    }

    /**
     * Test connection_name is required.
     */
    public function test_connection_name_required()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        $payload = [
            'authorization_server_url' => 'https://auth.acme.com/oauth/authorize',
            'callback_url' => 'https://acme.com/oauth/callback',
        ];

        $response = $this->postJson('/oauth/mcp/connections', $payload, [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('connection_name');
    }

    /**
     * Test authorization_server_url must be valid URL.
     */
    public function test_authorization_server_url_must_be_valid_url()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        $payload = [
            'connection_name' => 'Acme Corp OAuth',
            'authorization_server_url' => 'not-a-url',
            'callback_url' => 'https://acme.com/oauth/callback',
        ];

        $response = $this->postJson('/oauth/mcp/connections', $payload, [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('authorization_server_url');
    }

    /**
     * Test callback_url must be valid URL.
     */
    public function test_callback_url_must_be_valid_url()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        $payload = [
            'connection_name' => 'Acme Corp OAuth',
            'authorization_server_url' => 'https://auth.acme.com/oauth/authorize',
            'callback_url' => 'invalid-url',
        ];

        $response = $this->postJson('/oauth/mcp/connections', $payload, [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('callback_url');
    }

    /**
     * Test storing connection without authentication fails.
     */
    public function test_store_connection_without_auth_fails()
    {
        $payload = [
            'connection_name' => 'Acme Corp OAuth',
            'authorization_server_url' => 'https://auth.acme.com/oauth/authorize',
            'callback_url' => 'https://acme.com/oauth/callback',
        ];

        $response = $this->postJson('/oauth/mcp/connections', $payload);

        $response->assertStatus(401);
    }

    /**
     * Test protected_resource_metadata is properly stored as JSON.
     */
    public function test_protected_resource_metadata_stored_as_json()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        $metadata = [
            'scopes' => ['openid', 'profile', 'email'],
            'endpoints' => [
                'userinfo' => 'https://api.acme.com/userinfo',
                'resource' => 'https://api.acme.com/resource',
            ],
        ];

        $payload = [
            'connection_name' => 'Acme Corp',
            'authorization_server_url' => 'https://auth.acme.com/oauth/authorize',
            'callback_url' => 'https://acme.com/oauth/callback',
            'protected_resource_metadata' => $metadata,
        ];

        $response = $this->postJson('/oauth/mcp/connections', $payload, [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(201);

        // Verify metadata was stored
        $connection = MCPOAuthConnection::where('user_id', $user->id)->first();
        $this->assertEquals($metadata, $connection->protected_resource_metadata->all());
    }

    /**
     * Test oauth_client_secret is encrypted.
     */
    public function test_oauth_client_secret_encrypted()
    {
        $user = $this->userFactory()->create();
        $this->actingAs($user);

        $secret = 'super-secret-password-123';

        $payload = [
            'connection_name' => 'Acme Corp',
            'authorization_server_url' => 'https://auth.acme.com/oauth/authorize',
            'callback_url' => 'https://acme.com/oauth/callback',
            'oauth_client_secret' => $secret,
        ];

        $response = $this->postJson('/oauth/mcp/connections', $payload, [
            'Authorization' => 'Bearer test-token',
        ]);

        $response->assertStatus(201);

        // Verify secret is encrypted (not stored in plain text)
        $connection = MCPOAuthConnection::where('user_id', $user->id)->first();
        $this->assertNotEquals($secret, $connection->oauth_client_secret);
        $this->assertEquals($secret, decrypt($connection->oauth_client_secret));
    }
}
