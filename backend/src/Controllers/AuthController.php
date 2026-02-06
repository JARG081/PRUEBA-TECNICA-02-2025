<?php

namespace App\Controllers;

use App\Services\AuthService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function register(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        $result = $this->authService->register($data);

        $statusCode = $result['success'] ? 201 : 400;
        $message = $result['success'] ? 'User registered successfully' : 'Registration failed';

        return $this->jsonResponse($response, $result, $message, $statusCode);
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        $result = $this->authService->login($data);

        $statusCode = $result['success'] ? 200 : 401;
        $message = $result['success'] ? 'Login successful' : 'Login failed';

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
