<?php

namespace Impression\GooglePassportOAuth\Services;

use Illuminate\Support\Facades\Http;
use Impression\GooglePassportOAuth\Exceptions\GoogleApiException;
use Impression\GooglePassportOAuth\Exceptions\InvalidTokenException;
use Impression\GooglePassportOAuth\Exceptions\RefreshFailedException;
use Impression\GooglePassportOAuth\Exceptions\TokenExpiredException;

class GoogleTokenValidator
{
    private const GOOGLE_TOKEN_INFO_URL = 'https://www.googleapis.com/oauth2/v3/tokeninfo';

    private const GOOGLE_TOKEN_REFRESH_URL = 'https://oauth2.googleapis.com/token';

    public function __construct(
        private string $clientId,
        private string $clientSecret,
    ) {}

    /**
     * Validate a Google token and extract token information.
     *
     * If token is expired and refresh_token is provided, attempts to refresh.
     *
     * @param  string  $accessToken  The Google access token
     * @param  string|null  $refreshToken  Optional refresh token for token refresh
     * @return array Token info: { email, name, google_id, expires_at }
     *
     * @throws InvalidTokenException
     * @throws TokenExpiredException
     * @throws RefreshFailedException
     * @throws GoogleApiException
     */
    public function validate(string $accessToken, ?string $refreshToken = null): array
    {
        try {
            return $this->validateToken($accessToken);
        } catch (TokenExpiredException $e) {
            if ($refreshToken) {
                return $this->refreshAndValidate($refreshToken);
            }
            throw $e;
        }
    }

    /**
     * Validate token by calling Google's token info endpoint.
     *
     * @throws InvalidTokenException
     * @throws TokenExpiredException
     * @throws GoogleApiException
     */
    private function validateToken(string $accessToken): array
    {
        try {
            $response = Http::get(self::GOOGLE_TOKEN_INFO_URL, [
                'access_token' => $accessToken,
            ]);

            if ($response->failed()) {
                $status = $response->status();

                // 400 usually means expired or invalid
                if ($status === 400) {
                    $body = $response->json();
                    if (isset($body['error']) && $body['error'] === 'invalid_token') {
                        throw new TokenExpiredException;
                    }
                    throw new InvalidTokenException($body['error_description'] ?? 'Invalid token');
                }

                throw new GoogleApiException("Google API returned status {$status}");
            }

            $data = $response->json();

            return [
                'email' => $data['email'] ?? null,
                'name' => $data['email'] ?? null, // Google tokeninfo doesn't include name, use email
                'google_id' => $data['user_id'] ?? null,
                'expires_at' => now()->addSeconds($data['expires_in'] ?? 3600),
            ];
        } catch (GoogleApiException|InvalidTokenException|TokenExpiredException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new GoogleApiException('Failed to validate token: '.$e->getMessage());
        }
    }

    /**
     * Refresh an expired token and validate it.
     *
     * @throws RefreshFailedException
     * @throws GoogleApiException
     */
    private function refreshAndValidate(string $refreshToken): array
    {
        try {
            $response = Http::post(self::GOOGLE_TOKEN_REFRESH_URL, [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'refresh_token' => $refreshToken,
                'grant_type' => 'refresh_token',
            ]);

            if ($response->failed()) {
                throw new RefreshFailedException('Failed to refresh Google token');
            }

            $data = $response->json();
            $newAccessToken = $data['access_token'] ?? null;

            if (! $newAccessToken) {
                throw new RefreshFailedException('No access_token in refresh response');
            }

            return $this->validateToken($newAccessToken);
        } catch (RefreshFailedException|GoogleApiException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new GoogleApiException('Failed to refresh token: '.$e->getMessage());
        }
    }
}
