# 🚀 مدیریت سشن مبتنی بر فایل (File-Based Session Manager)

یک کتابخانه قدرتمند، امن و سبک برای مدیریت سشن در PHP بدون نیاز به هیچ وابستگی خارجی (بدون Composer). این پروژه داده‌های سشن را در فایل‌های JSON رمزنگاری شده ذخیره کرده و امکانات پیشرفته‌ای مانند انقضای خودکار (TTL)، قفل‌گذاری اتمی، امضای دیجیتال HMAC، کشینگ لایه‌ای و فشرده‌سازی داده‌ها را ارائه می‌دهد.

## ✨ ویژگی‌های کلیدی

- 🔒 **امنیت بالا**: رمزنگاری دوگانه (AES-256-CBC و XOR) + امضای دیجیتال HMAC-SHA256 برای جلوگیری از دستکاری داده‌ها.
- 📁 **ذخیره‌سازی منعطف**: پشتیبانی از درایورهای مختلف شامل فایل (پیش‌فرض)، حافظه (Memory)، Redis و دیتابیس (PDO).
- ⏱️ **مدیریت هوشمند زمان**: تعیین زمان انقضا (TTL) برای هر کلید یا کل سشن به صورت مجزا.
- 🔐 **قفل‌گذاری اتمی**: استفاده از `flock` برای جلوگیری از تداخل در خواندن/نوشتن همزمان فایل‌ها.
- 🧹 **جمع‌آوری زباله (GC)**: حذف خودکار سشن‌های منقضی شده برای بهینه‌سازی فضا.
- 🍪 **کوکی‌های امن**: مدیریت پیشرفته کوکی‌ها با پرچم‌های `HttpOnly`، `Secure` و `SameSite`.
- 🚀 **کشینگ لایه‌ای**: بهبود عملکرد با کش دو لایه (حافظه و Redis).
- 🗜️ **فشرده‌سازی داده‌ها**: کاهش حجم فایل‌های سشن با الگوریتم‌های GZip/ZLib.
- 🛠️ **سیستم لاگ و دیباگ**: ثبت رویدادها، خطاها و معیارهای عملکرد برای عیب‌یابی آسان.
- 🧩 **سازگاری با استانداردها**: رعایت اصول SOLID و آماده برای интеграه با PSR-7 و PSR-11.
- 📦 **بدون وابستگی**: نوشته شده با PHP خالص (Vanilla PHP 8.2+) و قابل استفاده در هر پروژه‌ای تنها با کپی کردن فایل‌ها.

## 📂 ساختار پروژه

```
Toolkit/
├── src/
│   ├── Autoloader.php              # بارگذار خودکار کلاس‌ها
│   ├── Bootstrap.php               # راه‌انداز اولیه و تنظیمات محیطی
│   └── Session/
│       ├── Contracts/              # اینترفیس‌ها
│       │   ├── SessionInterface.php
│       │   └── StorageDriverInterface.php
│       ├── Storage/                # موتورهای ذخیره‌سازی
│       │   ├── SessionFileStorage.php
│       │   ├── SessionLockManager.php
│       │   ├── StorageManager.php
│       │   └── Drivers/            # درایورهای Redis, PDO, Memory
│       ├── Encryption/             # رمزنگاری و رمزگشایی
│       │   ├── SessionEncryptor.php
│       │   └── SessionDecryptor.php
│       ├── Security/               # امنیت و امضا
│       │   ├── SessionSigner.php
│       │   └── CookieManager.php
│       ├── Compression/            # فشرده‌سازی داده‌ها
│       │   └── CompressionHandler.php
│       ├── Cache/                  # کشینگ لایه‌ای
│       │   └── LayeredCache.php
│       ├── Debug/                  # لاگ و دیباگ
│       │   └── SessionLogger.php
│       ├── Exceptions/             # کلاس‌های استثنا
│       │   ├── SessionException.php
│       │   ├── SessionExpiredException.php
│       │   └── SessionNotFoundException.php
│       ├── Config/                 # پیکربندی متمرکز
│       │   └── SessionConfig.php
│       ├── GC/                     # جمع‌آوری زباله
│       │   └── SessionGarbageCollector.php
│       ├── Helpers/                # توابع کمکی
│       │   └── SessionHelper.php
│       ├── Data/                   # ساختار داده‌های سشن
│       │   └── SessionData.php
│       ├── Events/                 # سیستم رویدادها
│       │   └── EventDispatcher.php
│       └── SessionManager.php      # کلاس اصلی مدیریت سشن
├── examples/                       # مثال‌های کاربردی
│   └── session_demo.php
├── tests/                          # تست‌های واحد و یکپارچگی
├── docs/                           # مستندات تخصصی
│   ├── installation.md
│   ├── usage.md
│   ├── api.md
│   └── testing.md
└── README.md
```

## 🛠️ نصب و راه‌اندازی

نیازی به نصب هیچ بسته‌ای نیست! کافیست پوشه `src` را به پروژه خود کپی کنید.

### ۱. کپی فایل‌ها
کل پوشه `src` را به مسیر دلخواه در پروژه خود منتقل کنید.

### ۲. بارگذاری خودکار (Autoload)
در نقطه ورودی پروژه خود (مثلاً `index.php`)، فایل‌های `Autoloader.php` و `Bootstrap.php` را فراخوانی کنید:

```php
<?php
require_once 'src/Autoloader.php';
require_once 'src/Bootstrap.php';

use Toolkit\Session\SessionManager;
use Toolkit\Session\Config\SessionConfig;

// تنظیمات دلخواه (اختیاری)
SessionConfig::setEncryptionKey('کلید-خیلی-طولانی-و-امن-خود-را-اینجا-بگذارید');
SessionConfig::setDefaultTtl(3600); // ۱ ساعت

// شروع سشن
$session = new SessionManager();
$session->start();

// استفاده از سشن
$session->set('user_id', 123);
echo $session->get('user_id'); // خروجی: 123
```

