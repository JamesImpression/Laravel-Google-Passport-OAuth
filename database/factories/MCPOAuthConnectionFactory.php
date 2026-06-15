<?php

namespace Impression\GooglePassportOAuth\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Impression\GooglePassportOAuth\Models\MCPOAuthConnection;

class MCPOAuthConnectionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<MCPOAuthConnection>
     */
    protected $model = MCPOAuthConnection::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null, // Should be set when creating
            'connection_name' => $this->faker->words(3, true),
            'protected_resource_metadata' => [
                'scopes' => ['read:profile', 'write:data'],
                'endpoints' => [
                    'userinfo' => 'https://api.example.com/userinfo',
                    'resource' => 'https://api.example.com/resource',
                ],
            ],
            'authorization_server_url' => 'https://auth.example.com/oauth/authorize',
            'callback_url' => 'https://app.example.com/oauth/callback',
            'oauth_client_id' => $this->faker->uuid(),
            'oauth_client_secret' => null, // Not set by default; optional
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the connection should be inactive.
     */
    public function inactive(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'inactive',
            ];
        });
    }

    /**
     * Indicate that the connection should have a client secret.
     */
    public function withClientSecret(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'oauth_client_secret' => encrypt($this->faker->uuid()),
            ];
        });
    }
}
