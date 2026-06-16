<?php

namespace Impression\GooglePassportOAuth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Impression\GooglePassportOAuth\Http\Requests\StoreMCPOAuthConnectionRequest;
use Impression\GooglePassportOAuth\Models\MCPOAuthConnection;

class MCPConnectionController extends Controller
{
    /**
     * Store a new MCP OAuth 2.1 connection for the authenticated org.
     */
    public function store(StoreMCPOAuthConnectionRequest $request): JsonResponse
    {
        $user = $request->attributes->get('oauth_user');

        if (! $user) {
            return response()->json([
                'error' => 'unauthorized',
                'message' => 'User not authenticated.',
            ], 401);
        }

        $validated = $request->validated();

        // Encrypt the client secret if provided
        if (isset($validated['oauth_client_secret']) && $validated['oauth_client_secret']) {
            $validated['oauth_client_secret'] = encrypt($validated['oauth_client_secret']);
        }

        // Create the MCP OAuth connection
        $connection = MCPOAuthConnection::create([
            'user_id' => $user->id,
            'connection_name' => $validated['connection_name'],
            'protected_resource_metadata' => $validated['protected_resource_metadata'] ?? null,
            'authorization_server_url' => $validated['authorization_server_url'],
            'callback_url' => $validated['callback_url'],
            'oauth_client_id' => $validated['oauth_client_id'] ?? null,
            'oauth_client_secret' => $validated['oauth_client_secret'] ?? null,
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'MCP OAuth connection registered successfully',
            'connection' => [
                'id' => $connection->id,
                'name' => $connection->connection_name,
                'authorization_server_url' => $connection->authorization_server_url,
                'callback_url' => $connection->callback_url,
                'status' => $connection->status,
            ],
            'issuer_url' => config('google-oauth.mcp_registry.issuer_url'),
            'discovery_endpoint' => config('google-oauth.mcp_registry.discovery_endpoint'),
        ], 201);
    }
}
