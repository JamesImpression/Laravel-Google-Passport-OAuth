<?php

namespace Impression\GooglePassportOAuth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Impression\GooglePassportOAuth\Services\GoogleTokenValidator;
use Impression\GooglePassportOAuth\Services\UserSyncResolver;

class MCPTokenController extends Controller
{
    public function __construct(
        private GoogleTokenValidator $tokenValidator,
        private UserSyncResolver $userResolver,
    ) {}

    /**
     * Exchange an OAuth token (Google or fallback) for a Passport personal access token.
     * This endpoint supports both Google OAuth and parent app authentication.
     */
    public function exchange(Request $request): JsonResponse
    {
        try {
            // Determine token source from middleware
            $source = $request->attributes->get('oauth_source');

            if ($source === 'google') {
                // Google token was already validated by middleware
                $tokenInfo = $request->attributes->get('oauth_token_info');
                $user = $this->userResolver->resolveByEmail($tokenInfo['email']);
            } elseif ($source === 'parent_app') {
                // Parent app authentication - use authenticated user
                $user = $request->attributes->get('oauth_user');
            } else {
                return response()->json([
                    'error' => 'invalid_request',
                    'message' => 'Unable to determine authentication source.',
                ], 400);
            }

            // Issue Passport personal access token
            /** @phpstan-ignore-next-line */
            $passportToken = $user->createToken('MCP OAuth Token')->accessToken;

            return response()->json([
                'access_token' => $passportToken,
                'token_type' => 'Bearer',
                'expires_in' => config('google-oauth.token_expires_in'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'server_error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
