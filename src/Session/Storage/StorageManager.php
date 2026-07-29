<?php

namespace Toolkit\Session\Storage;

use Toolkit\Session\Contracts\StorageDriverInterface;
use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Storage\Drivers\FileDriver;
use Toolkit\Session\Storage\Drivers\MemoryDriver;
use Toolkit\Session\Storage\Drivers\RedisDriver;
use Toolkit\Session\Storage\Drivers\PdoDriver;
use Toolkit\Session\Exceptions\SessionException;

/**
 * Class StorageManager
 *
 * Manages session storage drivers and provides a unified interface.
 *
 * @package Toolkit\Session\Storage
 */
class StorageManager
{
    private static ?StorageDriverInterface $driverInstance = null;

    /**
     * Get the configured storage driver.
     *
     * @return StorageDriverInterface
     * @throws SessionException
     */
    public static function getDriver(): StorageDriverInterface
    {
        if (self::$driverInstance !== null) {
            return self::$driverInstance;
        }

        $driverType = SessionConfig::getDriver();

        return match ($driverType) {
            'file' => self::$driverInstance = new FileDriver(),
            'memory' => self::$driverInstance = new MemoryDriver(),
            'redis' => self::$driverInstance = new RedisDriver(),
            'pdo' => self::createPdoDriver(),
            default => throw new SessionException("Unknown storage driver: {$driverType}"),
        };
    }

    /**
     * Set a custom driver instance.
     *
     * @param StorageDriverInterface $driver
     * @return void
     */
    public static function setDriver(StorageDriverInterface $driver): void
    {
        self::$driverInstance = $driver;
    }

    /**
     * Reset the driver instance (for testing).
     *
     * @return void
     */
    public static function reset(): void
    {
        self::$driverInstance = null;
    }

    /**
     * Create PDO driver from config.
     *
     * @return PdoDriver
     * @throws SessionException
     */
    private static function createPdoDriver(): PdoDriver
    {
        $pdo = SessionConfig::getPdoInstance();
        if ($pdo === null) {
            throw new SessionException('PDO instance not configured for session storage.');
        }

        return new PdoDriver(
            $pdo,
            SessionConfig::getPdoTable(),
            SessionConfig::getPdoIdColumn(),
            SessionConfig::getPdoDataColumn(),
            SessionConfig::getPdoExpiryColumn()
        );
    }
}
