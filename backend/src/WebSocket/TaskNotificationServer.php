<?php

namespace App\WebSocket;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class TaskNotificationServer implements MessageComponentInterface
{
    protected $clients;
    protected $userConnections;

    public function __construct()
    {
        $this->clients = new \SplObjectStorage();
        $this->userConnections = [];
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        echo "New connection: ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        $data = json_decode($msg, true);

        if (isset($data['type']) && $data['type'] === 'auth') {
            // Authenticate user and store connection
            if (isset($data['user_id'])) {
                $userId = $data['user_id'];
                
                if (!isset($this->userConnections[$userId])) {
                    $this->userConnections[$userId] = [];
                }
                
                $this->userConnections[$userId][] = $from;
                $from->send(json_encode([
                    'type' => 'auth_success',
                    'message' => 'Authenticated successfully'
                ]));
                
                echo "User {$userId} authenticated on connection {$from->resourceId}\n";
            }
        } elseif (isset($data['type']) && $data['type'] === 'task_notification') {
            // Broadcast task notification to specific user
            if (isset($data['user_id'])) {
                $this->notifyUser($data['user_id'], $data);
            }
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        // Remove connection from user connections
        foreach ($this->userConnections as $userId => $connections) {
            $key = array_search($conn, $connections, true);
            if ($key !== false) {
                unset($this->userConnections[$userId][$key]);
                echo "User {$userId} disconnected from connection {$conn->resourceId}\n";
            }
        }

        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        echo "Error: {$e->getMessage()}\n";
        $conn->close();
    }

    private function notifyUser(int $userId, array $data)
    {
        if (isset($this->userConnections[$userId])) {
            foreach ($this->userConnections[$userId] as $conn) {
                $conn->send(json_encode($data));
            }
            echo "Notification sent to user {$userId}\n";
        }
    }
}
