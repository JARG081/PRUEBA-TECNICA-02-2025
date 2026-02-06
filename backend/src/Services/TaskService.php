<?php

namespace App\Services;

use App\Models\Task;
use App\Utils\Validator;

class TaskService
{
    private Task $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    public function createTask(int $userId, array $data): array
    {
        // Validate required fields
        $errors = Validator::validateRequired(['title'], $data);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Validate status if provided
        $status = $data['status'] ?? 'pending';
        if (!Validator::validateTaskStatus($status)) {
            return ['success' => false, 'errors' => ['status' => 'Invalid status. Must be: pending, in_progress, or done']];
        }

        $title = trim($data['title']);

        if ($this->taskModel->existsTitleForUser($userId, $title)) {
            return ['success' => false, 'errors' => ['title' => 'Title already exists']];
        }

        // Create task
        $taskId = $this->taskModel->create([
            'user_id' => $userId,
            'title' => $title,
            'description' => $data['description'] ?? '',
            'status' => $status
        ]);

        if (!$taskId) {
            return ['success' => false, 'errors' => ['general' => 'Failed to create task']];
        }

        // Get created task
        $task = $this->taskModel->findById($taskId);

        return [
            'success' => true,
            'data' => ['task' => $task]
        ];
    }

    public function getUserTasks(int $userId, ?string $status = null): array
    {
        // Validate status filter if provided
        if ($status !== null && !Validator::validateTaskStatus($status)) {
            return ['success' => false, 'errors' => ['status' => 'Invalid status filter']];
        }

        $tasks = $this->taskModel->findByUserId($userId, $status);

        return [
            'success' => true,
            'data' => ['tasks' => $tasks]
        ];
    }

    public function updateTask(int $taskId, int $userId, array $data): array
    {
        // Find task
        $task = $this->taskModel->findById($taskId);

        if (!$task) {
            return ['success' => false, 'errors' => ['task' => 'Task not found'], 'status_code' => 404];
        }

        // Check ownership
        if ($task['user_id'] !== $userId) {
            return ['success' => false, 'errors' => ['task' => 'Unauthorized to update this task'], 'status_code' => 403];
        }

        // Validate status if provided
        if (isset($data['status']) && !Validator::validateTaskStatus($data['status'])) {
            return ['success' => false, 'errors' => ['status' => 'Invalid status. Must be: pending, in_progress, or done']];
        }

        // Validate title if provided
        if (isset($data['title']) && trim($data['title']) === '') {
            return ['success' => false, 'errors' => ['title' => 'Title cannot be empty']];
        }

        if (isset($data['title'])) {
            $title = trim($data['title']);
            if ($this->taskModel->existsTitleForUser($userId, $title, $taskId)) {
                return ['success' => false, 'errors' => ['title' => 'Title already exists']];
            }
        }

        // Update task
        $updateData = [];
        if (isset($data['title'])) {
            $updateData['title'] = trim($data['title']);
        }
        if (isset($data['description'])) {
            $updateData['description'] = $data['description'];
        }
        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
        }

        $updated = $this->taskModel->update($taskId, $updateData);

        if (!$updated) {
            return ['success' => false, 'errors' => ['general' => 'Failed to update task']];
        }

        // Get updated task
        $task = $this->taskModel->findById($taskId);

        return [
            'success' => true,
            'data' => ['task' => $task]
        ];
    }

    public function deleteTask(int $taskId, int $userId): array
    {
        $task = $this->taskModel->findById($taskId);

        if (!$task) {
            return ['success' => false, 'errors' => ['task' => 'Task not found'], 'status_code' => 404];
        }

        if ($task['user_id'] !== $userId) {
            return ['success' => false, 'errors' => ['task' => 'Unauthorized to delete this task'], 'status_code' => 403];
        }

        $deleted = $this->taskModel->delete($taskId);

        if (!$deleted) {
            return ['success' => false, 'errors' => ['general' => 'Failed to delete task']];
        }

        return [
            'success' => true,
            'data' => ['task_id' => $taskId]
        ];
    }
}
