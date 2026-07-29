<?php

declare(strict_types=1);

namespace Toolkit\Session\Encryption;

use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Exceptions\SessionException;

/**
 * Class SessionEncryptor
 * 
 * Encrypts session data.
 */
class SessionEncryptor
{
    /**
     * Encrypt data using configured method.
     *
     * @param string $data Data to encrypt
     * @return string Encrypted data (base64 encoded)
     * @throws SessionException If encryption fails
     */
    public function encrypt(string $data): string
    {
        $method = SessionConfig::getEncryptionMethod();
        $key = SessionConfig::getEncryptionKey();

        if ($method === 'openssl' && extension_loaded('openssl')) {
            return $this->encryptOpenSsl($data, $key);
        }

        return $this->encryptXor($data, $key);
    }

    /**
     * Encrypt using XOR cipher.
     *
     * @param string $data Data to encrypt
     * @param string $key Encryption key
     * @return string Base64 encoded encrypted data
     */
    private function encryptXor(string $data, string $key): string
    {
        $result = '';
        $keyLength = strlen($key);

        for ($i = 0; $i < strlen($data); $i++) {
            $result .= chr(ord($data[$i]) ^ ord($key[$i % $keyLength]));
        }

        return base64_encode($result);
    }

    /**
     * Encrypt using OpenSSL AES-256-CBC.
     *
     * @param string $data Data to encrypt
     * @param string $key Encryption key
     * @return string Base64 encoded encrypted data with IV prepended
     * @throws SessionException If encryption fails
     */
    private function encryptOpenSsl(string $data, string $key): string
    {
        $ivLength = openssl_cipher_iv_length('AES-256-CBC');
        if ($ivLength === false || $ivLength <= 0) {
            throw new SessionException("Invalid IV length for AES-256-CBC");
        }

        $iv = random_bytes($ivLength);
        
        // Derive a 32-byte key from the provided key
        $derivedKey = hash('sha256', $key, true);

        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $iv);

        if ($encrypted === false) {
            throw new SessionException("OpenSSL encryption failed: " . openssl_error_string());
        }

        return base64_encode($iv . $encrypted);
    }
}