## ⚙️ پیکربندی (Configuration)

تمامی تنظیمات در کلاس `SessionConfig` متمرکز شده‌اند. می‌توانید مقادیر پیش‌فرض را تغییر دهید:

```php
use Toolkit\Session\Config\SessionConfig;

// مسیر ذخیره‌سازی فایل‌ها
SessionConfig::setStorageDir('/path/to/sessions');

// کلید رمزنگاری (حتماً تغییر دهید!)
SessionConfig::setEncryptionKey('my-super-secret-key-32-chars!!');

// روش رمزنگاری: 'xor' یا 'openssl'
SessionConfig::setEncryptionMethod('openssl');

// زمان انقضای پیش‌فرض (ثانیه)
SessionConfig::setDefaultTtl(1800);

// درایور ذخیره‌سازی: 'file', 'redis', 'pdo', 'memory'
SessionConfig::setDriver('file');

// تنظیمات قفل‌گذاری
SessionConfig::setLockRetryAttempts(5);
SessionConfig::setLockRetryDelay(100); // میلی‌ثانیه

// تنظیمات امنیتی کوکی
SessionConfig::setCookieSecure(true);
SessionConfig::setCookieHttpOnly(true);
SessionConfig::setCookieSameSite('Strict');
```

## 💡 نحوه استفاده

### عملیات پایه

```php
// مقداردهی
$session->set('username', 'Ali');
$session->set('cart', ['item1', 'item2'], 300); // انقضا پس از ۳۰۰ ثانیه

// بازیابی
$user = $session->get('username');
$cart = $session->get('cart');

// بررسی وجود
if ($session->has('username')) {
    echo "سلام، " . $session->get('username');
}

// حذف یک کلید
$session->delete('cart');

// دریافت همه داده‌ها
$allData = $session->all();

// پاک کردن کامل سشن
$session->clear();
```

### مدیریت چرخه حیات

```php
// شروع دستی (معمولاً در سازنده انجام می‌شود)
$session->start();

// ذخیره تغییرات (به صورت خودکار انجام می‌شود، اما می‌توان دستی فراخوانی کرد)
$session->save();

// نابودی کامل سشن (Logout)
$session->destroy();

// اجرای دستی جمع‌آوری زباله (حذف سشن‌های قدیمی)
$session->gc();
```

### کار با رویدادها (Events)

```php
use Toolkit\Session\Events\EventDispatcher;

$dispatcher = EventDispatcher::getInstance();

// افزودن شنونده برای رویداد شروع سشن
$dispatcher->listen('session.started', function($sessionId) {
    error_log("سشن جدید شروع شد: $sessionId");
});

// افزودن شنونده برای رویداد حذف سشن
$dispatcher->listen('session.destroyed', function($sessionId) {
    error_log("سشن حذف شد: $sessionId");
});
```

### لاگ و دیباگ

```php
use Toolkit\Session\Debug\SessionLogger;

$logger = SessionLogger::getInstance();
$logger->setLogLevel('debug'); // levels: debug, info, warning, error

// لاگ‌ها در فایل sessions/debug.log ذخیره می‌شوند
```

## 🧪 اجرای تست‌ها

برای اطمینان از صحت عملکرد، می‌توانید اسکریپت تست را اجرا کنید:

```bash
php tests/test_new_features.php
```
یا برای تست‌های واحد (اگر PHPUnit نصب است):
```bash
./vendor/bin/phpunit
```

## 📚 مستندات بیشتر

برای اطلاعات جزئی‌تر درباره متدها، کلاس‌ها و مثال‌های پیشرفته، فایل‌های زیر را در پوشه `docs/` مطالعه کنید:

- [نصب و پیکربندی](docs/installation.md)
- [راهنمای استفاده](docs/usage.md)
- [مرجع کامل API](docs/api.md)
- [راهنمای تست و عیب‌یابی](docs/testing.md)
- [ویژگی‌های جدید](docs/new_features.md)

## 🔐 نکات امنیتی مهم

1.  **کلید رمزنگاری**: حتماً مقدار پیش‌فرض `encryptionKey` را در `SessionConfig` به یک رشته تصادفی و طولانی تغییر دهید.
2.  **مجوزهای فایل**: مطمئن شوید پوشه `sessions` فقط توسط وب‌سرور قابل خواندن و نوشتن باشد (`chmod 700`).
3.  **HTTPS**: در محیط تولید، حتماً گزینه `CookieSecure` را فعال کنید تا کوکی‌ها فقط روی HTTPS ارسال شوند.
4.  **جلوگیری از Fixation**: پس از ورود موفق کاربر، حتماً از متد `$session->regenerateId()` استفاده کنید.

## 🤝 مشارکت در توسعه

از ایده‌ها، گزارش باگ‌ها و درخواست‌های ویژگی جدید استقبال می‌کنیم. لطفاً برای مشارکت، یک Issue در گیت‌هاب ایجاد کنید یا Pull Request ارسال نمایید.

## 📄 مجوز (License)

این پروژه تحت مجوز MIT منتشر شده است. شما آزاد هستید که از آن در پروژه‌های شخصی و تجاری خود استفاده کنید.

---
**نسخه فعلی:** 1.0.0
**توسعه‌دهنده:** Toolkit Team
**مخزن گیت‌هاب:** [LifeBookA/ToolKit_FileBased_Session_Manager](https://github.com/LifeBookA/ToolKit_FileBased_Session_Manager)
