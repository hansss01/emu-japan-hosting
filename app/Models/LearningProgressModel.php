<?php

namespace App\Models;

use Core\Model;

/**
 * ============================================================
 * EMU Japan Web
 * File         : app/Models/LearningProgressModel.php
 * Deskripsi    : Model Pelacakan & Statistik Progres Belajar (Final Fix)
 * ============================================================
 */
class LearningProgressModel extends Model
{
    /**
     * Mengambil ringkasan statistik progres belajar pengguna secara keseluruhan
     */
    public function getOverallProgress(int $userId): array
    {
        $stats = [
            'materials_completed' => 0,
            'flashcards_learned'  => 0,
            'vocabulary_learned'  => 0,
            'articles_read'       => 0,
            'characters_learned'  => 0,
            'quizzes_passed'      => 0
        ];

        try {
            // 1. Hitung Modul Materi yang Selesai
            $sqlMat = "SELECT COUNT(DISTINCT item_id) AS total 
                       FROM user_learning_progress 
                       WHERE user_id = ? AND module = 'material' AND type = 'material' AND is_completed = 1";
            $rowMat = $this->fetchPDO($sqlMat, [$userId]);
            $stats['materials_completed'] = (int)($rowMat['total'] ?? 0);

            // 2. Hitung Flashcard Kanji yang Sudah Dipelajari
            $stats['flashcards_learned'] = $this->getLearnedCountAll($userId);

            // 3. Hitung Kosakata Dictionary / Vocabulary yang Sudah Dipelajari
            $sqlVocab = "SELECT COUNT(DISTINCT item_id) AS total 
                         FROM user_learning_progress 
                         WHERE user_id = ? AND module = 'dictionary' AND type = 'vocabulary' AND is_completed = 1";
            $rowVocab = $this->fetchPDO($sqlVocab, [$userId]);
            $stats['vocabulary_learned'] = (int)($rowVocab['total'] ?? 0);

            // 4. Hitung Artikel yang Sudah Dibaca / Dipelajari
            $sqlArt = "SELECT COUNT(DISTINCT item_id) AS total 
                       FROM user_learning_progress 
                       WHERE user_id = ? AND module = 'article' AND type = 'article' AND is_completed = 1";
            $rowArt = $this->fetchPDO($sqlArt, [$userId]);
            $stats['articles_read'] = (int)($rowArt['total'] ?? 0);

            // 5. Hitung Karakter Huruf (Hiragana & Katakana)
            $sqlChar = "SELECT COUNT(*) AS total 
                        FROM user_learning_progress 
                        WHERE user_id = ? 
                          AND module = 'characters' 
                          AND type IN ('hiragana', 'katakana') 
                          AND is_completed = 1";
            $rowChar = $this->fetchPDO($sqlChar, [$userId]);
            $stats['characters_learned'] = (int)($rowChar['total'] ?? 0);

            // 6. Hitung Quiz yang Selesai
            $sqlQuiz = "SELECT COUNT(DISTINCT quiz_id) AS total 
                        FROM quiz_attempts 
                        WHERE user_id = ? AND status = 'completed'";
            $rowQuiz = $this->fetchPDO($sqlQuiz, [$userId]);
            $stats['quizzes_passed'] = (int)($rowQuiz['total'] ?? 0);

        } catch (\Throwable $e) {
            // Safe fallback jika tabel belum siap
        }

        return $stats;
    }

    /**
     * Wrapper / Alias Simpan Progress (Backward Compatible untuk 3 atau 4 parameter)
     */
    public function saveProgress(int $userId, string $module, int $itemId, ?string $type = null): bool
    {
        $moduleVal = strtolower(trim($module));
        $typeVal   = $this->validateAndNormalizeType($moduleVal, $type);

        if ($itemId <= 0 || $userId <= 0) {
            return false;
        }

        return $this->toggleComplete($userId, $moduleVal, $itemId, $typeVal);
    }

