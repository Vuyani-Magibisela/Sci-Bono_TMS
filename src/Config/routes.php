<?php

/**
 * Route Definitions
 *
 * Define application routes grouped by authentication requirements
 *
 * Route format: 'METHOD:PATH' => 'Controller@method'
 * Example: 'GET:/users/{id}' => 'UserController@show'
 *
 * Available placeholders:
 * - {id} - Numeric ID
 * - {slug} - Alphanumeric slug (lowercase, hyphens)
 * - {any} - Any character except slash
 */

return [
    // Public routes (no authentication required)
    'public' => [
        'GET' => [
            '/' => 'HomeController@index',
            '/test-db' => 'HomeController@testDatabase',
        ],
        'POST' => [
            // Will be populated when authentication is implemented
        ],
    ],

    // Authenticated routes (requires login)
    'auth' => [
        'GET' => [
            // Will be populated in next phase
        ],
        'POST' => [
            // Will be populated in next phase
        ],
    ],

    // Admin routes (requires admin role)
    'admin' => [
        'GET' => [
            // Will be populated in future sprints
        ],
        'POST' => [
            // Will be populated in future sprints
        ],
    ],
];
