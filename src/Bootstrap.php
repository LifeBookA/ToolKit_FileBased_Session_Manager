<?php

declare(strict_types=1);

namespace Toolkit;

/**
 * Class Bootstrap
 * 
 * Bootstrap the Toolkit environment.
 */
class Bootstrap
{
    /**
     * Initialize the Toolkit environment.
     *
     * @return void
     */
    public static function init(): void
    {
        // Set error reporting
        error_reporting(E_ALL);
        ini_set('display_errors', '1');

        // Set timezone
        date_default_timezone_set('UTC');

        // Register autoloader first
        require_once __DIR__ . '/Autoloader.php';
        Autoloader::register();

        // Ensure storage directory is initialized
        if (is_callable(['\\Toolkit\\Session\\Config\\SessionConfig', 'init'])) {
            \Toolkit\Session\Config\SessionConfig::init();
        }
    }
}
