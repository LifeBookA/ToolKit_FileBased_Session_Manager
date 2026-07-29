<?php

namespace Toolkit\Session\Storage\Drivers;

use Toolkit\Session\Contracts\StorageDriverInterface;
use Toolkit\Session\Exceptions\SessionException;

/**
 * Class RedisDriver
 *
 * Redis storage driver for high-performance session management.
 * Requires php-redis extension.
 *
 * @package Toolkit\Session\Storage\Drivers
 */
class RedisDriver implements StorageDriverInterface
{
    private \Redis $redis;
    private string $prefix;

    /**
     * Constructor.
     *
     * @param \Redis|null $redisInstance Optional existing Redis instance
     * @param string $prefix Key prefix for sessions
     * @throws SessionException If Redis extension is not available
     */
    public function __construct(?\Redis $redisInstance = null, string $prefix = 'session:')
    {
        if (!extension_loaded('redis')) {
            throw new SessionException('Redis extension is not installed.');
        }

        $this->redis = $redisInstance ?? new \Redis();
        $this->prefix = $prefix;

        if (!$redisInstance) {
            $host = getenv('REDIS_HOST') ?: '127.0.0.1';
            $port = (int)(getenv('REDIS_PORT') ?: 6379);
            $this->redis->connect($host, $port);
        }
    }

    /**
     * Read session data.
     */
    public function read(string $sessionId): ?array
    {
        $data = $this->redis->get($this->prefix . $sessionId);
        if ($data === false) {
            return null;
        }
        return json_decode($data, true);
    }

    /**
     * Write session data.
     */
    public function write(string $sessionId, array $data): void
    {
        $ttl = $data['metadata']['ttl'] ?? 3600;
        $this->redis->setex(
            $this->prefix . $sessionId,
            $ttl,
            json_encode($data)
        );
    }

    /**
     * Delete a session.
     */
    public function delete(string $sessionId): bool
    {
        return $this->redis->del($this->prefix . $sessionId) > 0;
    }

    /**
     * Check if session exists.
     */
    public function exists(string $sessionId): bool
    {
        return $this->redis->exists($this->prefix . $sessionId) > 0;
    }

    /**
     * Get all session IDs.
     */
    public function keys(): array
    {
        $keys = $this->redis->keys($this->prefix . '*');
        return array_map(fn($k) => str_replace($this->prefix, '', $k), $keys);
    }

    /**
     * Flush all sessions.
     */
    public function flush(): void
    {
        $keys = $this->keys();
        if (!empty($keys)) {
            $this->redis->del(array_map(fn($k) => $this->prefix . $k, $keys));
        }
    }
}
