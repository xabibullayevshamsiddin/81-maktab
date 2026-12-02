<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
foreach (App\Models\User::all() as $u) {
    $role = App\Models\Role::find($u->role_id);
    echo $u->id.' '.$u->email.' role_id='.$u->role_id.' role='.$role?->name.' course_open_approved='.var_export($u->course_open_approved,true).' pending='.var_export($u->course_open_request_pending,true).PHP_EOL;
}
