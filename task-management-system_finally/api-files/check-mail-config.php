<?php
/**
 * Check Mail Configuration
 * Upload to: anjz1.com/api/check-mail-config.php?key=task-management-2025
 */

$secret = 'task-management-2025';
if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    die('Unauthorized');
}

define('LARAVEL_START', microtime(true));

require __DIR__.'/../backend/vendor/autoload.php';

$app = require_once __DIR__.'/../backend/bootstrap/app.php';

echo "<h1>Mail Configuration Check</h1>";
echo "<pre>";

echo "=== Environment Variables ===\n";
echo "MAIL_MAILER: " . (env('MAIL_MAILER') ?: '❌ NOT SET') . "\n";
echo "MAIL_HOST: " . (env('MAIL_HOST') ?: '❌ NOT SET') . "\n";
echo "MAIL_PORT: " . (env('MAIL_PORT') ?: '❌ NOT SET') . "\n";
echo "MAIL_USERNAME: " . (env('MAIL_USERNAME') ?: '❌ NOT SET') . "\n";
echo "MAIL_PASSWORD: " . (env('MAIL_PASSWORD') ? '✅ SET (hidden)' : '❌ NOT SET') . "\n";
echo "MAIL_ENCRYPTION: " . (env('MAIL_ENCRYPTION') ?: '❌ NOT SET') . "\n";
echo "MAIL_FROM_ADDRESS: " . (env('MAIL_FROM_ADDRESS') ?: '❌ NOT SET') . "\n";
echo "MAIL_FROM_NAME: " . (env('MAIL_FROM_NAME') ?: '❌ NOT SET') . "\n\n";

echo "=== Queue Configuration ===\n";
echo "QUEUE_CONNECTION: " . env('QUEUE_CONNECTION') . "\n";
echo "⚠️ Should be 'sync' for immediate email sending\n\n";

echo "=== PHP Extensions ===\n";
$required = ['openssl', 'mbstring', 'curl'];
foreach ($required as $ext) {
    echo "$ext: " . (extension_loaded($ext) ? '✅ Loaded' : '❌ Missing') . "\n";
}

echo "\n=== Mail Config (from config/mail.php) ===\n";
$mailConfig = config('mail');
echo "Default Mailer: " . ($mailConfig['default'] ?? 'NOT SET') . "\n";
echo "From Address: " . ($mailConfig['from']['address'] ?? 'NOT SET') . "\n";
echo "From Name: " . ($mailConfig['from']['name'] ?? 'NOT SET') . "\n";

echo "\n=== SMTP Configuration ===\n";
$smtpConfig = $mailConfig['mailers']['smtp'] ?? [];
echo "Host: " . ($smtpConfig['host'] ?? 'NOT SET') . "\n";
echo "Port: " . ($smtpConfig['port'] ?? 'NOT SET') . "\n";
echo "Encryption: " . ($smtpConfig['encryption'] ?? 'NOT SET') . "\n";
echo "Username: " . ($smtpConfig['username'] ?? 'NOT SET') . "\n";

echo "\n=== Recommendations ===\n";

if (env('QUEUE_CONNECTION') !== 'sync') {
    echo "⚠️ Change QUEUE_CONNECTION to 'sync' in .env\n";
}

if (!extension_loaded('openssl')) {
    echo "⚠️ Enable openssl extension in PHP\n";
}

if (!env('MAIL_USERNAME') || !env('MAIL_PASSWORD')) {
    echo "⚠️ Set MAIL_USERNAME and MAIL_PASSWORD in .env\n";
}

echo "\n⚠️ DELETE THIS FILE NOW!";
echo "</pre>";
