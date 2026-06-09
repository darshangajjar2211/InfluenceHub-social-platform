<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$result = Illuminate\Support\Facades\Auth::guard('admin')->attempt(['email' => 'sadmin@gmail.com', 'password' => 'password']);
echo "Login result: " . ($result ? "TRUE" : "FALSE") . "\n";
