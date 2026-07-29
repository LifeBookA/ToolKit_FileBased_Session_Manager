<?php

declare(strict_types=1);

namespace Toolkit\Session\Data;

/**
 * Class SessionData
 * 
 * Value object representing session data.
 */
class SessionData
{
    /**
     * @var string Session ID
     */
    public string $id;

    /**
     * @var array Session data key-value pairs
     */
    public array $data;

    /**
     * @var array Expiry timestamps for each key (key => timestamp)
     */
    public array $expiries;

    /**
     * @var int Creation timestamp
     */
    public int $createdAt;

    /**
     * @var int Last update timestamp
     */
    public int $updatedAt;

    /**
     * Create a new SessionData instance.
     *
     * @param string $id Session ID
     * @param array $data Session data
     * @param array $expiries Expiry timestamps
     * @param int|null $createdAt Creation timestamp
     * @param int|null $updatedAt Update timestamp
     */
    public function __construct(
        string $id = '',
        array $data = [],
        array $expiries = [],
        ?int $createdAt = null,
        ?int $updatedAt = null
    ) {
        $this->id = $id;
        $this->data = $data;
        $this->expiries = $expiries;
        $this->createdAt = $createdAt ?? time();
        $this->updatedAt = $updatedAt ?? time();
    }

    /**
     * Convert to array.
     *
     * @return array Array representation
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'data' => $this->data,
            'expiries' => $this->expiries,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }

    /**
     * Create from array.
     *
     * @param array $data Array data
     * @return self New instance
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? '',
            $data['data'] ?? [],
            $data['expiries'] ?? [],
            $data['createdAt'] ?? null,
            $data['updatedAt'] ?? null
        );
    }

    /**
     * Check if a key is expired.
     *
     * @param string $key The key to check
     * @return bool True if expired, false otherwise
     */
    public function isExpired(string $key): bool
    {
        if (!isset($this->expiries[$key])) {
            return false;
        }

        return time() > $this->expiries[$key];
    }

    /**
     * Get the expiry timestamp for a key.
     *
     * @param string $key The key
     * @return int|null Expiry timestamp or null if not set
     */
    public function getExpiry(string $key): ?int
    {
        return $this->expiries[$key] ?? null;
    }

    /**
     * Set expiry for a key.
     *
     * @param string $key The key
     * @param int $ttl TTL in seconds
     * @return void
     */
    public function setExpiry(string $key, int $ttl): void
    {
        $this->expiries[$key] = time() + $ttl;
    }

    /**
     * Remove expiry for a key.
     *
     * @param string $key The key
     * @return void
     */
    public function removeExpiry(string $key): void
    {
        unset($this->expiries[$key]);
    }

    /**
     * Update the updatedAt timestamp.
     *
     * @return void
     */
    public function touch(): void
    {
        $this->updatedAt = time();
    }

    /**
     * Set a value in the session data.
     *
     * @param string $key The key to store
     * @param mixed $value The value to store
     * @param int|null $ttl Optional TTL in seconds
     * @return void
     */
    public function set(string $key, mixed $value, ?int $ttl = null): void
    {
        $this->data[$key] = $value;
        $this->updatedAt = time();
        
        if ($ttl !== null) {
            $this->expiries[$key] = time() + $ttl;
        }
    }

    /**
     * Get a value from the session data.
     *
     * @param string $key The key to retrieve
     * @return mixed|null The value or null if not found
     */
    public function get(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    /**
     * Check if a key exists in the session data.
     *
     * @param string $key The key to check
     * @return bool True if exists, false otherwise
     */
    public function has(string $key): bool
    {
        return isset($this->data[$key]);
    }

    /**
     * Delete a key from the session data.
     *
     * @param string $key The key to delete
     * @return void
     */
    public function delete(string $key): void
    {
        unset($this->data[$key], $this->expiries[$key]);
        $this->updatedAt = time();
    }

    /**
     * Get all session data.
     *
     * @return array All session data
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Clear all session data.
     *
     * @return void
     */
    public function clear(): void
    {
        $this->data = [];
        $this->expiries = [];
        $this->updatedAt = time();
    }

    /**
     * Set the session ID.
     *
     * @param string $id New session ID
     * @return void
     */
    public function setId(string $id): void
    {
        $this->id = $id;
    }
}
