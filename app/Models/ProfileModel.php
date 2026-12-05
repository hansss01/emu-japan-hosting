<?php

namespace App\Models;

use Core\Model;

/**
 * ============================================================
 * EMU Japan Web
 * File         : app/Models/ProfileModel.php
 * Deskripsi    : Model Profil Pengguna (Bersih Tanpa Selected Badge)
 * Arsitektur   : users -> levels & user_achievements -> achievements
 * ============================================================
 */
class ProfileModel extends Model
{
    /**
     * 1. Mengambil data utama profil pengguna (users LEFT JOIN levels)
     * 
     * @param int $userId
     * @return array|null
     */
    public function getProfileData(int $userId): ?array
    {
        try {
            $sql = "SELECT 
                        u.id,
                        u.username,
                        u.name,
                        u.email,
                        u.password,
                        u.avatar,
                        u.birth_date,
                        u.level_id,
                        u.role,
                        u.google_id,
                        u.auth_provider,
                        u.last_login_at,
                        u.created_at,
                        u.updated_at,
                        l.name AS level_name,
                        l.slug AS level_slug,
                        l.description AS level_description
                    FROM users u
                    LEFT JOIN levels l ON u.level_id = l.id
                    WHERE u.id = :user_id 
                    LIMIT 1";

            return $this->fetchPDO($sql, [':user_id' => $userId]) ?: null;

        } catch (\Throwable $e) {
            error_log('[ProfileModel::getProfileData Error] ' . $e->getMessage());
            return null;
        }
    }

