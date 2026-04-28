# Changelog

All notable changes to Laravel Google Passport OAuth are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2024-04-27

### Added

- Initial release of Laravel Google Passport OAuth package
- Google OAuth token validation via Google tokeninfo endpoint
- Server-side token refresh with refresh_token support
- User lookup by email with optional domain whitelist
- Passport personal access token issuance
- Rate limiting on `/oauth/google-token` endpoint (60 requests/minute)
- Configurable per-application (column mapping, domain whitelist, user model)
- No auto-user-creation (user pre-provisioning required)
- Comprehensive error handling with specific HTTP status codes:
  - `400` Bad Request (validation errors)
  - `401` Unauthorized (invalid/expired token, user not found, domain not allowed)
  - `503` Service Unavailable (Google API errors)
- Full test suite (18 passing tests):
  - 6 unit tests for GoogleTokenValidator
  - 6 unit tests for UserSyncResolver
  - 8 feature tests for GoogleTokenController
  - 3 integration tests
- Code quality tools:
  - Laravel Pint for PSR-12 code style
  - PHPStan level 5 static analysis
  - 100% passing tests and quality gates
- Comprehensive documentation:
  - README with full feature list and usage examples
  - INSTALLATION guide with step-by-step setup
  - CHANGELOG (this file)
  - API reference with exception documentation

### Services

#### GoogleTokenValidator

- Validates Google OAuth access tokens using Google's tokeninfo endpoint
- Handles token refresh when token is expired and refresh_token provided
- Returns structured token information (email, google_id, expires_at)
- Throws specific exceptions for different failure modes

#### UserSyncResolver

- Looks up users by email address
- Enforces optional domain whitelist
- Supports custom column mapping (email, google_id columns)
- Pre-provisioning only (no auto-creation)

#### GoogleTokenController

- `POST /oauth/google-token` endpoint
- Validates input (access_token required, refresh_token optional)
- Coordinates token validation and user lookup
- Issues Passport personal access tokens on success
- Returns structured JSON responses with appropriate HTTP status codes

### Exceptions

- `GoogleOAuthException` (base class)
- `InvalidTokenException` (401)
- `TokenExpiredException` (401)
- `RefreshFailedException` (401)
- `GoogleApiException` (503)
- `UserNotFoundByEmailException` (401)
- `DomainNotAllowedException` (401)
- `PassportNotConfiguredException` (500)

### Configuration

- `google-oauth.php` configuration file
- Environment variable support for all configuration options
- Per-application customization support
- Sensible defaults for Laravel standard schema

### Routes

- `POST /oauth/google-token` — Exchange Google token for Passport token

### Middleware

- Rate limiting middleware (60 requests/minute)

## [Unreleased]

### Planned for Future Releases

- Admin panel for user provisioning
- Audit logging for authentication events
- Multi-factor authentication support
- Token revocation endpoint
- Scope-based Passport token configuration
- Support for additional identity providers (GitHub, Microsoft, etc.)
- GraphQL API support
- WebAuthn support
- Session-based authentication alternative to token-based
