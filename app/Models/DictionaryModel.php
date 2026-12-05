<?php

namespace App\Models;

use Core\Model;
use App\Constants\ContentStatus;

class DictionaryModel extends Model
{
    /* ============================================================
        METHOD STANDAR UTAMA (Dibutuhkan AdminController / Admin Panel)
    ============================================================ */

    /**
     * Hitung total seluruh kosakata di kamus (Admin Dashboard)
     */
    public function count(): int
    {
        $result = $this->db->query("SELECT COUNT(*) AS total FROM dictionary");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Hitung total kosakata yang terpublikasi (Level tertentu / Global)
     */
    public function countPublished(?int $levelId = null): int
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1

        if ($levelId !== null && $levelId > 0) {
            $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM dictionary WHERE status = ? AND level_id = ?");
            $stmt->bind_param("ii", $publishedStatus, $levelId);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM dictionary WHERE status = ?");
            $stmt->bind_param("i", $publishedStatus);
        }

        $stmt->execute();
        $row = $this->fetchOne($stmt->get_result());
        return (int)($row['total'] ?? 0);
    }

    /**
     * Ambil semua data kosakata untuk tabel Admin
     */
    public function all(): array
    {
        $sql = "
            SELECT
                d.*,
                dc.name AS category_name,
                l.name AS level_name
            FROM dictionary d
            LEFT JOIN dictionary_categories dc ON dc.id = d.category_id
            LEFT JOIN levels l ON l.id = d.level_id
            ORDER BY
                l.sort_order ASC,
                dc.sort_order ASC,
                d.sort_order ASC,
                d.romaji ASC
        ";

        $result = $this->db->query($sql);
        return $result ? $this->fetchAll($result) : [];
    }

