# Session Manager Documentation

## Overview

The Toolkit Session Manager provides a robust, file-based session management system with encryption and TTL (Time To Live) support. It's designed for PHP 8.2+ and requires no external dependencies.

## Architecture

### Core Components

1. **SessionManager** - Main class implementing session operations
2. **SessionInterface** - Contract defining session methods
3. **SessionData** - Value object for session data storage
4. **SessionFileStorage** - File-based persistence layer
5. **SessionLockManager** - File locking mechanism
6. **SessionEncryptor/SessionDecryptor** - Encryption handlers
7. **SessionConfig** - Configuration management
8. **SessionGarbageCollector** - Cleanup utility
9. **SessionHelper** - Utility functions

### Data Flow

```
User Request → SessionManager → SessionData → SessionEncryptor → SessionFileStorage → File System
                    ↓
              SessionLockManager (for atomic operations)
                    ↓
              SessionGarbageCollector (periodic cleanup)
```

## Detailed Usage

### Initialization

```php
use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

// Configure before creating session
SessionConfig::setEncryptionKey('my-secret-key-123');
SessionConfig::setDefaultTtl(7200); // 2 hours

// Create session manager
$session = new SessionManager();
$session->start();
```

### Session ID Management

```php
use Toolkit\Session\Helpers\SessionHelper;

// Generate new session ID
$newId = SessionHelper::generateSessionId();

// Validate session ID
if (SessionHelper::validateSessionId($id)) {
    $session = new SessionManager($id);
}
```

### Working with TTL

```php
// Set with default TTL
$session->set('user', 'John');

// Set with custom TTL (5 minutes)
$session->set('otp', '123456', 300);

// Check expiration status
if ($session->has('otp')) {
    echo "OTP is still valid";
} else {
    echo "OTP has expired";
}
```

### Encryption Methods

#### XOR Encryption (Default)
Fast, lightweight encryption suitable for general use.

```php
SessionConfig::setEncryptionMethod('xor');
```

#### OpenSSL AES-256-CBC
Stronger encryption for sensitive data (requires openssl extension).

```php
SessionConfig::setEncryptionMethod('openssl');
```

### Error Handling

```php
use Toolkit\Session\Exceptions\SessionException;
use Toolkit\Session\Exceptions\SessionExpiredException;
use Toolkit\Session\Exceptions\SessionNotFoundException;

try {
    $session->set('key', 'value');
    $session->save();
} catch (SessionException $e) {
    error_log("Session error: " . $e->getMessage());
}
```

## Best Practices

### Security

1. **Change Default Encryption Key**
   ```php
   SessionConfig::setEncryptionKey(bin2hex(random_bytes(32)));
   ```

2. **Use Secure Storage Directory**
   ```php
   SessionConfig::setStorageDir('/var/lib/sessions');
   // Ensure directory is not web-accessible
   ```

3. **Set Secure Cookie Options** (in production)
   ```php
   setcookie('SESSION_ID', $id, [
       'secure' => true,      // HTTPS only
       'httponly' => true,    // No JavaScript access
       'samesite' => 'Strict' // CSRF protection
   ]);
   ```

### Performance

1. **Run Garbage Collection Periodically**
   ```php
   // In cron job or low-traffic period
   $collector = new \Toolkit\Session\GC\SessionGarbageCollector();
   $collector->collect(3600);
   ```

2. **Use Appropriate TTL Values**
   - Short-lived data: 300-600 seconds
   - User sessions: 3600-7200 seconds
   - Remember me: 604800 seconds (1 week)

3. **Batch Operations**
   ```php
   // Instead of multiple save() calls
   $session->set('a', 1);
   $session->set('b', 2);
   $session->set('c', 3);
   $session->save(); // Single write operation
   ```

## Troubleshooting

### Common Issues

1. **Session Not Persisting**
   - Check storage directory permissions (should be writable)
   - Ensure `save()` is called after setting values
   - Verify encryption key is consistent

2. **Premature Expiration**
   - Check TTL values are appropriate
   - Verify server time is synchronized
   - Check `SessionConfig::$defaultTtl` value

3. **Lock Timeout Errors**
   - Increase retry attempts: `SessionConfig::setLockRetryAttempts(10)`
   - Check for concurrent access patterns
   - Verify file system supports flock()

## Examples

### User Authentication

```php
class Auth
{
    private SessionManager $session;
    
    public function __construct()
    {
        $this->session = new SessionManager();
        $this->session->start();
    }
    
    public function login(string $username, string $password): bool
    {
        // Validate credentials...
        if ($valid) {
            $this->session->set('user_id', $userId);
            $this->session->set('username', $username);
            $this->session->set('logged_in', true, 7200);
            $this->session->save();
            return true;
        }
        return false;
    }
    
    public function isLoggedIn(): bool
    {
        return $this->session->has('logged_in') && 
               $this->session->get('logged_in') === true;
    }
    
    public function logout(): void
    {
        $this->session->destroy();
    }
}
```

### Shopping Cart

```php
class Cart
{
    private SessionManager $session;
    
    public function __construct()
    {
        $this->session = new SessionManager();
        $this->session->start();
    }
    
    public function add(int $productId, int $quantity): void
    {
        $cart = $this->session->get('cart') ?? [];
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        $this->session->set('cart', $cart, 86400); // 24 hours
        $this->session->save();
    }
    
    public function getItems(): array
    {
        return $this->session->get('cart') ?? [];
    }
    
    public function clear(): void
    {
        $this->session->delete('cart');
        $this->session->save();
    }
}
```

## API Reference

See the main README.md for complete API documentation.
