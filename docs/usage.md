# Usage Guide

## Quick Start

```php
<?php
require_once __DIR__ . '/src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;

// Create and start session
$session = new SessionManager();
$session->start();

// Set data
$session->set('user_id', 123);
$session->set('username', 'john_doe');

// Get data
echo $session->get('username'); // Output: john_doe

// Save changes
$session->save();
```

## Core Operations

### Setting Values

```php
// Set with default TTL
$session->set('key', 'value');

// Set with custom TTL (5 minutes)
$session->set('otp', '123456', 300);

// Set complex data types
$session->set('cart', [
    'items' => ['product1', 'product2'],
    'total' => 99.99
]);

$session->set('user', (object)[
    'id' => 1,
    'name' => 'Alice'
]);
```

### Getting Values

```php
// Simple retrieval
$value = $session->get('key');

// Returns null if key doesn't exist or is expired
$otp = $session->get('otp'); // null if expired

// Check existence before getting
if ($session->has('user_id')) {
    $userId = $session->get('user_id');
}
```

### Deleting Values

```php
// Delete a single key
$session->delete('temp_data');

// Delete multiple keys
$session->delete('key1');
$session->delete('key2');
```

### Checking Existence

```php
// Check if key exists and is not expired
if ($session->has('logged_in')) {
    echo "User is logged in";
}

// Note: has() returns false for expired keys
$session->set('temp', 'value', 5);
sleep(6);
var_dump($session->has('temp')); // bool(false)
```

### Getting All Data

```php
// Get all non-expired session data
$data = $session->all();

foreach ($data as $key => $value) {
    echo "{$key}: {$value}\n";
}
```

### Clearing Session

```php
// Remove all data but keep session file
$session->clear();

// Completely destroy session (delete file + clear cookie)
$session->destroy();
```

## Working with TTL

### Understanding TTL

TTL (Time To Live) determines how long a key remains valid:

```php
// This key expires in 10 seconds
$session->set('verification_code', 'ABC123', 10);

// After 10 seconds:
$code = $session->get('verification_code'); // Returns null
$session->has('verification_code'); // Returns false
```

### TTL Best Practices

```php
// Short-lived: OTP, verification codes (5-10 minutes)
$session->set('otp', $code, 300);

// Medium-lived: Form tokens, temporary preferences (1 hour)
$session->set('csrf_token', $token, 3600);

// Long-lived: User sessions, shopping carts (24 hours)
$session->set('cart', $items, 86400);

// Very long-lived: Remember me tokens (7 days)
$session->set('remember_token', $token, 604800);
```

## Session ID Management

### Generating Session IDs

```php
use Toolkit\Session\Helpers\SessionHelper;

// Generate a new secure session ID
$newId = SessionHelper::generateSessionId();
echo $newId; // e.g., "a3f2b8c9d4e5f6a7b8c9d0e1f2a3b4c5"

// Validate a session ID
if (SessionHelper::validateSessionId($id)) {
    // Safe to use
}
```

### Using Specific Session ID

```php
// Create session with existing ID
$session = new SessionManager($existingId);
$session->start();

// Retrieve ID from cookie
$sessionId = $_COOKIE['SESSION_ID'] ?? null;
$session = new SessionManager($sessionId);
```

### Regenerating Session ID

```php
// For security, regenerate ID after login
$oldId = $session->getSessionId();
$newSession = new SessionManager();
$newSession->start();

// Copy important data
$newSession->set('user_id', $session->get('user_id'));
$newSession->set('logged_in', true);

// Destroy old session
$session->destroy();

$newSession->save();
```

## Real-World Examples

### User Authentication System

```php
class AuthService
{
    private SessionManager $session;
    
    public function __construct()
    {
        $this->session = new SessionManager();
        $this->session->start();
    }
    
    public function login(string $username, string $password): bool
    {
        // Validate credentials (pseudo-code)
        $user = $this->validateCredentials($username, $password);
        
        if ($user) {
            // Regenerate session ID for security
            $this->session->set('user_id', $user->id, 7200);
            $this->session->set('username', $user->username, 7200);
            $this->session->set('role', $user->role, 7200);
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
    
    public function getCurrentUser(): ?array
    {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $this->session->get('user_id'),
            'username' => $this->session->get('username'),
            'role' => $this->session->get('role')
        ];
    }
    
    public function logout(): void
    {
        $this->session->destroy();
    }
    
    private function validateCredentials(string $username, string $password): ?object
    {
        // Your credential validation logic here
        return null;
    }
}
```

### Shopping Cart

```php
class ShoppingCart
{
    private SessionManager $session;
    
    public function __construct()
    {
        $this->session = new SessionManager();
        $this->session->start();
    }
    
    public function addItem(int $productId, int $quantity = 1): void
    {
        $cart = $this->session->get('cart') ?? [];
        
        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }
        
        $this->session->set('cart', $cart, 86400); // 24 hours
        $this->session->save();
    }
    
    public function removeItem(int $productId): void
    {
        $cart = $this->session->get('cart') ?? [];
        unset($cart[$productId]);
        
        $this->session->set('cart', $cart, 86400);
        $this->session->save();
    }
    
    public function getItems(): array
    {
        return $this->session->get('cart') ?? [];
    }
    
    public function getTotalItems(): int
    {
        $cart = $this->getItems();
        return array_sum($cart);
    }
    
    public function clear(): void
    {
        $this->session->delete('cart');
        $this->session->save();
    }
}
```

### CSRF Token Protection

```php
class CsrfProtection
{
    private SessionManager $session;
    
    public function __construct()
    {
        $this->session = new SessionManager();
        $this->session->start();
    }
    
    public function generateToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->session->set('csrf_token', $token, 3600);
        $this->session->save();
        return $token;
    }
    
    public function validateToken(string $token): bool
    {
        $storedToken = $this->session->get('csrf_token');
        
        if (!$storedToken) {
            return false;
        }
        
        $isValid = hash_equals($storedToken, $token);
        
        // Invalidate token after use (one-time tokens)
        if ($isValid) {
            $this->session->delete('csrf_token');
            $this->session->save();
        }
        
        return $isValid;
    }
}
```

## Error Handling

```php
use Toolkit\Session\Exceptions\SessionException;
use Toolkit\Session\Exceptions\SessionExpiredException;
use Toolkit\Session\Exceptions\SessionNotFoundException;

try {
    $session = new SessionManager();
    $session->start();
    $session->set('data', $value);
    $session->save();
} catch (SessionException $e) {
    error_log("Session error: " . $e->getMessage());
    echo "An error occurred. Please try again.";
} catch (\Exception $e) {
    error_log("Unexpected error: " . $e->getMessage());
}
```

## Next Steps

- [Installation Guide](installation.md) - Setup and configuration
- [API Reference](api.md) - Complete method documentation
- [Testing Guide](testing.md) - Debugging and testing strategies
