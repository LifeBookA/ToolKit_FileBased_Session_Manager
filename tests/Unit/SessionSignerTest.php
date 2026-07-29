<?php

namespace Toolkit\Session\Tests\Unit;

use Toolkit\Session\Security\SessionSigner;

/**
 * Simple Unit Test for SessionSigner
 */
class SessionSignerTest
{
    public function run(): void
    {
        echo "Testing SessionSigner...\n";
        $signer = new SessionSigner();
        
        $data = "test_session_data";
        $signature = $signer->sign($data);
        
        // Check signature length (SHA256 hex = 64 chars)
        if (strlen($signature) !== 64) {
            echo "  ✗ Signature length invalid\n";
            return;
        }
        echo "  ✓ Signature length is correct (64 chars)\n";

        // Verify valid signature
        if (!$signer->verify($data, $signature)) {
            echo "  ✗ Valid signature verification failed\n";
            return;
        }
        echo "  ✓ Valid signature verified\n";

        // Verify invalid signature fails
        if ($signer->verify($data, "invalid_signature")) {
            echo "  ✗ Invalid signature incorrectly verified\n";
            return;
        }
        echo "  ✓ Invalid signature correctly rejected\n";

        // Verify tampered data fails
        $tamperedData = $data . "tampered";
        if ($signer->verify($tamperedData, $signature)) {
            echo "  ✗ Tampered data incorrectly verified\n";
            return;
        }
        echo "  ✓ Tampered data correctly rejected\n";

        echo "SessionSigner tests completed.\n\n";
    }
}
