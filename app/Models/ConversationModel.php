<?php

namespace App\Models;

use Core\Model;

/**
 * ConversationModel
 * EMU Japan - Japanese Learning Reference System
 * Location: app/Models/ConversationModel.php
 */
class ConversationModel extends Model
{
    /**
     * Mengambil daftar kategori beserta pohon item percakapan & statistik progress
     * 
     * @param int|null $userId ID Pengguna (null jika tamu/guest)
     * @return array
     */
    public function getConversationTree(?int $userId = null): array
    {
        // 1. Ambil semua kategori percakapan yang aktif
        $categories = $this->fetchAllPDO("
            SELECT id, title, description, sort_order
            FROM conversation_categories
            WHERE status = 1
            ORDER BY sort_order ASC
        ");

        if (empty($categories)) {
            return [];
        }

        // 2. Ambil daftar item_id yang sudah diselesaikan pengguna (jika login)
        $completedItemIds = [];
        if ($userId) {
            $userProgressRows = $this->fetchAllPDO("
                SELECT item_id
                FROM user_learning_progress
                WHERE user_id = :user_id
                  AND module = 'conversation'
                  AND is_completed = 1
                  AND hidden = 0
            ", [':user_id' => $userId]);

            $completedItemIds = array_column($userProgressRows, 'item_id');
        }

        // 3. Iterasi kategori & muat percakapan di dalamnya
        foreach ($categories as &$category) {
            $catId = (int)$category['id'];

            $conversations = $this->fetchAllPDO("
                SELECT c.id, c.category_id, c.level_id, c.title, c.description, 
                       c.estimated_minutes, c.sort_order, l.name AS level_name
                FROM conversations c
                LEFT JOIN levels l ON c.level_id = l.id
                WHERE c.category_id = :category_id
                  AND c.status = 1
                ORDER BY c.sort_order ASC
            ", [':category_id' => $catId]);

            $completedInCat = 0;

            foreach ($conversations as &$conversation) {
                $convId = (int)$conversation['id'];
                
                // Status Completed (Status 2)
                $isCompleted = in_array($convId, $completedItemIds, true);
                $conversation['is_completed'] = $isCompleted;

                if ($isCompleted) {
                    $completedInCat++;
                }
            }
            unset($conversation);

            $totalInCat = count($conversations);
            $progressCat = $totalInCat > 0 ? (int)round(($completedInCat / $totalInCat) * 100) : 0;

            $category['conversations']          = $conversations;
            $category['total_conversation']     = $totalInCat;
            $category['completed_conversation'] = $completedInCat;
            $category['progress']               = $progressCat;
        }
        unset($category);

        return $categories;
    }

    /**
     * Mengambil daftar seluruh percakapan untuk Sidebar Halaman Detail (show.php)
     * Memisahkan 3 Jenis Status:
     * - is_active   : Percakapan yang sedang dibuka saat ini
     * - is_completed: Status dari database user_learning_progress
     * - last_viewed : Timestamp terakhir dibuka
     * 
     * @param int|null $userId
     * @param int $currentId ID Percakapan yang sedang dibuka
     * @return array
     */
    public function getAllConversationsWithStatus(?int $userId = null, int $currentId = 0): array
    {
        $sql = "
            SELECT 
                c.id, 
                c.category_id, 
                c.title, 
                c.estimated_minutes,
                c.sort_order,
                l.name AS level_name,
                cat.title AS category_title,
                COALESCE(p.is_completed, 0) AS is_completed,
                p.last_viewed
            FROM conversations c
            LEFT JOIN levels l ON c.level_id = l.id
            LEFT JOIN conversation_categories cat ON c.category_id = cat.id
            LEFT JOIN user_learning_progress p 
                   ON p.item_id = c.id 
                  AND p.user_id = :user_id 
                  AND p.module = 'conversation' 
                  AND p.hidden = 0
            WHERE c.status = 1
            ORDER BY cat.sort_order ASC, c.sort_order ASC
        ";

        $rows = $this->fetchAllPDO($sql, [':user_id' => $userId ?? 0]);

        foreach ($rows as &$row) {
            $rowId = (int)$row['id'];
            
            // Status 1: Active (Sedang dibuka)
            $row['is_active'] = ($rowId === $currentId);
            
            // Status 2: Completed (Sudah dipelajari)
            $row['is_completed'] = (bool)$row['is_completed'];
        }
        unset($row);

        return $rows;
    }

    /**
     * Mengambil statistik keseluruhan progress percakapan (Hero Banner)
     * 
     * @param int|null $userId
     * @return array
     */
    public function overallProgress(?int $userId = null): array
    {
        $stmtTotal = $this->queryPDO("
            SELECT COUNT(*) AS total
            FROM conversations
            WHERE status = 1
        ");
        $total = (int)$stmtTotal->fetchColumn();

        $completed = 0;

        if ($userId && $total > 0) {
            $stmtCompleted = $this->queryPDO("
                SELECT COUNT(DISTINCT p.item_id)
                FROM user_learning_progress p
                JOIN conversations c ON p.item_id = c.id
                WHERE p.user_id = :user_id
                  AND p.module = 'conversation'
                  AND p.is_completed = 1
                  AND p.hidden = 0
                  AND c.status = 1
            ", [':user_id' => $userId]);
            
            $completed = (int)$stmtCompleted->fetchColumn();
        }

        $percentage = $total > 0 ? (int)round(($completed / $total) * 100) : 0;

        return [
            'total'      => $total,
            'completed'  => $completed,
            'progress'   => $percentage
        ];
    }

    /**
     * Mengambil detail percakapan tunggal berdasarkan ID
     */
    public function getConversation(int $id, ?int $userId = null)
    {
        $conversation = $this->fetchPDO("
            SELECT c.*, cat.title AS category_title, l.name AS level_name
            FROM conversations c
            LEFT JOIN conversation_categories cat ON c.category_id = cat.id
            LEFT JOIN levels l ON c.level_id = l.id
            WHERE c.id = :id AND c.status = 1
            LIMIT 1
        ", [':id' => $id]);

        if (!$conversation) {
            return false;
        }

        $conversation['is_completed'] = false;
        if ($userId) {
            $prog = $this->fetchPDO("
                SELECT is_completed
                FROM user_learning_progress
                WHERE user_id = :user_id
                  AND module = 'conversation'
                  AND item_id = :item_id
                  AND hidden = 0
                LIMIT 1
            ", [
                ':user_id' => $userId,
                ':item_id' => $id
            ]);

            $conversation['is_completed'] = $prog ? (bool)$prog['is_completed'] : false;
        }

        return $conversation;
    }

    /**
     * Mengambil seluruh dialog chat bubble dari suatu percakapan
     */
    public function getLines(int $conversationId): array
    {
        return $this->fetchAllPDO("
            SELECT id, conversation_id, speaker, japanese, kana, romaji, indonesia, sort_order
            FROM conversation_lines
            WHERE conversation_id = :conversation_id
            ORDER BY sort_order ASC
        ", [':conversation_id' => $conversationId]);
    }

    /**
     * Menandai/Toggle status percakapan (Simpan/Batal Progres via AJAX)
     */
    public function toggleComplete(int $userId, int $conversationId): array
    {
        $existing = $this->fetchPDO("
            SELECT id, is_completed
            FROM user_learning_progress
            WHERE user_id = :user_id
              AND module = 'conversation'
              AND item_id = :item_id
            LIMIT 1
        ", [
            ':user_id' => $userId,
            ':item_id' => $conversationId
        ]);

        $now = date('Y-m-d H:i:s');
        $newCompletedState = 1;

        if ($existing) {
            // Toggle kebaliknya (1 -> 0 atau 0 -> 1)
            $newCompletedState = ((int)$existing['is_completed'] === 1) ? 0 : 1;
            $completedAt = ($newCompletedState === 1) ? $now : null;

            $this->executePDO("
                UPDATE user_learning_progress
                SET is_completed = :is_completed,
                    completed_at = :completed_at,
                    last_viewed  = :last_viewed,
                    updated_at   = :updated_at
                WHERE id = :id
            ", [
                ':is_completed' => $newCompletedState,
                ':completed_at' => $completedAt,
                ':last_viewed'  => $now,
                ':updated_at'   => $now,
                ':id'           => $existing['id']
            ]);
        } else {
            // Record Baru
            $this->executePDO("
                INSERT INTO user_learning_progress 
                    (user_id, module, type, item_id, is_completed, hidden, last_viewed, completed_at, created_at, updated_at)
                VALUES 
                    (:user_id, 'conversation', '', :item_id, 1, 0, :last_viewed, :completed_at, :created_at, :updated_at)
            ", [
                ':user_id'     => $userId,
                ':item_id'     => $conversationId,
                ':last_viewed' => $now,
                ':completed_at'=> $now,
                ':created_at'  => $now,
                ':updated_at'  => $now
            ]);
        }

        // Hitung statistik hero ter-update
        $stats = $this->overallProgress($userId);

        return [
            'success'      => true,
            'is_completed' => (bool)$newCompletedState,
            'stats'        => $stats
        ];
    }

    /**
     * Update Jejak Waktu Terakhir Dibuka (Status 3: Last Viewed)
     */
    public function updateLastViewed(int $userId, int $conversationId): void
    {
        $now = date('Y-m-d H:i:s');

        $existing = $this->fetchPDO("
            SELECT id
            FROM user_learning_progress
            WHERE user_id = :user_id
              AND module = 'conversation'
              AND item_id = :item_id
            LIMIT 1
        ", [
            ':user_id' => $userId,
            ':item_id' => $conversationId
        ]);

        if ($existing) {
            $this->executePDO("
                UPDATE user_learning_progress
                SET last_viewed = :last_viewed,
                    updated_at  = :updated_at
                WHERE id = :id
            ", [
                ':last_viewed' => $now,
                ':updated_at'  => $now,
                ':id'           => $existing['id']
            ]);
        } else {
            $this->executePDO("
                INSERT INTO user_learning_progress 
                    (user_id, module, type, item_id, is_completed, hidden, last_viewed, created_at, updated_at)
                VALUES 
                    (:user_id, 'conversation', '', :item_id, 0, 0, :last_viewed, :created_at, :updated_at)
            ", [
                ':user_id'     => $userId,
                ':item_id'     => $conversationId,
                ':last_viewed' => $now,
                ':created_at'  => $now,
                ':updated_at'  => $now
            ]);
        }
    }
}