    /**
     * Ambil kosakata terbaru (Admin Dashboard)
     */
    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT
                d.*,
                dc.name AS category_name,
                l.name AS level_name
            FROM dictionary d
            LEFT JOIN dictionary_categories dc ON dc.id = d.category_id
            LEFT JOIN levels l ON l.id = d.level_id
            ORDER BY d.id DESC
            LIMIT ?
        ");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        return $this->fetchAll($result);
    }

    /**
     * Mengambil satu kosakata berdasarkan ID
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                d.*,
                dc.name AS category_name,
                l.name AS level_name
            FROM dictionary d
            LEFT JOIN dictionary_categories dc ON dc.id = d.category_id
            LEFT JOIN levels l ON l.id = d.level_id
            WHERE d.id = ?
            LIMIT 1
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $this->fetchOne($result);
    }

    /**
     * Tambah Kosakata (Admin CRUD)
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO dictionary
            (
                category_id,
                level_id,
                japanese,
                kana,
                romaji,
                meaning,
                sort_order,
                status
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $category_id = (int)($data['category_id'] ?? 0);
        $level_id    = (int)($data['level_id'] ?? 1);
        $japanese    = $data['japanese'] ?? '';
        $kana        = $data['kana'] ?? '';
        $romaji      = $data['romaji'] ?? '';
        $meaning     = $data['meaning'] ?? '';
        $sort_order  = (int)($data['sort_order'] ?? 1);
        $status      = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "iissssii",
            $category_id,
            $level_id,
            $japanese,
            $kana,
            $romaji,
            $meaning,
            $sort_order,
            $status
        );

        return $stmt->execute();
    }

    /**
     * Update Kosakata (Admin CRUD)
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE dictionary
            SET
                category_id = ?,
                level_id = ?,
                japanese = ?,
                kana = ?,
                romaji = ?,
                meaning = ?,
                sort_order = ?,
                status = ?,
                updated_at = NOW()
            WHERE id = ?
        ");

        $category_id = (int)($data['category_id'] ?? 0);
        $level_id    = (int)($data['level_id'] ?? 1);
        $japanese    = $data['japanese'] ?? '';
        $kana        = $data['kana'] ?? '';
        $romaji      = $data['romaji'] ?? '';
        $meaning     = $data['meaning'] ?? '';
        $sort_order  = (int)($data['sort_order'] ?? 1);
        $status      = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "iissssiii",
            $category_id,
            $level_id,
            $japanese,
            $kana,
            $romaji,
            $meaning,
            $sort_order,
            $status,
            $id
        );

        return $stmt->execute();
    }

    /**
     * Hapus Kosakata (Admin CRUD)
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM dictionary WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ============================================================
        METHOD PUBLIK / DICTIONARY MODULE
    ============================================================ */

    /**
     * Seluruh kosakata aktif/published (Untuk User Front-end)
     */
    public function getAll(): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1

        $stmt = $this->db->prepare("
            SELECT
                d.*,
                dc.name AS category_name,
                l.name AS level_name
            FROM dictionary d
            LEFT JOIN dictionary_categories dc ON dc.id = d.category_id
            LEFT JOIN levels l ON l.id = d.level_id
            WHERE d.status = ?
            ORDER BY d.sort_order ASC, d.romaji ASC
        ");

        $stmt->bind_param("i", $publishedStatus);
        $stmt->execute();

        return $this->fetchAll($stmt->get_result());
    }

    /**
     * Alias Seluruh Data untuk kompatibilitas kode lama
     */
    public function getAllAdmin(): array
    {
        return $this->all();
    }

    /**
     * Pencarian Kosakata Publik Terintegrasi Progres Belajar User
     */
    public function search(
        string $keyword = '',
        int $categoryId = 0,
        int $levelId = 1,
        string $sort = 'ASC',
        ?int $userId = null,
        string $learnedStatus = 'all'
    ): array {
        $sort = strtoupper($sort) === 'DESC' ? 'DESC' : 'ASC';
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        $sql = "
            SELECT
                d.*,
                dc.name AS category_name,
                l.name AS level_name,
                COALESCE(ulp.is_completed, 0) AS is_completed
            FROM dictionary d
            LEFT JOIN dictionary_categories dc ON dc.id = d.category_id
            LEFT JOIN levels l ON l.id = d.level_id
            LEFT JOIN user_learning_progress ulp 
                   ON ulp.item_id = d.id 
                  AND ulp.module = 'dictionary' 
                  AND ulp.type = 'vocabulary' 
                  AND ulp.user_id = ?
            WHERE d.status = ?
        ";

        $types  = 'ii';
        $params = [$currentUserId, $publishedStatus];

        if ($levelId > 0) {
            $sql .= " AND d.level_id = ?";
            $types .= 'i';
            $params[] = $levelId;
        }

        if ($categoryId > 0) {
            $sql .= " AND d.category_id = ?";
            $types .= 'i';
            $params[] = $categoryId;
        }

        if (!empty($keyword)) {
            $sql .= "
                AND (
                    d.japanese LIKE ?
                    OR d.kana LIKE ?
                    OR d.romaji LIKE ?
                    OR d.meaning LIKE ?
                )
            ";
            $searchTerm = "%{$keyword}%";
            $types .= 'ssss';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Filter Status Belajar
        if ($learnedStatus === 'learned') {
            $sql .= " AND COALESCE(ulp.is_completed, 0) = 1";
        } elseif ($learnedStatus === 'unlearned') {
            $sql .= " AND COALESCE(ulp.is_completed, 0) = 0";
        }

        $sql .= " ORDER BY d.sort_order ASC, d.romaji {$sort}";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();

        return $this->fetchAll($stmt->get_result());
    }

    /**
     * Ambil 1 Kata Acak (Random Word Widget) Terintegrasi Progres Belajar User
     */
    public function random(int $levelId = 1, ?int $userId = null): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        $stmt = $this->db->prepare("
            SELECT
                d.*,
                dc.name AS category_name,
                l.name AS level_name,
                COALESCE(ulp.is_completed, 0) AS is_completed
            FROM dictionary d
            LEFT JOIN dictionary_categories dc ON dc.id = d.category_id
            LEFT JOIN levels l ON l.id = d.level_id
            LEFT JOIN user_learning_progress ulp 
                   ON ulp.item_id = d.id 
                  AND ulp.module = 'dictionary' 
                  AND ulp.type = 'vocabulary' 
                  AND ulp.user_id = ?
            WHERE d.status = ? AND d.level_id = ?
            ORDER BY RAND()
            LIMIT 1
        ");

        $stmt->bind_param("iii", $currentUserId, $publishedStatus, $levelId);
        $stmt->execute();

        return $this->fetchOne($stmt->get_result());
    }
}