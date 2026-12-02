<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$u = App\Models\User::find(5);
$u->role_id = 5;
$u->course_open_approved = false;
$u->course_open_request_pending = false;
$u->save();

Illuminate\Support\Facades\Auth::login($u);

$req = Illuminate\Http\Request::create('/profile?panel=activity', 'GET');
$req->setUserResolver(function () use ($u) { return $u; });
$req->setLaravelSession(app('session.store'));
app('view')->share('errors', new Illuminate\Support\ViewErrorBag());
$ctrl = app(App\Http\Controllers\ProfileController::class);
$view = $ctrl->show($req);
$html = $view->render();
file_put_contents(__DIR__.'/profile.html', $html);
echo "rendered ".strlen($html)." bytes\n";
preg_match_all('/color:\s*#?(ef4444|dc2626|b91c1c|f87171|e11d48|red)/i', $html, $m);
echo "red color occurrences: ".count($m[0])."\n";
foreach (array_unique($m[0]) as $c) echo "  $c\n";
