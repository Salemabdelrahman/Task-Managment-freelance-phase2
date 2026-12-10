<?php
/**
 * Show All Users
 * Upload to: anjz1.com/api/show-users.php?key=task-management-2025
 * 
 * ⚠️ DELETE THIS FILE AFTER USE!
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

echo "<h1>All Users in Database</h1>";
echo "<pre>";

try {
    echo "=== Users List ===\n\n";
    
    $users = \App\Models\User::all();
    
    if ($users->count() === 0) {
        echo "❌ No users found in database!\n";
    } else {
        foreach ($users as $user) {
            echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
            echo "ID: {$user->id}\n";
            echo "Name: {$user->name}\n";
            echo "Email: {$user->email}\n";
            echo "Role: {$user->role}\n";
            echo "Created: {$user->created_at}\n";
            echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        }
        
        echo "\n=== Total Users: {$users->count()} ===\n\n";
        
        echo "=== To Reset Password ===\n";
        echo "Use: https://anjz1.com/api/reset-password.php?key=task-management-2025\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
    echo "Stack trace:\n" . $e->getTraceAsString();
}

echo "\n\n⚠️ DELETE THIS FILE AFTER USE!";
echo "</pre>";
