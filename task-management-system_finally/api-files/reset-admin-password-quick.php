<?php
/**
 * Quick Reset Admin Password
 * Upload to: anjz1.com/api/reset-admin-password-quick.php?key=task-management-2025&password=admin123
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

echo "<h1>Quick Admin Password Reset</h1>";
echo "<pre>";

try {
    // Get password from URL or use default
    $newPassword = $_GET['password'] ?? 'admin';
    
    // Find admin user
    $admin = \App\Models\User::where('email', 'admin@example.com')->first();
    
    if (!$admin) {
        echo "❌ Admin user not found!\n\n";
        echo "Looking for other users...\n\n";
        
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            echo "Found: {$user->email} ({$user->name}) - Role: {$user->role}\n";
        }
        
        echo "\n\n";
        echo "Use reset-password.php to reset password for other users.\n";
    } else {
        // Reset password
        $admin->password = bcrypt($newPassword);
        $admin->save();
        
        echo "✅✅✅ ADMIN PASSWORD RESET! ✅✅✅\n\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "Login URL: https://anjz1.com/\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "Email: admin@example.com\n";
        echo "Password: $newPassword\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        echo "✅ Login now with these credentials!\n\n";
        
        echo "=== To Reset Other Users ===\n";
        echo "1. Upload reset-password.php\n";
        echo "2. Visit: anjz1.com/api/reset-password.php?key=task-management-2025\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo "Stack trace:\n" . $e->getTraceAsString();
}

echo "\n\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "⚠️ DELETE THIS FILE NOW!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

echo "</pre>";

?>

<style>
body {
    font-family: 'Courier New', monospace;
    background: #1e1e1e;
    color: #0f0;
    padding: 20px;
}
h1 {
    color: #0f0;
    text-align: center;
}
pre {
    background: #000;
    padding: 20px;
    border: 2px solid #0f0;
    border-radius: 5px;
}
</style>
