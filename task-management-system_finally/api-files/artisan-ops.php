<?php
// artisan-ops.php
// IMPORTANT: DELETE THIS FILE IMMEDIATELY AFTER SUCCESSFUL RUN

declare(strict_types=1);

$TOKEN = '1234567890'; // ضع توكن قوي هنا
if (!isset($_GET['token']) || $_GET['token'] !== $TOKEN) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

$start = microtime(true);

// Bootstrap Laravel
$baseDir = dirname(__DIR__); // ../
require $baseDir . '/vendor/autoload.php';

$app = require $baseDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;

function run($cmd) {
    try {
        $exit = Artisan::call($cmd);
        $out  = Artisan::output();
        echo ">> $cmd\nExit: $exit\n$out\n";
    } catch (Throwable $e) {
        echo ">> $cmd FAILED: " . $e->getMessage() . "\n";
    }
}

echo "Running maintenance ops...\n\n";

// 1) Create storage symlink
run('storage:link');

// Check symlink exists; if not, try fallback copy
$publicStorage = $baseDir . '/public/storage';
$realPublicStorage = $baseDir . '/storage/app/public';

if (!is_link($publicStorage) && !is_dir($publicStorage)) {
    echo "Symlink not found, trying fallback copy...\n";
    @mkdir($publicStorage, 0755, true);

    // naive recursive copy fallback
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($realPublicStorage, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($it as $item) {
        $dest = $publicStorage . DIRECTORY_SEPARATOR . $it->getSubPathName();
        if ($item->isDir()) {
            @mkdir($dest, 0755, true);
        } else {
            @copy($item->getPathname(), $dest);
        }
    }
    echo "Fallback copy completed.\n";
}

// 2) Clear configs and caches
run('config:clear');
run('cache:clear');
run('route:clear');
run('view:clear');

$duration = round((microtime(true) - $start) * 1000);
echo "\nAll done in {$duration} ms.\n";
echo "IMPORTANT: Delete this file now.\n";