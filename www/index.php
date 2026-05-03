<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
 

// use Illuminate\Foundation\Application;
// use Illuminate\Http\Request;

// define('LARAVEL_START', microtime(true));

// // Check maintenance mode
// if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
//     require $maintenance;
// }

// // Autoload
// require __DIR__.'/../vendor/autoload.php';

// // Bootstrap Laravel
// /** @var Application $app */
// $app = require_once __DIR__.'/../bootstrap/app.php';

// // Handle request
// $app->handleRequest(Request::capture());
