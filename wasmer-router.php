<?php

$publicDirectory = realpath(__DIR__.'/public');
$storageRoot = getenv('PUBLIC_FILESYSTEM_ROOT') ?: __DIR__.'/storage/app/public';
$storageDirectory = realpath($storageRoot);

$requestPath = rawurldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/'
);

if (str_starts_with($requestPath, '/storage/')) {
    $relativePath = substr($requestPath, strlen('/storage/'));

    $staticFile = $storageDirectory === false
        ? false
        : realpath($storageDirectory.'/'.$relativePath);

    if (
        $staticFile !== false
        && is_file($staticFile)
        && str_starts_with(
            $staticFile,
            $storageDirectory.DIRECTORY_SEPARATOR
        )
    ) {
        $mimeType = mime_content_type($staticFile);

        header('Content-Type: '.$mimeType);
        header('Content-Length: '.filesize($staticFile));

        readfile($staticFile);
        exit;
    }

    http_response_code(404);
    exit('File not found');
}

$staticFile = realpath(
    $publicDirectory.'/'.ltrim($requestPath, '/')
);

if (
    $requestPath !== '/'
    && $staticFile !== false
    && is_file($staticFile)
    && str_starts_with(
        $staticFile,
        $publicDirectory.DIRECTORY_SEPARATOR
    )
) {
    return false;
}

require $publicDirectory.'/index.php';
