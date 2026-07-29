<?php

namespace Toolkit\Session\Psr;

use SessionHandlerInterface;
use Toolkit\Session\SessionManager;

/**
 * Class PsrSessionHandler
 *
 * PSR-7 compatible session handler adapter.
 * Allows using SessionManager with PHP's native session functions.
 *
 * @package Toolkit\Session\Psr
 */
class PsrSessionHandler implements SessionHandlerInterface
{
    private SessionManager $manager;

    /**
     * Constructor.
     *
     * @param SessionManager|null $manager Optional session manager instance
     */
    public function __construct(?SessionManager $manager = null)
    {
        $this->manager = $manager ?? new SessionManager();
    }

    /**
     * Initialize the session handler.
     *
     * @param string $savePath Save path
     * @param string $sessionName Session name
     * @return bool
     */
    public function open(string $savePath, string $sessionName): bool
    {
        return true;
    }

    /**
     * Close the session handler.
     *
     * @return bool
     */
    public function close(): bool
    {
        $this->manager->save();
        return true;
    }

    /**
     * Read session data.
     *
     * @param string $sessionId Session ID
     * @return string|false
     */
    #[\ReturnTypeWillChange]
    public function read(string $sessionId): string|false
    {
        try {
            $this->manager->setSessionId($sessionId);
            $this->manager->start();
            
            $data = $this->manager->all();
            return json_encode($data);
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * Write session data.
     *
     * @param string $sessionId Session ID
     * @param string $data Session data
     * @return bool
     */
    public function write(string $sessionId, string $data): bool
    {
        try {
            $this->manager->setSessionId($sessionId);
            $this->manager->start();
            
            $decoded = json_decode($data, true);
            if (is_array($decoded)) {
                foreach ($decoded as $key => $value) {
                    $this->manager->set($key, $value);
                }
            }
            
            $this->manager->save();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Destroy a session.
     *
     * @param string $sessionId Session ID
     * @return bool
     */
    public function destroy(string $sessionId): bool
    {
        try {
            $this->manager->setSessionId($sessionId);
            $this->manager->destroy();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Garbage collection.
     *
     * @param int $maxLifetime Maximum lifetime
     * @return int|false
     */
    #[\ReturnTypeWillChange]
    public function gc(int $maxLifetime): int|false
    {
        try {
            $this->manager->gc();
            return 0; // Count handled by internal GC
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get the session manager instance.
     *
     * @return SessionManager
     */
    public function getManager(): SessionManager
    {
        return $this->manager;
    }

    /**
     * Set the session ID (for testing).
     *
     * @param string $sessionId
     * @return void
     */
    public function setSessionId(string $sessionId): void
    {
        $this->manager->setSessionId($sessionId);
    }
}
