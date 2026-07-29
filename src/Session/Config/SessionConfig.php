<?php

declare(strict_types=1);

namespace Toolkit\Session\Config;

/**
 * Class SessionConfig
 * 
 * Configuration settings for the session manager.
 */
class SessionConfig
{
    /**
     * @var string Directory where session files are stored
     */
    private static string $storageDir = '';

    /**
     * @var string Encryption key for session data
     */
    private static string $encryptionKey = 'default-secret-key-change-me';

    /**
     * @var int Default TTL in seconds (1 hour)
     */
    private static int $defaultTtl = 3600;

    /**
     * @var string Encryption method ('xor' or 'openssl')
     */
    private static string $encryptionMethod = 'xor';

    /**
     * @var int Number of lock retry attempts
     */
    private static int $lockRetryAttempts = 5;

    /**
     * @var int Delay between lock retries in milliseconds
     */
    private static int $lockRetryDelay = 100;

    /**
     * @var bool Enable HMAC integrity check
     */
    private static bool $enableIntegrityCheck = true;

    /**
     * @var string Storage driver type ('file', 'memory', 'redis', 'pdo')
     */
    private static string $driver = 'file';

    /**
     * @var \PDO|null PDO instance for database storage
     */
    private static ?\PDO $pdoInstance = null;

    /**
     * @var string PDO table name
     */
    private static string $pdoTable = 'sessions';

    /**
     * @var string PDO ID column name
     */
    private static string $pdoIdColumn = 'session_id';

    /**
     * @var string PDO data column name
     */
    private static string $pdoDataColumn = 'session_data';

    /**
     * @var string PDO expiry column name
     */
    private static string $pdoExpiryColumn = 'expires_at';

    /**
     * Initialize default storage directory if not set.
     */
    public static function init(): void
    {
        if (self::$storageDir === '') {
            self::$storageDir = dirname(__DIR__, 3) . '/sessions';
        }
    }

    /**
     * Get the storage directory.
     *
     * @return string The storage directory path
     */
    public static function getStorageDir(): string
    {
        self::init();
        return self::$storageDir;
    }

    /**
     * Set the storage directory.
     *
     * @param string $dir The directory path
     * @return void
     */
    public static function setStorageDir(string $dir): void
    {
        self::$storageDir = rtrim($dir, DIRECTORY_SEPARATOR);
    }

    /**
     * Get the encryption key.
     *
     * @return string The encryption key
     */
    public static function getEncryptionKey(): string
    {
        return self::$encryptionKey;
    }

    /**
     * Set the encryption key.
     *
     * @param string $key The encryption key
     * @return void
     */
    public static function setEncryptionKey(string $key): void
    {
        self::$encryptionKey = $key;
    }

    /**
     * Get the default TTL.
     *
     * @return int The default TTL in seconds
     */
    public static function getDefaultTtl(): int
    {
        return self::$defaultTtl;
    }

    /**
     * Set the default TTL.
     *
     * @param int $ttl The TTL in seconds
     * @return void
     */
    public static function setDefaultTtl(int $ttl): void
    {
        self::$defaultTtl = $ttl;
    }

    /**
     * Get the encryption method.
     *
     * @return string The encryption method ('xor' or 'openssl')
     */
    public static function getEncryptionMethod(): string
    {
        return self::$encryptionMethod;
    }

    /**
     * Set the encryption method.
     *
     * @param string $method The encryption method ('xor' or 'openssl')
     * @return void
     */
    public static function setEncryptionMethod(string $method): void
    {
        self::$encryptionMethod = strtolower($method);
    }

    /**
     * Get the number of lock retry attempts.
     *
     * @return int The number of attempts
     */
    public static function getLockRetryAttempts(): int
    {
        return self::$lockRetryAttempts;
    }

    /**
     * Set the number of lock retry attempts.
     *
     * @param int $attempts The number of attempts
     * @return void
     */
    public static function setLockRetryAttempts(int $attempts): void
    {
        self::$lockRetryAttempts = max(1, $attempts);
    }

    /**
     * Get the lock retry delay.
     *
     * @return int The delay in milliseconds
     */
    public static function getLockRetryDelay(): int
    {
        return self::$lockRetryDelay;
    }

    /**
     * Set the lock retry delay.
     *
     * @param int $delay The delay in milliseconds
     * @return void
     */
    public static function setLockRetryDelay(int $delay): void
    {
        self::$lockRetryDelay = max(1, $delay);
    }

    /**
     * Check if integrity check is enabled.
     *
     * @return bool True if enabled, false otherwise
     */
    public static function isIntegrityCheckEnabled(): bool
    {
        return self::$enableIntegrityCheck;
    }

    /**
     * Enable or disable integrity check.
     *
     * @param bool $enabled True to enable, false to disable
     * @return void
     */
    public static function setIntegrityCheckEnabled(bool $enabled): void
    {
        self::$enableIntegrityCheck = $enabled;
    }

    /**
     * Get the storage driver type.
     *
     * @return string The driver type
     */
    public static function getDriver(): string
    {
        return self::$driver;
    }

    /**
     * Set the storage driver type.
     *
     * @param string $driver The driver type ('file', 'memory', 'redis', 'pdo')
     * @return void
     */
    public static function setDriver(string $driver): void
    {
        self::$driver = strtolower($driver);
    }

    /**
     * Get the PDO instance.
     *
     * @return \PDO|null The PDO instance
     */
    public static function getPdoInstance(): ?\PDO
    {
        return self::$pdoInstance;
    }

    /**
     * Set the PDO instance.
     *
     * @param \PDO $pdo The PDO instance
     * @return void
     */
    public static function setPdoInstance(\PDO $pdo): void
    {
        self::$pdoInstance = $pdo;
    }

    /**
     * Get the PDO table name.
     *
     * @return string The table name
     */
    public static function getPdoTable(): string
    {
        return self::$pdoTable;
    }

    /**
     * Set the PDO table name.
     *
     * @param string $table The table name
     * @return void
     */
    public static function setPdoTable(string $table): void
    {
        self::$pdoTable = $table;
    }

    /**
     * Get the PDO ID column name.
     *
     * @return string The column name
     */
    public static function getPdoIdColumn(): string
    {
        return self::$pdoIdColumn;
    }

    /**
     * Set the PDO ID column name.
     *
     * @param string $column The column name
     * @return void
     */
    public static function setPdoIdColumn(string $column): void
    {
        self::$pdoIdColumn = $column;
    }

    /**
     * Get the PDO data column name.
     *
     * @return string The column name
     */
    public static function getPdoDataColumn(): string
    {
        return self::$pdoDataColumn;
    }

    /**
     * Set the PDO data column name.
     *
     * @param string $column The column name
     * @return void
     */
    public static function setPdoDataColumn(string $column): void
    {
        self::$pdoDataColumn = $column;
    }

    /**
     * Get the PDO expiry column name.
     *
     * @return string The column name
     */
    public static function getPdoExpiryColumn(): string
    {
        return self::$pdoExpiryColumn;
    }

    /**
     * Set the PDO expiry column name.
     *
     * @param string $column The column name
     * @return void
     */
    public static function setPdoExpiryColumn(string $column): void
    {
        self::$pdoExpiryColumn = $column;
    }
}
