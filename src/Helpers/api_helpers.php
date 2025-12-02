<?php

/**
 * API Response Helpers
 *
 * Standardized JSON response functions for AJAX and API endpoints
 */

/**
 * Send a success JSON response
 *
 * @param mixed $data Response data
 * @param string|null $message Success message
 * @param int $code HTTP status code
 * @return void
 */
function api_success($data = null, string $message = null, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Send an error JSON response
 *
 * @param string $message Error message
 * @param mixed $errors Validation errors or additional error details
 * @param int $code HTTP status code
 * @return void
 */
function api_error(string $message, $errors = null, int $code = 400): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Send a validation error JSON response
 *
 * @param array $errors Validation errors
 * @param string $message Error message
 * @return void
 */
function api_validation_error(array $errors, string $message = 'Validation failed.'): void
{
    api_error($message, $errors, 422);
}

/**
 * Send a not found JSON response
 *
 * @param string $message Not found message
 * @return void
 */
function api_not_found(string $message = 'Resource not found.'): void
{
    api_error($message, null, 404);
}

/**
 * Send an unauthorized JSON response
 *
 * @param string $message Unauthorized message
 * @return void
 */
function api_unauthorized(string $message = 'Unauthorized.'): void
{
    api_error($message, null, 401);
}

/**
 * Send a forbidden JSON response
 *
 * @param string $message Forbidden message
 * @return void
 */
function api_forbidden(string $message = 'Forbidden.'): void
{
    api_error($message, null, 403);
}

/**
 * Send a server error JSON response
 *
 * @param string $message Error message
 * @param mixed $error Error details (only shown in debug mode)
 * @return void
 */
function api_server_error(string $message = 'Internal server error.', $error = null): void
{
    // Only show error details in debug mode
    if (defined('APP_DEBUG') && APP_DEBUG === true) {
        api_error($message, $error, 500);
    } else {
        api_error($message, null, 500);
    }
}

/**
 * Send a paginated JSON response
 *
 * @param array $items Items for current page
 * @param int $total Total items count
 * @param int $page Current page number
 * @param int $perPage Items per page
 * @param string|null $message Success message
 * @return void
 */
function api_paginated_response(array $items, int $total, int $page, int $perPage, string $message = null): void
{
    http_response_code(200);
    header('Content-Type: application/json; charset=utf-8');

    $totalPages = ceil($total / $perPage);

    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $items,
        'meta' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total_items' => $total,
            'total_pages' => $totalPages,
            'has_more' => $page < $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
