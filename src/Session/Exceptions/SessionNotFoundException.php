<?php

declare(strict_types=1);

namespace Toolkit\Session\Exceptions;

/**
 * Class SessionNotFoundException
 * 
 * Exception thrown when a session or key is not found.
 */
class SessionNotFoundException extends SessionException
{
    /**
     * Create a new SessionNotFoundException.
     *
     * @param string $key The missing key (optional)
     * @param int $code The error code
     * @param \Throwable|null $previous Previous exception if any
     */
    public function __construct(
        string $key = '',
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        $message = $key 
            ? "Session key '{$key}' not found"
            : "Session not found";
        
        parent::__construct($message, $code, $previous);
    }
}
