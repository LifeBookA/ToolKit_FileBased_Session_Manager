<?php

declare(strict_types=1);

namespace Toolkit\Session\Contracts;

/**
 * Interface SessionInterface
 * 
 * Defines the contract for session management operations.
 */
interface SessionInterface
{
    /**
     * Set a value in the session with optional TTL.
     *
     * @param string $key The key to store the value under
     * @param mixed $value The value to store
     * @param int|null $ttl Time to live in seconds (null uses default)
     * @return void
     */
    public function set(string $key, mixed $value, ?int $ttl = null): void;

    /**
     * Get a value from the session.
     *
     * @param string $key The key to retrieve
     * @return mixed The stored value or null if not found/expired
     */
    public function get(string $key): mixed;

    /**
     * Delete a key from the session.
     *
     * @param string $key The key to delete
     * @return void
     */
    public function delete(string $key): void;

    /**
     * Run garbage collection to remove expired sessions.
     *
     * @return void
     */
    public function gc(): void;

    /**
     * Check if a key exists in the session.
     *
     * @param string $key The key to check
     * @return bool True if the key exists and is not expired
     */
    public function has(string $key): bool;

    /**
     * Get all session data.
     *
     * @return array All session data as key-value pairs
     */
    public function all(): array;

    /**
     * Clear all session data.
     *
     * @return void
     */
    public function clear(): void;
}
