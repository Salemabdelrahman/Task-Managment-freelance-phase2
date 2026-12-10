<?php
/**
 * Reset User Password
 * Upload to: anjz1.com/api/reset-password.php?key=task-management-2025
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

echo "<h1>Reset User Password</h1>";
echo "<pre>";

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $newPassword = $_POST['password'] ?? '';
    
    if (empty($email) || empty($newPassword)) {
        echo "❌ Please provide both email and password!\n";
    } else {
        try {
            $user = \App\Models\User::where('email', $email)->first();
            
            if (!$user) {
                echo "❌ User not found with email: $email\n\n";
                echo "Available users:\n";
                $users = \App\Models\User::all();
                foreach ($users as $u) {
                    echo "- {$u->email} ({$u->name}) - Role: {$u->role}\n";
                }
            } else {
                // Update password
                $user->password = bcrypt($newPassword);
                $user->save();
                
                echo "✅✅✅ PASSWORD RESET SUCCESSFUL! ✅✅✅\n\n";
                echo "=== Login Credentials ===\n";
                echo "Email: {$user->email}\n";
                echo "Password: {$newPassword}\n";
                echo "Name: {$user->name}\n";
                echo "Role: {$user->role}\n\n";
                echo "=== Login URL ===\n";
                echo "https://anjz1.com/\n\n";
                echo "✅ You can now login with the new password!\n";
            }
        } catch (\Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n\n";
}

// Show form
echo "=== Reset Password Form ===\n\n";
?>
</pre>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 600px;
        margin: 50px auto;
        padding: 20px;
        background: #f5f5f5;
    }
    form {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }
    input, select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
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
        width: 100%;
    }
    button:hover {
        background: #0056b3;
    }
    .users-list {
        background: #fff3cd;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #ffc107;
    }
    .warning {
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
</style>

<form method="POST">
    <h2 style="margin-top: 0; color: #333;">🔐 Reset User Password</h2>
    
    <div class="warning">
        <strong>⚠️ Warning:</strong> This will change the user's password permanently!
    </div>
    
    <?php
    // Show current users
    try {
        $users = \App\Models\User::all();
        if ($users->count() > 0) {
            echo '<div class="users-list">';
            echo '<strong>📋 Available Users:</strong><br><br>';
            foreach ($users as $user) {
                echo "• <strong>{$user->name}</strong><br>";
                echo "&nbsp;&nbsp;Email: <code>{$user->email}</code><br>";
                echo "&nbsp;&nbsp;Role: {$user->role}<br><br>";
            }
            echo '</div>';
        }
    } catch (\Exception $e) {
        // Ignore errors
    }
    ?>
    
    <div class="form-group">
        <label>Select User Email:</label>
        <select name="email" required>
            <option value="">-- Select User --</option>
            <?php
            try {
                $users = \App\Models\User::all();
                foreach ($users as $user) {
                    echo "<option value=\"{$user->email}\">{$user->name} ({$user->email})</option>";
                }
            } catch (\Exception $e) {
                echo "<option value=\"admin@example.com\">Admin (admin@example.com)</option>";
            }
            ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>New Password:</label>
        <input type="text" name="password" required placeholder="Enter new password" value="admin">
        <small style="color: #666;">Default: admin</small>
    </div>
    
    <button type="submit">🔄 Reset Password</button>
</form>

<pre>
⚠️ DELETE THIS FILE AFTER USE!
</pre>
