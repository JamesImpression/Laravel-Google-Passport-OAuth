<?php

namespace Impression\GooglePassportOAuth\Tests\Feature;

use Illuminate\Support\Facades\Http;
use Impression\GooglePassportOAuth\Tests\TestCase;

class OAuthIntegrationTest extends TestCase
{
    /** @test */
    public function it_performs_full_oauth_flow_end_to_end(): void
    {
        $this->markTestSkipped('Requires Passport integration setup');
    }

    /** @test */
    public function it_handles_full_error_flow_gracefully(): void
    {
        Http::fake([
            'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response(json_encode([
                'error' => 'invalid_grant',
            ]), 400),
        ]);

        $response = $this->postJson('/oauth/google-token', [
            'access_token' => 'invalid-token',
        ]);

        $response->assertStatus(401)
            ->assertJsonStructure(['error', 'message']);
    }

    /** @test */
    public function it_validates_passport_token_returned(): void
    {
        $this->markTestSkipped('Requires Passport integration setup');
    }
}
