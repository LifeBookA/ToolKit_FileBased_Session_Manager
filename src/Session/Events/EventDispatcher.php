<?php

namespace Toolkit\Session\Events;

/**
 * Class EventDispatcher
 *
 * Manages event listeners and dispatches events to them.
 */
class EventDispatcher
{
    /**
     * @var array<string, array<SessionEventListener>>
     */
    private array $listeners = [];

    /**
     * Add a listener for a specific event.
     *
     * @param string $eventName The name of the event.
     * @param SessionEventListener $listener The listener instance.
     */
    public function addListener(string $eventName, SessionEventListener $listener): void
    {
        if (!isset($this->listeners[$eventName])) {
            $this->listeners[$eventName] = [];
        }
        $this->listeners[$eventName][] = $listener;
    }

    /**
     * Remove a listener for a specific event.
     *
     * @param string $eventName The name of the event.
     * @param SessionEventListener $listener The listener instance.
     */
    public function removeListener(string $eventName, SessionEventListener $listener): void
    {
        if (!isset($this->listeners[$eventName])) {
            return;
        }

        $index = array_search($listener, $this->listeners[$eventName], true);
        if ($index !== false) {
            unset($this->listeners[$eventName][$index]);
        }
    }

    /**
     * Dispatch an event to all registered listeners.
     *
     * @param string $eventName The name of the event.
     * @param mixed ...$args Arguments to pass to the listener method.
     */
    public function dispatch(string $eventName, ...$args): void
    {
        if (!isset($this->listeners[$eventName])) {
            return;
        }

        foreach ($this->listeners[$eventName] as $listener) {
            switch ($eventName) {
                case 'session.start':
                    $listener->onSessionStart(...$args);
                    break;
                case 'session.before_save':
                    $listener->onBeforeSave(...$args);
                    break;
                case 'session.after_save':
                    $listener->onAfterSave(...$args);
                    break;
                case 'session.destroy':
                    $listener->onSessionDestroy(...$args);
                    break;
                case 'key.set':
                    $listener->onKeySet(...$args);
                    break;
                case 'key.delete':
                    $listener->onKeyDelete(...$args);
                    break;
            }
        }
    }
}
