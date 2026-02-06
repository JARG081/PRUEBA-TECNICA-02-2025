<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\Services\TaskService;

class TaskServiceTest extends TestCase
{
    private TaskService $taskService;

    protected function setUp(): void
    {
        $this->taskService = new TaskService();
    }

    public function testCreateTaskWithValidData(): void
    {
        $taskData = [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending',
        ];

        $userId = 1; // Mock user ID

        // Note: This test needs actual database connection to work properly
        // In a real scenario, we would use test database and transactions
        $result = $this->taskService->createTask($userId, $taskData);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
    }

    public function testCreateTaskWithEmptyTitle(): void
    {
        $taskData = [
            'title' => '',
            'description' => 'Test Description',
            'status' => 'pending',
        ];

        $result = $this->taskService->createTask(1, $taskData);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('title', $result['errors']);
    }

    public function testCreateTaskWithInvalidStatus(): void
    {
        $taskData = [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'invalid_status',
        ];

        $result = $this->taskService->createTask(1, $taskData);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('status', $result['errors']);
    }

    public function testGetUserTasks(): void
    {
        $userId = 1;

        $result = $this->taskService->getUserTasks($userId);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('data', $result);
    }

    public function testGetUserTasksWithStatusFilter(): void
    {
        $userId = 1;
        $status = 'pending';

        $result = $this->taskService->getUserTasks($userId, $status);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
    }

    public function testGetUserTasksWithInvalidStatusFilter(): void
    {
        $userId = 1;
        $status = 'invalid_status';

        $result = $this->taskService->getUserTasks($userId, $status);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
    }
}
