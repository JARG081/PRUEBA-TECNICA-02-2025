<?php

namespace App\Utils;

class Validator
{
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validateRequired(array $fields, array $data): array
    {
        $errors = [];
        
        foreach ($fields as $field) {
            if (!isset($data[$field]) || trim($data[$field]) === '') {
                $errors[$field] = "The $field field is required";
            }
        }

        return $errors;
    }

    public static function validateTaskStatus(string $status): bool
    {
        return in_array($status, ['pending', 'in_progress', 'done']);
    }

    public static function validatePasswordStrength(string $password): array
    {
        $errors = [];

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters long';
        }

        return $errors;
    }
}
