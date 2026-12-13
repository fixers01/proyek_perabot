<?php

$publicDirectory = realpath(__DIR__.'/public');
$requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$staticFile = realpath($publicDirectory.'/'.ltrim($requestPath, '/'));

if (
    $requestPath !== '/'
    && $staticFile !== false
    && is_file($staticFile)
    && str_starts_with($staticFile, $publicDirectory.DIRECTORY_SEPARATOR)
) {
    return false;
}

require $publicDirectory.'/index.php';
