<?php

namespace Impression\GooglePassportOAuth\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;
use Impression\GooglePassportOAuth\Services\GoogleTokenValidator;
use Symfony\Component\HttpFoundation\Response;

class EnsureOAuthAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $guard = config('google-oauth.mcp_registry.parent_app_guard', 'web');

        // Check for Google OAuth token in Authorization header
        $authHeader = $request->header('Authorization');
        if ($authHeader && str_starts_with($authHeader, 'Bearer ')) {
            $googleToken = substr($authHeader, 7);

            try {
                // Validate Google token
                $tokenValidator = app(GoogleTokenValidator::class);
                $tokenInfo = $tokenValidator->validate($googleToken);

                // Attach token info to request for use in controller
                $request->attributes->set('oauth_token_info', $tokenInfo);
                $request->attributes->set('oauth_source', 'google');

                return $next($request);
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'invalid_token',
                    'message' => 'Invalid or expired Google token',
                ], 401);
            }
        }

        // Fallback: check parent app authentication
        if (auth($guard)->check()) {
            $request->attributes->set('oauth_user', auth($guard)->user());
            $request->attributes->set('oauth_source', 'parent_app');

            return $next($request);
        }

        // Not authenticated via either method
        return response()->json([
            'error' => 'unauthorized',
            'message' => 'Unauthorized. Provide a valid Google token or authenticate with the parent application.',
        ], 401);
    }
}
