<?php
// Router for PHP built-in server to handle Datenstrom Yellow URLs

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Block access to content and system directories
if (preg_match('#^/(content|system)/#', $uri)) {
    http_response_code(404);
    exit('Not Found');
}

// If it's a file that exists, serve it directly
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false; // Let PHP serve the file
}

// Otherwise, route everything to yellow.php
require_once __DIR__ . '/yellow.php';

