<?php

namespace Toolkit\Session\Events;

/**
 * Interface EventListenerInterface
 *
 * Defines the contract for session event listeners.
 *
 * @package Toolkit\Session\Events
 */
interface EventListenerInterface
{
    /**
     * Handle a session event.
     *
     * @param string $eventName The name of the event.
     * @param mixed $data Optional data associated with the event.
     * @return void
     */
    public function handle(string $eventName, $data = null): void;
}
