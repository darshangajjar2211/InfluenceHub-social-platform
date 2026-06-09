<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$admins = \App\Models\Admin::all();
echo "Total Admins: " . $admins->count() . "\n";
foreach ($admins as $admin) {
    echo "ID: " . $admin->id . ", Name: " . $admin->name . ", Email: " . $admin->email . "\n";
}
