<?php

use Illuminate\Support\Facades\Route;
use Impression\GooglePassportOAuth\Http\Controllers\GoogleTokenController;

/*
|--------------------------------------------------------------------------
| Google OAuth Routes
|--------------------------------------------------------------------------
|
| Routes for Google OAuth token exchange.
|
*/

Route::post('/oauth/google-token', [GoogleTokenController::class, 'exchange'])
    ->name('oauth.google-token')
    ->middleware('throttle:60,1'); // Rate limit: 60 requests per minute
