<?php

namespace Toolkit\Session\Metadata;

/**
 * Class SessionMetadata
 *
 * Stores advanced metadata about a session (IP, User-Agent, timestamps).
 *
 * @package Toolkit\Session\Metadata
 */
class SessionMetadata
{
    private ?string $ipAddress;
    private ?string $userAgent;
    private int $createdAt;
    private int $lastActivityAt;

    public function __construct(?string $ipAddress = null, ?string $userAgent = null)
    {
        $this->ipAddress = $ipAddress;
        $this->userAgent = $userAgent;
        $this->createdAt = time();
        $this->lastActivityAt = time();
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(string $ip): void
    {
        $this->ipAddress = $ip;
        $this->lastActivityAt = time();
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function setUserAgent(string $agent): void
    {
        $this->userAgent = $agent;
        $this->lastActivityAt = time();
    }

    public function getCreatedAt(): int
    {
        return $this->createdAt;
    }

    public function getLastActivityAt(): int
    {
        return $this->lastActivityAt;
    }

    public function updateActivity(): void
    {
        $this->lastActivityAt = time();
    }

    /**
     * Convert to array for storage.
     */
    public function toArray(): array
    {
        return [
            'ip' => $this->ipAddress,
            'ua' => $this->userAgent,
            'created' => $this->createdAt,
            'last_activity' => $this->lastActivityAt,
        ];
    }

    /**
     * Create from array.
     */
    public static function fromArray(array $data): self
    {
        $meta = new self(
            $data['ip'] ?? null,
            $data['ua'] ?? null
        );
        if (isset($data['created'])) {
            $meta->createdAt = $data['created'];
        }
        if (isset($data['last_activity'])) {
            $meta->lastActivityAt = $data['last_activity'];
        }
        return $meta;
    }
}
