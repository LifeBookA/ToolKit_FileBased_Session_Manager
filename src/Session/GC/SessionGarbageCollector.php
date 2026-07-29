<?php

declare(strict_types=1);

namespace Toolkit\Session\GC;

use Toolkit\Session\Config\SessionConfig;

/**
 * Class SessionGarbageCollector
 * 
 * Garbage collection for expired session files.
 */
class SessionGarbageCollector
{
    /**
     * Collect and remove expired session files.
     *
     * @param int $maxLifetime Maximum lifetime in seconds (default 24 hours)
     * @return int Number of files removed
     */
    public function collect(int $maxLifetime = 86400): int
    {
        $storageDir = SessionConfig::getStorageDir();
        $pattern = $storageDir . DIRECTORY_SEPARATOR . 'sess_*.json';
        
        $files = glob($pattern);
        if ($files === false) {
            return 0;
        }

        $now = time();
        $removed = 0;

        foreach ($files as $file) {
            // Check file modification time
            $mtime = filemtime($file);
            if ($mtime === false) {
                continue;
            }

            if ($now - $mtime > $maxLifetime) {
                if (unlink($file)) {
                    $removed++;
                }
            }
        }

        return $removed;
    }
}
