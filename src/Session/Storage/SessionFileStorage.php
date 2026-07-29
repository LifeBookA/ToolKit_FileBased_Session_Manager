<?php

declare(strict_types=1);

namespace Toolkit\Session\Storage;

use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Exceptions\SessionException;

/**
 * Class SessionFileStorage
 * 
 * Manages session file storage operations.
 */
class SessionFileStorage
{
    /**
     * @var SessionLockManager Lock manager instance
     */
    private SessionLockManager $lockManager;

    /**
     * Create a new SessionFileStorage instance.
     *
     * @param SessionLockManager|null $lockManager Lock manager instance
     */
    public function __construct(?SessionLockManager $lockManager = null)
    {
        $this->lockManager = $lockManager ?? new SessionLockManager();
        $this->ensureStorageDirExists();
    }

    /**
     * Ensure the storage directory exists.
     *
     * @return void
     * @throws SessionException If directory cannot be created
     */
    private function ensureStorageDirExists(): void
    {
        $dir = SessionConfig::getStorageDir();

        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                throw new SessionException("Cannot create storage directory: {$dir}");
            }
        }
    }

    /**
     * Get the file path for a session ID.
     *
     * @param string $sessionId Session ID
     * @return string Full file path
     */
    public function getFilePath(string $sessionId): string
    {
        return SessionConfig::getStorageDir() . DIRECTORY_SEPARATOR . 'sess_' . $sessionId . '.json';
    }

    /**
     * Check if a session file exists.
     *
     * @param string $sessionId Session ID
     * @return bool True if exists
     */
    public function exists(string $sessionId): bool
    {
        return file_exists($this->getFilePath($sessionId));
    }

    /**
     * Read session data from file.
     *
     * @param string $sessionId Session ID
     * @return array|null Decoded session data or null if not found
     * @throws SessionException If read fails
     */
    public function read(string $sessionId): ?array
    {
        $filePath = $this->getFilePath($sessionId);

        if (!file_exists($filePath)) {
            return null;
        }

        $attempts = SessionConfig::getLockRetryAttempts();
        $delay = SessionConfig::getLockRetryDelay();

        return $this->lockManager->retry(function () use ($filePath) {
            $handle = $this->lockManager->lockRead($filePath);
            
            try {
                $content = stream_get_contents($handle);
                if ($content === false || $content === '') {
                    return null;
                }

                $decoded = json_decode($content, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new SessionException("Invalid JSON in session file: " . json_last_error_msg());
                }

                return $decoded;
            } finally {
                $this->lockManager->unlock($handle);
            }
        }, $attempts, $delay);
    }

    /**
     * Write session data to file.
     *
     * @param string $sessionId Session ID
     * @param array $data Session data
     * @return void
     * @throws SessionException If write fails
     */
    public function write(string $sessionId, array $data): void
    {
        $filePath = $this->getFilePath($sessionId);
        $this->ensureStorageDirExists();

        $encoded = json_encode($data, JSON_PRETTY_PRINT);
        if ($encoded === false) {
            throw new SessionException("Failed to encode session data: " . json_last_error_msg());
        }

        $attempts = SessionConfig::getLockRetryAttempts();
        $delay = SessionConfig::getLockRetryDelay();

        $this->lockManager->retry(function () use ($filePath, $encoded) {
            $handle = $this->lockManager->lockWrite($filePath);
            
            try {
                // Truncate and write
                ftruncate($handle, 0);
                rewind($handle);
                
                if (fwrite($handle, $encoded) === false) {
                    throw new SessionException("Failed to write session data");
                }

                fflush($handle);
            } finally {
                $this->lockManager->unlock($handle);
            }
        }, $attempts, $delay);
    }

    /**
     * Delete a session file.
     *
     * @param string $sessionId Session ID
     * @return bool True if deleted, false if not found
     */
    public function delete(string $sessionId): bool
    {
        $filePath = $this->getFilePath($sessionId);

        if (!file_exists($filePath)) {
            return false;
        }

        return unlink($filePath);
    }
}
