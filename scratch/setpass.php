<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = App\Models\User::find(5);
$u->role_id = 5;
$u->password = Illuminate\Support\Facades\Hash::make('password123');
$u->course_open_approved = false;
$u->course_open_request_pending = false;
$u->email_verified_at = now();
$u->save();
echo "done: ".$u->email.PHP_EOL;
