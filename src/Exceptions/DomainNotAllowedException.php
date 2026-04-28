<?php

namespace Impression\GooglePassportOAuth\Exceptions;

class DomainNotAllowedException extends GoogleOAuthException
{
    public function __construct(string $domain = '', array $allowedDomains = [])
    {
        $message = 'The email domain is not allowed.';
        if ($domain) {
            $message .= " Domain: {$domain}";
        }
        if (! empty($allowedDomains)) {
            $message .= ' Allowed domains: '.implode(', ', $allowedDomains);
        }
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorCode(): string
    {
        return 'domain_not_allowed';
    }
}
