<?php
declare(strict_types=1);

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$decodedPath = rawurldecode($uriPath);

if (str_starts_with($decodedPath, '/static/')) {
    $file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $decodedPath);
    if (is_file($file)) {
        return false;
    }
}

require __DIR__ . DIRECTORY_SEPARATOR . 'index.php';
