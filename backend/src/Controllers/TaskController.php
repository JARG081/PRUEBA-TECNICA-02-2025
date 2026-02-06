<?php

namespace App\Controllers;

use App\Services\TaskService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class TaskController
{
    private TaskService $taskService;

    public function __construct()
    {
        $this->taskService = new TaskService();
    }

    public function list(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user_id');
        $queryParams = $request->getQueryParams();
        $status = $queryParams['status'] ?? null;

        $result = $this->taskService->getUserTasks($userId, $status);

        $statusCode = $result['success'] ? 200 : 400;
        $message = $result['success'] ? 'Tasks retrieved successfully' : 'Failed to retrieve tasks';

        return $this->jsonResponse($response, $result, $message, $statusCode);
    }

    public function create(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user_id');
        $data = $request->getParsedBody();

        $result = $this->taskService->createTask($userId, $data);

        $statusCode = $result['success'] ? 201 : 400;
        $message = $result['success'] ? 'Task created successfully' : 'Failed to create task';

        return $this->jsonResponse($response, $result, $message, $statusCode);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $userId = $request->getAttribute('user_id');
        $taskId = (int) $args['id'];
        $data = $request->getParsedBody();

        $result = $this->taskService->updateTask($taskId, $userId, $data);

        $statusCode = $result['status_code'] ?? ($result['success'] ? 200 : 400);
        $message = $result['success'] ? 'Task updated successfully' : 'Failed to update task';

        return $this->jsonResponse($response, $result, $message, $statusCode);
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $userId = $request->getAttribute('user_id');
        $taskId = (int) $args['id'];

        $result = $this->taskService->deleteTask($taskId, $userId);

        $statusCode = $result['status_code'] ?? ($result['success'] ? 200 : 400);
        $message = $result['success'] ? 'Task deleted successfully' : 'Failed to delete task';

        return $this->jsonResponse($response, $result, $message, $statusCode);
    }

    private function jsonResponse(Response $response, array $result, string $message, int $statusCode): Response
    {
        $responseData = [
            'success' => $result['success'],
            'message' => $message
        ];

        if (isset($result['errors'])) {
            $responseData['errors'] = $result['errors'];
        }

        if (isset($result['data'])) {
            $responseData['data'] = $result['data'];
        }

        $response->getBody()->write(json_encode($responseData));

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($statusCode);
    }
}
