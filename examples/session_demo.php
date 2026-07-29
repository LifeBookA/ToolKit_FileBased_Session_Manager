<?php

declare(strict_types=1);

/**
 * Session Demo - File-based Session Manager Example
 * 
 * This demo shows how to use the Toolkit Session Manager with:
 * - TTL (Time To Live) for session keys
 * - Encryption of session data
 * - Automatic expiration handling
 */

// Bootstrap the Toolkit
require_once __DIR__ . '/../src/Bootstrap.php';
Toolkit\Bootstrap::init();

use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Helpers\SessionHelper;
use Toolkit\Session\SessionManager;

// Configure session settings
SessionConfig::setDefaultTtl(3600); // 1 hour default
SessionConfig::setEncryptionMethod('xor'); // or 'openssl'

echo "==============================================\n";
echo "   Toolkit Session Manager Demo\n";
echo "==============================================\n\n";

// Create a new session manager with a specific session ID for demo purposes
$sessionId = SessionHelper::generateSessionId();
echo "[INFO] Generated Session ID: {$sessionId}\n\n";

$session = new SessionManager($sessionId);

// Start the session
$session->start();
echo "[INFO] Session started\n\n";

// Set some values with different TTLs
echo "--- Setting Session Values ---\n";

// User data with short TTL (10 seconds for demo)
$session->set('user', 'Ali', 10);
echo "[SET] user => 'Ali' (TTL: 10 seconds)\n";

// Cart data with longer TTL (30 seconds for demo)
$session->set('cart', ['item1', 'item2', 'item3'], 30);
echo "[SET] cart => ['item1', 'item2', 'item3'] (TTL: 30 seconds)\n";

// Settings with default TTL
$session->set('settings', ['theme' => 'dark', 'lang' => 'fa']);
echo "[SET] settings => ['theme' => 'dark', 'lang' => 'fa'] (TTL: default)\n\n";

// Display all session data
echo "--- Current Session Data ---\n";
echo "Session ID: " . $session->getSessionId() . "\n";
echo "All data:\n";
print_r($session->all());
echo "\n";

// Check if keys exist
echo "--- Checking Key Existence ---\n";
echo "has('user'): " . ($session->has('user') ? 'true' : 'false') . "\n";
echo "has('cart'): " . ($session->has('cart') ? 'true' : 'false') . "\n";
echo "has('nonexistent'): " . ($session->has('nonexistent') ? 'true' : 'false') . "\n\n";

// Get individual values
echo "--- Getting Individual Values ---\n";
echo "get('user'): " . var_export($session->get('user'), true) . "\n";
echo "get('cart'): " . var_export($session->get('cart'), true) . "\n";
echo "get('settings'): " . var_export($session->get('settings'), true) . "\n\n";

// Wait for the 'user' key to expire
echo "--- Waiting 12 seconds for 'user' key to expire... ---\n";
sleep(12);
echo "[DONE] Slept for 12 seconds\n\n";

// Try to get expired key
echo "--- After Expiration ---\n";
$userValue = $session->get('user');
echo "get('user'): " . var_export($userValue, true) . " (should be null - expired)\n";
echo "has('user'): " . ($session->has('user') ? 'true' : 'false') . " (should be false)\n\n";

// Cart should still be valid
echo "get('cart'): " . var_export($session->get('cart'), true) . " (still valid)\n\n";

// Delete a key
echo "--- Deleting 'cart' Key ---\n";
$session->delete('cart');
echo "[DELETE] cart key removed\n";
echo "has('cart'): " . ($session->has('cart') ? 'true' : 'false') . "\n\n";

// Set new value
echo "--- Setting New Value ---\n";
$session->set('last_action', time());
echo "[SET] last_action => " . $session->get('last_action') . "\n\n";

// Clear all data
echo "--- Clearing All Session Data ---\n";
$session->clear();
echo "[CLEAR] All data cleared\n";
echo "all(): " . var_export($session->all(), true) . "\n\n";

// Set final data and save
echo "--- Final Data and Save ---\n";
$session->set('final_test', 'Success!');
$session->set('timestamp', date('Y-m-d H:i:s'));
echo "[SET] final_test => 'Success!'\n";
echo "[SET] timestamp => '" . $session->get('timestamp') . "'\n\n";

// Save session to file
$session->save();
echo "[SAVE] Session saved to file\n\n";

// Show storage directory
echo "--- Storage Information ---\n";
echo "Storage Directory: " . SessionConfig::getStorageDir() . "\n";
echo "Session File: sess_{$sessionId}.json\n\n";

// Demonstrate garbage collection
echo "--- Garbage Collection ---\n";
$session->gc();
echo "[GC] Garbage collection executed\n\n";

echo "==============================================\n";
echo "   Demo Completed Successfully!\n";
echo "==============================================\n";
