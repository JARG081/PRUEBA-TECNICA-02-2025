<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Utils\JwtHelper;

class JwtHelperTest extends TestCase
{
    public function testEncodeAndDecode(): void
    {
        $payload = [
            'user_id' => 1,
            'email' => 'test@example.com'
        ];

        $token = JwtHelper::encode($payload);
        
        $this->assertIsString($token);
        $this->assertNotEmpty($token);

        $decoded = JwtHelper::decode($token);
        
        $this->assertEquals(1, $decoded->user_id);
        $this->assertEquals('test@example.com', $decoded->email);
    }

    public function testExtractTokenFromBearerHeader(): void
    {
        $authHeader = 'Bearer abc123token';
        
        $token = JwtHelper::extractToken($authHeader);
        
        $this->assertEquals('abc123token', $token);
    }

    public function testExtractTokenWithInvalidFormat(): void
    {
        $authHeader = 'InvalidFormat abc123token';
        
        $token = JwtHelper::extractToken($authHeader);
        
        $this->assertNull($token);
    }

    public function testDecodeInvalidToken(): void
    {
        $this->expectException(\RuntimeException::class);
        
        JwtHelper::decode('invalid-token');
    }
}
