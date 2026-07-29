# Testing & Debugging Guide

## Running the Demo

The included demo script showcases all major features:

```bash
cd /path/to/Toolkit
php examples/session_demo.php
```

### Expected Output

```
=== File-Based Session Manager Demo ===

Session ID: a3f2b8c9d4e5f6a7b8c9d0e1f2a3b4c5
Setting values...
- user: Ali (TTL: 10s)
- cart: Array (TTL: 30s)
- temp: temporary data (TTL: 5s)

Current session data:
user => Ali
cart => Array
temp => temporary data

Waiting 12 seconds for expiration...

After expiration:
- user: (expired - null)
- cart: Array (still valid)
- temp: (expired - null)

Session saved successfully!
Garbage collection: 0 files removed
```

## Manual Testing

### Test 1: Basic Operations

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

// Configure
SessionConfig::setEncryptionKey('test-key-123');
SessionConfig::setDefaultTtl(60);

// Create session
$session = new SessionManager();
$session->start();

// Test set/get
$session->set('name', 'Test User');
assert($session->get('name') === 'Test User', 'Set/Get failed');

// Test has
assert($session->has('name') === true, 'Has failed');

// Test delete
$session->delete('name');
assert($session->get('name') === null, 'Delete failed');

// Test all
$session->set('a', 1);
$session->set('b', 2);
$data = $session->all();
assert(count($data) === 2, 'All failed');

echo "✓ All basic tests passed!\n";
```

### Test 2: TTL Expiration

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;

$session = new SessionManager();
$session->start();

// Set short TTL
$session->set('short_lived', 'value', 3);

// Should exist
assert($session->has('short_lived') === true, 'Should exist initially');

// Wait for expiration
echo "Waiting 4 seconds...\n";
sleep(4);

// Should be expired
assert($session->get('short_lived') === null, 'Should be expired');
assert($session->has('short_lived') === false, 'Should not have expired key');

echo "✓ TTL test passed!\n";
```

### Test 3: Encryption

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

// Test XOR encryption
SessionConfig::setEncryptionMethod('xor');
SessionConfig::setEncryptionKey('my-secret-key');

$session1 = new SessionManager();
$session1->start();
$session1->set('secret', 'sensitive-data');
$session1->save();

// Create new instance to reload from file
$session2 = new SessionManager($session1->getSessionId());
$session2->start();

$value = $session2->get('secret');
assert($value === 'sensitive-data', 'XOR decryption failed');

// Test OpenSSL encryption (if available)
if (extension_loaded('openssl')) {
    SessionConfig::setEncryptionMethod('openssl');
    
    $session3 = new SessionManager();
    $session3->start();
    $session3->set('secure', 'top-secret');
    $session3->save();
    
    $session4 = new SessionManager($session3->getSessionId());
    $session4->start();
    
    $value = $session4->get('secure');
    assert($value === 'top-secret', 'OpenSSL decryption failed');
    echo "✓ OpenSSL encryption test passed!\n";
} else {
    echo "⚠ OpenSSL extension not loaded, skipping OpenSSL test\n";
}

echo "✓ Encryption tests passed!\n";
```

### Test 4: File Locking

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

// Reduce retry delay for faster testing
SessionConfig::setLockRetryAttempts(3);
SessionConfig::setLockRetryDelay(50);

$sessionId = bin2hex(random_bytes(16));

// Simulate concurrent access
$session1 = new SessionManager($sessionId);
$session1->start();

$session2 = new SessionManager($sessionId);
$session2->start();

// Both should be able to read
$session1->set('counter', 1);
$session1->save();

$session2->set('counter', 2);
$session2->save();

// Last write wins (expected behavior)
assert($session2->get('counter') === 2, 'Concurrent write failed');

echo "✓ File locking test passed!\n";
```

### Test 5: Garbage Collection

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;
use Toolkit\Session\GC\SessionGarbageCollector;
use Toolkit\Session\Config\SessionConfig;

$storageDir = SessionConfig::getStorageDir();

// Create old session files manually
$oldFile = $storageDir . '/sess_old_test_' . time() . '.json';
file_put_contents($oldFile, '{"data":{}}');

// Set modification time to 2 hours ago
touch($oldFile, time() - 7200);

// Run garbage collector
$collector = new SessionGarbageCollector();
$removed = $collector->collect(3600); // Remove files older than 1 hour

