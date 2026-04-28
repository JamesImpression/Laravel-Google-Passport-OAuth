<?php

namespace Impression\GooglePassportOAuth\Exceptions;

class InvalidTokenException extends GoogleOAuthException
{
    public function __construct(string $message = 'The provided token is invalid or tampered with.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorCode(): string
    {
        return 'invalid_grant';
    }
}
