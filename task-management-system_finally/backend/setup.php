<?php
/**
 * Laravel Setup Script for cPanel
 * 
 * Instructions:
 * 1. Upload this file to your Laravel root directory (same level as artisan)
 * 2. Open it in browser: https://yourdomain.com/api/setup.php
 * 3. Follow the steps
 * 4. DELETE this file after setup is complete!
 */

// Set execution time
set_time_limit(300);
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<!DOCTYPE html>
<html dir='rtl' lang='ar'>
<head>
    <meta charset='UTF-8'>
    <title>Laravel Setup - إعداد Laravel</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
        .step { background: #f9f9f9; padding: 15px; margin: 15px 0; border-right: 4px solid #2196F3; }
        .success { color: #4CAF50; font-weight: bold; }
        .error { color: #f44336; font-weight: bold; }
        .warning { color: #ff9800; font-weight: bold; }
        button { background: #4CAF50; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin: 10px 5px; }
        button:hover { background: #45a049; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
<div class='container'>";

echo "<h1>🚀 إعداد Laravel على cPanel</h1>";

// Check if .env exists
if (!file_exists('.env')) {
    echo "<div class='step'>";
    echo "<h3>⚠️ ملف .env غير موجود!</h3>";
    echo "<p>يجب عليك إنشاء ملف <code>.env</code> أولاً من <code>.env.example</code></p>";
    echo "<p>استخدم File Manager في cPanel لنسخ الملف</p>";
    echo "</div>";
    echo "</div></body></html>";
    exit;
}

// Load Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<div class='step'>";
echo "<h3>✅ Laravel محمّل بنجاح</h3>";
echo "</div>";

// Handle actions
$action = $_GET['action'] ?? '';

if ($action === '') {
    // Show menu
    echo "<div class='step'>";
    echo "<h3>📋 اختر الإجراء المطلوب:</h3>";
    echo "<p><button onclick=\"location.href='?action=check'\">1️⃣ فحص البيئة</button></p>";
    echo "<p><button onclick=\"location.href='?action=key'\">2️⃣ توليد APP_KEY</button></p>";
    echo "<p><button onclick=\"location.href='?action=migrate'\">3️⃣ تشغيل Migrations</button></p>";
    echo "<p><button onclick=\"location.href='?action=seed'\">4️⃣ تشغيل Seeders</button></p>";
    echo "<p><button onclick=\"location.href='?action=storage'\">5️⃣ إنشاء Storage Link</button></p>";
    echo "<p><button onclick=\"location.href='?action=all'\">⚡ تنفيذ الكل مرة واحدة</button></p>";
    echo "</div>";
    
    echo "<div class='step'>";
    echo "<h3>⚠️ تحذير مهم!</h3>";
    echo "<p class='error'>احذف هذا الملف (setup.php) بعد الانتهاء من الإعداد!</p>";
    echo "</div>";
}

// Check environment
if ($action === 'check') {
    echo "<div class='step'>";
    echo "<h3>🔍 فحص البيئة</h3>";
    
    echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
    echo "<p><strong>Laravel Version:</strong> " . app()->version() . "</p>";
    
    if (file_exists('.env')) {
        echo "<p class='success'>✅ ملف .env موجود</p>";
    } else {
        echo "<p class='error'>❌ ملف .env غير موجود</p>";
    }
    
    if (env('APP_KEY')) {
        echo "<p class='success'>✅ APP_KEY موجود</p>";
    } else {
        echo "<p class='error'>❌ APP_KEY غير موجود</p>";
    }
    
    try {
        DB::connection()->getPdo();
        echo "<p class='success'>✅ الاتصال بقاعدة البيانات ناجح</p>";
        echo "<p><strong>Database:</strong> " . env('DB_DATABASE') . "</p>";
    } catch (\Exception $e) {
        echo "<p class='error'>❌ فشل الاتصال بقاعدة البيانات</p>";
        echo "<pre>" . $e->getMessage() . "</pre>";
    }
    
    echo "<p><button onclick=\"location.href='setup.php'\">← رجوع</button></p>";
    echo "</div>";
}

// Generate APP_KEY
if ($action === 'key') {
    echo "<div class='step'>";
    echo "<h3>🔑 توليد APP_KEY</h3>";
    
    try {
        $exitCode = $kernel->call('key:generate', ['--force' => true]);
        
        if ($exitCode === 0) {
            echo "<p class='success'>✅ تم توليد APP_KEY بنجاح!</p>";
        } else {
            echo "<p class='error'>❌ فشل توليد APP_KEY</p>";
        }
    } catch (\Exception $e) {
        echo "<p class='error'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
    
    echo "<p><button onclick=\"location.href='setup.php'\">← رجوع</button></p>";
    echo "</div>";
}

// Run migrations
if ($action === 'migrate') {
    echo "<div class='step'>";
    echo "<h3>📊 تشغيل Migrations</h3>";
    
    try {
        ob_start();
        $exitCode = $kernel->call('migrate', ['--force' => true]);
        $output = ob_get_clean();
        
        if ($exitCode === 0) {
            echo "<p class='success'>✅ تم تشغيل Migrations بنجاح!</p>";
            echo "<pre>" . $output . "</pre>";
        } else {
            echo "<p class='error'>❌ فشل تشغيل Migrations</p>";
            echo "<pre>" . $output . "</pre>";
        }
    } catch (\Exception $e) {
        echo "<p class='error'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
    
    echo "<p><button onclick=\"location.href='setup.php'\">← رجوع</button></p>";
    echo "</div>";
}

// Run seeders
if ($action === 'seed') {
    echo "<div class='step'>";
    echo "<h3>🌱 تشغيل Seeders</h3>";
    
    try {
        ob_start();
        $exitCode = $kernel->call('db:seed', ['--force' => true]);
        $output = ob_get_clean();
        
        if ($exitCode === 0) {
            echo "<p class='success'>✅ تم تشغيل Seeders بنجاح!</p>";
            echo "<pre>" . $output . "</pre>";
            echo "<div class='step'>";
            echo "<h4>🔑 الحسابات التجريبية:</h4>";
            echo "<ul>";
            echo "<li><strong>Admin:</strong> admin@example.com / admin</li>";
            echo "<li><strong>User:</strong> ahmed@example.com / password</li>";
            echo "<li><strong>Viewer:</strong> viewer@example.com / viewer</li>";
            echo "</ul>";
            echo "</div>";
        } else {
            echo "<p class='error'>❌ فشل تشغيل Seeders</p>";
            echo "<pre>" . $output . "</pre>";
        }
    } catch (\Exception $e) {
        echo "<p class='error'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
    
    echo "<p><button onclick=\"location.href='setup.php'\">← رجوع</button></p>";
    echo "</div>";
}

// Create storage link
if ($action === 'storage') {
    echo "<div class='step'>";
    echo "<h3>📁 إنشاء Storage Link</h3>";
    
    try {
        ob_start();
        $exitCode = $kernel->call('storage:link');
        $output = ob_get_clean();
        
        if ($exitCode === 0) {
            echo "<p class='success'>✅ تم إنشاء Storage Link بنجاح!</p>";
            echo "<pre>" . $output . "</pre>";
        } else {
            echo "<p class='warning'>⚠️ قد يكون Link موجود مسبقاً</p>";
            echo "<pre>" . $output . "</pre>";
        }
    } catch (\Exception $e) {
        echo "<p class='error'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
    
    echo "<p><button onclick=\"location.href='setup.php'\">← رجوع</button></p>";
    echo "</div>";
}

// Run all
if ($action === 'all') {
    echo "<div class='step'>";
    echo "<h3>⚡ تنفيذ جميع الخطوات</h3>";
    
    // 1. Generate key
    echo "<h4>1️⃣ توليد APP_KEY...</h4>";
    try {
        $kernel->call('key:generate', ['--force' => true]);
        echo "<p class='success'>✅ تم</p>";
    } catch (\Exception $e) {
        echo "<p class='error'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
    
    // 2. Run migrations
    echo "<h4>2️⃣ تشغيل Migrations...</h4>";
    try {
        ob_start();
        $kernel->call('migrate', ['--force' => true]);
        $output = ob_get_clean();
        echo "<p class='success'>✅ تم</p>";
        echo "<pre>" . $output . "</pre>";
    } catch (\Exception $e) {
        echo "<p class='error'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
    
    // 3. Run seeders
    echo "<h4>3️⃣ تشغيل Seeders...</h4>";
    try {
        ob_start();
        $kernel->call('db:seed', ['--force' => true]);
        $output = ob_get_clean();
        echo "<p class='success'>✅ تم</p>";
        echo "<pre>" . $output . "</pre>";
    } catch (\Exception $e) {
        echo "<p class='error'>❌ خطأ: " . $e->getMessage() . "</p>";
    }
    
    // 4. Storage link
    echo "<h4>4️⃣ إنشاء Storage Link...</h4>";
    try {
        $kernel->call('storage:link');
        echo "<p class='success'>✅ تم</p>";
    } catch (\Exception $e) {
        echo "<p class='warning'>⚠️ " . $e->getMessage() . "</p>";
    }
    
    echo "<h3 class='success'>🎉 تم الإعداد بنجاح!</h3>";
    echo "<div class='step'>";
    echo "<h4>🔑 الحسابات التجريبية:</h4>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin@example.com / admin</li>";
    echo "<li><strong>User:</strong> ahmed@example.com / password</li>";
    echo "<li><strong>Viewer:</strong> viewer@example.com / viewer</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='step'>";
    echo "<h4 class='error'>⚠️ مهم جداً!</h4>";
    echo "<p class='error'>احذف ملف setup.php الآن من السيرفر!</p>";
    echo "</div>";
    
    echo "<p><button onclick=\"location.href='setup.php'\">← رجوع</button></p>";
    echo "</div>";
}

echo "</div></body></html>";
?>
