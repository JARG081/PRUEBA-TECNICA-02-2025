<?php

namespace App\Services;

use App\Models\User;
use App\Utils\Validator;
use App\Utils\JwtHelper;

class AuthService
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register(array $data): array
    {
        // Validate required fields
        $errors = Validator::validateRequired(['name', 'email', 'password'], $data);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Validate email format
        if (!Validator::validateEmail($data['email'])) {
            return ['success' => false, 'errors' => ['email' => 'Invalid email format']];
        }

        // Validate password strength
        $passwordErrors = Validator::validatePasswordStrength($data['password']);
        if (!empty($passwordErrors)) {
            return ['success' => false, 'errors' => ['password' => implode(', ', $passwordErrors)]];
        }

        // Check if email already exists
        if ($this->userModel->emailExists($data['email'])) {
            return ['success' => false, 'errors' => ['email' => 'Email already registered']];
        }

        // Hash password
        $passwordHash = password_hash($data['password'], PASSWORD_BCRYPT);

        // Create user
        $userId = $this->userModel->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => $passwordHash
        ]);

        if (!$userId) {
            return ['success' => false, 'errors' => ['general' => 'Failed to create user']];
        }

        // Get created user (without password)
        $user = $this->userModel->findById($userId);

        return [
            'success' => true,
            'data' => [
                'user' => $user
            ]
        ];
    }

    public function login(array $data): array
    {
        // Validate required fields
        $errors = Validator::validateRequired(['email', 'password'], $data);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Find user by email
        $user = $this->userModel->findByEmail($data['email']);

        if (!$user) {
            return ['success' => false, 'errors' => ['credentials' => 'Invalid credentials']];
        }

        // Verify password
        if (!password_verify($data['password'], $user['password_hash'])) {
            return ['success' => false, 'errors' => ['credentials' => 'Invalid credentials']];
        }

        // Generate JWT token
        $token = JwtHelper::encode([
            'user_id' => $user['id'],
            'email' => $user['email']
        ]);

        // Remove password from response
        unset($user['password_hash']);

        return [
            'success' => true,
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => (int)($_ENV['JWT_EXPIRATION'] ?? 3600),
                'user' => $user
            ]
        ];
    }
}
