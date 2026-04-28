<?php

namespace Impression\GooglePassportOAuth\Exceptions;

class GoogleApiException extends GoogleOAuthException
{
    public function __construct(string $message = 'Google API is unavailable or returned an error.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 503;
    }

    public function getErrorCode(): string
    {
        return 'service_unavailable';
    }
}
