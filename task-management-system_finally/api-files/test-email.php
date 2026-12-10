<?php
/**
 * Test Email Functionality
 * Upload to: anjz1.com/api/test-email.php?key=task-management-2025&email=YOUR_EMAIL@gmail.com
 * 
 * ⚠️ DELETE THIS FILE AFTER TESTING!
 */

$secret = 'task-management-2025';
if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    die('Unauthorized');
}

define('LARAVEL_START', microtime(true));

require __DIR__.'/../backend/vendor/autoload.php';

$app = require_once __DIR__.'/../backend/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختبار البريد الإلكتروني</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        .config-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .config-item {
            margin: 10px 0;
            font-family: 'Courier New', monospace;
        }
        .config-label {
            font-weight: bold;
            color: #666;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #c3e6cb;
            margin: 20px 0;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
            margin: 20px 0;
        }
        .form-group {
            margin: 20px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        pre {
            background: #272822;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            direction: ltr;
            text-align: left;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ffeaa7;
            margin: 20px 0;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 اختبار البريد الإلكتروني</h1>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = $_POST['email'] ?? '';
    
    if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="error">❌ الرجاء إدخال بريد إلكتروني صحيح</div>';
    } else {
        echo '<div class="config-box">';
        echo '<h3>📋 الإعدادات الحالية:</h3>';
        echo '<div class="config-item"><span class="config-label">Host:</span> ' . config('mail.mailers.smtp.host') . '</div>';
        echo '<div class="config-item"><span class="config-label">Port:</span> ' . config('mail.mailers.smtp.port') . '</div>';
        echo '<div class="config-item"><span class="config-label">Username:</span> ' . config('mail.mailers.smtp.username') . '</div>';
        echo '<div class="config-item"><span class="config-label">Encryption:</span> ' . config('mail.mailers.smtp.encryption') . '</div>';
        echo '<div class="config-item"><span class="config-label">From:</span> ' . config('mail.from.address') . '</div>';
        echo '</div>';
        
        echo '<h3>📧 إرسال الإيميل إلى: ' . htmlspecialchars($to) . '</h3>';
        
        try {
            // Send test email
            \Illuminate\Support\Facades\Mail::raw(
                'هذا إيميل تجريبي من نظام إدارة المهام.' . "\n\n" .
                'إذا وصلك هذا الإيميل، فهذا يعني أن إعدادات البريد الإلكتروني تعمل بشكل صحيح!' . "\n\n" .
                'التاريخ: ' . now()->format('Y-m-d H:i:s'),
                function($message) use ($to) {
                    $message->to($to)
                            ->subject('اختبار البريد الإلكتروني - نظام إدارة المهام');
                }
            );
            
            echo '<div class="success">';
            echo '<h2>✅ تم إرسال الإيميل بنجاح!</h2>';
            echo '<p>تحقق من صندوق الوارد الخاص بك على: <strong>' . htmlspecialchars($to) . '</strong></p>';
            echo '<p>إذا لم تجد الإيميل، تحقق من مجلد <strong>Spam/Junk</strong></p>';
            echo '</div>';
            
        } catch (\Exception $e) {
            echo '<div class="error">';
            echo '<h2>❌ فشل إرسال الإيميل</h2>';
            echo '<p><strong>الخطأ:</strong></p>';
            echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
            echo '<p><strong>الملف:</strong> ' . $e->getFile() . ':' . $e->getLine() . '</p>';
            echo '</div>';
            
            echo '<h3>💡 الحلول المحتملة:</h3>';
            echo '<ol style="text-align: right;">';
            echo '<li>تأكد من صحة كلمة مرور cPanel في ملف .env</li>';
            echo '<li>تأكد من أن Port 465 (SSL) أو 587 (TLS) مفتوح</li>';
            echo '<li>جرب تغيير MAIL_ENCRYPTION من ssl إلى tls</li>';
            echo '<li>جرب استخدام mail.mnassat.com بدلاً من sg2plzcpnl506754...</li>';
            echo '<li>امسح cache: php artisan config:clear</li>';
            echo '</ol>';
        }
    }
}

?>

        <h3>📝 اختبار الإيميل</h3>
        <form method="POST">
            <div class="form-group">
                <label>البريد الإلكتروني المستقبل:</label>
                <input type="email" name="email" placeholder="example@gmail.com" required>
            </div>
            <button type="submit">📧 إرسال إيميل تجريبي</button>
        </form>

        <div class="config-box" style="margin-top: 30px;">
            <h3>🔍 الإعدادات الحالية</h3>
            <div class="config-item"><span class="config-label">Mailer:</span> <?= config('mail.default') ?></div>
            <div class="config-item"><span class="config-label">Host:</span> <?= config('mail.mailers.smtp.host') ?></div>
            <div class="config-item"><span class="config-label">Port:</span> <?= config('mail.mailers.smtp.port') ?></div>
            <div class="config-item"><span class="config-label">Username:</span> <?= config('mail.mailers.smtp.username') ?></div>
            <div class="config-item"><span class="config-label">Password:</span> <?= config('mail.mailers.smtp.password') ? '***مُعيّن***' : '***غير مُعيّن***' ?></div>
            <div class="config-item"><span class="config-label">Encryption:</span> <?= config('mail.mailers.smtp.encryption') ?></div>
            <div class="config-item"><span class="config-label">From Address:</span> <?= config('mail.from.address') ?></div>
            <div class="config-item"><span class="config-label">From Name:</span> <?= config('mail.from.name') ?></div>
        </div>

        <div class="warning">
            ⚠️ احذف هذا الملف فوراً بعد الانتهاء من الاختبار!
        </div>
    </div>
</body>
</html>
