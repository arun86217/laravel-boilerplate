<?php

/*
|--------------------------------------------------------------------------
| Laravel Application Entry Point
|--------------------------------------------------------------------------
|
| This is the entry point for all HTTP requests to the application.
| Don't modify this file unless you know what you're doing.
|
*/

define('LARAVEL_START', microtime(true));

// Register the auto loader
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
