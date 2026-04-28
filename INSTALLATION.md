# Installation Guide

Complete step-by-step guide to install and configure Laravel Google Passport OAuth in your Laravel application.

## Prerequisites

- PHP 8.0+
- Laravel 10+
- Laravel Passport 12+
- Composer

## Step-by-Step Installation

### 1. Install the Package

```bash
composer require impression/laravel-google-passport-oauth
```

### 2. Publish Configuration

Publish the package configuration file:

```bash
php artisan vendor:publish --provider="Impression\GooglePassportOAuth\GoogleOAuthServiceProvider" --tag="google-oauth-config"
```

This creates `config/google-oauth.php`.

### 3. Configure Environment Variables

Add to your `.env` file:

```env
# Google OAuth Credentials (from https://console.cloud.google.com)
GOOGLE_OAUTH_CLIENT_ID=YOUR_GOOGLE_CLIENT_ID
GOOGLE_OAUTH_CLIENT_SECRET=YOUR_GOOGLE_CLIENT_SECRET

# Optional: Customize user model
GOOGLE_OAUTH_USER_MODEL=App\Models\User

# Optional: Customize column names if your table differs
GOOGLE_OAUTH_EMAIL_COLUMN=email
GOOGLE_OAUTH_GOOGLE_ID_COLUMN=google_id

# Optional: Restrict to specific email domains (comma-separated)
GOOGLE_OAUTH_DOMAIN_WHITELIST=company.com,partner.com
```

### 4. Prepare Your Users Table

Ensure your users table has an email column (required for authentication):

```bash
php artisan make:migration add_google_id_to_users_table
```

Edit the generated migration:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Optional: store Google user ID
            $table->string('google_id')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id']);
        });
    }
};
```

Run the migration:

```bash
php artisan migrate
```

### 5. Create Your First Test User

```php
php artisan tinker

>>> use App\Models\User;
>>> User::create([
    'name' => 'Test User',
    'email' => 'test@company.com',
    'password' => bcrypt('temporary-password-can-be-dummy'),
]);
```

### 6. Test the Endpoint

```bash
# Start your app
php artisan serve

# In another terminal, test the OAuth endpoint
curl -X POST http://localhost:8000/oauth/google-token \
  -H "Content-Type: application/json" \
  -d '{
    "access_token": "invalid-token-for-testing"
  }'

# Should return 401 with error response
```

### 7. Verify Installation

Run the package tests:

```bash
vendor/bin/phpunit vendor/impression/laravel-google-passport-oauth/tests/
```

All 18 tests should pass.

## Multi-App Configuration

### MCP Server Setup

In your MCP server's `.env`:

```env
GOOGLE_OAUTH_CLIENT_ID=mcp-server-client-id
GOOGLE_OAUTH_CLIENT_SECRET=mcp-server-client-secret
GOOGLE_OAUTH_DOMAIN_WHITELIST=company.com
```

### Internal Portal Setup

In your internal portal's `.env`:

```env
GOOGLE_OAUTH_CLIENT_ID=internal-app-client-id
GOOGLE_OAUTH_CLIENT_SECRET=internal-app-client-secret
GOOGLE_OAUTH_EMAIL_COLUMN=work_email
GOOGLE_OAUTH_DOMAIN_WHITELIST=company.com,internal.company.com
```

### Partner Portal Setup

In your partner portal's `.env`:

```env
GOOGLE_OAUTH_CLIENT_ID=partner-app-client-id
GOOGLE_OAUTH_CLIENT_SECRET=partner-app-client-secret
GOOGLE_OAUTH_DOMAIN_WHITELIST=partner1.com,partner2.com
```

## Troubleshooting Installation

### "Class not found" errors

Clear autoloader:

```bash
composer dump-autoload
```

### Route not found (404 on `/oauth/google-token`)

Ensure Laravel Passport is installed:

```bash
php artisan passport:install
```

### "GOOGLE_OAUTH_CLIENT_ID not found"

1. Verify `.env` file has the variables
2. Clear config cache: `php artisan config:clear`
3. Restart your application

### Tests failing after installation

1. Install dev dependencies: `composer install --dev`
2. Clear bootstrap cache: `php artisan cache:clear`
3. Run tests: `vendor/bin/phpunit`

## Next Steps

1. **Pre-provision users** — Add users to your database before they authenticate
2. **Integrate with frontend** — Have your frontend obtain Google OAuth tokens and send to `/oauth/google-token`
3. **Secure endpoints** — Use Passport middleware to protect your API routes:

```php
Route::middleware('auth:api')->group(function () {
    Route::get('/protected', function () {
        return auth()->user();
    });
});
```

4. **Monitor authentication** — Log successful/failed authentication attempts

5. **Test end-to-end** — Test the full flow in your development environment

## Uninstallation

If you need to remove the package:

```bash
composer remove impression/laravel-google-passport-oauth

# Optional: Remove database column
php artisan migrate:rollback
```

## Support

For installation issues:

1. Check the README.md for detailed configuration options
2. Review error messages in `storage/logs/laravel.log`
3. Run quality checks: `vendor/bin/phpstan analyse src`
4. Run tests: `vendor/bin/phpunit`
