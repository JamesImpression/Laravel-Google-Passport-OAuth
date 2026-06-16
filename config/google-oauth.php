<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Google OAuth Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Google OAuth token validation and Passport token issuance.
    |
    */

    'google_client_id' => env('GOOGLE_CLIENT_ID'),
    'google_client_secret' => env('GOOGLE_CLIENT_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | The User model class to query for existing users by email.
    |
    */
    'user_model' => env('GOOGLE_OAUTH_USER_MODEL', \App\Models\User::class),

    /*
    |--------------------------------------------------------------------------
    | Column Mapping
    |--------------------------------------------------------------------------
    |
    | Customize which columns store Google ID and email on the User model.
    | Allows each app to use different column names if needed.
    |
    */
    'column_mapping' => [
        'google_id' => env('GOOGLE_OAUTH_GOOGLE_ID_COLUMN', 'google_id'),
        'email' => env('GOOGLE_OAUTH_EMAIL_COLUMN', 'email'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Email Domain Whitelist
    |--------------------------------------------------------------------------
    |
    | Optional: restrict Google authentication to specific email domains.
    | If null, any Google account is allowed.
    |
    | Example: ['your-company.com', 'partner.com']
    |
    */
    'domain_whitelist' => env('GOOGLE_OAUTH_DOMAIN_WHITELIST')
        ? explode(',', env('GOOGLE_OAUTH_DOMAIN_WHITELIST'))
        : null,

    /*
     |--------------------------------------------------------------------------
     | Passport Token Expiry
     |--------------------------------------------------------------------------
     |
     | Lifetime of issued Passport tokens in seconds.
     |
     */
    'token_expires_in' => env('GOOGLE_OAUTH_TOKEN_EXPIRES_IN', 31536000), // 1 year

    /*
    |--------------------------------------------------------------------------
    | MCP OAuth 2.1 Registry Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for OAuth 2.1 MCP HTTP registry integration.
    | Allows organizations to register OAuth metadata for Alexis discovery.
    |
    */
    'mcp_registry' => [
        /*
        |----------------------------------------------------------------------
        | Parent App Guard
        |----------------------------------------------------------------------
        |
        | The authentication guard to check for parent application session.
        | When Google token is not provided, this guard is used for fallback auth.
        |
        */
        'parent_app_guard' => env('MCP_OAUTH_PARENT_GUARD', 'web'),

        /*
        |----------------------------------------------------------------------
        | Discovery Endpoint
        |----------------------------------------------------------------------
        |
        | The URL where MCP clients can discover registered OAuth metadata.
        |
        */
        'discovery_endpoint' => env('MCP_OAUTH_DISCOVERY_ENDPOINT', '/oauth/mcp/discovery'),

        /*
        |----------------------------------------------------------------------
        | Issuer URL
        |----------------------------------------------------------------------
        |
        | The base URL identifying this OAuth 2.1 provider.
        |
        */
        'issuer_url' => env('MCP_OAUTH_ISSUER_URL'),
    ],
];
