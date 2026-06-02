<?php

class Response {
    /**
     * Base JSON Response
     *
     * @param mixed $data
     * @param int $statusCode
     */
    public static function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        
        echo json_encode($data);
        exit(); // Terminate execution after sending response
    }

    /**
     * Standardized Success Response
     *
     * @param mixed $data
     * @param int $statusCode
     */
    public static function success($data, $statusCode = 200) {
        self::json([
            'status' => 'success',
            'data' => $data
        ], $statusCode);
    }

    /**
     * Standardized Error Response
     *
     * @param string $message
     * @param int $statusCode
     */
    public static function error($message, $statusCode = 400) {
        self::json([
            'status' => 'error',
            'message' => $message
        ], $statusCode);
    }
}
