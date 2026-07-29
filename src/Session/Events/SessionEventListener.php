<?php

namespace Toolkit\Session\Events;

/**
 * Interface SessionEventListener
 *
 * Defines the contract for classes that want to listen to session events.
 */
interface SessionEventListener
{
    /**
     * Called when a session is started.
     *
     * @param string $sessionId The session ID.
     */
    public function onSessionStart(string $sessionId): void;

    /**
     * Called before a session is saved.
     *
     * @param string $sessionId The session ID.
     * @param array $data The session data.
     */
    public function onBeforeSave(string $sessionId, array $data): void;

    /**
     * Called after a session is saved.
     *
     * @param string $sessionId The session ID.
     */
    public function onAfterSave(string $sessionId): void;

    /**
     * Called when a session is destroyed.
     *
     * @param string $sessionId The session ID.
     */
    public function onSessionDestroy(string $sessionId): void;

    /**
     * Called when a key is set in the session.
     *
     * @param string $sessionId The session ID.
     * @param string $key The key being set.
     * @param mixed $value The value being set.
     */
    public function onKeySet(string $sessionId, string $key, $value): void;

    /**
     * Called when a key is deleted from the session.
     *
     * @param string $sessionId The session ID.
     * @param string $key The key being deleted.
     */
    public function onKeyDelete(string $sessionId, string $key): void;
}
