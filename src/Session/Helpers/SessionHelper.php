<?php

declare(strict_types=1);

namespace Toolkit\Session\Helpers;

/**
 * Class SessionHelper
 * 
 * Helper functions for session management.
 */
class SessionHelper
{
    /**
     * Generate a unique session ID.
     *
     * @return string A 64-character hexadecimal session ID
     */
    public static function generateSessionId(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Validate a session ID format.
     *
     * @param string $id The session ID to validate
     * @return bool True if valid, false otherwise
     */
    public static function validateSessionId(string $id): bool
    {
        return (bool) preg_match('/^[a-f0-9]{64}$/', $id);
    }
}
