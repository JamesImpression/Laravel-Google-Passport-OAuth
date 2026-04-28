<?php

namespace Impression\GooglePassportOAuth\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use Impression\GooglePassportOAuth\Exceptions\DomainNotAllowedException;
use Impression\GooglePassportOAuth\Exceptions\UserNotFoundByEmailException;
use Impression\GooglePassportOAuth\Services\UserSyncResolver;
use Impression\GooglePassportOAuth\Tests\TestCase;

class UserSyncResolverTest extends TestCase
{
    /** @test */
    public function it_resolves_user_by_email(): void
    {
        $mockUser = $this->createMockUser('user@example.com');
        $resolver = new UserSyncResolver(
            $this->getUserModelClass(),
            ['email' => 'email', 'google_id' => 'google_id'],
        );

        $this->mock($this->getUserModelClass(), function ($mock) use ($mockUser) {
            $mock->shouldReceive('where')
                ->with('email', 'user@example.com')
                ->andReturnSelf();
            $mock->shouldReceive('first')
                ->andReturn($mockUser);
        });

        $user = $resolver->resolveByEmail('user@example.com');

        $this->assertEquals('user@example.com', $user->email);
    }

    /** @test */
    public function it_throws_user_not_found_exception_when_user_does_not_exist(): void
    {
        $resolver = new UserSyncResolver(
            $this->getUserModelClass(),
            ['email' => 'email', 'google_id' => 'google_id'],
        );

        $this->mock($this->getUserModelClass(), function ($mock) {
            $mock->shouldReceive('where')
                ->with('email', 'unknown@example.com')
                ->andReturnSelf();
            $mock->shouldReceive('first')
                ->andReturn(null);
        });

        $this->expectException(UserNotFoundByEmailException::class);

        $resolver->resolveByEmail('unknown@example.com');
    }

    /** @test */
    public function it_respects_domain_whitelist_when_allowed(): void
    {
        $mockUser = $this->createMockUser('user@company.com');
        $resolver = new UserSyncResolver(
            $this->getUserModelClass(),
            ['email' => 'email', 'google_id' => 'google_id'],
            ['company.com', 'partner.com'],
        );

        $this->mock($this->getUserModelClass(), function ($mock) use ($mockUser) {
            $mock->shouldReceive('where')
                ->with('email', 'user@company.com')
                ->andReturnSelf();
            $mock->shouldReceive('first')
                ->andReturn($mockUser);
        });

        $user = $resolver->resolveByEmail('user@company.com');

        $this->assertEquals('user@company.com', $user->email);
    }

    /** @test */
    public function it_throws_domain_not_allowed_exception_when_domain_not_whitelisted(): void
    {
        $resolver = new UserSyncResolver(
            $this->getUserModelClass(),
            ['email' => 'email', 'google_id' => 'google_id'],
            ['company.com', 'partner.com'],
        );

        $this->expectException(DomainNotAllowedException::class);

        $resolver->resolveByEmail('user@notallowed.com');
    }

    /** @test */
    public function it_allows_any_domain_when_whitelist_is_null(): void
    {
        $mockUser = $this->createMockUser('user@anydomain.com');
        $resolver = new UserSyncResolver(
            $this->getUserModelClass(),
            ['email' => 'email', 'google_id' => 'google_id'],
            null,
        );

        $this->mock($this->getUserModelClass(), function ($mock) use ($mockUser) {
            $mock->shouldReceive('where')
                ->with('email', 'user@anydomain.com')
                ->andReturnSelf();
            $mock->shouldReceive('first')
                ->andReturn($mockUser);
        });

        $user = $resolver->resolveByEmail('user@anydomain.com');

        $this->assertEquals('user@anydomain.com', $user->email);
    }

    /** @test */
    public function it_uses_custom_column_mapping(): void
    {
        $resolver = new UserSyncResolver(
            $this->getUserModelClass(),
            ['email' => 'user_email', 'google_id' => 'external_id'],
            null,
        );

        $this->mock($this->getUserModelClass(), function ($mock) {
            $mock->shouldReceive('where')
                ->with('user_email', 'user@example.com')
                ->andReturnSelf();
            $mock->shouldReceive('first')
                ->andReturn(null);
        });

        $this->expectException(UserNotFoundByEmailException::class);

        $resolver->resolveByEmail('user@example.com');
    }

    private function getUserModelClass(): string
    {
        return 'App\Models\User';
    }

    private function createMockUser(string $email): Model
    {
        $user = new class extends Model
        {
            protected $fillable = ['email'];
        };

        $user->email = $email;

        return $user;
    }
}
