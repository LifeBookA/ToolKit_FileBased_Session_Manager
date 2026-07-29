<?php

declare(strict_types=1);

namespace Toolkit;

/**
 * Class Autoloader
 * 
 * Simple PSR-4 style autoloader for the Toolkit namespace.
 */
class Autoloader
{
    /**
     * @var string Base directory for the Toolkit namespace
     */
    private static string $baseDir = '';

    /**
     * Register the autoloader.
     *
     * @return void
     */
    public static function register(): void
    {
        // Set base directory to src/ folder
        self::$baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR;

        // Register with spl_autoload_register
        spl_autoload_register([self::class, 'autoload']);
    }

    /**
     * Autoload a class.
     *
     * @param string $class The fully qualified class name
     * @return void
     */
    public static function autoload(string $class): void
    {
        // Only handle Toolkit namespace
        $prefix = 'Toolkit\\';
        $len = strlen($prefix);

        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }

        // Get the relative class name
        $relativeClass = substr($class, $len);

        // Replace namespace separators with directory separators
        $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

        // If file exists, require it
        if (file_exists($file)) {
            require $file;
        }
    }
}
