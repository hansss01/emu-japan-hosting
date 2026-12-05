<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * Dictionary Model - EMU Japan
 * File: app/Models/Admin/DictionaryModel.php
 */
class DictionaryModel extends Model
{
    protected string $table = 'dictionary';

    /**
     * Ambil data kosakata dengan Paginasi dan Filter (Fixed PDO Named Parameters)
     */
    public function getWordsPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        // Filter Search (Gunakan Unique Parameter Names untuk PDO)
        if (!empty($filters['search'])) {
            $where[] = "(d.japanese LIKE :s1 OR d.kana LIKE :s2 OR d.romaji LIKE :s3 OR d.meaning LIKE :s4)";
            $searchKeyword = '%' . $filters['search'] . '%';
            $params['s1'] = $searchKeyword;
            $params['s2'] = $searchKeyword;
            $params['s3'] = $searchKeyword;
            $params['s4'] = $searchKeyword;
        }

        // Filter Kategori Kamus
        if (isset($filters['category_id']) && $filters['category_id'] !== '' && $filters['category_id'] !== null) {
            $where[]               = "d.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        // Filter Level JLPT
        if (isset($filters['level_id']) && $filters['level_id'] !== '' && $filters['level_id'] !== null) {
            $where[]            = "d.level_id = :level_id";
            $params['level_id'] = (int) $filters['level_id'];
        }

        // Filter ContentStatus Integer (0, 1, 2)
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[]          = "d.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Hitung total baris
        $countSql    = "SELECT COUNT(*) AS total FROM {$this->table} d {$whereSql}";
        $countResult = $this->fetchPDO($countSql, $params);
        $totalRows   = (int) ($countResult['total'] ?? 0);

        // Sort Order
        $sortDir = (isset($filters['sort']) && strtolower($filters['sort']) === 'desc') ? 'DESC' : 'ASC';
        $orderBy = "ORDER BY d.sort_order {$sortDir}, d.id ASC";

        // Calculate Offset
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        $sql = "SELECT d.*, dc.name AS category_name, l.name AS level_name
                FROM {$this->table} d
                LEFT JOIN dictionary_categories dc ON d.category_id = dc.id
                LEFT JOIN levels l ON d.level_id = l.id
                {$whereSql}
                {$orderBy}
                LIMIT {$perPage} OFFSET {$offset}";

        $data = $this->fetchAllPDO($sql, $params) ?: [];

        return [
            'data'         => $data,
            'total_rows'   => $totalRows,
            'current_page' => $page,
            'per_page'     => $perPage,
            'total_pages'  => $totalPages,
        ];
    }

    /**
     * Ambil kata berdasarkan ID
     */
    public function getWordById(int $id): ?array
    {
        $sql = "SELECT d.*, dc.name AS category_name, l.name AS level_name 
                FROM {$this->table} d 
                LEFT JOIN dictionary_categories dc ON d.category_id = dc.id 
                LEFT JOIN levels l ON d.level_id = l.id 
                WHERE d.id = :id";
        
        return $this->fetchPDO($sql, ['id' => $id]) ?: null;
    }

    /**
     * Ambil daftar kata dalam scope category_id untuk Sort Order
     */
    public function getWordsInScope(?int $categoryId): array
    {
        if ($categoryId !== null && $categoryId > 0) {
            $sql = "SELECT id, japanese, kana, romaji, meaning, sort_order, status 
                    FROM {$this->table} 
                    WHERE category_id = :category_id 
                    ORDER BY sort_order ASC, id ASC";
            return $this->fetchAllPDO($sql, ['category_id' => $categoryId]) ?: [];
        }

        return [];
    }

    /**
     * Ambil seluruh Kategori Kamus
     */
    public function getAllCategories(): array
    {
        $sql = "SELECT id, name FROM dictionary_categories ORDER BY sort_order ASC, name ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Ambil seluruh master level JLPT
     */
    public function getAllLevels(): array
    {
        $sql = "SELECT id, name FROM levels ORDER BY id ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Tambah Kosakata Baru
     */
    public function createWord(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (category_id, level_id, japanese, kana, romaji, meaning, sort_order, status, created_at, updated_at) 
                VALUES (:category_id, :level_id, :japanese, :kana, :romaji, :meaning, :sort_order, :status, NOW(), NOW())";

        $params = [
            'category_id' => $data['category_id'],
            'level_id'    => $data['level_id'],
            'japanese'    => $data['japanese'],
            'kana'        => $data['kana'] ?? '',
            'romaji'      => $data['romaji'] ?? '',
            'meaning'     => $data['meaning'] ?? '',
            'sort_order'  => (int) ($data['sort_order'] ?? 1),
            'status'      => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        if ($this->executePDO($sql, $params)) {
            return $this->getLastInsertId();
        }

        return 0;
    }

    /**
     * Update Kosakata
     */
    public function updateWord(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET category_id = :category_id,
                    level_id = :level_id,
                    japanese = :japanese,
                    kana = :kana,
                    romaji = :romaji,
                    meaning = :meaning,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        $params = [
            'id'          => $id,
            'category_id' => $data['category_id'],
            'level_id'    => $data['level_id'],
            'japanese'    => $data['japanese'],
            'kana'        => $data['kana'] ?? '',
            'romaji'      => $data['romaji'] ?? '',
            'meaning'     => $data['meaning'] ?? '',
            'status'      => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        return $this->executePDO($sql, $params);
    }
/**
     * Ambil statistik KPI ringkas untuk Kosakata
     */
    public function getKpiStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_words,
                    SUM(CASE WHEN status = " . ContentStatus::PUBLISHED . " THEN 1 ELSE 0 END) AS published_count,
                    SUM(CASE WHEN status = " . ContentStatus::DRAFT . " THEN 1 ELSE 0 END) AS draft_count,
                    SUM(CASE WHEN status = " . ContentStatus::ARCHIVED . " THEN 1 ELSE 0 END) AS archived_count
                FROM {$this->table}";

        $result = $this->fetchPDO($sql);

        return [
            'total_words'     => (int) ($result['total_words'] ?? 0),
            'published_count' => (int) ($result['published_count'] ?? 0),
            'draft_count'     => (int) ($result['draft_count'] ?? 0),
            'archived_count'  => (int) ($result['archived_count'] ?? 0),
        ];
    }
    /**
     * Hapus Kosakata
     */
    public function deleteWord(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->executePDO($sql, ['id' => $id]);
    }
}