<?php

declare(strict_types=1);

namespace Toolkit\Session\Encryption;

use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Exceptions\SessionException;

/**
 * Class SessionDecryptor
 * 
 * Decrypts session data.
 */
class SessionDecryptor
{
    /**
     * Decrypt data using configured method.
     *
     * @param string $encrypted Base64 encoded encrypted data
     * @return string Decrypted data
     * @throws SessionException If decryption fails
     */
    public function decrypt(string $encrypted): string
    {
        $method = SessionConfig::getEncryptionMethod();
        $key = SessionConfig::getEncryptionKey();

        if ($method === 'openssl' && extension_loaded('openssl')) {
            return $this->decryptOpenSsl($encrypted, $key);
        }

        return $this->decryptXor($encrypted, $key);
    }

    /**
     * Decrypt using XOR cipher.
     *
     * @param string $encrypted Base64 encoded encrypted data
     * @param string $key Encryption key
     * @return string Decrypted data
     */
    private function decryptXor(string $encrypted, string $key): string
    {
        $data = base64_decode($encrypted, true);
        if ($data === false) {
            throw new SessionException("Invalid base64 encoded data");
        }

        $result = '';
        $keyLength = strlen($key);

        for ($i = 0; $i < strlen($data); $i++) {
            $result .= chr(ord($data[$i]) ^ ord($key[$i % $keyLength]));
        }

        return $result;
    }

    /**
     * Decrypt using OpenSSL AES-256-CBC.
     *
     * @param string $encrypted Base64 encoded encrypted data with IV prepended
     * @param string $key Encryption key
     * @return string Decrypted data
     * @throws SessionException If decryption fails
     */
    private function decryptOpenSsl(string $encrypted, string $key): string
    {
        $data = base64_decode($encrypted, true);
        if ($data === false) {
            throw new SessionException("Invalid base64 encoded data");
        }

        $ivLength = openssl_cipher_iv_length('AES-256-CBC');
        if ($ivLength === false || $ivLength <= 0) {
            throw new SessionException("Invalid IV length for AES-256-CBC");
        }

        if (strlen($data) < $ivLength) {
            throw new SessionException("Encrypted data too short");
        }

        $iv = substr($data, 0, $ivLength);
        $ciphertext = substr($data, $ivLength);

        // Derive a 32-byte key from the provided key
        $derivedKey = hash('sha256', $key, true);

        $decrypted = openssl_decrypt($ciphertext, 'AES-256-CBC', $derivedKey, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            throw new SessionException("OpenSSL decryption failed: " . openssl_error_string());
        }

        return $decrypted;
    }
}
