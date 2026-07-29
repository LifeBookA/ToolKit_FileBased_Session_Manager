<?php

namespace Toolkit\Session\Cache;

/**
 * Layered Caching System for Session Data
 * 
 * Implements a multi-layer caching strategy (Memory -> Redis -> Storage)
 * to optimize session read/write performance.
 * 
 * @package Toolkit\Session\Cache
 * @author Toolkit Team
 * @version 1.0.0
 */
class LayeredCache
{
    /**
     * @var array In-memory cache layer
     */
    private array $memoryCache = [];
    
    /**
     * @var \Redis|null Redis cache layer
     */
    private $redisCache = null;
    
    /**
     * @var bool Whether Redis is available
     */
    private bool $redisAvailable = false;
    
    /**
     * @var int Cache TTL in seconds
     */
    private int $ttl = 300;
    
    /**
     * @var string Key prefix for cache entries
     */
    private string $prefix = 'toolkit_session_';
    
    /**
     * Constructor
     * 
     * @param bool $enableRedis Enable Redis caching layer
     * @param string $redisHost Redis server host
     * @param int $redisPort Redis server port
     */
    public function __construct(
        bool $enableRedis = false,
        string $redisHost = '127.0.0.1',
        int $redisPort = 6379
    ) {
        if ($enableRedis && extension_loaded('redis')) {
            try {
                $this->redisCache = new \Redis();
                $this->redisCache->connect($redisHost, $redisPort, 2.5);
                $this->redisAvailable = true;
            } catch (\Exception $e) {
                $this->redisAvailable = false;
            }
        }
    }
    
    /**
     * Get data from cache (checks memory first, then Redis)
     * 
     * @param string $key Cache key
     * @return mixed Cached data or null if not found
     */
    public function get(string $key): mixed
    {
        $fullKey = $this->prefix . $key;
        
        // Check memory cache first (fastest)
        if (isset($this->memoryCache[$fullKey])) {
            $cached = $this->memoryCache[$fullKey];
            
            // Check if expired
            if ($cached['expires'] > time()) {
                return $cached['data'];
            }
            
            // Remove expired entry
            unset($this->memoryCache[$fullKey]);
        }
        
        // Check Redis cache second
        if ($this->redisAvailable && $this->redisCache) {
            $data = $this->redisCache->get($fullKey);
            
            if ($data !== false) {
                $decoded = json_decode($data, true);
                
                if (is_array($decoded)) {
                    // Populate memory cache
                    $this->memoryCache[$fullKey] = [
                        'data' => $decoded['data'],
                        'expires' => $decoded['expires']
                    ];
                    
                    return $decoded['data'];
                }
            }
        }
        
        return null;
    }
    
    /**
     * Set data in cache (stores in memory and optionally Redis)
     * 
     * @param string $key Cache key
     * @param mixed $value Data to cache
     * @param int|null $ttl Time to live in seconds (null uses default)
     * @return bool Success status
     */
    public function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        $fullKey = $this->prefix . $key;
        $expires = time() + ($ttl ?? $this->ttl);
        
        // Store in memory cache (always)
        $this->memoryCache[$fullKey] = [
            'data' => $value,
            'expires' => $expires
        ];
        
        // Store in Redis cache (if available)
        if ($this->redisAvailable && $this->redisCache) {
            $encoded = json_encode([
                'data' => $value,
                'expires' => $expires
            ]);
            
            return $this->redisCache->setex($fullKey, $ttl ?? $this->ttl, $encoded);
        }
        
        return true;
    }
    
    /**
     * Delete data from all cache layers
     * 
     * @param string $key Cache key
     * @return bool Success status
     */
    public function delete(string $key): bool
    {
        $fullKey = $this->prefix . $key;
        
        // Remove from memory cache
        unset($this->memoryCache[$fullKey]);
        
        // Remove from Redis cache
        if ($this->redisAvailable && $this->redisCache) {
            return $this->redisCache->del($fullKey) >= 0;
        }
        
        return true;
    }
    
    /**
     * Clear all cached data
     * 
     * @return bool Success status
     */
    public function clear(): bool
    {
        $this->memoryCache = [];
        
        if ($this->redisAvailable && $this->redisCache) {
            $keys = $this->redisCache->keys($this->prefix . '*');
            
            if (!empty($keys)) {
                $this->redisCache->del($keys);
            }
        }
        
        return true;
    }
    
    /**
     * Get cache statistics
     * 
     * @return array Statistics array
     */
    public function getStats(): array
    {
        $stats = [
            'memory_entries' => count($this->memoryCache),
            'redis_available' => $this->redisAvailable,
            'redis_entries' => 0
        ];
        
        if ($this->redisAvailable && $this->redisCache) {
            $keys = $this->redisCache->keys($this->prefix . '*');
            $stats['redis_entries'] = count($keys);
        }
        
        return $stats;
    }
    
    /**
     * Set default TTL for cache entries
     * 
     * @param int $ttl TTL in seconds
     * @return void
     */
    public function setTtl(int $ttl): void
    {
        $this->ttl = $ttl;
    }
    
    /**
     * Check if a key exists in cache
     * 
     * @param string $key Cache key
     * @return bool True if exists and not expired
     */
    public function has(string $key): bool
    {
        return $this->get($key) !== null;
    }
}
