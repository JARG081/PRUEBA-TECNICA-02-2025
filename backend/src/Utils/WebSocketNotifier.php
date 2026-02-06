<?php

namespace App\Utils;

class WebSocketNotifier
{
    public static function notifyTaskCreated(int $userId, array $task): void
    {
        self::sendNotification($userId, [
            'type' => 'task_created',
            'task' => $task,
            'message' => 'New task created'
        ]);
    }

    public static function notifyTaskUpdated(int $userId, array $task): void
    {
        self::sendNotification($userId, [
            'type' => 'task_updated',
            'task' => $task,
            'message' => 'Task updated'
        ]);
    }

    private static function sendNotification(int $userId, array $data): void
    {
        // In production, this would send to WebSocket server
        // For now, we'll use a simple HTTP request to trigger notification
        $data['user_id'] = $userId;
        
        $wsPort = $_ENV['WS_PORT'] ?? 8081;
        $url = "http://localhost:{$wsPort}/notify";

        // This is a simplified version - in production use proper WebSocket client
        // or message queue (Redis, RabbitMQ, etc.)
        
        // Note: Direct WebSocket notification should be handled by the WebSocket server
        // This is a placeholder for the integration point
    }
}
