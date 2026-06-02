<?php

// Enable error reporting but handle them gracefully
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/helpers/Response.php';
require_once __DIR__ . '/routes/api.php';

// Global Exception Handler for consistent JSON error responses
set_exception_handler(function($e) {
    Response::error('Internal Server Error: ' . $e->getMessage(), 500);
});

// Global Error Handler to convert errors to exceptions
set_error_handler(function($level, $message, $file, $line) {
    if (error_reporting() !== 0) {
        throw new ErrorException($message, 0, $level, $file, $line);
    }
});

// Determine HTTP Method
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Parse URI and handle potential sub-directory pathing (e.g. via XAMPP)
$basePath = dirname($_SERVER['SCRIPT_NAME']);
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Normalize path to ignore base directory structure if served from a subfolder
if ($basePath !== '/' && $basePath !== '\\') {
    if (strpos($requestUri, $basePath) === 0) {
        $uri = substr($requestUri, strlen($basePath));
    } else {
        $uri = $requestUri;
    }
} else {
    $uri = $requestUri;
}

// Default to root if empty
if (empty($uri)) {
    $uri = '/';
}

// Remove trailing slash for exact route matching (unless it's just '/')
if ($uri !== '/' && substr($uri, -1) === '/') {
    $uri = rtrim($uri, '/');
}

// Dispatch the incoming request
dispatch_route($requestMethod, $uri);
