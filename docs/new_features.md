# مستندات قابلیت‌های جدید

## کشینگ لایه‌ای (Layered Caching)

### معرفی
سیستم کشینگ لایه‌ای عملکرد سشن را با استفاده از استراتژی چندلایه بهینه می‌کند:
- **لایه ۱**: حافظه داخلی (سریع‌ترین)
- **لایه ۲**: Redis (در صورت موجود بودن)
- **لایه ۳**: ذخیره‌سازی اصلی (فایل، دیتابیس، etc.)

### نصب و راه‌اندازی

```php
use Toolkit\Session\Cache\LayeredCache;

// ایجاد کش بدون Redis
$cache = new LayeredCache();

// ایجاد کش با پشتیبانی Redis
$cache = new LayeredCache(
    enableRedis: true,
    redisHost: '127.0.0.1',
    redisPort: 6379
);
```

### متدها

#### `set(string $key, mixed $value, ?int $ttl = null): bool`
ذخیره داده در کش

```php
$cache->set('user_123', ['name' => 'Ali'], 300); // 5 دقیقه
```

#### `get(string $key): mixed`
بازیابی داده از کش

```php
$user = $cache->get('user_123');
```

#### `delete(string $key): bool`
حذف داده از کش

```php
$cache->delete('user_123');
```

#### `has(string $key): bool`
بررسی وجود کلید

```php
if ($cache->has('user_123')) {
    // کلید وجود دارد
}
```

#### `clear(): bool`
پاک کردن تمام کش

```php
$cache->clear();
```

#### `getStats(): array`
دریافت آمار کش

```php
$stats = $cache->getStats();
// [
//     'memory_entries' => 5,
//     'redis_available' => true,
//     'redis_entries' => 5
// ]
```

---

## فشرده‌سازی داده‌ها (Data Compression)

### معرفی
کلاس `CompressionHandler` داده‌های سشن را برای کاهش حجم ذخیره‌سازی فشرده می‌کند.

### روش‌های پشتیبانی شده
- **GZip**: بهترین نسبت فشرده‌سازی
- **ZLib**: سریع‌تر، نسبت متوسط
- **None**: بدون فشرده‌سازی

### نصب و راه‌اندازی

```php
use Toolkit\Session\Compression\CompressionHandler;

// استفاده از GZip با سطح فشرده‌سازی ۶
$compressor = new CompressionHandler('gzip', 6, 100);

// استفاده از ZLib
$compressor = new CompressionHandler('zlib', 6, 100);
```

### متدها

#### `compress(string $data): string`
فشرده‌سازی داده

```php
$original = json_encode($largeData);
$compressed = $compressor->compress($original);
```

#### `decompress(string $data): string`
بازکردن داده فشرده

```php
$original = $compressor->decompress($compressed);
```

#### `getStats(string $original, string $compressed): array`
دریافت آمار فشرده‌سازی

```php
$stats = $compressor->getStats($original, $compressed);
// [
//     'original_size' => 5000,
//     'compressed_size' => 1200,
//     'compression_ratio' => 76.0,
//     'space_saved' => 3800,
//     'method' => 'gzip'
// ]
```

#### `isMethodAvailable(string $method): bool`
بررسی دسترسی روش فشرده‌سازی

```php
if (CompressionHandler::isMethodAvailable('gzip')) {
    // GZip در دسترس است
}
```

---

## تحلیلگر لاگ و دیباگ (Debug Logger)

### معرفی
کلاس `SessionLogger` امکان ثبت وقایع، اندازه‌گیری عملکرد و عیب‌یابی را فراهم می‌کند.

### سطوح لاگ
- `LEVEL_DEBUG` (0): پیام‌های دیباگ
- `LEVEL_INFO` (1): اطلاعات عمومی
- `LEVEL_WARNING` (2): هشدارها
- `LEVEL_ERROR` (3): خطاها

### نصب و راه‌اندازی

```php
use Toolkit\Session\Debug\SessionLogger;

// لاگ در حافظه با سطح DEBUG
$logger = new SessionLogger(SessionLogger::LEVEL_DEBUG);

// لاگ در فایل با سطح INFO
$logger = new SessionLogger(
    logLevel: SessionLogger::LEVEL_INFO,
    logFile: '/path/to/session.log'
);
```

### متدها

#### `debug/info/warning/error(string $message, array $context = []): void`
ثبت پیام در سطوح مختلف

```php
$logger->debug('Session started', ['session_id' => $id]);
$logger->info('User logged in', ['user_id' => 123]);
$logger->warning('Session near expiry', ['ttl' => 60]);
$logger->error('Session save failed', ['error' => $e->getMessage()]);
```

#### `startTiming(string $operation): void`
شروع زمان‌گیری عملیات

