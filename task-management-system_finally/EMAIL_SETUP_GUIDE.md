# 📧 دليل إعداد البريد الإلكتروني

## 🎯 المشكلة
الإيميلات لا تُرسل عند إضافة مهمة جديدة للموظف.

## ✅ الحل (خطوة بخطوة)

---

## 📋 الإعدادات المطلوبة

### البيانات من cPanel:
```
SMTP Host (SSL): sg2plzcpnl506754.prod.sin2.secureserver.net
SMTP Port (SSL): 465
Username: _mainaccount@mnassat.com
Password: كلمة مرور cPanel الخاصة بك
Encryption: SSL
```

**أو البديل (Non-SSL):**
```
SMTP Host: mail.mnassat.com
SMTP Port: 587
Encryption: TLS
```

---

## 🔧 خطوات التطبيق

### 1️⃣ تحديث ملف `.env` على السيرفر

**افتح الملف:**
```
/home/cs049uq49nlc/anjz1.com/backend/.env
```

**حدّث هذه الأسطر:**
```env
# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=sg2plzcpnl506754.prod.sin2.secureserver.net
MAIL_PORT=465
MAIL_USERNAME=_mainaccount@mnassat.com
MAIL_PASSWORD="YOUR_CPANEL_PASSWORD_HERE"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=_mainaccount@mnassat.com
MAIL_FROM_NAME="نظام إدارة المهام"
```

**⚠️ مهم جداً:**
- استبدل `YOUR_CPANEL_PASSWORD_HERE` بكلمة مرور cPanel الفعلية
- احتفظ بعلامات الاقتباس `"` حول كلمة المرور

---

### 2️⃣ مسح Cache

**عبر SSH:**
```bash
cd /home/cs049uq49nlc/anjz1.com/backend
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

**أو عبر المتصفح:**
```
https://anjz1.com/api/clear-all-cache.php?key=task-management-2025
```

---

### 3️⃣ اختبار الإيميل

#### ✅ اختبار يدوي:

**أنشئ ملف اختبار:**
```php
<?php
// test-email.php
// Upload to: anjz1.com/api/test-email.php?key=task-management-2025

$secret = 'task-management-2025';
if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    die('Unauthorized');
}

define('LARAVEL_START', microtime(true));
require __DIR__.'/../backend/vendor/autoload.php';

$app = require_once __DIR__.'/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "<h1>Email Test</h1><pre>";

try {
    // Get email from URL or use default
    $to = $_GET['email'] ?? 'your-email@example.com';
    
    echo "Sending test email to: $to\n\n";
    echo "Mail Configuration:\n";
    echo "- Host: " . config('mail.mailers.smtp.host') . "\n";
    echo "- Port: " . config('mail.mailers.smtp.port') . "\n";
    echo "- Username: " . config('mail.mailers.smtp.username') . "\n";
    echo "- Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
    echo "- From: " . config('mail.from.address') . "\n\n";
    
    // Send email
    \Illuminate\Support\Facades\Mail::raw('This is a test email from Task Management System.', function($message) use ($to) {
        $message->to($to)
                ->subject('Test Email from Task Management System');
    });
    
    echo "✅ Email sent successfully!\n";
    echo "Check your inbox at: $to\n";
    
} catch (\Exception $e) {
    echo "❌ Error sending email:\n";
    echo $e->getMessage() . "\n\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo "Stack trace:\n" . $e->getTraceAsString();
}

echo "\n\n⚠️ DELETE THIS FILE AFTER TESTING!";
echo "</pre>";
?>
```

**ارفع الملف وافتح:**
```
https://anjz1.com/api/test-email.php?key=task-management-2025&email=YOUR_EMAIL@gmail.com
```

---

### 4️⃣ إذا لم يعمل SSL (Port 465)

**جرب TLS (Port 587):**

**عدّل في `.env`:**
```env
MAIL_HOST=mail.mnassat.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
```

**ثم:**
```bash
php artisan config:clear
php artisan config:cache
```

**وأعد الاختبار.**

---

## 🔍 استكشاف الأخطاء

### المشكلة 1: "Connection timeout"

**الحل:**
- تأكد من أن Port 465 (SSL) أو 587 (TLS) مفتوح على السيرفر
- اتصل بالاستضافة للتأكد من عدم حظر SMTP
- جرب البديل (Non-SSL)

### المشكلة 2: "Authentication failed"

**الحل:**
- تأكد من صحة كلمة مرور cPanel
- تأكد من Username: `_mainaccount@mnassat.com`
- تأكد من عدم وجود مسافات زائدة

### المشكلة 3: "Connection refused"

**الحل:**
- تأكد من صحة SMTP Host
- جرب `mail.mnassat.com` بدلاً من `sg2plzcpnl506754...`
- اتصل بالاستضافة للتأكد

### المشكلة 4: الإيميل يُرسل لكن لا يصل

**الحل:**
- تحقق من مجلد Spam/Junk
- تأكد من صحة إيميل المستلم في قاعدة البيانات
- تحقق من logs: `/backend/storage/logs/laravel.log`

---

## 📊 التحقق من إعدادات البريد

### عبر ملف PHP:

**أنشئ:**
```php
<?php
// check-mail-config.php
// Upload to: anjz1.com/api/check-mail-config.php?key=task-management-2025

