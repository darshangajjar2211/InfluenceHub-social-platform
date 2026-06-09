<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/admin/login', 'POST', [
    'email' => 'admin@collabnest.com',
    'password' => 'password',
    '_token' => csrf_token()
]);

$response = app()->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
echo "Redirect: " . $response->headers->get('Location') . "\n";
$errors = session()->get('errors');
if ($errors) {
    echo "Errors: " . json_encode($errors->getMessages()) . "\n";
}
$error = session()->get('error');
if ($error) {
    echo "Error: " . $error . "\n";
}
