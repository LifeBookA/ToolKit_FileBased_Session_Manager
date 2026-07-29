<?php

namespace Toolkit\Session\Storage\Drivers;

use Toolkit\Session\Contracts\StorageDriverInterface;

/**
 * Class MemoryDriver
 *
 * In-memory storage driver for testing and development.
 * Data is lost on script termination.
 *
 * @package Toolkit\Session\Storage\Drivers
 */
class MemoryDriver implements StorageDriverInterface
{
    /**
     * @var array<string, array>
     */
    private static array $storage = [];

    /**
     * Read session data.
     */
    public function read(string $sessionId): ?array
    {
        return self::$storage[$sessionId] ?? null;
    }

    /**
     * Write session data.
     */
    public function write(string $sessionId, array $data): void
    {
        self::$storage[$sessionId] = $data;
    }

    /**
     * Delete a session.
     */
    public function delete(string $sessionId): bool
    {
        if (isset(self::$storage[$sessionId])) {
            unset(self::$storage[$sessionId]);
            return true;
        }
        return false;
    }

    /**
     * Check if session exists.
     */
    public function exists(string $sessionId): bool
    {
        return isset(self::$storage[$sessionId]);
    }

    /**
     * Get all session IDs.
     */
    public function keys(): array
    {
        return array_keys(self::$storage);
    }

    /**
     * Flush all sessions.
     */
    public function flush(): void
    {
        self::$storage = [];
    }
}
