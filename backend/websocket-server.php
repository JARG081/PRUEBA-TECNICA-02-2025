<?php

require __DIR__ . '/vendor/autoload.php';

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use App\WebSocket\TaskNotificationServer;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$port = $_ENV['WS_PORT'] ?? 8081;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new TaskNotificationServer()
        )
    ),
    $port
);

echo "WebSocket server started on port {$port}\n";
$server->run();
