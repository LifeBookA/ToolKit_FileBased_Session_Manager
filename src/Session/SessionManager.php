<?php

declare(strict_types=1);

namespace Toolkit\Session;

use Toolkit\Session\Contracts\SessionInterface;
use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Data\SessionData;
use Toolkit\Session\Encryption\SessionEncryptor;
use Toolkit\Session\Encryption\SessionDecryptor;
use Toolkit\Session\Exceptions\SessionException;
use Toolkit\Session\GC\SessionGarbageCollector;
use Toolkit\Session\Helpers\SessionHelper;
use Toolkit\Session\Storage\SessionFileStorage;

/**
 * Class SessionManager
 * 
 * Main session manager class implementing file-based session storage with encryption.
 */
class SessionManager implements SessionInterface
{
    /**
     * @var SessionFileStorage Storage handler
     */
    protected SessionFileStorage $storage;

    /**
     * @var SessionEncryptor Encryptor instance
     */
    protected SessionEncryptor $encryptor;

    /**
     * @var SessionDecryptor Decryptor instance
     */
    protected SessionDecryptor $decryptor;

    /**
     * @var SessionData Session data object
     */
    protected SessionData $data;

    /**
     * @var string Session ID
     */
    protected string $sessionId;

    /**
     * @var bool Whether session has been started
     */
    private bool $started = false;

    /**
     * @var array Flash messages for next request
     */
    private array $flashNew = [];

    /**
     * @var array Flash messages from previous request
     */
    private array $flashOld = [];

    /**
     * Create a new SessionManager instance.
     *
     * @param string|null $sessionId Optional session ID (auto-detected from cookie if null)
     */
    public function __construct(?string $sessionId = null)
    {
        $this->storage = new SessionFileStorage();
        $this->encryptor = new SessionEncryptor();
        $this->decryptor = new SessionDecryptor();

        // Get session ID from parameter, cookie, or generate new
        if ($sessionId !== null && SessionHelper::validateSessionId($sessionId)) {
            $this->sessionId = $sessionId;
        } elseif (isset($_COOKIE['SESSION_ID']) && SessionHelper::validateSessionId($_COOKIE['SESSION_ID'])) {
            $this->sessionId = $_COOKIE['SESSION_ID'];
        } else {
            $this->sessionId = SessionHelper::generateSessionId();
        }

        // Initialize empty session data
        $this->data = new SessionData($this->sessionId);
    }

    /**
     * Start the session (load from storage or create new).
     *
     * @return void
     * @throws SessionException If session cannot be loaded
     */
    public function start(): void
    {
        if ($this->started) {
            return;
        }

        $storedData = $this->storage->read($this->sessionId);

        if ($storedData !== null) {
            // Check if data is encrypted
            if (isset($storedData['encrypted'])) {
                $this->loadEncryptedData();
            } else {
                $this->data = SessionData::fromArray($storedData);
            }
        } else {
            // Create new session
            $this->data = new SessionData($this->sessionId);
        }

        $this->started = true;
        
        // Age flash data on start
        $this->ageFlashData();

        // Random garbage collection (1% chance)
        if (random_int(1, 100) === 1) {
            $this->gc();
        }
    }

    /**
     * Set a value in the session.
     *
     * @param string $key The key to store
     * @param mixed $value The value to store
     * @param int|null $ttl Time to live in seconds
     * @return void
     */
    public function set(string $key, mixed $value, ?int $ttl = null): void
    {
        if (!$this->started) {
            $this->start();
        }

        $this->data->data[$key] = $value;
        
        // Set expiry
        $ttl = $ttl ?? SessionConfig::getDefaultTtl();
        $this->data->setExpiry($key, $ttl);
        
        $this->data->touch();
    }

    /**
     * Get a value from the session.
     *
     * @param string $key The key to retrieve
     * @return mixed The value or null if not found/expired
     */
    public function get(string $key): mixed
    {
        if (!$this->started) {
            $this->start();
        }

        if (!isset($this->data->data[$key])) {
            return null;
        }

        // Check expiration
        if ($this->data->isExpired($key)) {
            // Remove expired key
            $this->delete($key);
            return null;
        }

        return $this->data->data[$key];
    }

    /**
     * Delete a key from the session.
     *
     * @param string $key The key to delete
     * @return void
     */
    public function delete(string $key): void
    {
        if (!$this->started) {
            $this->start();
        }

        unset($this->data->data[$key]);
        $this->data->removeExpiry($key);
        $this->data->touch();
    }

    /**
     * Run garbage collection.
     *
     * @return void
     */
    public function gc(): void
    {
        $collector = new SessionGarbageCollector();
        $collector->collect();
    }

    /**
     * Check if a key exists and is not expired.
     *
     * @param string $key The key to check
     * @return bool True if exists and not expired
     */
    public function has(string $key): bool
    {
        if (!$this->started) {
            $this->start();
        }

        if (!isset($this->data->data[$key])) {
            return false;
        }

        return !$this->data->isExpired($key);
    }

