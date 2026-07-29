<?php

declare(strict_types=1);

namespace Toolkit\Session\Storage;

use Toolkit\Session\Exceptions\SessionException;

/**
 * Class SessionLockManager
 * 
 * Manages file locking for session operations.
 */
class SessionLockManager
{
    /**
     * Acquire a shared (read) lock on a file.
     *
     * @param string $filePath Path to the file
     * @return resource File handle with lock
     * @throws SessionException If lock cannot be acquired
     */
    public function lockRead(string $filePath)
    {
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            throw new SessionException("Cannot open file for reading: {$filePath}");
        }

        if (!flock($handle, LOCK_SH)) {
            fclose($handle);
            throw new SessionException("Cannot acquire read lock on: {$filePath}");
        }

        return $handle;
    }

    /**
     * Acquire an exclusive (write) lock on a file.
     *
     * @param string $filePath Path to the file
     * @return resource File handle with lock
     * @throws SessionException If lock cannot be acquired
     */
    public function lockWrite(string $filePath)
    {
        $handle = fopen($filePath, 'c');
        if ($handle === false) {
            throw new SessionException("Cannot open file for writing: {$filePath}");
        }

        if (!flock($handle, LOCK_EX)) {
            fclose($handle);
            throw new SessionException("Cannot acquire write lock on: {$filePath}");
        }

        return $handle;
    }

    /**
     * Release a lock on a file handle.
     *
     * @param resource $handle File handle
     * @return void
     */
    public function unlock($handle): void
    {
        if (is_resource($handle)) {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * Retry an operation multiple times with delay.
     *
     * @param callable $callback The operation to retry
     * @param int $attempts Number of attempts
     * @param int $delayMs Delay between attempts in milliseconds
     * @return mixed Result of the callback
     * @throws SessionException If all attempts fail
     */
    public function retry(callable $callback, int $attempts = 5, int $delayMs = 100): mixed
    {
        $lastException = null;

        for ($i = 0; $i < $attempts; $i++) {
            try {
                return $callback();
            } catch (\Throwable $e) {
                $lastException = $e;

                if ($i < $attempts - 1) {
                    usleep($delayMs * 1000);
                }
            }
        }

        throw new SessionException(
            "Operation failed after {$attempts} attempts: " . ($lastException?->getMessage() ?? 'Unknown error'),
            0,
            $lastException
        );
    }
}
