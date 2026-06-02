<?php

$storagePath = __DIR__.'/../storage/framework';
if (!is_dir($storagePath.'/views')) {
    mkdir($storagePath.'/views', 0755, true);
}
if (!is_dir($storagePath.'/cache')) {
    mkdir($storagePath.'/cache', 0755, true);
}
if (!is_dir($storagePath.'/sessions')) {
    mkdir($storagePath.'/sessions', 0755, true);
}

>>>>>>> 8afa9c8f30d24cbd1f735dd6bf420c957855885f
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
=======
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
>>>>>>> 8afa9c8f30d24cbd1f735dd6bf420c957855885f
