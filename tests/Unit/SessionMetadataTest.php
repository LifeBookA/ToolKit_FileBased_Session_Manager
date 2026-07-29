<?php

namespace Toolkit\Session\Tests\Unit;

use Toolkit\Session\Metadata\SessionMetadata;

/**
 * Simple Unit Test for SessionMetadata
 */
class SessionMetadataTest
{
    public function run(): void
    {
        echo "Testing SessionMetadata...\n";
        
        $meta = new SessionMetadata('127.0.0.1', 'TestAgent/1.0');
        
        // Check IP
        if ($meta->getIpAddress() !== '127.0.0.1') {
            echo "  ✗ IP Address mismatch\n";
            return;
        }
        echo "  ✓ IP Address set correctly\n";

        // Check User Agent
        if ($meta->getUserAgent() !== 'TestAgent/1.0') {
            echo "  ✗ User Agent mismatch\n";
            return;
        }
        echo "  ✓ User Agent set correctly\n";

        // Check timestamps
        if ($meta->getCreatedAt() <= 0) {
            echo "  ✗ Created At invalid\n";
            return;
        }
        echo "  ✓ Created At set correctly\n";

        // Update activity
        sleep(1);
        $meta->updateActivity();
        if ($meta->getLastActivityAt() <= $meta->getCreatedAt()) {
            echo "  ✗ Last Activity not updated\n";
            return;
        }
        echo "  ✓ Activity updated correctly\n";

        // Array conversion
        $array = $meta->toArray();
        if (!isset($array['ip']) || !isset($array['ua'])) {
            echo "  ✗ Array conversion failed\n";
            return;
        }
        echo "  ✓ toArray works correctly\n";

        // From array
        $meta2 = SessionMetadata::fromArray($array);
        if ($meta2->getIpAddress() !== '127.0.0.1') {
            echo "  ✗ fromArray failed\n";
            return;
        }
        echo "  ✓ fromArray works correctly\n";

        echo "SessionMetadata tests completed.\n\n";
    }
}
