<?php

namespace Impression\GooglePassportOAuth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Impression\GooglePassportOAuth\Models\MCPOAuthConnection;

class MCPConfirmController extends Controller
{
    /**
     * Show the MCP OAuth connection confirmation page.
     * Displays existing connections and prompts for new metadata.
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->attributes->get('oauth_user');

        if (! $user) {
            return response()->json([
                'error' => 'unauthorized',
                'message' => 'User not authenticated.',
            ], 401);
        }

        // Fetch existing MCP OAuth connections for this user
        $connections = MCPOAuthConnection::where('user_id', $user->id)->get();

        return response()->json([
            'message' => 'Confirm MCP OAuth connection registration',
            'issuer_url' => config('google-oauth.mcp_registry.issuer_url'),
            'discovery_endpoint' => config('google-oauth.mcp_registry.discovery_endpoint'),
            'existing_connections' => $connections->map(fn (MCPOAuthConnection $conn) => [
                'id' => $conn->id,
                'name' => $conn->connection_name,
                'authorization_server_url' => $conn->authorization_server_url,
                'callback_url' => $conn->callback_url,
                'status' => $conn->status,
            ]),
        ]);
    }
}