```php
$logger->startTiming('session_save');
// ... انجام عملیات ...
```

#### `stopTiming(string $operation): float`
توقف زمان‌گیری و دریافت مدت زمان

```php
$duration = $logger->stopTiming('session_save');
echo "Operation took {$duration}s";
```

#### `getLogs(?int $level = null): array`
دریافت لاگ‌ها

```php
// همه لاگ‌ها
$allLogs = $logger->getLogs();

// فقط خطاها
$errors = $logger->getLogs(SessionLogger::LEVEL_ERROR);
```

#### `getMetrics(): array`
دریافت معیارهای عملکرد

```php
$metrics = $logger->getMetrics();
// [
//     'total_time' => 0.0523,
//     'operations' => [...],
//     'log_count' => 15,
//     'memory_usage' => 2097152,
//     'memory_peak' => 4194304
// ]
```

#### `export(): array`
خروجی گرفتن از لاگ‌ها و معیارها

```php
$export = $logger->export();
file_put_contents('debug-export.json', json_encode($export, JSON_PRETTY_PRINT));
```

#### `enableFileLogging(string $logFile): void`
فعال‌سازی لاگ فایل

```php
$logger->enableFileLogging('/var/log/session.log');
```

#### `disableFileLogging(): void`
غیرفعال‌سازی لاگ فایل

```php
$logger->disableFileLogging();
```

---

## مثال یکپارچه

```php
<?php

require 'src/Autoloader.php';
require 'src/Bootstrap.php';

use Toolkit\Session\Cache\LayeredCache;
use Toolkit\Session\Compression\CompressionHandler;
use Toolkit\Session\Debug\SessionLogger;

// ایجاد کامپوننت‌ها
$cache = new LayeredCache(enableRedis: false);
$compressor = new CompressionHandler('gzip', 6, 100);
$logger = new SessionLogger(SessionLogger::LEVEL_DEBUG, '/tmp/session.log');

// شبیه‌سازی عملیات سشن
$logger->startTiming('session_operation');

// بررسی کش
$sessionId = 'abc123';
if (!$cache->has($sessionId)) {
    $logger->info('Cache miss', ['session_id' => $sessionId]);
    
    // بارگذاری از منبع اصلی
    $sessionData = ['user' => 'Ali', 'cart' => [1, 2, 3]];
    
    // فشرده‌سازی
    $serialized = json_encode($sessionData);
    $compressed = $compressor->compress($serialized);
    
    // ذخیره در کش
    $cache->set($sessionId, $compressed, 300);
    
    $logger->debug('Session cached', [
        'original_size' => strlen($serialized),
        'compressed_size' => strlen($compressed)
    ]);
} else {
    $logger->info('Cache hit', ['session_id' => $sessionId]);
    $compressed = $cache->get($sessionId);
    $sessionData = json_decode($compressor->decompress($compressed), true);
}

$duration = $logger->stopTiming('session_operation');
$logger->info('Operation completed', ['duration' => $duration]);

// نمایش آمار
echo "=== Performance Metrics ===" . PHP_EOL;
$metrics = $logger->getMetrics();
echo "Total time: {$metrics['total_time']}s" . PHP_EOL;
echo "Memory usage: " . number_format($metrics['memory_usage']) . " bytes" . PHP_EOL;

echo PHP_EOL . "=== Cache Stats ===" . PHP_EOL;
$cacheStats = $cache->getStats();
print_r($cacheStats);
```

---

## نکات امنیتی

### کشینگ
- داده‌های حساس را در کش Redis با رمزنگاری ذخیره کنید
- TTL مناسب تنظیم کنید تا داده‌های قدیمی خودکار حذف شوند
- از پیشوند یکتا برای کلیدهای کش استفاده کنید

### فشرده‌سازی
- قبل از فشرده‌سازی، داده‌ها را رمزنگاری کنید
- از سطح فشرده‌سازی متعادل استفاده کنید (۴-۶)
- داده‌های بسیار کوچک را فشرده نکنید

### لاگ‌کردن
- در محیط تولید از سطح WARNING یا ERROR استفاده کنید
- اطلاعات حساس (رمز عبور، توکن) را لاگ نکنید
- فایل‌های لاگ را به صورت دوره‌ای بچرخانید

---

## عیب‌یابی

### مشکل: کش کار نمی‌کند
**راه حل**: بررسی کنید که Redis در حال اجرا است و پورت صحیح تنظیم شده است.

### مشکل: فشرده‌سازی خطا می‌دهد
**راه حل**: از فعال بودن اکستنشن‌های `zlib` و `gzencode` مطمئن شوید.

### مشکل: لاگ فایل نوشته نمی‌شود
**راه حل**: مجوز نوشتن در دایرکتوری مقصد را بررسی کنید.

```bash
chmod 755 /path/to/log/directory
```
