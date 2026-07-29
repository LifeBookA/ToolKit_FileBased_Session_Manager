# API Reference

Complete documentation of all classes, methods, and interfaces in the Toolkit Session Manager.

## Table of Contents

1. [SessionManager](#sessionmanager)
2. [SessionInterface](#sessioninterface)
3. [SessionData](#sessiondata)
4. [SessionFileStorage](#sessionfilestorage)
5. [SessionLockManager](#sessionlockmanager)
6. [SessionEncryptor](#sessionencryptor)
7. [SessionDecryptor](#sessiondecryptor)
8. [SessionConfig](#sessionconfig)
9. [SessionGarbageCollector](#sessiongarbagecollector)
10. [SessionHelper](#sessionhelper)
11. [Exceptions](#exceptions)

---

## SessionManager

**Namespace:** `Toolkit\Session`

**Implements:** `SessionInterface`

The main class for managing file-based sessions.

### Constructor

```php
public function __construct(?string $sessionId = null)
```

**Parameters:**
- `$sessionId` (string|null): Optional session ID. If not provided, retrieves from cookie or generates new.

**Example:**
```php
$session = new SessionManager(); // Auto-generates ID
$session = new SessionManager('custom-id-here'); // Specific ID
```

### Methods

#### start()

Initializes the session by loading data from file or creating new.

```php
public function start(): void
```

**Example:**
```php
$session->start();
```

#### set()

Stores a value in the session with optional TTL.

```php
public function set(string $key, mixed $value, ?int $ttl = null): void
```

**Parameters:**
- `$key` (string): The key to store
- `$value` (mixed): The value to store (any serializable type)
- `$ttl` (int|null): Time-to-live in seconds. Uses default if not specified.

**Example:**
```php
$session->set('user_id', 123);
$session->set('otp', '123456', 300); // 5 minutes
```

#### get()

Retrieves a value from the session.

```php
public function get(string $key): mixed
```

**Parameters:**
- `$key` (string): The key to retrieve

**Returns:** `mixed` - The value, or `null` if not found or expired

**Example:**
```php
$value = $session->get('user_id');
```

#### delete()

Removes a key from the session.

```php
public function delete(string $key): void
```

**Parameters:**
- `$key` (string): The key to delete

**Example:**
```php
$session->delete('temp_data');
```

#### has()

Checks if a key exists and is not expired.

```php
public function has(string $key): bool
```

**Parameters:**
- `$key` (string): The key to check

**Returns:** `bool` - True if exists and not expired

**Example:**
```php
if ($session->has('logged_in')) {
    // User is logged in
}
```

#### all()

Gets all non-expired session data.

```php
public function all(): array
```

**Returns:** `array` - Associative array of all session data

**Example:**
```php
$data = $session->all();
foreach ($data as $key => $value) {
    echo "{$key}: {$value}\n";
}
```

#### clear()

Removes all data from the session.

```php
public function clear(): void
```

**Example:**
```php
$session->clear();
```

#### gc()

Runs garbage collection to remove expired session files.

```php
public function gc(): void
```

**Example:**
```php
$session->gc();
```

#### save()

Persists session data to file.

```php
public function save(): void
```

**Example:**
```php
$session->set('key', 'value');
$session->save();
```

#### destroy()

Completely destroys the session (deletes file and clears cookie).

```php
public function destroy(): void
```

**Example:**
```php
$session->destroy();
```

#### getSessionId()

Returns the current session ID.

```php
public function getSessionId(): string
```

**Returns:** `string` - The session ID

**Example:**
```php
echo "Session ID: " . $session->getSessionId();
```

---

## SessionInterface

**Namespace:** `Toolkit\Session\Contracts`

Contract defining session operations.

### Methods

```php
interface SessionInterface
{
    public function set(string $key, $value, ?int $ttl = null): void;
    public function get(string $key): mixed;
    public function delete(string $key): void;
    public function gc(): void;
    public function has(string $key): bool;
    public function all(): array;
    public function clear(): void;
}
```

---

## SessionData

**Namespace:** `Toolkit\Session\Data`

Value object representing session state.

### Properties

- `id` (string): Session identifier
- `data` (array): Key-value pairs
- `expiries` (array): Expiration timestamps per key
- `createdAt` (int): Creation timestamp
- `updatedAt` (int): Last update timestamp

### Methods

#### toArray()

```php
public function toArray(): array
```

Converts the object to an array.

#### fromArray()

```php
public static function fromArray(array $data): self
```

Creates instance from array.

#### isExpired()

```php
public function isExpired(string $key): bool
```

Checks if a specific key is expired.

#### getExpiry()

```php
public function getExpiry(string $key): ?int
```

Gets expiration timestamp for a key.

---

## SessionFileStorage

**Namespace:** `Toolkit\Session\Storage`

Handles file-based persistence.

### Methods

#### read()

```php
public function read(string $sessionId): ?array
```

Reads and decrypts session data from file.

#### write()

```php
public function write(string $sessionId, array $data): void
```

Encrypts and writes session data to file.

#### delete()

```php
public function delete(string $sessionId): bool
```

Deletes session file.

#### exists()

```php
public function exists(string $sessionId): bool
```

Checks if session file exists.

#### getFilePath()

```php
public function getFilePath(string $sessionId): string
```

Returns full path to session file.

---

## SessionLockManager

**Namespace:** `Toolkit\Session\Storage`

Manages file locking for atomic operations.

### Methods

#### lockRead()

```php
public function lockRead(string $filePath): resource
```

Acquires shared lock for reading.

#### lockWrite()

```php
public function lockWrite(string $filePath): resource
```

Acquires exclusive lock for writing.

#### unlock()

```php
public function unlock($handle): void
```

Releases file lock.

#### retry()

```php
public function retry(callable $callback, int $attempts): mixed
```

Executes callback with retry logic on lock failure.

---

## SessionEncryptor

**Namespace:** `Toolkit\Session\Encryption`

Encrypts session data.

### Methods

#### encrypt()

```php
public function encrypt(string $data): string
```

Encrypts data using configured method (XOR or OpenSSL).

---

## SessionDecryptor

**Namespace:** `Toolkit\Session\Encryption`

Decrypts session data.

### Methods

#### decrypt()

```php
public function decrypt(string $encrypted): string
```

Decrypts data using configured method.

---

## SessionConfig

**Namespace:** `Toolkit\Session\Config`

Static configuration management.

### Static Properties

| Property | Type | Default | Description |
|----------|------|---------|-------------|
| `$storageDir` | string | `sessions/` | Session storage directory |
| `$encryptionKey` | string | `'default-secret-key-change-me'` | Encryption key |
| `$defaultTtl` | int | `3600` | Default TTL in seconds |
| `$encryptionMethod` | string | `'xor'` | Encryption method |
| `$lockRetryAttempts` | int | `5` | Lock retry attempts |
| `$lockRetryDelay` | int | `100` | Lock retry delay (ms) |

### Methods

#### Getters

```php
SessionConfig::getStorageDir(): string
SessionConfig::getEncryptionKey(): string
SessionConfig::getDefaultTtl(): int
SessionConfig::getEncryptionMethod(): string
SessionConfig::getLockRetryAttempts(): int
SessionConfig::getLockRetryDelay(): int
```

#### Setters

```php
SessionConfig::setStorageDir(string $dir): void
SessionConfig::setEncryptionKey(string $key): void
SessionConfig::setDefaultTtl(int $ttl): void
SessionConfig::setEncryptionMethod(string $method): void
SessionConfig::setLockRetryAttempts(int $attempts): void
SessionConfig::setLockRetryDelay(int $delay): void
```

---

## SessionGarbageCollector

**Namespace:** `Toolkit\Session\GC`

Cleans up expired session files.

### Methods

#### collect()

```php
public function collect(int $maxLifetime = 86400): int
```

**Parameters:**
- `$maxLifetime` (int): Maximum lifetime in seconds (default: 24 hours)

**Returns:** `int` - Number of files removed

**Example:**
```php
$collector = new SessionGarbageCollector();
$removed = $collector->collect(3600); // Remove files older than 1 hour
echo "Removed {$removed} files";
```

---

## SessionHelper

**Namespace:** `Toolkit\Session\Helpers`

Utility functions for session management.

### Methods

#### generateSessionId()

```php
public static function generateSessionId(): string
```

Generates a secure random session ID (32 hex characters).

**Example:**
```php
$id = SessionHelper::generateSessionId();
// e.g., "a3f2b8c9d4e5f6a7b8c9d0e1f2a3b4c5"
```

#### validateSessionId()

```php
public static function validateSessionId(string $id): bool
```

Validates session ID format (hexadecimal, 32 chars).

**Example:**
```php
if (SessionHelper::validateSessionId($id)) {
    // Valid ID
}
```

---

## Exceptions

### SessionException

**Namespace:** `Toolkit\Session\Exceptions`

Base exception for session errors.

```php
throw new SessionException("Error message");
```

### SessionExpiredException

**Namespace:** `Toolkit\Session\Exceptions`

Thrown when accessing expired session data.

```php
throw new SessionExpiredException("Session has expired");
```

### SessionNotFoundException

**Namespace:** `Toolkit\Session\Exceptions`

Thrown when session or key is not found.

```php
throw new SessionNotFoundException("Session not found");
```

---

## Related Documentation

- [Installation Guide](installation.md)
- [Usage Guide](usage.md)
- [Testing Guide](testing.md)
