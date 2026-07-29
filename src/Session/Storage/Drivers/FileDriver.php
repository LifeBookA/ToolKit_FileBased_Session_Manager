<?php

namespace Toolkit\Session\Storage\Drivers;

use Toolkit\Session\Contracts\StorageDriverInterface;
use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Storage\SessionLockManager;
use Toolkit\Session\Encryption\SessionDecryptor;
use Toolkit\Session\Encryption\SessionEncryptor;
use Toolkit\Session\Exceptions\SessionException;

/**
 * Class FileDriver
 *
 * File-based storage driver (refactored from SessionFileStorage).
 *
 * @package Toolkit\Session\Storage\Drivers
 */
class FileDriver implements StorageDriverInterface
{
    private string $storageDir;
    private SessionLockManager $lockManager;
    private SessionEncryptor $encryptor;
    private SessionDecryptor $decryptor;

    public function __construct()
    {
        $this->storageDir = SessionConfig::getStorageDir();
        $this->lockManager = new SessionLockManager();
        $this->encryptor = new SessionEncryptor();
        $this->decryptor = new SessionDecryptor();

        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0755, true);
        }
    }

    /**
     * Get file path for a session ID.
     */
    private function getFilePath(string $sessionId): string
    {
        return $this->storageDir . DIRECTORY_SEPARATOR . 'sess_' . $sessionId . '.json';
    }

    /**
     * Read session data.
     */
    public function read(string $sessionId): ?array
    {
        $filePath = $this->getFilePath($sessionId);
        
        if (!file_exists($filePath)) {
            return null;
        }

        try {
            $handle = $this->lockManager->lockRead($filePath);
            $content = fread($handle, filesize($filePath) ?: 0);
            $this->lockManager->unlock($handle);

            if (empty($content)) {
                return null;
            }

            $decrypted = $this->decryptor->decrypt($content);
            return json_decode($decrypted, true);
        } catch (\Exception $e) {
            throw new SessionException("Failed to read session: " . $e->getMessage());
        }
    }

    /**
     * Write session data.
     */
    public function write(string $sessionId, array $data): void
    {
        $filePath = $this->getFilePath($sessionId);
        $encoded = json_encode($data);
        $encrypted = $this->encryptor->encrypt($encoded);

        try {
            $handle = $this->lockManager->lockWrite($filePath);
            ftruncate($handle, 0);
            fwrite($handle, $encrypted);
            fflush($handle);
            $this->lockManager->unlock($handle);
        } catch (\Exception $e) {
            throw new SessionException("Failed to write session: " . $e->getMessage());
        }
    }

    /**
     * Delete a session.
     */
    public function delete(string $sessionId): bool
    {
        $filePath = $this->getFilePath($sessionId);
        
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        
        return false;
    }

    /**
     * Check if session exists.
     */
    public function exists(string $sessionId): bool
    {
        return file_exists($this->getFilePath($sessionId));
    }

    /**
     * Get all session IDs.
     */
    public function keys(): array
    {
        $files = glob($this->storageDir . DIRECTORY_SEPARATOR . 'sess_*.json');
        if ($files === false) {
            return [];
        }

        return array_map(function ($file) {
            return str_replace(['sess_', '.json'], '', basename($file));
        }, $files);
    }

    /**
     * Flush all sessions.
     */
    public function flush(): void
    {
        $keys = $this->keys();
        foreach ($keys as $id) {
            $this->delete($id);
        }
    }
}
