<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (str_starts_with($_SERVER['REQUEST_URI'], '/storage/')) {
    $file = '/app/storage/app/public/' .
        substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), 9);

    if (is_file($file)) {
        header('Content-Type: ' . mime_content_type($file));
        readfile($file);
        exit;
    }

    http_response_code(404);
    exit('FILE NOT FOUND: ' . $file);
}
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
