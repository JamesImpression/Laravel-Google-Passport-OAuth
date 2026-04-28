<?php

namespace Impression\GooglePassportOAuth\Exceptions;

class RefreshFailedException extends GoogleOAuthException
{
    public function __construct(string $message = 'Failed to refresh the Google token.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorCode(): string
    {
        return 'refresh_failed';
    }
}
