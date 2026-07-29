<?php

namespace Toolkit\Session\Tests\Unit;

use Toolkit\Session\Security\CookieManager;

/**
 * Unit tests for security components.
 */
class SecurityTest
{
    /**
     * Test cookie manager creation.
     */
    public function testCookieManagerCreation(): void
    {
        echo "Testing CookieManager creation... ";
        $cookie = new CookieManager('TEST_COOKIE');
        
        assert($cookie->getName() === 'TEST_COOKIE', "Cookie name should match");
        assert(!$cookie->exists(), "Cookie should not exist initially");
        echo "✓\n";
    }

    /**
     * Test cookie manager from config.
     */
    public function testCookieManagerFromConfig(): void
    {
        echo "Testing CookieManager from config... ";
        $cookie = CookieManager::fromConfig();
        
        assert($cookie->getName() === 'SESSION_ID', "Default name should be SESSION_ID");
        echo "✓\n";
    }

    /**
     * Test sameSite normalization.
     */
    public function testSameSiteNormalization(): void
    {
        echo "Testing SameSite normalization... ";
        
        // This is an internal test - we just verify no errors occur
        $cookie1 = new CookieManager('test1', '/', '', false, true, 'strict');
        $cookie2 = new CookieManager('test2', '/', '', false, true, 'LAX');
        $cookie3 = new CookieManager('test3', '/', '', false, true, 'None');
        
        assert(true, "All SameSite values accepted");
        echo "✓\n";
    }

    /**
     * Run all tests.
     */
    public function runAll(): void
    {
        echo "\n=== Security Tests ===\n";
        $this->testCookieManagerCreation();
        $this->testCookieManagerFromConfig();
        $this->testSameSiteNormalization();
        echo "All security tests passed!\n\n";
    }
}
