<?php

namespace Impression\GooglePassportOAuth\Exceptions;

class UserNotFoundByEmailException extends GoogleOAuthException
{
    public function __construct(string $email = '')
    {
        $message = 'User with this Google email not found in the system.';
        if ($email) {
            $message .= " Email: {$email}";
        }
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorCode(): string
    {
        return 'user_not_found';
    }
}
