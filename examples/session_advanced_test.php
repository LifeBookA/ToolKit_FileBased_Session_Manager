<?php

require_once __DIR__ . '/../src/Bootstrap.php';
\Toolkit\Bootstrap::init();

use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

echo "=== Advanced Session Manager Tests ===\n\n";

// Configure a shorter TTL for testing
SessionConfig::setDefaultTtl(5); // 5 seconds for quick tests

// Test 1: Basic Set/Get
echo "Test 1: Basic Set/Get\n";
$session = new SessionManager();
$session->start();
$session->set('user', 'Alice');
$session->set('role', 'admin');
echo "Set user=Alice, role=admin\n";
echo "Get user: " . $session->get('user') . "\n";
echo "Get role: " . $session->get('role') . "\n\n";

// Test 2: Flash Messages
echo "Test 2: Flash Messages\n";
$session->flash('success', 'User created successfully!');
$session->save();
echo "Flash message set: 'success'\n";

// Simulate next request by creating a new instance with same ID
$id = $session->getSessionId();
$session2 = new SessionManager($id);
$session2->start();
$flashValue = $session2->getFlash('success');
echo "Retrieved flash message: " . ($flashValue ?? 'NULL') . "\n";
echo "Trying to retrieve again (should be NULL): " . ($session2->getFlash('success') ?? 'NULL') . "\n\n";

// Test 3: Session Regeneration
echo "Test 3: Session Regeneration\n";
$oldId = $session2->getSessionId();
echo "Old Session ID: $oldId\n";
$newId = $session2->regenerate();
echo "New Session ID: $newId\n";
echo "Data preserved after regeneration? User: " . ($session2->get('user') ?? 'LOST') . "\n\n";

// Test 4: TTL Expiration
echo "Test 4: TTL Expiration (Waiting 6 seconds)...\n";
$session3 = new SessionManager($newId);
$session3->start();
$session3->set('temp_key', 'temp_value', 5); // 5 seconds TTL
echo "Set 'temp_key' with 5s TTL\n";
echo "Value now: " . ($session3->get('temp_key') ?? 'NULL') . "\n";
echo "Waiting 6 seconds...\n";
sleep(6);
// New instance to simulate fresh load
$session4 = new SessionManager($newId);
$session4->start();
$val = $session4->get('temp_key');
echo "Value after expiration: " . ($val ?? 'NULL (Correctly Expired)') . "\n\n";

// Test 5: Has and Delete
echo "Test 5: Has and Delete\n";
$session4->set('to_delete', 'gone_soon');
echo "Has 'to_delete': " . ($session4->has('to_delete') ? 'YES' : 'NO') . "\n";
$session4->delete('to_delete');
echo "After delete, has 'to_delete': " . ($session4->has('to_delete') ? 'YES' : 'NO') . "\n\n";

// Test 6: All and Clear
echo "Test 6: All and Clear\n";
$session4->set('k1', 'v1');
$session4->set('k2', 'v2');
echo "All data before clear: " . json_encode($session4->all()) . "\n";
$session4->clear();
echo "All data after clear: " . json_encode($session4->all()) . "\n\n";

// Test 7: Garbage Collection
echo "Test 7: Garbage Collection\n";
$count = $session4->gc();
echo "GC executed. Files cleaned: $count\n\n";

echo "=== All Tests Completed Successfully ===\n";