$secret = 'task-management-2025';
if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    die('Unauthorized');
}

define('LARAVEL_START', microtime(true));
require __DIR__.'/../backend/vendor/autoload.php';

$app = require_once __DIR__.'/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "<h1>Mail Configuration Check</h1><pre>";

echo "=== Current Mail Configuration ===\n\n";
echo "Mailer: " . config('mail.default') . "\n";
echo "Host: " . config('mail.mailers.smtp.host') . "\n";
echo "Port: " . config('mail.mailers.smtp.port') . "\n";
echo "Username: " . config('mail.mailers.smtp.username') . "\n";
echo "Password: " . (config('mail.mailers.smtp.password') ? '***SET***' : '***NOT SET***') . "\n";
echo "Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
echo "From Address: " . config('mail.from.address') . "\n";
echo "From Name: " . config('mail.from.name') . "\n\n";

echo "=== Environment Variables ===\n\n";
echo "MAIL_MAILER: " . env('MAIL_MAILER', 'NOT SET') . "\n";
echo "MAIL_HOST: " . env('MAIL_HOST', 'NOT SET') . "\n";
echo "MAIL_PORT: " . env('MAIL_PORT', 'NOT SET') . "\n";
echo "MAIL_USERNAME: " . env('MAIL_USERNAME', 'NOT SET') . "\n";
echo "MAIL_PASSWORD: " . (env('MAIL_PASSWORD') ? '***SET***' : '***NOT SET***') . "\n";
echo "MAIL_ENCRYPTION: " . env('MAIL_ENCRYPTION', 'NOT SET') . "\n";
echo "MAIL_FROM_ADDRESS: " . env('MAIL_FROM_ADDRESS', 'NOT SET') . "\n\n";

echo "=== PHP Configuration ===\n\n";
echo "OpenSSL Enabled: " . (extension_loaded('openssl') ? 'YES ✅' : 'NO ❌') . "\n";
echo "SMTP Available: " . (function_exists('fsockopen') ? 'YES ✅' : 'NO ❌') . "\n\n";

// Test connection
echo "=== Testing SMTP Connection ===\n\n";
try {
    $host = config('mail.mailers.smtp.host');
    $port = config('mail.mailers.smtp.port');
    
    echo "Connecting to $host:$port...\n";
    
    $socket = @fsockopen($host, $port, $errno, $errstr, 10);
    
    if ($socket) {
        echo "✅ Connection successful!\n";
        fclose($socket);
    } else {
        echo "❌ Connection failed: $errstr ($errno)\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n\n⚠️ DELETE THIS FILE AFTER CHECKING!";
echo "</pre>";
?>
```

**ارفع وافتح:**
```
https://anjz1.com/api/check-mail-config.php?key=task-management-2025
```

---

## 📝 التحقق من Logs

### عبر SSH:
```bash
tail -f /home/cs049uq49nlc/anjz1.com/backend/storage/logs/laravel.log
```

### عبر FileManager:
**افتح:**
```
/home/cs049uq49nlc/anjz1.com/backend/storage/logs/laravel.log
```

**ابحث عن:**
- `Swift_TransportException`
- `Connection refused`
- `Authentication failed`

---

## ✅ الإعدادات الموصى بها

### ✅ الأفضل (SSL):
```env
MAIL_HOST=sg2plzcpnl506754.prod.sin2.secureserver.net
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
```

### ⚠️ البديل (TLS):
```env
MAIL_HOST=mail.mnassat.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
```

---

## 🎯 خطة العمل الكاملة:

```
1. حدّث .env بالإعدادات الجديدة
   ↓
2. امسح cache: php artisan config:clear
   ↓
3. ارفع test-email.php
   ↓
4. افتح: test-email.php?key=...&email=YOUR_EMAIL
   ↓
5. تحقق من الإيميل (Inbox + Spam)
   ↓
6. إذا نجح: احذف test-email.php ✅
   ↓
7. إذا فشل: افتح check-mail-config.php
   ↓
8. راجع الأخطاء وجرب البديل (TLS)
```

---

## 📧 اختبار من داخل النظام:

**بعد التطبيق:**
1. سجل دخول كأدمن
2. أضف مهمة جديدة
3. اختر موظف
4. احفظ
5. تحقق من إيميل الموظف

**يجب أن يصل إيميل بعنوان:**
```
"تم تعيين مهمة جديدة لك"
```

---

## 🔒 ملاحظات الأمان:

1. **لا تشارك كلمة مرور cPanel مع أحد**
2. **احذف ملفات الاختبار بعد الانتهاء**
3. **تأكد من أن `.env` غير متاح عبر المتصفح**
4. **استخدم SSL (Port 465) للأمان**

---

## ✅ الخلاصة:

**الملف المطلوب تحديثه:**
```
/home/cs049uq49nlc/anjz1.com/backend/.env
```

**الإعدادات المطلوبة:**
```env
MAIL_HOST=sg2plzcpnl506754.prod.sin2.secureserver.net
MAIL_PORT=465
MAIL_USERNAME=_mainaccount@mnassat.com
MAIL_PASSWORD="كلمة_مرور_cPanel"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=_mainaccount@mnassat.com
```

**بعد التحديث:**
```bash
php artisan config:clear
php artisan config:cache
```

**جاهز للاختبار! 📧🚀**
