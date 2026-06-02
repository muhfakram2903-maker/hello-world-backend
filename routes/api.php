<?php

require_once __DIR__ . '/../controllers/HelloController.php';

function dispatch_route($method, $uri) {
    $controller = new HelloController();
    
    // Basic Request Validation: Enforce GET requests for this simple API
    if ($method !== 'GET') {
        $controller->methodNotAllowed();
        return;
    }

    // Route matching
    switch ($uri) {
        case '/':
            $controller->index();
            break;
        case '/api/hello':
            $controller->hello();
            break;
        case '/api/info':
            $controller->info();
            break;
        case '/api/features':
            $controller->features();
            break;
        default:
            $controller->notFound();
            break;
    }
}
