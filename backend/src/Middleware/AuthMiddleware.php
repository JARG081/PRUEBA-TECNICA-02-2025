<?php

namespace App\Middleware;

use App\Utils\JwtHelper;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class AuthMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader)) {
            return $this->unauthorizedResponse('Authorization header missing');
        }

        $token = JwtHelper::extractToken($authHeader);

        if (!$token) {
            return $this->unauthorizedResponse('Invalid authorization format');
        }

        try {
            $decoded = JwtHelper::decode($token);
            
            // Add user info to request attributes
            $request = $request->withAttribute('user_id', $decoded->user_id);
            $request = $request->withAttribute('user_email', $decoded->email);

            return $handler->handle($request);
        } catch (\Exception $e) {
            return $this->unauthorizedResponse('Invalid or expired token');
        }
    }

    private function unauthorizedResponse(string $message): Response
    {
        $response = new SlimResponse();
        $response->getBody()->write(json_encode([
            'success' => false,
            'message' => $message,
            'errors' => ['auth' => $message]
        ]));

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(401);
    }
}
