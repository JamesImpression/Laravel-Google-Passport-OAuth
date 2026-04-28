<?php

namespace Impression\GooglePassportOAuth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;
use Impression\GooglePassportOAuth\Exceptions\GoogleOAuthException;
use Impression\GooglePassportOAuth\Services\GoogleTokenValidator;
use Impression\GooglePassportOAuth\Services\UserSyncResolver;
use Laravel\Passport\Passport;

class GoogleTokenController extends Controller
{
    public function __construct(
        private GoogleTokenValidator $tokenValidator,
        private UserSyncResolver $userResolver,
    ) {}

    /**
     * Exchange a Google OAuth token for a Passport personal access token.
     */
    public function exchange(Request $request): JsonResponse
    {
        try {
            // Validate input
            $validated = $request->validate([
                'access_token' => 'required|string',
                'refresh_token' => 'nullable|string',
            ], [
                'access_token.required' => 'The access_token field is required.',
            ]);

            // Validate Google token and extract info
            $tokenInfo = $this->tokenValidator->validate(
                $validated['access_token'],
                $validated['refresh_token'] ?? null,
            );

            // Resolve user by email (may throw UserNotFoundByEmailException)
            $user = $this->userResolver->resolveByEmail($tokenInfo['email']);

            // Issue Passport personal access token
            /** @phpstan-ignore-next-line */
            $passportToken = $user->createToken('Google OAuth Token')->accessToken;

            return response()->json([
                'access_token' => $passportToken,
                'token_type' => 'Bearer',
                'expires_in' => config('google-oauth.token_expires_in'),
            ]);
        } catch (GoogleOAuthException $e) {
            return response()->json([
                'error' => $e->getErrorCode(),
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'invalid_request',
                'message' => $e->errors(),
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'server_error',
                'message' => 'An unexpected error occurred.',
            ], 500);
        }
    }
}
