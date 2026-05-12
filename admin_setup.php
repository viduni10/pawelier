<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = App\Models\User::all();
foreach($users as $user) {
    if ($user->role !== 'admin') {
        $user->role = 'admin';
        $user->save();
        echo "Made " . $user->email . " an admin.\n";
    } else {
        echo $user->email . " is already an admin.\n";
    }
}
