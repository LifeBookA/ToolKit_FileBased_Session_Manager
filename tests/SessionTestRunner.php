<?php

declare(strict_types=1);

namespace Toolkit\Session\Tests;

// Load dependencies before class definition
require_once __DIR__ . '/../src/Session/Events/SessionEventListener.php';
require_once __DIR__ . '/../src/Session/Security/SessionIntegrity.php';
require_once __DIR__ . '/../src/Session/Config/SessionConfig.php';
require_once __DIR__ . '/../src/Session/Helpers/SessionHelper.php';
require_once __DIR__ . '/../src/Session/Data/SessionData.php';
require_once __DIR__ . '/../src/Session/Events/EventDispatcher.php';

use Toolkit\Session\Config\SessionConfig;
use Toolkit\Session\Helpers\SessionHelper;
use Toolkit\Session\Data\SessionData;
use Toolkit\Session\Security\SessionIntegrity;
use Toolkit\Session\Events\EventDispatcher;
use Toolkit\Session\Events\SessionEventListener;
use Toolkit\Session\Security\SessionSigner;
use Toolkit\Session\Metadata\SessionMetadata;

/**
 * Simple test runner for Session Manager components.
 */
class SessionTestRunner implements SessionEventListener
{
    private int $passed = 0;
    private int $failed = 0;
    private array $results = [];

    public function __construct()
    {
        echo "=== Toolkit Session Manager Test Suite ===\n\n";
    }

    /**
     * Run all tests.
     */
    public function runAll(): void
    {
        $this->testSessionHelper();
        $this->testSessionData();
        $this->testSessionIntegrity();
        $this->testEventDispatcher();
        $this->testSessionConfig();
        $this->testSessionSigner();
        $this->testSessionMetadata();
        
        $this->printSummary();
    }

    /**
     * Test SessionHelper methods.
     */
    private function testSessionHelper(): void
    {
        echo "Testing SessionHelper...\n";
        
        // Test generateSessionId
        $id1 = SessionHelper::generateSessionId();
        $id2 = SessionHelper::generateSessionId();
        
        $this->assert('Session ID is 64 characters', strlen($id1) === 64);
        $this->assert('Session IDs are unique', $id1 !== $id2);
        $this->assert('Session ID contains only hex chars', ctype_xdigit($id1));
        
        // Test validateSessionId
        $this->assert('Valid session ID validates', SessionHelper::validateSessionId($id1));
        $this->assert('Invalid session ID fails validation', !SessionHelper::validateSessionId('invalid-id!'));
        
        echo "  SessionHelper tests completed.\n\n";
    }

    /**
     * Test SessionData methods.
     */
    private function testSessionData(): void
    {
        echo "Testing SessionData...\n";
        
        $data = new SessionData('test-id');
        
        // Test set/get
        $data->set('user', 'Ali', 3600);
        $this->assert('Set value exists', $data->has('user'));
        $this->assert('Get returns correct value', $data->get('user') === 'Ali');
        
        // Test expiry
        $this->assert('Key is not expired initially', !$data->isExpired('user'));
        
        // Test delete
        $data->delete('user');
        $this->assert('Deleted key does not exist', !$data->has('user'));
        
        // Test metadata
        $data->setMetadata('ip', '127.0.0.1');
        $this->assert('Metadata set correctly', $data->getMetadata('ip') === '127.0.0.1');
        
        // Test signature
        $data->regenerateSignature();
        $this->assert('Signature generated', $data->getSignature() !== null);
        $this->assert('Signature verifies', $data->verifySignature());
        
        // Tamper with data
        $data->set('tampered', true);
        $this->assert('Tampered data fails signature check', !$data->verifySignature());
        
        echo "  SessionData tests completed.\n\n";
    }

    /**
     * Test SessionIntegrity methods.
     */
    private function testSessionIntegrity(): void
    {
        echo "Testing SessionIntegrity...\n";
        
        $data = 'test data';
        $signature = SessionIntegrity::sign($data);
        
        $this->assert('Signature is generated', strlen($signature) > 0);
        $this->assert('Signature verifies', SessionIntegrity::verify($data, $signature));
        $this->assert('Tampered data fails verification', !SessionIntegrity::verify('tampered', $signature));
        
        echo "  SessionIntegrity tests completed.\n\n";
    }

