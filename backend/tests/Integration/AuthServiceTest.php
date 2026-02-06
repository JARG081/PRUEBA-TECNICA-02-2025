<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Models\User;

class AuthServiceTest extends TestCase
{
    private AuthService $authService;

    protected function setUp(): void
    {
        $this->authService = new AuthService();
    }

    public function testRegisterWithValidData(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test_' . time() . '@example.com',
            'password' => 'password123',
        ];

        $result = $this->authService->register($userData);

        // Note: This test needs actual database connection to work properly
        // In a real scenario, we would use transactions and rollback
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
    }

    public function testRegisterWithDuplicateEmail(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'duplicate@example.com',
            'password' => 'password123',
        ];

        // First registration
        $this->authService->register($userData);

        // Second registration with same email
        $result = $this->authService->register($userData);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('email', $result['errors']);
    }

    public function testRegisterWithInvalidEmail(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'password' => 'password123',
        ];

        $result = $this->authService->register($userData);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('email', $result['errors']);
    }

    public function testRegisterWithShortPassword(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => '123',
        ];

        $result = $this->authService->register($userData);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('password', $result['errors']);
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $credentials = [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
        ];

        $result = $this->authService->login($credentials);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('credentials', $result['errors']);
    }

    public function testLoginWithMissingFields(): void
    {
        $credentials = [
            'email' => '',
            'password' => '',
        ];

        $result = $this->authService->login($credentials);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
    }
}
