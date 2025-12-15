<?php
/**
 * Contoh penggunaan PHP Security Utilities
 */

require_once __DIR__ . '/../php-utils-v2/Security.php';
require_once __DIR__ . '/../php-utils-v2/Helper.php';

use Toolkit\Security;
use Toolkit\Helper;

echo "=== PHP Security Examples ===\n\n";

// Password Hashing
echo "1. Password Hashing:\n";
$password = 'mypassword123';
$hash = Security::hashPassword($password);
echo "   Password: {$password}\n";
echo "   Hash: {$hash}\n";
echo "   Verified: " . (Security::verifyPassword($password, $hash) ? 'Yes' : 'No') . "\n\n";

// Encryption
echo "2. Encryption:\n";
$data = 'Sensitive data to encrypt';
$key = 'my-secret-key-12345';
$encrypted = Security::encrypt($data, $key);
echo "   Original: {$data}\n";
echo "   Encrypted: {$encrypted}\n";
$decrypted = Security::decrypt($encrypted, $key);
echo "   Decrypted: {$decrypted}\n\n";

// Token Generation
echo "3. Token Generation:\n";
$token = Security::generateToken(32);
echo "   Token: {$token}\n\n";

// JWT Token
echo "4. JWT Token:\n";
$payload = ['user_id' => 123, 'username' => 'john_doe'];
$secret = 'my-jwt-secret';
$jwt = Security::generateJWT($payload, $secret, 3600);
echo "   JWT: {$jwt}\n";
$validated = Security::validateJWT($jwt, $secret);
echo "   Validated: " . ($validated ? 'Yes' : 'No') . "\n";
if ($validated) {
    echo "   Payload: " . print_r($validated, true) . "\n";
}
echo "\n";

// CSRF Token
echo "5. CSRF Token:\n";
$csrfToken = Security::generateCSRFToken();
echo "   CSRF Token: {$csrfToken}\n";
echo "   Valid: " . (Security::validateCSRFToken($csrfToken) ? 'Yes' : 'No') . "\n\n";

// Sanitize Input
echo "6. Sanitize Input:\n";
$dirtyInput = '<script>alert("XSS")</script>Hello World';
$clean = Security::sanitizeInput($dirtyInput);
echo "   Dirty: {$dirtyInput}\n";
echo "   Clean: {$clean}\n";

