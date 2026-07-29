<?php

namespace Toolkit\Session\Tests\Unit;

use Toolkit\Session\Storage\Drivers\MemoryDriver;
use Toolkit\Session\Config\SessionConfig;

/**
 * Unit tests for storage drivers.
 */
class StorageDriverTest
{
    private MemoryDriver $driver;

    public function __construct()
    {
        $this->driver = new MemoryDriver();
    }

    /**
     * Test read and write operations.
     */
    public function testReadWrite(): void
    {
        echo "Testing read/write... ";
        $sessionId = 'test123';
        $data = ['user' => 'Ali', 'cart' => [1, 2, 3]];
        
        $this->driver->write($sessionId, $data);
        $read = $this->driver->read($sessionId);
        
        assert($read === $data, "Read data does not match written data");
        echo "✓\n";
    }

    /**
     * Test delete operation.
     */
    public function testDelete(): void
    {
        echo "Testing delete... ";
        $sessionId = 'test456';
        $data = ['temp' => 'value'];
        
        $this->driver->write($sessionId, $data);
        assert($this->driver->exists($sessionId), "Session should exist after write");
        
        $this->driver->delete($sessionId);
        assert(!$this->driver->exists($sessionId), "Session should not exist after delete");
        echo "✓\n";
    }

    /**
     * Test exists operation.
     */
    public function testExists(): void
    {
        echo "Testing exists... ";
        $sessionId = 'test789';
        
        assert(!$this->driver->exists($sessionId), "Non-existent session should return false");
        
        $this->driver->write($sessionId, ['data' => 'test']);
        assert($this->driver->exists($sessionId), "Existing session should return true");
        echo "✓\n";
    }

    /**
     * Test keys operation.
     */
    public function testKeys(): void
    {
        echo "Testing keys... ";
        $this->driver->flush(); // Clear all
        
        $this->driver->write('key1', ['a' => 1]);
        $this->driver->write('key2', ['b' => 2]);
        $this->driver->write('key3', ['c' => 3]);
        
        $keys = $this->driver->keys();
        assert(count($keys) === 3, "Should have 3 keys");
        assert(in_array('key1', $keys), "Should contain key1");
        assert(in_array('key2', $keys), "Should contain key2");
        assert(in_array('key3', $keys), "Should contain key3");
        echo "✓\n";
    }

    /**
     * Test flush operation.
     */
    public function testFlush(): void
    {
        echo "Testing flush... ";
        $this->driver->write('flush1', ['x' => 1]);
        $this->driver->write('flush2', ['y' => 2]);
        
        assert(count($this->driver->keys()) > 0, "Should have sessions before flush");
        
        $this->driver->flush();
        assert(count($this->driver->keys()) === 0, "Should have no sessions after flush");
        echo "✓\n";
    }

    /**
     * Run all tests.
     */
    public function runAll(): void
    {
        echo "\n=== Storage Driver Tests ===\n";
        $this->testReadWrite();
        $this->testDelete();
        $this->testExists();
        $this->testKeys();
        $this->testFlush();
        echo "All storage driver tests passed!\n\n";
    }
}
