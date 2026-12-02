<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$email = 'aliuzbsfdsek11@gmail.com';
$u = App\Models\User::query()->whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
echo "found: " . ($u ? $u->id . ' ' . $u->email : 'NULL') . "\n";
$ctrl = app(App\Http\Controllers\AuthController::class);
$ref = new ReflectionClass($ctrl);
$m = $ref->getMethod('normalizeEmail');
$m->setAccessible(true);
echo "normalized: " . $m->invoke($ctrl, $email) . "\n";