    /**
     * Test EventDispatcher.
     */
    private function testEventDispatcher(): void
    {
        echo "Testing EventDispatcher...\n";
        
        $dispatcher = new EventDispatcher();
        $dispatcher->addListener('session.start', $this);
        
        $eventFired = false;
        
        $testListener = new class implements SessionEventListener {
            public bool $fired = false;
            
            public function onSessionStart(string $sessionId): void { $this->fired = true; }
            public function onBeforeSave(string $sessionId, array $data): void {}
            public function onAfterSave(string $sessionId): void {}
            public function onSessionDestroy(string $sessionId): void {}
            public function onKeySet(string $sessionId, string $key, $value): void {}
            public function onKeyDelete(string $sessionId, string $key): void {}
        };
        
        $dispatcher->addListener('session.start', $testListener);
        $dispatcher->dispatch('session.start', 'test-session-id');
        
        $this->assert('Event dispatched to listener', $testListener->fired);
        
        echo "  EventDispatcher tests completed.\n\n";
    }

    /**
     * Test SessionConfig.
     */
    private function testSessionConfig(): void
    {
        echo "Testing SessionConfig...\n";
        
        $originalTtl = SessionConfig::getDefaultTtl();
        SessionConfig::setDefaultTtl(7200);
        $this->assert('TTL can be set', SessionConfig::getDefaultTtl() === 7200);
        SessionConfig::setDefaultTtl($originalTtl);
        
        $this->assert('Integrity check enabled by default', SessionConfig::isIntegrityCheckEnabled());
        SessionConfig::setIntegrityCheckEnabled(false);
        $this->assert('Integrity check can be disabled', !SessionConfig::isIntegrityCheckEnabled());
        SessionConfig::setIntegrityCheckEnabled(true);
        
        echo "  SessionConfig tests completed.\n\n";
    }

    /**
     * Test SessionSigner.
     */
    private function testSessionSigner(): void
    {
        echo "Testing SessionSigner...\n";
        
        $signer = new SessionSigner();
        $data = "test_session_data";
        $signature = $signer->sign($data);
        
        $this->assert('Signature length is correct (64 chars)', strlen($signature) === 64);
        $this->assert('Valid signature verified', $signer->verify($data, $signature));
        $this->assert('Invalid signature rejected', !$signer->verify($data, "invalid_signature"));
        $this->assert('Tampered data rejected', !$signer->verify($data . "tampered", $signature));
        
        echo "  SessionSigner tests completed.\n\n";
    }

    /**
     * Test SessionMetadata.
     */
    private function testSessionMetadata(): void
    {
        echo "Testing SessionMetadata...\n";
        
        $meta = new SessionMetadata('127.0.0.1', 'TestAgent/1.0');
        
        $this->assert('IP Address set correctly', $meta->getIpAddress() === '127.0.0.1');
        $this->assert('User Agent set correctly', $meta->getUserAgent() === 'TestAgent/1.0');
        $this->assert('Created At set correctly', $meta->getCreatedAt() > 0);
        
        sleep(1);
        $meta->updateActivity();
        $this->assert('Activity updated correctly', $meta->getLastActivityAt() > $meta->getCreatedAt());
        
        $array = $meta->toArray();
        $this->assert('toArray works correctly', isset($array['ip']) && isset($array['ua']));
        
        $meta2 = SessionMetadata::fromArray($array);
        $this->assert('fromArray works correctly', $meta2->getIpAddress() === '127.0.0.1');
        
        echo "  SessionMetadata tests completed.\n\n";
    }

    /**
     * Assert helper.
     */
    private function assert(string $message, bool $condition): void
    {
        if ($condition) {
            echo "  ✓ $message\n";
            $this->passed++;
            $this->results[] = ['message' => $message, 'passed' => true];
        } else {
            echo "  ✗ $message\n";
            $this->failed++;
            $this->results[] = ['message' => $message, 'passed' => false];
        }
    }

    /**
     * Print test summary.
     */
    private function printSummary(): void
    {
        $total = $this->passed + $this->failed;
        echo "=================================\n";
        echo "Test Summary:\n";
        echo "  Total:  $total\n";
        echo "  Passed: {$this->passed}\n";
        echo "  Failed: {$this->failed}\n";
        echo "=================================\n";
        
        if ($this->failed === 0) {
            echo "\n✓ All tests passed!\n";
            exit(0);
        } else {
            echo "\n✗ Some tests failed!\n";
            exit(1);
        }
    }

    // SessionEventListener implementation
    public function onSessionStart(string $sessionId): void {}
    public function onBeforeSave(string $sessionId, array $data): void {}
    public function onAfterSave(string $sessionId): void {}
    public function onSessionDestroy(string $sessionId): void {}
    public function onKeySet(string $sessionId, string $key, $value): void {}
    public function onKeyDelete(string $sessionId, string $key): void {}
}

// Run tests if executed directly
if (php_sapi_name() === 'cli' && basename(__FILE__) === basename($GLOBALS['argv'][0] ?? '')) {
    // Manually load required files since autoloader might not catch interfaces immediately
    require_once __DIR__ . '/../src/Autoloader.php';
    \Toolkit\Autoloader::register();
    
    $runner = new SessionTestRunner();
    $runner->runAll();
}
