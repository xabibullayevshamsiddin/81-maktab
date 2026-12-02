<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = App\Models\User::find(5);
echo "telegram_chat_id=" . var_export($u->telegram_chat_id, true) . "\n";
echo "password check: " . (Illuminate\Support\Facades\Hash::check('password123', $u->password) ? 'OK' : 'FAIL') . "\n";
echo "is_active=" . var_export($u->is_active, true) . "\n";
