<?php
/**
 * MicroLend SaaS - Core Authenticator
 * Handles Token-based and Session Authentication.
 */

namespace App\Core;

class Authenticator {
    /**
     * Generate a simple secure token for mobile app.
     */
    public static function generateToken(int $userId, string $role): string {
        $header = base64_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = base64_encode(json_encode([
            'id' => $userId, 
            'role' => $role,
            'exp' => time() + (86400 * 30), // 30 Days
            'iat' => time()
        ]));
        $secret = 'microlend_secure_secret_7718';
        $signature = hash_hmac('sha256', "{$header}.{$payload}", $secret);
        
        return "{$header}.{$payload}.{$signature}";
    }

    /**
     * Verify the authorization header.
     */
    public static function verify(string $token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;
        
        $header = $parts[0];
        $payload = $parts[1];
        $signature = $parts[2];
        
        $secret = 'microlend_secure_secret_7718';
        $expectedSignature = hash_hmac('sha256', "{$header}.{$payload}", $secret);

        if ($signature === $expectedSignature) {
            $data = json_decode(base64_decode($payload), true);
            if ($data['exp'] < time()) return false;
            return $data; // Return decoded payload
        }
        
        return false;
    }

    /**
     * Role-Based Access Guard
     */
    public static function guard(array $userData, array $requiredRoles): bool {
        return in_array($userData['role'], $requiredRoles);
    }
}
