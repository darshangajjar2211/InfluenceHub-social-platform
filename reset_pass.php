<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

$admin = Admin::firstOrCreate(
    ['email' => 'admin@admin.com'],
    ['name' => 'Admin']
);

$admin->password = Hash::make('password');
$admin->save();

echo "Admin account admin@admin.com created/updated with password 'password'.\n";
