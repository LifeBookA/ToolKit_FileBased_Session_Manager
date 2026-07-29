# Installation Guide

## Prerequisites

- PHP 8.2 or higher
- PHP extensions: `json`, `openssl` (optional, for AES encryption)
- Write permissions for the session storage directory

## Installation Steps

### 1. Copy Files

Copy the entire `Toolkit` directory to your project:

```bash
cp -r Toolkit /path/to/your/project/
```

Or download and extract the archive.

### 2. Include Bootstrap

Add the bootstrap file at the beginning of your application:

```php
<?php
require_once __DIR__ . '/Toolkit/src/Bootstrap.php';

// Initialize error reporting and timezone
Toolkit\Bootstrap::init();
```

### 3. Verify Autoloading

Test that classes are loading correctly:

```php
use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

// Should not throw any errors
$config = SessionConfig::getDefaultTtl();
echo "Autoloading works! Default TTL: {$config} seconds";
```

## Configuration

### Basic Configuration

```php
use Toolkit\Session\Config\SessionConfig;

// Set a secure encryption key (REQUIRED for production!)
SessionConfig::setEncryptionKey(bin2hex(random_bytes(32)));

// Set session storage directory (should not be web-accessible)
SessionConfig::setStorageDir('/var/lib/php/sessions');

// Set default TTL in seconds (1 hour)
SessionConfig::setDefaultTtl(3600);
```

### Advanced Configuration

```php
// Choose encryption method: 'xor' (fast) or 'openssl' (secure)
SessionConfig::setEncryptionMethod('openssl');

// Configure file locking retry mechanism
SessionConfig::setLockRetryAttempts(5);
SessionConfig::setLockRetryDelay(100); // milliseconds
```

### Configuration Options Reference

| Option | Default | Description |
|--------|---------|-------------|
| `storageDir` | `sessions/` | Directory to store session files |
| `encryptionKey` | `'default-secret-key-change-me'` | Key for encryption |
| `defaultTtl` | `3600` | Default time-to-live in seconds |
| `encryptionMethod` | `'xor'` | Encryption algorithm |
| `lockRetryAttempts` | `5` | Number of lock retry attempts |
| `lockRetryDelay` | `100` | Delay between retries (ms) |

## Directory Permissions

Ensure the session storage directory is writable:

```bash
mkdir -p /var/lib/php/sessions
chown www-data:www-data /var/lib/php/sessions
chmod 700 /var/lib/php/sessions
```

## Next Steps

- [Usage Guide](usage.md) - Learn how to use the session manager
- [API Reference](api.md) - Complete class and method documentation
- [Testing Guide](testing.md) - How to test and debug sessions
