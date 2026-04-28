# Contributing

Thank you for your interest in contributing to Laravel Google Passport OAuth! This document outlines guidelines and workflows for contributing.

## Code of Conduct

- Be respectful and inclusive
- Focus on technical merit
- Help others learn and grow

## Getting Started

### Fork and Clone

```bash
git clone https://github.com/yourusername/laravel-google-passport-oauth.git
cd laravel-google-passport-oauth
```

### Install Dependencies

```bash
composer install --dev
```

### Create a Feature Branch

```bash
git checkout -b feature/your-feature-name
```

## Development Workflow

### 1. Write Tests First (TDD)

Always write tests before implementation:

```bash
# Run tests
vendor/bin/phpunit

# Run specific test
vendor/bin/phpunit tests/Unit/GoogleTokenValidatorTest.php
```

Example test structure:

```php
/** @test */
public function it_validates_a_valid_token(): void
{
    Http::fake([
        'https://www.googleapis.com/oauth2/v3/tokeninfo' => Http::response(json_encode([
            'email' => 'user@example.com',
            'user_id' => 'google-123',
            'expires_in' => 3600,
        ]), 200),
    ]);

    $result = $this->validator->validate('valid-token');

    $this->assertEquals('user@example.com', $result['email']);
}
```

### 2. Code Style

Run Pint to fix code style automatically:

```bash
vendor/bin/pint src tests
```

Check without fixing:

```bash
vendor/bin/pint src tests --test
```

### 3. Static Analysis

Run PHPStan before pushing:

```bash
vendor/bin/phpstan analyse src
```

Target is level 5. If you need to suppress an error, document why in a comment:

```php
// The model is configurable, so PHPStan can't verify the method exists
/** @phpstan-ignore-next-line */
$result = $model->where('email', $email)->first();
```

### 4. Run Full Quality Checks

Before submitting a PR, run all checks:

```bash
# Tests
vendor/bin/phpunit

# Code style
vendor/bin/pint src tests

# Static analysis
vendor/bin/phpstan analyse src

# Optional: check complexity
vendor/bin/phpstan analyse src --level=9
```

## Adding Features

### 1. Plan Your Feature

Create an issue to discuss:
- What problem does this solve?
- How will it work?
- Are there any breaking changes?

### 2. Update Tests

Add comprehensive tests in `tests/Unit/` or `tests/Feature/`:

```php
namespace Impression\GooglePassportOAuth\Tests\Unit;

use Impression\GooglePassportOAuth\Tests\TestCase;

class MyFeatureTest extends TestCase
{
    /** @test */
    public function it_does_something_important(): void
    {
        // Arrange
        $input = 'test-data';
        
        // Act
        $result = doSomething($input);
        
        // Assert
        $this->assertEquals('expected-result', $result);
    }
}
```

### 3. Implement the Feature

Follow these patterns:

```php
// ✓ Good: Small, focused class
class MyFeature
{
    public function execute(string $input): string
    {
        return strtoupper($input);
    }
}

// ✗ Avoid: God objects with many responsibilities
class DoEverything
{
    public function validate() { }
    public function transform() { }
    public function save() { }
    public function notify() { }
}
```

### 4. Update Documentation

- Update README.md if user-facing
- Update INSTALLATION.md if setup changed
- Add comments for complex logic
- Update CHANGELOG.md in "Unreleased" section

### 5. Submit a Pull Request

Include:
- Clear description of changes
- Reference to related issue (if any)
- Test results (all tests passing)
- Quality check results (Pint, PHPStan)

Example PR description:

```
## Summary
Add support for custom token expiry configuration

## Changes
- Add `token_expires_in` config option
- Update GoogleTokenController to use configured expiry
- Add tests for custom expiry values

## Test Results
✅ All 18 tests passing
✅ Pint: 0 style issues
✅ PHPStan: 0 errors

## Breaking Changes
None
```

## Bug Fixes

### 1. Report the Issue

Include:
- Laravel version
- Package version
- Reproduction steps
- Expected vs. actual behavior

### 2. Create a Test That Fails

```php
/** @test */
public function it_handles_edge_case(): void
{
    // This test currently fails
    $this->fail('Bug: should handle edge case');
}
```

### 3. Fix the Bug

Keep the fix minimal and focused.

### 4. Verify the Test Passes

```bash
vendor/bin/phpunit tests/Unit/MyBugFixTest.php
```

### 5. Run Full Suite

```bash
vendor/bin/phpunit
vendor/bin/pint src tests --test
vendor/bin/phpstan analyse src
```

## Commit Messages

Follow conventional commits format:

```
type(scope): short description

Optional longer description explaining the change.

type: feat, fix, docs, style, refactor, test, chore
scope: feature name or component
```

Examples:

```
feat(validator): add support for custom token endpoints

fix(resolver): handle null domain whitelist correctly

docs(readme): add troubleshooting section

test(controller): add integration tests
```

## Pull Request Process

1. **Fork** the repository
2. **Create** a feature branch
3. **Make** your changes
4. **Test** thoroughly (all 18 tests passing)
5. **Check** code style (Pint clean)
6. **Verify** static analysis (PHPStan clean)
7. **Update** documentation
8. **Commit** with clear messages
9. **Push** to your fork
10. **Submit** a pull request

## Code Review Expectations

PRs will be reviewed for:

- ✅ Tests pass
- ✅ Code style follows PSR-12 (Pint)
- ✅ Static analysis passes (PHPStan level 5)
- ✅ No breaking changes without discussion
- ✅ Documentation is updated
- ✅ Commit messages are clear

## Architecture Decisions

### Why TDD?

Tests provide documentation, catch regressions, and improve design.

### Why Pint?

Consistent code style improves readability and reduces bikeshedding.

### Why PHPStan?

Static analysis catches bugs before runtime.

### Why No Auto-User-Creation?

Prevents account enumeration attacks and ensures intentional provisioning.

### Why Per-App Configuration?

Different apps have different schemas and policies.

## Questions?

- Check existing issues for similar questions
- Review documentation (README.md, INSTALLATION.md)
- Open a new issue or discussion

## License

By contributing, you agree that your contributions will be licensed under the MIT License.
