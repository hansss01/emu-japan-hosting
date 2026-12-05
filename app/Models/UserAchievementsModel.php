<?php

namespace App\Models;

use Core\Model;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/UserAchievementsModel.php
 * Deskripsi   : Model Pencapaian Badge Pengguna
 * ============================================================
 */
class UserAchievementsModel extends Model
{
    /**
     * Mengambil Peta Badge yang Sudah Di-unlock Pengguna (Key: achievement_id)
     */
    public function getUnlockedMapByUser(int $userId): array
    {
        $sql = "SELECT achievement_id, unlocked_at 
                FROM user_achievements 
                WHERE user_id = ?";
        $rows = $this->fetchAllPDO($sql, [$userId]);

        $map = [];
        if (!empty($rows) && is_array($rows)) {
            foreach ($rows as $row) {
                $map[(int)$row['achievement_id']] = $row;
            }
        }
        return $map;
    }

    /**
     * Membuka / Memberikan Badge Baru ke Pengguna (Mencegah Duplikasi)
     */
    public function unlockBadge(int $userId, int $achievementId): bool
    {
        $sqlCheck = "SELECT id FROM user_achievements WHERE user_id = ? AND achievement_id = ? LIMIT 1";
        $existing = $this->fetchPDO($sqlCheck, [$userId, $achievementId]);

        if ($existing) {
            return false;
        }

        $sql = "INSERT INTO user_achievements (user_id, achievement_id, unlocked_at, created_at) 
                VALUES (?, ?, NOW(), NOW())";
        $stmt = $this->queryPDO($sql, [$userId, $achievementId]);

        return $stmt !== false && $stmt->rowCount() > 0;
    }

    /**
     * Hitung Item Selesai Berdasarkan Module dan Type
     */
    /**
     * Hitung Item Selesai Berdasarkan Module dan Type (Presisi & Flex)
     */
    public function getLearnedCountByType(int $userId, string $module, string $type): int
    {
        // Jika modul kanji/flashcard, cari yang bertipe flashcard atau kanji
        if ($module === 'flashcard' || $module === 'kanji') {
            $sql = "SELECT COUNT(DISTINCT item_id) AS total 
                    FROM user_learning_progress 
                    WHERE user_id = ? 
                      AND module = 'flashcard' 
                      AND type IN ('flashcard', 'kanji') 
                      AND is_completed = 1";
            $row = $this->fetchPDO($sql, [$userId]);
            return (int)($row['total'] ?? 0);
        }

        $sql = "SELECT COUNT(DISTINCT item_id) AS total 
                FROM user_learning_progress 
                WHERE user_id = ? 
                  AND module = ? 
                  AND type = ? 
                  AND is_completed = 1";
        $row = $this->fetchPDO($sql, [$userId, $module, $type]);
        return (int)($row['total'] ?? 0);
    }

    /**
     * Hitung Jumlah Kuis yang Lulus / Selesai
     */
    public function getPassedQuizCount(int $userId): int
    {
        $sql = "SELECT COUNT(DISTINCT quiz_id) AS total 
                FROM quiz_attempts 
                WHERE user_id = ? AND status = 'completed'";
        $row = $this->fetchPDO($sql, [$userId]);
        return (int)($row['total'] ?? 0);
    }
}