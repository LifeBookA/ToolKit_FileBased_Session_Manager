<?php

declare(strict_types=1);

namespace Toolkit\Session\Exceptions;

/**
 * Class SessionException
 * 
 * Base exception for session-related errors.
 */
class SessionException extends \Exception
{
    /**
     * Create a new SessionException.
     *
     * @param string $message The error message
     * @param int $code The error code
     * @param \Throwable|null $previous Previous exception if any
     */
    public function __construct(
        string $message = "Session error occurred",
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}
