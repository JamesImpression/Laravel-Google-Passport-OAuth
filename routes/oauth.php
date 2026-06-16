<?php

use Illuminate\Support\Facades\Route;
use Impression\GooglePassportOAuth\Http\Controllers\GoogleTokenController;
use Impression\GooglePassportOAuth\Http\Controllers\MCPTokenController;
use Impression\GooglePassportOAuth\Http\Controllers\MCPConfirmController;
use Impression\GooglePassportOAuth\Http\Controllers\MCPConnectionController;
use Impression\GooglePassportOAuth\Http\Middleware\EnsureOAuthAuthenticated;

/*
|--------------------------------------------------------------------------
| Google OAuth Routes
|--------------------------------------------------------------------------
|
| Routes for Google OAuth token exchange and MCP OAuth 2.1 registry integration.
|
*/

// Google OAuth token exchange (existing endpoint)
Route::post('/oauth/google-token', [GoogleTokenController::class, 'exchange'])
    ->name('oauth.google-token')
    ->middleware('throttle:60,1'); // Rate limit: 60 requests per minute

// MCP OAuth 2.1 endpoints (new)
Route::middleware(['throttle:60,1', EnsureOAuthAuthenticated::class])->group(function () {
    // Exchange Google token or fallback parent app auth for Passport token
    Route::post('/oauth/mcp/token', [MCPTokenController::class, 'exchange'])
        ->name('mcp.token.exchange');

    // Show confirmation page with existing connections
    Route::get('/oauth/mcp/confirm', [MCPConfirmController::class, 'show'])
        ->name('mcp.confirm');

    // Register new MCP OAuth 2.1 connection
    Route::post('/oauth/mcp/connections', [MCPConnectionController::class, 'store'])
        ->name('mcp.connections.store');
});

