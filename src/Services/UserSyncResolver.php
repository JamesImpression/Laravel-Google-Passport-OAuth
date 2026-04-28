<?php

namespace Impression\GooglePassportOAuth\Services;

use Illuminate\Database\Eloquent\Model;
use Impression\GooglePassportOAuth\Exceptions\DomainNotAllowedException;
use Impression\GooglePassportOAuth\Exceptions\UserNotFoundByEmailException;

class UserSyncResolver
{
    public function __construct(
        private string $userModel,
        private array $columnMapping,
        private ?array $domainWhitelist = null,
    ) {}

    /**
     * Resolve a user by email, with optional domain whitelist check.
     *
     * @param  string  $googleEmail  The email from Google token
     * @return Model The user model instance
     *
     * @throws DomainNotAllowedException
     * @throws UserNotFoundByEmailException
     */
    public function resolveByEmail(string $googleEmail): Model
    {
        $this->validateDomain($googleEmail);

        $emailColumn = $this->columnMapping['email'];

        /** @var Model $userModel */
        $userModel = app($this->userModel);
        /** @var Model|null $user */
        /** @phpstan-ignore-next-line */
        $user = $userModel->where($emailColumn, $googleEmail)->first();

        if (! $user) {
            throw new UserNotFoundByEmailException($googleEmail);
        }

        return $user;
    }

    /**
     * Validate email domain against whitelist if configured.
     *
     * @throws DomainNotAllowedException
     */
    private function validateDomain(string $email): void
    {
        if (! $this->domainWhitelist) {
            return;
        }

        $domain = $this->extractDomain($email);

        if (! in_array($domain, $this->domainWhitelist, true)) {
            throw new DomainNotAllowedException($domain, $this->domainWhitelist);
        }
    }

    /**
     * Extract domain from email address.
     */
    private function extractDomain(string $email): string
    {
        $parts = explode('@', $email);

        return $parts[1] ?? '';
    }
}
