<?php

namespace Toolkit\Session\Tests\Unit;

use Toolkit\Session\Psr\PsrSessionHandler;
use Toolkit\Session\SessionManager;

/**
 * Unit tests for PSR compatibility.
 */
class PsrCompatibilityTest
{
    /**
     * Test PSR handler creation.
     */
    public function testHandlerCreation(): void
    {
        echo "Testing PSR handler creation... ";
        $handler = new PsrSessionHandler();
        
        assert($handler instanceof \SessionHandlerInterface, "Should implement SessionHandlerInterface");
        assert($handler->getManager() instanceof SessionManager, "Should have SessionManager instance");
        echo "✓\n";
    }

    /**
     * Test PSR handler with custom manager.
     */
    public function testHandlerWithCustomManager(): void
    {
        echo "Testing PSR handler with custom manager... ";
        $manager = new SessionManager('custom_test_id');
        $handler = new PsrSessionHandler($manager);
        
        assert($handler->getManager() === $manager, "Should use provided manager");
        echo "✓\n";
    }

    /**
     * Test open and close methods.
     */
    public function testOpenClose(): void
    {
        echo "Testing open/close... ";
        $handler = new PsrSessionHandler();
        
        assert($handler->open('/tmp', 'TEST') === true, "Open should return true");
        assert($handler->close() === true, "Close should return true");
        echo "✓\n";
    }

    /**
     * Test read method.
     */
    public function testRead(): void
    {
        echo "Testing read... ";
        $handler = new PsrSessionHandler();
        $sessionId = 'psr_test_' . bin2hex(random_bytes(16));
        
        $result = $handler->read($sessionId);
        assert(is_string($result), "Read should return string");
        echo "✓\n";
    }

    /**
     * Test destroy method.
     */
    public function testDestroy(): void
    {
        echo "Testing destroy... ";
        $handler = new PsrSessionHandler();
        $sessionId = 'psr_destroy_' . bin2hex(random_bytes(16));
        
        $result = $handler->destroy($sessionId);
        assert($result === true, "Destroy should return true");
        echo "✓\n";
    }

    /**
     * Test garbage collection.
     */
    public function testGc(): void
    {
        echo "Testing garbage collection... ";
        $handler = new PsrSessionHandler();
        
        $result = $handler->gc(3600);
        assert(is_int($result) || $result === false, "GC should return int or false");
        echo "✓\n";
    }

    /**
     * Run all tests.
     */
    public function runAll(): void
    {
        echo "\n=== PSR Compatibility Tests ===\n";
        $this->testHandlerCreation();
        $this->testHandlerWithCustomManager();
        $this->testOpenClose();
        $this->testRead();
        $this->testDestroy();
        $this->testGc();
        echo "All PSR compatibility tests passed!\n\n";
    }
}
