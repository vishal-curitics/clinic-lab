<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
// It allows you to use PHP classes without manually including every class file.
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
// This performs three operations:
// 1. Loads bootstrap/app.php.
// 2. Captures the incoming HTTP request.
// 3. Passes the request to Laravel for processing.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
