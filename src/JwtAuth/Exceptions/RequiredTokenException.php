<?php

namespace JwtAuth\Exceptions;

use Exception;
use Throwable;

class RequiredTokenException extends Exception {
    public function __construct(string $message = "Required Token", int $code = 0, Throwable|null $previous = null)
    {
        return parent::__construct($message, $code, $previous);
    }
}
