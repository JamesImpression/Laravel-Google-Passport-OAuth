<?php

namespace Impression\GooglePassportOAuth\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Impression\GooglePassportOAuth\Models\MCPOAuthConnection;
use Impression\GooglePassportOAuth\Tests\TestCase;

class MCPOAuthTokenExchangeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test successful token exchange with Google OAuth token.
     */
    public function test_exchange_with_google_token()
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response([
                'email' => 'test@company.com',
                'user_id' => 'google-123',
                'expires_in' => 3600,
            ]),
        ]);

        // Create user matching the email
        $user = $this->userFactory()->create(['email' => 'test@company.com']);

        $response = $this->postJson('/oauth/mcp/token', [], [
            'Authorization' => 'Bearer ya29.test-token',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
    }

    /**
     * Test successful token exchange with fallback parent app authentication.
     */
    public function test_exchange_with_parent_app_auth()
    {
        $user = $this->userFactory()->create(['email' => 'test@company.com']);

        // Authenticate as the user in the parent app
        $this->actingAs($user);

        $response = $this->postJson('/oauth/mcp/token');

        $response->assertStatus(200)
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
    }

    /**
     * Test token exchange fails without authentication.
     */
    public function test_exchange_fails_without_authentication()
    {
        $response = $this->postJson('/oauth/mcp/token');

        $response->assertStatus(401)
            ->assertJsonStructure(['error', 'message']);
    }

    /**
     * Test token exchange fails with invalid Google token.
     */
    public function test_exchange_fails_with_invalid_google_token()
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response([
                'error' => 'invalid_token',
            ], 400),
        ]);

        $response = $this->postJson('/oauth/mcp/token', [], [
            'Authorization' => 'Bearer invalid-token',
        ]);

        $response->assertStatus(401)
            ->assertJson(['error' => 'invalid_token']);
    }

    /**
     * Test token exchange fails when user not found.
     */
    public function test_exchange_fails_when_user_not_found()
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response([
                'email' => 'nonexistent@company.com',
                'user_id' => 'google-123',
                'expires_in' => 3600,
            ]),
        ]);

        $response = $this->postJson('/oauth/mcp/token', [], [
            'Authorization' => 'Bearer ya29.test-token',
        ]);

        // User not found throws exception, caught by controller and returns 500
        $response->assertStatus(500)
            ->assertJsonStructure(['error', 'message']);
    }
}
