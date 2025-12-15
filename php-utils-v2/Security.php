<?php

namespace Toolkit;

/**
 * Security Class - Encryption, Hashing, dan Security Utilities
 * 
 * @package Toolkit
 * @version 2.0.0
 */
class Security
{
    /**
     * Hash password menggunakan bcrypt
     * 
     * @param string $password
     * @param int $cost
     * @return string
     */
    public static function hashPassword(string $password, int $cost = 12): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => $cost]);
    }

    /**
     * Verify password dengan hash
     * 
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Encrypt data menggunakan AES-256-CBC
     * 
     * @param string $data
     * @param string $key
     * @return string
     */
    public static function encrypt(string $data, string $key): string
    {
        $method = 'AES-256-CBC';
        $ivLength = openssl_cipher_iv_length($method);
        $iv = openssl_random_pseudo_bytes($ivLength);
        
        $encrypted = openssl_encrypt($data, $method, $key, 0, $iv);
        
        return base64_encode($encrypted . '::' . $iv);
    }

    /**
     * Decrypt data
     * 
     * @param string $data
     * @param string $key
     * @return string|false
     */
    public static function decrypt(string $data, string $key)
    {
        $method = 'AES-256-CBC';
        $data = base64_decode($data);
        
        list($encrypted, $iv) = explode('::', $data, 2);
        
        return openssl_decrypt($encrypted, $method, $key, 0, $iv);
    }

    /**
     * Generate secure random token
     * 
     * @param int $length
     * @return string
     */
    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    /**
     * Generate JWT-like token (simple version)
     * 
     * @param array $payload
     * @param string $secret
     * @param int $expiration
     * @return string
     */
    public static function generateJWT(array $payload, string $secret, int $expiration = 3600): string
    {
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];
        
        $payload['exp'] = time() + $expiration;
        $payload['iat'] = time();
        
        $headerEncoded = base64url_encode(json_encode($header));
        $payloadEncoded = base64url_encode(json_encode($payload));
        
        $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
        $signatureEncoded = base64url_encode($signature);
        
        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }

    /**
     * Validate JWT token
     * 
     * @param string $token
     * @param string $secret
     * @return array|false
     */
    public static function validateJWT(string $token, string $secret)
    {
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            return false;
        }
        
        list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;
        
        $signature = base64url_decode($signatureEncoded);
        $expectedSignature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
        
        if (!hash_equals($signature, $expectedSignature)) {
            return false;
        }
        
        $payload = json_decode(base64url_decode($payloadEncoded), true);
        
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return false;
        }
        
        return $payload;
    }

    /**
     * Sanitize input untuk mencegah XSS
     * 
     * @param string $input
     * @return string
     */
    public static function sanitizeInput(string $input): string
    {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Generate CSRF token
     * 
     * @return string
     */
    public static function generateCSRFToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = self::generateToken();
        $_SESSION['csrf_token'] = $token;
        
        return $token;
    }

    /**
     * Validate CSRF token
     * 
     * @param string $token
     * @return bool
     */
    public static function validateCSRFToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

/**
 * Base64 URL encode
 */
function base64url_encode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

/**
 * Base64 URL decode
 */
function base64url_decode(string $data): string
{
    return base64_decode(strtr($data, '-_', '+/'));
}

