<?php

use App\Controllers\AuthController;
use App\Controllers\TaskController;
use App\Middleware\AuthMiddleware;
use Slim\Routing\RouteCollectorProxy;

// Root route - API information
$app->get('/', function ($request, $response) {
    $response->getBody()->write(json_encode([
        'name' => 'Task Manager API',
        'version' => '1.0.0',
        'status' => 'running',
        'endpoints' => [
            'POST /api/register' => 'Register new user',
            'POST /api/login' => 'Login user',
            'GET /api/tasks' => 'List tasks (auth required)',
            'POST /api/tasks' => 'Create task (auth required)',
            'PUT /api/tasks/{id}' => 'Update task (auth required)',
            'DELETE /api/tasks/{id}' => 'Delete task (auth required)',
            'GET /health' => 'Health check'
        ],
        'frontend' => 'http://localhost:3000',
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT));
    return $response->withHeader('Content-Type', 'application/json');
});

// Public routes
$app->post('/api/register', [AuthController::class, 'register']);
$app->post('/api/login', [AuthController::class, 'login']);

// Protected routes
$app->group('/api', function (RouteCollectorProxy $group) {
    // Task routes
    $group->get('/tasks', [TaskController::class, 'list']);
    $group->post('/tasks', [TaskController::class, 'create']);
    $group->put('/tasks/{id}', [TaskController::class, 'update']);
    $group->delete('/tasks/{id}', [TaskController::class, 'delete']);
})->add(new AuthMiddleware());

// Health check
$app->get('/health', function ($request, $response) {
    $response->getBody()->write(json_encode([
        'success' => true,
        'message' => 'API is running',
        'timestamp' => date('Y-m-d H:i:s')
    ]));
    return $response->withHeader('Content-Type', 'application/json');
});