    /**
     * Menemukan data progress secara KETAT namun TOLERAN terhadap data lama (type NULL/kosong)
     */
    public function find(int $userId, string $module, int $itemId, ?string $type = null): ?array
    {
        $moduleVal = strtolower(trim($module));
        $typeVal   = $this->validateAndNormalizeType($moduleVal, $type);

        if ($itemId <= 0 || $userId <= 0) {
            return null;
        }

        $sql = "SELECT * 
                FROM user_learning_progress 
                WHERE user_id = ? 
                  AND module = ? 
                  AND item_id = ? 
                  AND (type = ? OR type IS NULL OR type = '' OR type = '1') 
                ORDER BY id DESC
                LIMIT 1";

        $row = $this->fetchPDO($sql, [$userId, $moduleVal, $itemId, $typeVal]);
        return $row ?: null;
    }

    /**
     * Menandai item sedang dibaca / dilihat (last_viewed)
     */
    public function markAsRead(int $userId, string $module, int $itemId, ?string $type = null): bool
    {
        $moduleVal = strtolower(trim($module));
        $typeVal   = $this->validateAndNormalizeType($moduleVal, $type);

        if ($itemId <= 0 || $userId <= 0) {
            return false;
        }

        $existing = $this->find($userId, $moduleVal, $itemId, $typeVal);

        if (!$existing) {
            $sql = "INSERT INTO user_learning_progress 
                    (user_id, module, type, item_id, is_completed, last_viewed, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, 0, NOW(), NOW(), NOW())";
            return (bool)$this->queryPDO($sql, [$userId, $moduleVal, $typeVal, $itemId]);
        }

        $sql = "UPDATE user_learning_progress 
                SET type = ?, last_viewed = NOW(), updated_at = NOW() 
                WHERE id = ?";
        return (bool)$this->queryPDO($sql, [$typeVal, $existing['id']]);
    }

    /**
     * Set status diselesaikan (is_completed = 1)
     */
    public function complete(int $userId, string $module, int $itemId, ?string $type = null): bool
    {
        $moduleVal = strtolower(trim($module));
        $typeVal   = $this->validateAndNormalizeType($moduleVal, $type);

        if ($itemId <= 0 || $userId <= 0) {
            return false;
        }

        $existing = $this->find($userId, $moduleVal, $itemId, $typeVal);

        if (!$existing) {
            $sql = "INSERT INTO user_learning_progress 
                    (user_id, module, type, item_id, is_completed, completed_at, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, 1, NOW(), NOW(), NOW())";
            return (bool)$this->queryPDO($sql, [$userId, $moduleVal, $typeVal, $itemId]);
        }

        $sql = "UPDATE user_learning_progress 
                SET type = ?, is_completed = 1, completed_at = NOW(), updated_at = NOW() 
                WHERE id = ?";
        return (bool)$this->queryPDO($sql, [$typeVal, $existing['id']]);
    }

    /**
     * Toggle Status Progress (0 <-> 1) & Menjamin Kolom Type Selalu Terisi Valid
     */
    public function toggleComplete(int $userId, string $module, int $itemId, ?string $type = null): bool
    {
        $moduleVal = strtolower(trim($module));
        $typeVal   = $this->validateAndNormalizeType($moduleVal, $type);

        if ($userId <= 0 || $itemId <= 0) {
            throw new \InvalidArgumentException('Data progress tidak valid.');
        }

        $existing = $this->find($userId, $moduleVal, $itemId, $typeVal);

        /*
         * 1. RECORD BELUM ADA -> INSERT BARU (is_completed = 1)
         */
        if (!$existing) {
            $sql = "INSERT INTO user_learning_progress
                    (user_id, module, type, item_id, is_completed, completed_at, created_at, updated_at)
                    VALUES (?, ?, ?, ?, 1, NOW(), NOW(), NOW())";

            $this->queryPDO($sql, [
                $userId,
                $moduleVal,
                $typeVal, // Nilai 'article', 'material', 'vocabulary', dll.
                $itemId
            ]);

            return true;
        }

        /*
         * 2. RECORD SUDAH ADA -> TOGGLE (0 <-> 1) & NORMALISASI TYPE
         */
        $currentStatus = (int)($existing['is_completed'] ?? 0);
        $nextStatus    = ($currentStatus === 1) ? 0 : 1;

        if ($nextStatus === 1) {
            $sql = "UPDATE user_learning_progress
                    SET is_completed = 1,
                        type = ?,
                        completed_at = NOW(),
                        updated_at = NOW()
                    WHERE id = ?";
        } else {
            $sql = "UPDATE user_learning_progress
                    SET is_completed = 0,
                        type = ?,
                        completed_at = NULL,
                        updated_at = NOW()
                    WHERE id = ?";
        }

        $this->queryPDO($sql, [$typeVal, $existing['id']]);

        return $nextStatus === 1;
    }

