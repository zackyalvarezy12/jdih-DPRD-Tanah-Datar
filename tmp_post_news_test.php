<?php
require __DIR__ . '/vendor/autoload.php';

define('LARAVEL_START', microtime(true));
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\Admin\NewsController;
use App\Models\User;

// Ensure we have a user
$user = User::first();
if (! $user) {
    echo "NO USER\n";
    exit(1);
}

// Fake authentication
\Illuminate\Support\Facades\Auth::login($user);

// Build request data as if from the form
$request = Request::create('/admin/berita', 'POST', [
    'title' => 'Programmatic Test Berita',
    'content' => '<p>Konten programatik untuk pengujian.</p>',
    'excerpt' => 'Ringkasan test',
    'type' => 'berita',
    'is_published' => '0',
]);
// Add files if needed: skipping thumbnail

$controller = new NewsController();

try {
    $response = $controller->store($request);
    echo "Controller returned: ";
    if (is_object($response)) {
        echo get_class($response) . PHP_EOL;
    } else {
        var_export($response);
        echo PHP_EOL;
    }
} catch (\Throwable $e) {
    echo "EXCEPTION: " . get_class($e) . " - " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}
