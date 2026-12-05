<?php

namespace App\Models;

use Core\Model;

class CharacterModel extends Model
{
    /**
     * Ambil data karakter per tipe dikelompokkan berdasarkan group
     */
    public function getGroupedCharactersWithProgress(string $type, ?int $userId = null): array
    {
        $type = strtolower(trim($type));

        if ($userId && $userId > 0) {
            $sql = "SELECT 
                        c.id AS id,
                        c.type,
                        c.group,
                        c.row_order,
                        c.column_order,
                        c.character,
                        c.romaji,
                        c.example,
                        c.meaning,
                        c.status,
                        COALESCE(ulp.is_completed, 0) AS is_completed
                    FROM characters c
                    LEFT JOIN user_learning_progress ulp 
                           ON ulp.item_id = c.id 
                          AND ulp.user_id = ? 
                          AND ulp.module = 'characters' 
                          AND ulp.type = ?
                    WHERE c.type = ? AND c.status = 1
                    ORDER BY c.row_order ASC, c.column_order ASC";

            $rows = $this->fetchAllPDO($sql, [(int)$userId, $type, $type]);
        } else {
            $sql = "SELECT 
                        c.id AS id,
                        c.type,
                        c.group,
                        c.row_order,
                        c.column_order,
                        c.character,
                        c.romaji,
                        c.example,
                        c.meaning,
                        c.status,
                        0 AS is_completed 
                    FROM characters c 
                    WHERE c.type = ? AND c.status = 1 
                    ORDER BY c.row_order ASC, c.column_order ASC";

            $rows = $this->fetchAllPDO($sql, [$type]);
        }

        $grouped = [];
        if (!empty($rows) && is_array($rows)) {
            foreach ($rows as $row) {
                $groupName = $row['group'] ?? 'Lainnya';
                $grouped[$groupName][] = $row;
            }
        }

        return $grouped;
    }

    /**
     * Hitung statistik progres karakter (total & learned) per tipe
     */
    public function getProgressStats(string $type, ?int $userId = null): array
    {
        $type = strtolower(trim($type));

        // 1. Total karakter aktif
        $sqlTotal = "SELECT COUNT(*) AS total FROM characters WHERE type = ? AND status = 1";
        $rowTotal = $this->fetchPDO($sqlTotal, [$type]);
        $total = (int)($rowTotal['total'] ?? 0);

        // 2. Total karakter yang sudah dipelajari
        $learned = 0;
        if ($userId && $userId > 0) {
            $sqlLearned = "SELECT COUNT(DISTINCT c.id) AS total 
                           FROM user_learning_progress ulp
                           JOIN characters c ON ulp.item_id = c.id
                           WHERE ulp.user_id = ? 
                             AND ulp.module = 'characters' 
                             AND ulp.type = ? 
                             AND ulp.is_completed = 1
                             AND c.status = 1";
            $rowLearned = $this->fetchPDO($sqlLearned, [(int)$userId, $type]);
            $learned = (int)($rowLearned['total'] ?? 0);
        }

        $percentage = $total > 0 ? round(($learned / $total) * 100) : 0;

        return [
            'total'      => $total,
            'learned'    => $learned,
            'percentage' => $percentage
        ];
    }

    /**
     * Reset seluruh progress karakter user berdasarkan tipe (hiragana/katakana)
     */
    public function resetProgress(int $userId, string $type): bool
    {
        $type = strtolower(trim($type));
        
        $sql = "DELETE FROM user_learning_progress 
                WHERE user_id = ? 
                  AND module = 'characters' 
                  AND type = ?";

        return (bool)$this->queryPDO($sql, [$userId, $type]);
    }

    public function findByIdAndType(int $id, string $type): ?array
    {
        $sql = "SELECT * 
                FROM characters 
                WHERE id = ? 
                  AND type = ? 
                  AND status = 1 
                LIMIT 1";

        $row = $this->fetchPDO($sql, [$id, strtolower(trim($type))]);
        return $row ?: null;
    }
}