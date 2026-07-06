<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use Exception;

/**
 * Authentication Service
 *
 * Handles signup, login, logout, and password reset flows.
 */
class AuthService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = db();
    }

    /**
     * Signup a new Tenant and Owner User.
     *
     * @param array $data Input signup parameters
     * @return array Created Tenant and User entities
     */
    public function signup(array $data): array
    {
        // Validation
        $required = ['tenant_name', 'tenant_slug', 'name', 'email', 'password'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required.");
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Invalid email address.");
        }

        if (strlen($data['password']) < 8) {
            throw new \InvalidArgumentException("Password must be at least 8 characters long.");
        }

        // Check if email already exists
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $data['email']]);
        if ($stmt->fetch()) {
            throw new \InvalidArgumentException("Email address already registered.");
        }

        // Check if tenant slug is already taken
        $stmt = $this->db->prepare('SELECT id FROM tenants WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $data['tenant_slug']]);
        if ($stmt->fetch()) {
            throw new \InvalidArgumentException("Workspace URL slug is already taken.");
        }

        // Start transaction
        $this->db->beginTransaction();

        try {
            // 1. Generate Tenant UUID v4
            $tenantId = $this->generateUuid();
            $domain = $data['tenant_slug'] . '.' . ($_ENV['CENTRAL_DOMAIN'] ?? 'apptechx.com');

            $stmt = $this->db->prepare('
                INSERT INTO tenants (id, name, slug, domain, owner_email, status, created_at, updated_at)
                VALUES (:id, :name, :slug, :domain, :owner_email, :status, NOW(), NOW())
            ');
            $stmt->execute([
                'id' => $tenantId,
                'name' => $data['tenant_name'],
                'slug' => $data['tenant_slug'],
                'domain' => $domain,
                'owner_email' => $data['email'],
                'status' => 'trialing',
            ]);

            // 2. Hash Password (Argon2id)
            $passwordHash = password_hash($data['password'], PASSWORD_ARGON2ID);

            // 3. Create Owner User
            $stmt = $this->db->prepare('
                INSERT INTO users (tenant_id, name, email, password, status, created_at, updated_at)
                VALUES (:tenant_id, :name, :email, :password, :status, NOW(), NOW())
            ');
            $stmt->execute([
                'tenant_id' => $tenantId,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $passwordHash,
                'status' => 'active',
            ]);

            $userId = (int)$this->db->lastInsertId();

            $this->db->commit();

            // Set user and tenant in session
            session('user_id', $userId);
            session('tenant_id', $tenantId);

            return [
                'tenant' => [
                    'id' => $tenantId,
                    'name' => $data['tenant_name'],
                    'slug' => $data['tenant_slug'],
                    'domain' => $domain,
                ],
                'user' => [
                    'id' => $userId,
                    'name' => $data['name'],
                    'email' => $data['email'],
                ]
            ];

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Authenticate a user by credentials.
     *
     * @param string $email
     * @param string $password
     * @return bool
     */
    public function login(string $email, string $password): bool
    {
        if (empty($email) || empty($password)) {
            return false;
        }

        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            return false;
        }

        // Set user & tenant in session
        session('user_id', (int)$user['id']);
        session('tenant_id', $user['tenant_id']);

        // Update last login
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = $this->db->prepare('
            UPDATE users 
            SET last_login_at = NOW(), last_login_ip = :ip 
            WHERE id = :id
        ');
        $stmt->execute([
            'ip' => $ip,
            'id' => $user['id'],
        ]);

        return true;
    }

    /**
     * Terminate the user session.
     */
    public function logout(): void
    {
        // Unset session variables
        $_SESSION = [];

        // Delete session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Destroy session data
        if (PHP_SESSION_STATUS !== PHP_SESSION_NONE) {
            session_destroy();
        }
    }

    /**
     * Request a password reset.
     * Generates a token and stores the hash in password_resets.
     *
     * @param string $email
     * @return string|false Plain token on success, false if user email not found
     */
    public function forgotPassword(string $email): string|false
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Verify user exists
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        if (!$stmt->fetch()) {
            return false;
        }

        // Generate secure token
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 hour expiration

        $stmt = $this->db->prepare('
            INSERT INTO password_resets (email, token, expires_at, created_at)
            VALUES (:email, :token, :expires_at, NOW())
        ');
        $stmt->execute([
            'email' => $email,
            'token' => $hashedToken,
            'expires_at' => $expiresAt,
        ]);

        return $token;
    }

    /**
     * Reset user password using token.
     *
     * @param string $email
     * @param string $token Plain token
     * @param string $password New password
     * @return bool
     */
    public function resetPassword(string $email, string $token, string $password): bool
    {
        if (empty($email) || empty($token) || strlen($password) < 8) {
            return false;
        }

        $hashedToken = hash('sha256', $token);

        // Find active unexpired reset token
        $stmt = $this->db->prepare('
            SELECT id FROM password_resets
            WHERE email = :email 
              AND token = :token 
              AND expires_at > NOW() 
              AND used_at IS NULL
            LIMIT 1
        ');
        $stmt->execute([
            'email' => $email,
            'token' => $hashedToken,
        ]);
        $reset = $stmt->fetch();

        if (!$reset) {
            return false;
        }

        // Start transaction
        $this->db->beginTransaction();

        try {
            // Update user password
            $newPasswordHash = password_hash($password, PASSWORD_ARGON2ID);
            $stmt = $this->db->prepare('
                UPDATE users 
                SET password = :password, updated_at = NOW() 
                WHERE email = :email
            ');
            $stmt->execute([
                'password' => $newPasswordHash,
                'email' => $email,
            ]);

            // Mark token as used
            $stmt = $this->db->prepare('
                UPDATE password_resets 
                SET used_at = NOW() 
                WHERE id = :id
            ');
            $stmt->execute(['id' => $reset['id']]);

            $this->db->commit();
            return true;

        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Check if a user is currently authenticated.
     */
    public function check(): bool
    {
        return session('user_id') !== null;
    }

    /**
     * Get the currently logged-in user.
     */
    public function user(): ?array
    {
        $userId = session('user_id');
        if (!$userId) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT id, name, email, tenant_id, status FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    /**
     * Generate standard UUID v4.
     */
    private function generateUuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}
