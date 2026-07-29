<?php

namespace Toolkit\Session\Security;

use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Exceptions\SessionException;

/**
 * Class SessionSigner
 *
 * Provides HMAC signing for session data integrity verification.
 * Ensures that session data has not been tampered with.
 *
 * @package Toolkit\Session\Security
 */
class SessionSigner
{
    /**
     * Generate an HMAC signature for the given data.
     *
     * @param string $data The data to sign.
     * @return string The hexadecimal HMAC signature.
     * @throws SessionException If HMAC extension is not available.
     */
    public function sign(string $data): string
    {
        if (!function_exists('hash_hmac')) {
            throw new SessionException('HMAC extension is not available.');
        }

        $key = SessionConfig::getEncryptionKey();
        // Use a specific salt for signing to differentiate from encryption key usage if desired
        $signingKey = hash('sha256', $key . '_session_signature_salt');

        return hash_hmac('sha256', $data, $signingKey);
    }

    /**
     * Verify the HMAC signature against the data.
     *
     * @param string $data The original data.
     * @param string $signature The provided signature.
     * @return bool True if valid, false otherwise.
     * @throws SessionException If HMAC extension is not available.
     */
    public function verify(string $data, string $signature): bool
    {
        if (!function_exists('hash_hmac')) {
            throw new SessionException('HMAC extension is not available.');
        }

        $expectedSignature = $this->sign($data);
        return hash_equals($expectedSignature, $signature);
    }
}
