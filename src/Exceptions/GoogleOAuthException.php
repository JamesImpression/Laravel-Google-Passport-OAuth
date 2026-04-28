<?php

namespace Impression\GooglePassportOAuth\Exceptions;

use Exception;

abstract class GoogleOAuthException extends Exception
{
    /**
     * Get the HTTP status code for this exception.
     */
    abstract public function getStatusCode(): int;

    /**
     * Get the error code for API responses.
     */
    abstract public function getErrorCode(): string;
}
