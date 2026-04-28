<?php

namespace Impression\GooglePassportOAuth\Exceptions;

class TokenExpiredException extends GoogleOAuthException
{
    public function __construct(string $message = 'The Google token has expired and cannot be refreshed.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorCode(): string
    {
        return 'token_expired';
    }
}
