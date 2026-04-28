<?php

namespace Impression\GooglePassportOAuth\Exceptions;

class PassportNotConfiguredException extends GoogleOAuthException
{
    public function __construct(string $message = 'Passport is not properly configured in this application.')
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 500;
    }

    public function getErrorCode(): string
    {
        return 'passport_not_configured';
    }
}