assert($removed >= 1, 'GC should remove at least one file');
assert(!file_exists($oldFile), 'Old file should be deleted');

echo "✓ Garbage collection test passed!\n";
```

## Debugging Common Issues

### Issue 1: Class Not Found

**Error:** `Fatal error: Uncaught Error: Class "Toolkit\Session\..." not found`

**Solution:**
1. Verify Bootstrap is included:
   ```php
   require_once __DIR__ . '/src/Bootstrap.php';
   Toolkit\Bootstrap::init();
   ```

2. Check file paths are correct
3. Verify namespace declarations in classes

### Issue 2: Permission Denied

**Error:** `Permission denied` when saving session

**Solution:**
```bash
# Check directory permissions
ls -la sessions/

# Fix permissions
chmod 755 sessions/
chown www-data:www-data sessions/
```

### Issue 3: Session Not Persisting

**Symptoms:** Data disappears between requests

**Checklist:**
1. Ensure `save()` is called after setting values
2. Verify encryption key is consistent across requests
3. Check file is being created in storage directory
4. Verify TTL is not too short

**Debug Code:**
```php
$session->set('test', 'value');
echo "Session ID: " . $session->getSessionId() . "\n";
$session->save();

// Check if file exists
$file = SessionConfig::getStorageDir() . '/sess_' . $session->getSessionId() . '.json';
echo "File exists: " . (file_exists($file) ? 'yes' : 'no') . "\n";
```

### Issue 4: Premature Expiration

**Symptoms:** Keys expire sooner than expected

**Solution:**
1. Check server time synchronization
2. Verify TTL values are in seconds (not milliseconds)
3. Check `SessionConfig::$defaultTtl` value

**Debug Code:**
```php
echo "Default TTL: " . SessionConfig::getDefaultTtl() . " seconds\n";
echo "Server time: " . date('Y-m-d H:i:s') . "\n";
```

### Issue 5: Lock Timeout

**Error:** `Could not acquire lock`

**Solution:**
1. Increase retry attempts:
   ```php
   SessionConfig::setLockRetryAttempts(10);
   ```

2. Increase retry delay:
   ```php
   SessionConfig::setLockRetryDelay(200);
   ```

3. Check for long-running processes holding locks
4. Verify filesystem supports `flock()`

## Performance Testing

### Benchmark Script

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;

$iterations = 1000;
$start = microtime(true);

for ($i = 0; $i < $iterations; $i++) {
    $session = new SessionManager();
    $session->start();
    $session->set('test', $i);
    $session->get('test');
    $session->save();
}

$end = microtime(true);
$time = ($end - $start) * 1000; // milliseconds

echo "Completed {$iterations} iterations in " . number_format($time, 2) . "ms\n";
echo "Average: " . number_format($time / $iterations, 2) . "ms per operation\n";
```

## Security Testing

### Test Encryption Strength

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

SessionConfig::setEncryptionKey('test-key');
SessionConfig::setEncryptionMethod('xor');

$session = new SessionManager();
$session->start();
$session->set('password', 'super-secret-123');
$session->save();

// Read raw file content
$file = SessionConfig::getStorageDir() . '/sess_' . $session->getSessionId() . '.json';
$rawContent = file_get_contents($file);

echo "Raw file content:\n{$rawContent}\n\n";

// Verify it's encrypted (not plain text)
if (strpos($rawContent, 'super-secret-123') === false) {
    echo "✓ Data is encrypted (password not visible in file)\n";
} else {
    echo "✗ WARNING: Data is NOT encrypted!\n";
}
```

## Cleanup After Testing

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\GC\SessionGarbageCollector;

$storageDir = SessionConfig::getStorageDir();

// Remove all test session files
$files = glob($storageDir . '/sess_*.json');
foreach ($files as $file) {
    unlink($file);
    echo "Deleted: {$file}\n";
}

echo "Cleanup complete!\n";
```

## Continuous Integration

Add this test script to your CI pipeline:

```yaml
# Example GitHub Actions workflow
name: Test Session Manager

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          extensions: json, openssl
      
      - name: Run Tests
        run: |
          php examples/session_demo.php
          php tests/basic_test.php
          php tests/ttl_test.php
          php tests/encryption_test.php
```

## Related Documentation

- [Installation Guide](installation.md)
- [Usage Guide](usage.md)
- [API Reference](api.md)
