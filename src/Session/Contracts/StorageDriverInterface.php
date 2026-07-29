<?php

namespace Toolkit\Session\Contracts;

/**
 * Interface StorageDriverInterface
 *
 * Defines the contract for session storage drivers.
 *
 * @package Toolkit\Session\Contracts
 */
interface StorageDriverInterface
{
    /**
     * Read session data by ID.
     *
     * @param string $sessionId
     * @return array|null
     */
    public function read(string $sessionId): ?array;

    /**
     * Write session data.
     *
     * @param string $sessionId
     * @param array $data
     * @return void
     */
    public function write(string $sessionId, array $data): void;

    /**
     * Delete a session.
     *
     * @param string $sessionId
     * @return bool
     */
    public function delete(string $sessionId): bool;

    /**
     * Check if a session exists.
     *
     * @param string $sessionId
     * @return bool
     */
    public function exists(string $sessionId): bool;

    /**
     * Get all active session IDs.
     *
     * @return array
     */
    public function keys(): array;

    /**
     * Destroy all sessions (optional, for testing or reset).
     *
     * @return void
     */
    public function flush(): void;
}
