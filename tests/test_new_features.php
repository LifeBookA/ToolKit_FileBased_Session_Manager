<?php

/**
 * Test Suite for New Features: Caching, Compression, and Logging
 * 
 * This script tests the newly added components:
 * - LayeredCache
 * - CompressionHandler
 * - SessionLogger
 */

declare(strict_types=1);

require_once __DIR__ . '/../src/Autoloader.php';
require_once __DIR__ . '/../src/Bootstrap.php';

// Manually load new classes (autoloader needs update)
require_once __DIR__ . '/../src/Session/Cache/LayeredCache.php';
require_once __DIR__ . '/../src/Session/Compression/CompressionHandler.php';
require_once __DIR__ . '/../src/Session/Debug/SessionLogger.php';

use Toolkit\Session\Cache\LayeredCache;
use Toolkit\Session\Compression\CompressionHandler;
use Toolkit\Session\Debug\SessionLogger;

echo "=== Testing New Features ===" . PHP_EOL . PHP_EOL;

// ============================================
// Test 1: LayeredCache
// ============================================
echo "1. Testing LayeredCache..." . PHP_EOL;

$cache = new LayeredCache();

// Test set/get
$cache->set('user_123', ['id' => 123, 'name' => 'Ali'], 300);
$cached = $cache->get('user_123');
assert($cached === ['id' => 123, 'name' => 'Ali'], 'Cache get failed');
echo "   ✓ Set and retrieve data" . PHP_EOL;

// Test has
assert($cache->has('user_123') === true, 'Cache has failed');
echo "   ✓ Check key exists" . PHP_EOL;

// Test delete
$cache->delete('user_123');
assert($cache->get('user_123') === null, 'Cache delete failed');
echo "   ✓ Delete key" . PHP_EOL;

// Test stats
$stats = $cache->getStats();
assert(isset($stats['memory_entries']), 'Cache stats failed');
echo "   ✓ Get statistics" . PHP_EOL;

// Test TTL expiration
$cache->set('temp_key', 'temp_value', 1);
sleep(2);
assert($cache->get('temp_key') === null, 'Cache TTL failed');
echo "   ✓ TTL expiration" . PHP_EOL;

echo "   LayeredCache tests completed successfully!" . PHP_EOL . PHP_EOL;

// ============================================
// Test 2: CompressionHandler
// ============================================
echo "2. Testing CompressionHandler..." . PHP_EOL;

$compressor = new CompressionHandler('gzip', 6, 50);

// Test compression/decompression
$original = str_repeat('This is test data for compression. ', 100);
$compressed = $compressor->compress($original);
$decompressed = $compressor->decompress($compressed);
assert($original === $decompressed, 'Compression round-trip failed');
echo "   ✓ Compress and decompress data" . PHP_EOL;

// Test compression ratio
$stats = $compressor->getStats($original, $compressed);
assert($stats['compression_ratio'] > 0, 'Compression ratio calculation failed');
echo "   ✓ Calculate compression ratio ({$stats['compression_ratio']}%)" . PHP_EOL;

// Test small data (should not compress)
$smallData = "Small";
$compressedSmall = $compressor->compress($smallData);
assert(ord($compressedSmall[0]) === 0, 'Small data should not be compressed');
echo "   ✓ Skip compression for small data" . PHP_EOL;

// Test zlib method
$compressorZlib = new CompressionHandler('zlib', 6, 50);
$compressedZlib = $compressorZlib->compress($original);
$decompressedZlib = $compressorZlib->decompress($compressedZlib);
assert($original === $decompressedZlib, 'ZLib compression failed');
echo "   ✓ ZLib compression method" . PHP_EOL;

echo "   CompressionHandler tests completed successfully!" . PHP_EOL . PHP_EOL;

// ============================================
// Test 3: SessionLogger
// ============================================
echo "3. Testing SessionLogger..." . PHP_EOL;

$logger = new SessionLogger(SessionLogger::LEVEL_DEBUG);

// Test logging at different levels
$logger->debug('Debug message');
$logger->info('Info message');
$logger->warning('Warning message');
$logger->error('Error message');

$logs = $logger->getLogs();
assert(count($logs) === 4, 'Logger failed to log messages');
echo "   ✓ Log messages at different levels" . PHP_EOL;

// Test filtering by level
$errorLogs = $logger->getLogs(SessionLogger::LEVEL_ERROR);
assert(count($errorLogs) === 1, 'Logger filter failed');
echo "   ✓ Filter logs by level" . PHP_EOL;

// Test timing
$logger->startTiming('test_operation');
usleep(10000); // 10ms
$duration = $logger->stopTiming('test_operation');
assert($duration > 0, 'Logger timing failed');
echo "   ✓ Operation timing ({$duration}s)" . PHP_EOL;

// Test metrics
$metrics = $logger->getMetrics();
assert(isset($metrics['total_time']), 'Logger metrics failed');
assert(isset($metrics['operations']), 'Logger operations metrics failed');
echo "   ✓ Performance metrics" . PHP_EOL;

// Test export
$export = $logger->export();
assert(isset($export['logs']), 'Logger export failed');
assert(isset($export['metrics']), 'Logger export metrics failed');
echo "   ✓ Export logs" . PHP_EOL;

echo "   SessionLogger tests completed successfully!" . PHP_EOL . PHP_EOL;

// ============================================
// Summary
// ============================================
echo "=== All Tests Passed! ===" . PHP_EOL;
echo "✓ LayeredCache: Multi-layer caching working" . PHP_EOL;
echo "✓ CompressionHandler: Data compression working" . PHP_EOL;
echo "✓ SessionLogger: Logging and metrics working" . PHP_EOL;
echo PHP_EOL . "New features are ready for production use!" . PHP_EOL;
