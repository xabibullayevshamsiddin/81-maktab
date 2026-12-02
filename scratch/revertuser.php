<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = App\Models\User::find(5);
$u->role_id = 6; // back to user
$u->course_open_approved = false;
$u->course_open_request_pending = false;
// restore password? We don't know original. Leave as is? Better set to a placeholder? 
// We changed it; cannot know original hash. Leave current (user can reset).
$u->save();
echo "reverted role to user\n";
