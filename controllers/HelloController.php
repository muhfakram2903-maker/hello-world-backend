<?php

require_once __DIR__ . '/../helpers/Response.php';

class HelloController {
    
    /**
     * GET /
     * Display API Information
     */
    public function index() {
        Response::success([
            'name' => 'Hello World API',
            'description' => 'A simple REST API built with native PHP',
            'version' => '1.0.0'
        ]);
    }

    /**
     * GET /api/hello
     * Returns a Hello World message
     */
    public function hello() {
        Response::success([
            'message' => 'Hello World!'
        ]);
    }

    /**
     * GET /api/info
     * Display Application and Server Information
     */
    public function info() {
        Response::success([
            'app_name' => 'Hello World Native PHP API',
            'author' => 'Backend Developer',
            'php_version' => phpversion(),
            'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown Server'
        ]);
    }

    /**
     * GET /api/features
     * Display list of features as JSON array
     */
    public function features() {
        Response::success([
            'features' => [
                'Native PHP 8+',
                'No Frameworks',
                'No Database',
                'JSON Response Helper',
                'Simple Routing',
                'Error Handling',
                'Basic Request Validation'
            ]
        ]);
    }
    
    /**
     * Fallback for 404 Not Found
     */
    public function notFound() {
        Response::error('Endpoint not found.', 404);
    }
    
    /**
     * Fallback for 405 Method Not Allowed
     */
    public function methodNotAllowed() {
        Response::error('Method not allowed. Please use GET.', 405);
    }
}
