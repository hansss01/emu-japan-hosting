<?php

namespace App\Models;

use Core\Model;
use PDO;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/QuizAttemptModel.php
 * Deskripsi   : Model statistik Attempt Kuis (PDO Modern Standard)
 * ============================================================
 */
class QuizAttemptModel extends Model
{
    /**
     * Total attempt kuis
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM quiz_attempts";
        $row = $this->fetchPDO($sql);
        
        return (int)($row['total'] ?? 0);
    }

    /**
     * Attempt kuis terbaru beserta data user
     */
    public function recent(int $limit = 5): array
    {
        $sql = "SELECT
                    qa.*,
                    u.username,
                    u.name
                FROM quiz_attempts qa
                LEFT JOIN users u ON u.id = qa.user_id
                ORDER BY qa.created_at DESC
                LIMIT :limit";

        $stmt = self::$pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}