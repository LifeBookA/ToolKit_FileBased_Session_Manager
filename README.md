# Toolkit Session Manager

A file-based session management system with encryption and TTL support for PHP 8.2+.

## Features

- **File-based Storage**: Sessions are stored as encrypted JSON files
- **Encryption Support**: XOR cipher or OpenSSL AES-256-CBC encryption
- **TTL (Time To Live)**: Per-key expiration times
- **Automatic Expiration**: Expired keys return null and are cleaned up
- **File Locking**: Atomic read/write operations with retry mechanism
- **Garbage Collection**: Remove old session files automatically
- **No Dependencies**: Pure PHP, no Composer required

## Installation

1. Copy the `Toolkit` directory to your project
2. Include the bootstrap file in your application:

```php
require_once '/path/to/Toolkit/src/Bootstrap.php';
Toolkit\Bootstrap::init();
```

## Configuration

Configure session settings using `SessionConfig`:

```php
use Toolkit\Session\Config\SessionConfig;

// Set storage directory
SessionConfig::setStorageDir('/path/to/sessions');

// Set encryption key (change from default!)
SessionConfig::setEncryptionKey('your-secret-key');

// Set default TTL (in seconds)
SessionConfig::setDefaultTtl(3600);

// Set encryption method ('xor' or 'openssl')
SessionConfig::setEncryptionMethod('openssl');

// Configure lock retry settings
SessionConfig::setLockRetryAttempts(5);
SessionConfig::setLockRetryDelay(100); // milliseconds
```

## Usage

### Basic Session Operations

```php
use Toolkit\Session\SessionManager;

// Create a new session manager
$session = new SessionManager();

// Start the session (auto-starts on first operation)
$session->start();

// Set values
$session->set('user_id', 123);
$session->set('username', 'john_doe');

// Set with custom TTL (30 seconds)
$session->set('otp_code', '123456', 30);

// Get values
$userId = $session->get('user_id');
$username = $session->get('username');

// Check if key exists
if ($session->has('user_id')) {
    echo "User is logged in";
}

// Delete a key
$session->delete('otp_code');

// Get all data
$data = $session->all();

// Clear all data
$session->clear();

// Save session to file
$session->save();

// Destroy session
$session->destroy();
```

### TTL Example

```php
// Set a value that expires in 10 seconds
$session->set('temporary', 'data', 10);

// Before expiration
echo $session->get('temporary'); // outputs: data

// After 10 seconds
echo $session->get('temporary'); // outputs: null (expired)
```

### Working with Specific Session ID

```php
use Toolkit\Session\Helpers\SessionHelper;

// Generate a new session ID
$sessionId = SessionHelper::generateSessionId();

// Create session with specific ID
$session = new SessionManager($sessionId);

// Or retrieve from cookie
$session = new SessionManager($_COOKIE['SESSION_ID'] ?? null);
```

### Garbage Collection

```php
// Manual garbage collection (removes files older than 24 hours)
$session->gc();

// Or with custom lifetime
$collector = new \Toolkit\Session\GC\SessionGarbageCollector();
$removed = $collector->collect(3600); // Remove files older than 1 hour
echo "Removed {$removed} expired session files";
```

## API Reference

### SessionInterface Methods

| Method | Description |
|--------|-------------|
| `set(string $key, mixed $value, ?int $ttl = null): void` | Set a session value with optional TTL |
| `get(string $key): mixed` | Get a session value (null if not found/expired) |
| `delete(string $key): void` | Delete a session key |
| `has(string $key): bool` | Check if key exists and is not expired |
| `all(): array` | Get all non-expired session data |
| `clear(): void` | Clear all session data |
| `gc(): void` | Run garbage collection |

### SessionManager Additional Methods

| Method | Description |
|--------|-------------|
| `start(): void` | Start/load the session |
| `save(): void` | Save session to file |
| `destroy(): void` | Destroy session and delete file |
| `getSessionId(): string` | Get current session ID |

## Documentation

- [Installation Guide](docs/installation.md) - Setup and configuration
- [Usage Guide](docs/usage.md) - How to use the session manager with examples
- [API Reference](docs/api.md) - Complete class and method documentation
- [Testing Guide](docs/testing.md) - Debugging and testing strategies
- [Session Overview](docs/session.md) - Architecture and design details

## File Structure

```
Toolkit/
├── src/
│   ├── Autoloader.php
│   ├── Bootstrap.php
│   └── Session/
│       ├── Contracts/
│       │   └── SessionInterface.php
│       ├── Storage/
│       │   ├── SessionFileStorage.php
│       │   └── SessionLockManager.php
│       ├── Encryption/
│       │   ├── SessionEncryptor.php
│       │   └── SessionDecryptor.php
│       ├── Exceptions/
│       │   ├── SessionException.php
│       │   ├── SessionExpiredException.php
│       │   └── SessionNotFoundException.php
│       ├── Config/
│       │   └── SessionConfig.php
│       ├── GC/
│       │   └── SessionGarbageCollector.php
│       ├── Helpers/
│       │   └── SessionHelper.php
│       ├── Data/
│       │   └── SessionData.php
│       └── SessionManager.php
├── examples/
│   └── session_demo.php
└── docs/
    └── session.md
```

## Running the Demo

```bash
cd /path/to/Toolkit
php examples/session_demo.php
```

The demo will:
1. Create a new session
2. Set values with different TTLs
3. Wait for expiration
4. Demonstrate all session operations
5. Save and display results

## Security Notes

1. **Change the default encryption key** before using in production
2. Use **OpenSSL encryption** for sensitive data
3. Store session files in a **non-web-accessible directory**
4. Consider setting `secure` flag on cookies for HTTPS connections
5. Regularly run garbage collection to clean up old sessions

## License

MIT License - Feel free to use in your projects!