    /**
     * Cek status apakah suatu item sudah selesai (return boolean)
     */
    public function isCompleted(int $userId, string $module, int $itemId, ?string $type = null): bool
    {
        $data = $this->find($userId, $module, $itemId, $type);
        return isset($data['is_completed']) && (int)$data['is_completed'] === 1;
    }

    /**
     * Hitung jumlah seluruh Flashcard Kanji yang SUDAH DIPELAJARI
     */
    public function getLearnedCountAll(int $userId): int
    {
        $sql = "SELECT COUNT(DISTINCT item_id) as total
                FROM user_learning_progress
                WHERE user_id = ? 
                  AND module = 'flashcard' 
                  AND is_completed = 1";
        $row = $this->fetchPDO($sql, [$userId]);
        return (int)($row['total'] ?? 0);
    }

    /**
     * Reset seluruh progress user secara global per modul
     */
public function resetAllProgress(int $userId, string $module = 'flashcard'): bool
{
    $sql = "DELETE FROM user_learning_progress WHERE user_id = ? AND module = ?";
    return $this->executePDO($sql, [$userId, $module]);
}

    /**
     * Reset progres belajar berdasarkan level tertentu
     */
   public function resetProgressByLevel(int $userId, string $level): bool
{
    // Ambil semua ID flashcard berdasarkan level menggunakan model flashcard
    $flashcardModel = new \App\Models\FlashcardModel();
    $itemIds = $flashcardModel->getItemIdsByLevel($level);

    if (empty($itemIds)) {
        return true;
    }

    $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
    
    // Perhatikan: Gunakan tabel user_learning_progress, BUKAN kanji_cards!
    $sql = "DELETE FROM user_learning_progress 
            WHERE user_id = ? 
              AND module = 'flashcard' 
              AND item_id IN ($placeholders)";

    $params = array_merge([$userId], $itemIds);

    return $this->executePDO($sql, $params);
}
    /**
     * Reset progress berdasarkan daftar ID item
     */
    public function resetByItemIds(int $userId, string $module, array $itemIds): bool
    {
        if (empty($itemIds)) {
            return true;
        }

        $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
        $sql = "DELETE FROM user_learning_progress 
                WHERE user_id = ? AND module = ? AND item_id IN ($placeholders)";

        $params = array_merge([$userId, $module], $itemIds);
        return (bool)$this->queryPDO($sql, $params);
    }

    /**
     * Validasi & Normalisasi Tipe Data Modul Sesuai ENUM Database Terbaru:
     * ['kanji','vocabulary','grammar','quiz','flashcard','hiragana','katakana','article','material']
     */
    private function validateAndNormalizeType(string $module, ?string $type): string
    {
        $module = strtolower(trim($module));
        $type   = strtolower(trim($type ?? ''));

        // Modul Artikel -> type 'article'
        if ($module === 'article') {
            return 'article';
        }

        // Modul Material -> type 'material'
        if ($module === 'material') {
            return 'material';
        }

        if ($module === 'dictionary') {
            return 'vocabulary';
        }

        if ($module === 'flashcard') {
            return 'flashcard';
        }

        if ($module === 'quiz') {
            return 'quiz';
        }

        if ($module === 'characters') {
            return in_array($type, ['hiragana', 'katakana'], true) ? $type : 'hiragana';
        }

        $allowedTypes = ['kanji', 'vocabulary', 'grammar', 'quiz', 'flashcard', 'hiragana', 'katakana', 'article', 'material'];
        return in_array($type, $allowedTypes, true) ? $type : $module;
    }
}