    /**
     * 2. Memperbarui Data Profil Utama (Nama, Username, Tanggal Lahir, Avatar)
     * Note: Tidak mengubah email, password, role, level_id, atau auth_provider di sini.
     * 
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateProfile(int $userId, array $data): bool
    {
        try {
            $sql = "UPDATE users
                    SET name       = :name,
                        username   = :username,
                        birth_date = :birth_date,
                        avatar     = :avatar,
                        updated_at = NOW()
                    WHERE id = :user_id";

            return $this->executePDO($sql, [
                ':name'       => $data['name'],
                ':username'   => $data['username'],
                ':birth_date' => !empty($data['birth_date']) ? $data['birth_date'] : null,
                ':avatar'     => $data['avatar'],
                ':user_id'    => $userId
            ]);

        } catch (\Throwable $e) {
            error_log('[ProfileModel::updateProfile Error] ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 3. Pengecekan keunikan Username (mengecualikan user yang sedang di-edit)
     * 
     * @param string $username
     * @param int $currentUserId
     * @return bool True jika username sudah dipakai user lain
     */
    public function isUsernameTaken(string $username, int $currentUserId): bool
    {
        try {
            $sql = "SELECT id FROM users WHERE username = :username AND id != :user_id LIMIT 1";
            $row = $this->fetchPDO($sql, [
                ':username' => $username,
                ':user_id'  => $currentUserId
            ]);

            return !empty($row);

        } catch (\Throwable $e) {
            error_log('[ProfileModel::isUsernameTaken Error] ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 4. Mengambil statistik progres belajar pengguna dari tabel progres
     * 
     * @param int $userId
     * @return array
     */
    /**
     * Mengambil ringkasan statistik progres belajar pengguna dari database
     * Berdasarkan tabel user_learning_progress dan quiz_attempts
     */
    public function getProgressStats(int $userId): array
    {
        $stats = [
            'materials'     => 0,
            'flashcards'    => 0,
            'quizzes'       => 0,
            'dictionary'    => 0,
            'articles'      => 0,
            'guides'        => 0,
            'conversations' => 0
        ];

        try {
            // 1. Hitung Kuis Selesai dari tabel quiz_attempts (status = 'completed')
            try {
                $sqlQuiz = "SELECT COUNT(*) AS total 
                            FROM quiz_attempts 
                            WHERE user_id = :uid AND status = 'completed'";
                $row = $this->fetchPDO($sqlQuiz, [':uid' => $userId]);
                if (!empty($row['total'])) {
                    $stats['quizzes'] = (int)$row['total'];
                }
            } catch (\Throwable $e) {
                error_log('[ProfileModel::getProgressStats Quiz Error] ' . $e->getMessage());
            }

            // 2. Hitung item selesai dari tabel user_learning_progress (is_completed = 1)
            try {
                $sqlProgress = "SELECT 
                                    COALESCE(type, module) AS item_type, 
                                    COUNT(*) AS total
                                FROM user_learning_progress 
                                WHERE user_id = :uid AND is_completed = 1
                                GROUP BY COALESCE(type, module)";
                
                $rows = $this->fetchAllPDO($sqlProgress, [':uid' => $userId]);

                if (!empty($rows) && is_array($rows)) {
                    foreach ($rows as $r) {
                        $type  = strtolower(trim((string)($r['item_type'] ?? '')));
                        $total = (int)($r['total'] ?? 0);

                        switch ($type) {
                            case 'material':
                            case 'materials':
                                $stats['materials'] += $total;
                                break;
                            case 'flashcard':
                            case 'flashcards':
                            case 'kanji':
                                $stats['flashcards'] += $total;
                                break;
                            case 'dictionary':
                            case 'vocab':
                            case 'vocabulary':
                                $stats['dictionary'] += $total;
                                break;
                            case 'article':
                            case 'articles':
                                $stats['articles'] += $total;
                                break;
                            case 'how_to':
                            case 'howto':
                            case 'guide':
                            case 'guides':
                                $stats['guides'] += $total;
                                break;
                            case 'conversation':
                            case 'conversations':
                                $stats['conversations'] += $total;
                                break;
                        }
                    }
                }
            } catch (\Throwable $e) {
                error_log('[ProfileModel::getProgressStats Progress Error] ' . $e->getMessage());
            }

        } catch (\Throwable $e) {
            error_log('[ProfileModel::getProgressStats General Error] ' . $e->getMessage());
        }

        return $stats;
    }

    /**
     * 5. Mengambil daftar achievement yang telah di-unlocked oleh user
     * Relasi: user_achievements JOIN achievements
     * 
     * @param int $userId
     * @return array
     */
    public function getUserUnlockedAchievements(int $userId): array
    {
        try {
            $sql = "SELECT 
                        a.id,
                        a.module,
                        a.name,
                        a.slug,
                        a.description,
                        a.icon,
                        a.requirement_type,
                        a.requirement_value,
                        a.tier,
                        a.sort_order,
                        a.status,
                        ua.unlocked_at
                    FROM user_achievements ua
                    JOIN achievements a ON ua.achievement_id = a.id
                    WHERE ua.user_id = :user_id
                    ORDER BY ua.unlocked_at DESC";

            return $this->fetchAllPDO($sql, [':user_id' => $userId]);

        } catch (\Throwable $e) {
            error_log('[ProfileModel::getUserUnlockedAchievements Error] ' . $e->getMessage());
            return [];
        }
    }

    /**
     * 6. Mengambil hash password pengguna (untuk verifikasi ubah password)
     * 
     * @param int $userId
     * @return string|null
     */
    public function getPasswordHash(int $userId): ?string
    {
        try {
            $sql = "SELECT password FROM users WHERE id = :user_id LIMIT 1";
            $row = $this->fetchPDO($sql, [':user_id' => $userId]);

            return $row['password'] ?? null;

        } catch (\Throwable $e) {
            error_log('[ProfileModel::getPasswordHash Error] ' . $e->getMessage());
            return null;
        }
    }

    /**
     * 7. Memperbarui password pengguna yang sudah di-hash
     * 
     * @param int $userId
     * @param string $newPasswordHash
     * @return bool
     */
    public function updatePassword(int $userId, string $newPasswordHash): bool
    {
        try {
            $sql = "UPDATE users 
                    SET password   = :password, 
                        updated_at = NOW() 
                    WHERE id = :user_id";

            return $this->executePDO($sql, [
                ':password' => $newPasswordHash,
                ':user_id'  => $userId
            ]);

        } catch (\Throwable $e) {
            error_log('[ProfileModel::updatePassword Error] ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 8. Menghapus akun pengguna secara permanen
     * 
     * @param int $userId
     * @return bool
     */
    public function deleteAccount(int $userId): bool
    {
        try {
            $sql = "DELETE FROM users WHERE id = :user_id";
            return $this->executePDO($sql, [':user_id' => $userId]);

        } catch (\Throwable $e) {
            error_log('[ProfileModel::deleteAccount Error] ' . $e->getMessage());
            return false;
        }
    }
}