<?php

namespace Toolkit\Session\Security;

use Toolkit\Session\Config\SessionConfig;

/**
 * Class SessionIntegrity
 *
 * Provides HMAC signing and verification to ensure data integrity
 * and prevent tampering with session data.
 */
class SessionIntegrity
{
    /**
     * Generate an HMAC signature for the given data.
     *
     * @param string $data The data to sign.
     * @return string The HMAC signature in hex format.
     */
    public static function sign(string $data): string
    {
        $key = SessionConfig::getEncryptionKey();
        // Use a derived key specifically for HMAC to separate concerns
        $hmacKey = hash_hmac('sha256', 'session_integrity_key', $key, true);
        
        return hash_hmac('sha256', $data, $hmacKey);
    }

    /**
     * Verify the HMAC signature of the given data.
     *
     * @param string $data The original data.
     * @param string $signature The provided signature.
     * @return bool True if valid, false otherwise.
     */
    public static function verify(string $data, string $signature): bool
    {
        $expectedSignature = self::sign($data);
        return hash_equals($expectedSignature, $signature);
    }
}
