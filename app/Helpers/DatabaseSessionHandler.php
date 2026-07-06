<?php

declare(strict_types=1);

namespace App\Helpers;

use SessionHandlerInterface;
use PDO;

/**
 * Database Session Handler
 *
 * Implements native PHP save handler to persist sessions in the MySQL database.
 */
class DatabaseSessionHandler implements SessionHandlerInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string
    {
        try {
            $stmt = $this->pdo->prepare('SELECT payload FROM sessions WHERE id = :id');
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch();
            return $row ? (string)$row['payload'] : '';
        } catch (\Exception $e) {
            return '';
        }
    }

    public function write(string $id, string $data): bool
    {
        try {
            // Retrieve session values if set
            $userId = null;
            $tenantId = null;
            
            // Basic session decoding or retrieval from global state
            if (isset($_SESSION['user_id'])) {
                $userId = $_SESSION['user_id'];
            }
            if (isset($_SESSION['tenant_id'])) {
                $tenantId = $_SESSION['tenant_id'];
            }

            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
            $lastActivity = time();

            $stmt = $this->pdo->prepare('
                INSERT INTO sessions (id, user_id, tenant_id, ip_address, user_agent, payload, last_activity)
                VALUES (:id, :user_id, :tenant_id, :ip_address, :user_agent, :payload, :last_activity)
                ON DUPLICATE KEY UPDATE
                    user_id = VALUES(user_id),
                    tenant_id = VALUES(tenant_id),
                    ip_address = VALUES(ip_address),
                    user_agent = VALUES(user_agent),
                    payload = VALUES(payload),
                    last_activity = VALUES(last_activity)
            ');

            return $stmt->execute([
                'id' => $id,
                'user_id' => $userId,
                'tenant_id' => $tenantId,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent ? substr($userAgent, 0, 500) : null,
                'payload' => $data,
                'last_activity' => $lastActivity,
            ]);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function destroy(string $id): bool
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = :id');
            return $stmt->execute(['id' => $id]);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function gc(int $max_lifetime): int|false
    {
        try {
            $cutoff = time() - $max_lifetime;
            $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE last_activity < :cutoff');
            if ($stmt->execute(['cutoff' => $cutoff])) {
                return $stmt->rowCount();
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