    /**
     * Get all non-expired session data.
     *
     * @return array All session data
     */
    public function all(): array
    {
        if (!$this->started) {
            $this->start();
        }

        $result = [];
        foreach ($this->data->data as $key => $value) {
            if (!$this->data->isExpired($key)) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * Clear all session data.
     *
     * @return void
     */
    public function clear(): void
    {
        if (!$this->started) {
            $this->start();
        }

        $this->data->data = [];
        $this->data->expiries = [];
        $this->data->touch();
    }

    /**
     * Save session data to storage.
     *
     * @return void
     * @throws SessionException If save fails
     */
    public function save(): void
    {
        if (!$this->started) {
            return;
        }

        $arrayData = $this->data->toArray();
        $jsonEncoded = json_encode($arrayData);

        if ($jsonEncoded === false) {
            throw new SessionException("Failed to encode session data: " . json_last_error_msg());
        }

        $encrypted = $this->encryptor->encrypt($jsonEncoded);
        
        // Store encrypted data with metadata
        $toStore = [
            'encrypted' => $encrypted,
            'method' => SessionConfig::getEncryptionMethod(),
        ];

        $this->storage->write($this->sessionId, $toStore);

        // Set cookie with session ID
        $this->setCookie();
    }

    /**
     * Destroy the session.
     *
     * @return void
     */
    public function destroy(): void
    {
        // Delete the session file
        $this->storage->delete($this->sessionId);

        // Clear cookie
        if (isset($_COOKIE['SESSION_ID'])) {
            unset($_COOKIE['SESSION_ID']);
        }

        // Set expired cookie
        setcookie('SESSION_ID', '', time() - 3600, '/');

        // Reset data
        $this->data = new SessionData(SessionHelper::generateSessionId());
        $this->started = false;
    }

    /**
     * Get the session ID.
     *
     * @return string Session ID
     */
    public function getSessionId(): string
    {
        return $this->sessionId;
    }

    /**
     * Set the session cookie.
     *
     * @return void
     */
    private function setCookie(): void
    {
        // Only set cookie if headers not sent
        if (!headers_sent()) {
            setcookie(
                'SESSION_ID',
                $this->sessionId,
                [
                    'expires' => time() + SessionConfig::getDefaultTtl(),
                    'path' => '/',
                    'secure' => false,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]
            );
        }
    }

    /**
     * Load and decrypt data from storage.
     * This is called internally when reading encrypted session files.
     *
     * @return void
     * @throws SessionException If decryption fails
     */
    private function loadEncryptedData(): void
    {
        $rawData = $this->storage->read($this->sessionId);

        if ($rawData === null || !isset($rawData['encrypted'])) {
            return;
        }

        try {
            $decrypted = $this->decryptor->decrypt($rawData['encrypted']);
            $decoded = json_decode($decrypted, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new SessionException("Invalid JSON after decryption: " . json_last_error_msg());
            }

            $this->data = SessionData::fromArray($decoded);
        } catch (\Throwable $e) {
            // If decryption fails, start with empty session
            $this->data = new SessionData($this->sessionId);
        }
    }

    /**
     * Set a flash message for the next request.
     *
     * @param string $key Flash message key
     * @param mixed $value Flash message value
     * @return void
     */
    public function flash(string $key, mixed $value): void
    {
        $this->ensureStarted();
        $this->flashNew[$key] = $value;
        $this->data->set('_flash_new', $this->flashNew, SessionConfig::getDefaultTtl());
        $this->save();
    }

    /**
     * Get and remove a flash message.
     *
     * @param string $key Flash message key
     * @return mixed|null Flash message value or null if not found
     */
    public function getFlash(string $key): mixed
    {
        $this->ensureStarted();
        $old = $this->data->get('_flash_old') ?? [];
        $value = $old[$key] ?? null;

        if ($value !== null) {
            unset($old[$key]);
            $this->data->set('_flash_old', $old, SessionConfig::getDefaultTtl());
            $this->save();
        }

        return $value;
    }

    /**
     * Age flash data - move new flash messages to old.
     *
     * @return void
     */
    private function ageFlashData(): void
    {
        $new = $this->data->get('_flash_new') ?? [];
        $this->data->set('_flash_old', $new, SessionConfig::getDefaultTtl());
        $this->data->delete('_flash_new');
    }

    /**
     * Regenerate session ID (security measure).
     *
     * @param bool $deleteOld Whether to delete the old session file
     * @return string New session ID
     */
    public function regenerate(bool $deleteOld = true): string
    {
        $this->ensureStarted();
        $oldId = $this->sessionId;
        $this->sessionId = SessionHelper::generateSessionId();

        // Update internal ID reference
        $this->data->setId($this->sessionId);

        // Save with new ID
        $this->save();

        if ($deleteOld) {
            $this->storage->delete($oldId);
        }

        // Update cookie
        $this->setCookie();

        return $this->sessionId;
    }

    /**
     * Ensure session has been started.
     *
     * @return void
     * @throws SessionException
     */
    private function ensureStarted(): void
    {
        if (!$this->started) {
            throw new SessionException('Session has not been started. Call start() first.');
        }
    }
}
