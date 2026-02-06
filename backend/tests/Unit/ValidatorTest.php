<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Utils\Validator;

class ValidatorTest extends TestCase
{
    public function testValidateEmailWithValidEmail(): void
    {
        $this->assertTrue(Validator::validateEmail('test@example.com'));
    }

    public function testValidateEmailWithInvalidEmail(): void
    {
        $this->assertFalse(Validator::validateEmail('invalid-email'));
    }

    public function testValidateTaskStatusWithValidStatus(): void
    {
        $this->assertTrue(Validator::validateTaskStatus('pending'));
        $this->assertTrue(Validator::validateTaskStatus('in_progress'));
        $this->assertTrue(Validator::validateTaskStatus('done'));
    }

    public function testValidateTaskStatusWithInvalidStatus(): void
    {
        $this->assertFalse(Validator::validateTaskStatus('invalid'));
        $this->assertFalse(Validator::validateTaskStatus('completed'));
    }

    public function testValidateRequiredFieldsWithAllPresent(): void
    {
        $fields = ['name', 'email'];
        $data = ['name' => 'John', 'email' => 'john@example.com'];
        
        $errors = Validator::validateRequired($fields, $data);
        
        $this->assertEmpty($errors);
    }

    public function testValidateRequiredFieldsWithMissingField(): void
    {
        $fields = ['name', 'email'];
        $data = ['name' => 'John'];
        
        $errors = Validator::validateRequired($fields, $data);
        
        $this->assertArrayHasKey('email', $errors);
    }

    public function testValidatePasswordStrengthWithStrongPassword(): void
    {
        $errors = Validator::validatePasswordStrength('StrongPass123');
        
        $this->assertEmpty($errors);
    }

    public function testValidatePasswordStrengthWithWeakPassword(): void
    {
        $errors = Validator::validatePasswordStrength('123');
        
        $this->assertNotEmpty($errors);
    }
}
