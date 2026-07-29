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
}
