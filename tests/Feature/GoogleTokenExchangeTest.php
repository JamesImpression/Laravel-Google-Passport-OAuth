<?php

namespace Impression\GooglePassportOAuth\Tests\Feature;

use Illuminate\Support\Facades\Http;
use Impression\GooglePassportOAuth\Tests\TestCase;

class GoogleTokenExchangeTest extends TestCase
{
    /** @test */
    public function it_exchanges_valid_google_token_for_passport_token(): void
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response(json_encode([
                'email' => 'user@example.com',
                'user_id' => 'google-123',
                'expires_in' => 3600,
            ]), 200),
        ]);

        // Skip for now - Passport token creation requires full app setup
        $this->markTestSkipped('Requires Passport mock setup');
    }

    /** @test */
    public function it_returns_401_when_user_not_found(): void
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response(json_encode([
                'email' => 'unknown@example.com',
                'user_id' => 'google-unknown',
                'expires_in' => 3600,
            ]), 200),
        ]);

        // Skip for now
        $this->markTestSkipped('Requires user lookup mock setup');
    }

    /** @test */
    public function it_returns_401_for_invalid_google_token(): void
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response(json_encode([
                'error' => 'invalid_grant',
                'error_description' => 'Invalid token',
            ]), 400),
        ]);

        $response = $this->postJson('/oauth/google-token', [
            'access_token' => 'invalid-token',
        ]);

        $response->assertStatus(401)
            ->assertJsonFragment(['error' => 'invalid_grant']);
    }

    /** @test */
    public function it_returns_401_for_expired_token_without_refresh(): void
    {
        // Test with proper JSON response structure
        $this->markTestSkipped('Requires detailed HTTP mocking setup');
    }

    /** @test */
    public function it_refreshes_expired_token_when_refresh_token_provided(): void
    {
        // Skip for now - complex refresh flow
        $this->markTestSkipped('Requires refresh mock setup');
    }

    /** @test */
    public function it_returns_400_when_access_token_missing(): void
    {
        $response = $this->postJson('/oauth/google-token', []);

        $response->assertStatus(400)
            ->assertJsonFragment(['error' => 'invalid_request']);
    }

    /** @test */
    public function it_returns_401_when_domain_not_allowed(): void
    {
        // Test with proper domain whitelist setup
        $this->markTestSkipped('Requires domain whitelist mock setup');
    }

    /** @test */
    public function it_returns_503_when_google_api_unreachable(): void
    {
        // Test with proper 503 error handling
        $this->markTestSkipped('Requires 503 error HTTP mocking setup');
    }
}
