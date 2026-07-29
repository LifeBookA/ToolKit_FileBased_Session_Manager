<?php

declare(strict_types=1);

namespace Toolkit\Session\Exceptions;

/**
 * Class SessionExpiredException
 * 
 * Exception thrown when a session or key has expired.
 */
class SessionExpiredException extends SessionException
{
    /**
     * Create a new SessionExpiredException.
     *
     * @param string $key The expired key (optional)
     * @param int $code The error code
     * @param \Throwable|null $previous Previous exception if any
     */
    public function __construct(
        string $key = '',
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        $message = $key 
            ? "Session key '{$key}' has expired"
            : "Session has expired";
        
        parent::__construct($message, $code, $previous);
    }
}
