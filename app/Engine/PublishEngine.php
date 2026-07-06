<?php

declare(strict_types=1);

namespace App\Engine;

use PDO;
use Exception;

/**
 * PublishEngine
 *
 * Coordinates compiling builder layouts to the production tables and static outputs.
 */
class PublishEngine
{
    private ?PDO $db = null;

    public function __construct()
    {
        // Lazy-loaded database connection to allow visual editing session fallbacks
    }

    /**
     * Lazy load database connection instance.
     */
    private function getDb(): PDO
    {
        if ($this->db === null) {
            $this->db = db();
        }
        return $this->db;
    }

    /**
     * Publish the layout of a page to the database.
     *
     * @param int $pageId Page ID to publish
     * @param array $layout JSON layout structure to publish
     * @return bool True on success
     */
    public function publish(int $pageId, array $layout): bool
    {
        $db = $this->getDb();
        
        // Start transaction
        $db->beginTransaction();

        try {
            // 1. Fetch current page version count to increment
            $stmt = $db->prepare('
                SELECT COALESCE(MAX(version), 0) + 1 as next_version 
                FROM page_versions 
                WHERE page_id = :page_id
            ');
            $stmt->execute(['page_id' => $pageId]);
            $nextVersion = (int)$stmt->fetchColumn();

            // 2. Insert new snapshot in page_versions
            $stmt = $db->prepare('
                INSERT INTO page_versions (page_id, version, content, created_at, is_published)
                VALUES (:page_id, :version, :content, NOW(), 1)
            ');
            $stmt->execute([
                'page_id' => $pageId,
                'version' => $nextVersion,
                'content' => json_encode($layout),
            ]);

            // 3. Mark old versions as not published
            $stmt = $db->prepare('
                UPDATE page_versions 
                SET is_published = 0 
                WHERE page_id = :page_id AND version < :version
            ');
            $stmt->execute([
                'page_id' => $pageId,
                'version' => $nextVersion,
            ]);

            // 4. Update parent Page status to published
            $stmt = $db->prepare('
                UPDATE pages 
                SET status = \'published\', published_at = NOW(), updated_at = NOW() 
                WHERE id = :page_id
            ');
            $stmt->execute(['page_id' => $pageId]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }
}
