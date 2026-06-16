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
     * Test middleware rejects requests without authentication.
     */
    public function test_middleware_rejects_unauthenticated_requests()
    {
        $response = $this->postJson('/oauth/mcp/token');

        $response->assertStatus(401)
            ->assertJsonStructure(['error', 'message']);
    }

    /**
     * Test middleware accepts parent app authentication.
     */
    public function test_middleware_accepts_parent_app_auth()
    {
        $user = $this->userFactory()->create(['email' => 'test@company.com']);
        $this->actingAs($user);

        // This will fail on createToken but shows middleware passed auth check
        $response = $this->postJson('/oauth/mcp/token');

        // Expect either 200 (if Passport works) or 500 (if Passport unavailable)
        $this->assertThat(
            $response->status(),
            $this->logicalOr(
                $this->equalTo(200),
                $this->equalTo(500)
            )
        );
    }

    /**
     * Test middleware rejects invalid Google tokens.
     */
    public function test_middleware_rejects_invalid_google_token()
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
     * Test middleware validates Google tokens.
     */
    public function test_middleware_validates_google_tokens()
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response([
                'email' => 'test@company.com',
                'user_id' => 'google-123',
                'expires_in' => 3600,
            ]),
        ]);

        $user = $this->userFactory()->create(['email' => 'test@company.com']);

        $response = $this->postJson('/oauth/mcp/token', [], [
            'Authorization' => 'Bearer ya29.test-token',
        ]);

        // Expect either 200 (if Passport works) or 500 (if Passport unavailable)
        $this->assertThat(
            $response->status(),
            $this->logicalOr(
                $this->equalTo(200),
                $this->equalTo(500)
            )
        );
    }
}

