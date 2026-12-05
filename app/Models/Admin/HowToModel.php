<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * How-To Model - EMU Japan
 * File: app/Models/Admin/HowToModel.php
 */
class HowToModel extends Model
{
    protected string $table = 'how_to';

    /**
     * Ambil data Panduan How-To dengan Paginasi dan Filter
     */
    public function getHowToPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        // Filter Search (Title, Description, Content)
        if (!empty($filters['search'])) {
            $where[] = "(h.title LIKE :s1 OR h.description LIKE :s2 OR h.content LIKE :s3)";
            $searchKeyword = '%' . $filters['search'] . '%';
            $params['s1'] = $searchKeyword;
            $params['s2'] = $searchKeyword;
            $params['s3'] = $searchKeyword;
        }

        // Filter ContentStatus Integer (0, 1, 2)
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[]          = "h.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Hitung total baris
        $countSql    = "SELECT COUNT(*) AS total FROM {$this->table} h {$whereSql}";
        $countResult = $this->fetchPDO($countSql, $params);
        $totalRows   = (int) ($countResult['total'] ?? 0);

        // Sort Direction
        $sortDir = (isset($filters['sort']) && strtolower($filters['sort']) === 'desc') ? 'DESC' : 'ASC';
        $orderBy = "ORDER BY h.sort_order {$sortDir}, h.id ASC";

        // Calculate Offset & Pagination
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        $sql = "SELECT h.* 
                FROM {$this->table} h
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
     * Ambil Statistik KPI Ringkas
     */
    public function getKpiStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_howto,
                    SUM(CASE WHEN status = " . ContentStatus::PUBLISHED . " THEN 1 ELSE 0 END) AS published_count,
                    SUM(CASE WHEN status = " . ContentStatus::DRAFT . " THEN 1 ELSE 0 END) AS draft_count,
                    SUM(CASE WHEN status = " . ContentStatus::ARCHIVED . " THEN 1 ELSE 0 END) AS archived_count
                FROM {$this->table}";

        $result = $this->fetchPDO($sql);

        return [
            'total_howto'     => (int) ($result['total_howto'] ?? 0),
            'published_count' => (int) ($result['published_count'] ?? 0),
            'draft_count'     => (int) ($result['draft_count'] ?? 0),
            'archived_count'  => (int) ($result['archived_count'] ?? 0),
        ];
    }

    /**
     * Ambil Panduan How-To berdasarkan ID
     */
    public function getHowToById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        return $this->fetchPDO($sql, ['id' => $id]) ?: null;
    }

    /**
     * Ambil Seluruh Panduan How-To untuk Live Preview Sort Order
     */
    public function getHowToInScope(): array
    {
        $sql = "SELECT id, title, sort_order, status 
                FROM {$this->table} 
                ORDER BY sort_order ASC, id ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Tambah Panduan How-To Baru
     */
    public function createHowTo(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (title, slug, description, content, sort_order, status, published_at, created_at, updated_at) 
                VALUES (:title, :slug, :description, :content, :sort_order, :status, :published_at, NOW(), NOW())";

        $status = (int) ($data['status'] ?? ContentStatus::PUBLISHED);
        $publishedAt = ($status === ContentStatus::PUBLISHED) ? date('Y-m-d H:i:s') : null;

        $params = [
            'title'        => $data['title'],
            'slug'         => $data['slug'],
            'description'  => $data['description'] ?? '',
            'content'      => $data['content'] ?? '',
            'sort_order'   => (int) ($data['sort_order'] ?? 1),
            'status'       => $status,
            'published_at' => $publishedAt,
        ];

        if ($this->executePDO($sql, $params)) {
            return $this->getLastInsertId();
        }

        return 0;
    }

    /**
     * Update Panduan How-To
     */
    public function updateHowTo(int $id, array $data): bool
    {
        $existing = $this->getHowToById($id);
        $status   = (int) ($data['status'] ?? ContentStatus::PUBLISHED);

        // Jika baru di-publish dan published_at masih null
        $publishedAt = $existing['published_at'] ?? null;
        if ($status === ContentStatus::PUBLISHED && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $sql = "UPDATE {$this->table} 
                SET title = :title,
                    slug = :slug,
                    description = :description,
                    content = :content,
                    status = :status,
                    published_at = :published_at,
                    updated_at = NOW()
                WHERE id = :id";

        $params = [
            'id'           => $id,
            'title'        => $data['title'],
            'slug'         => $data['slug'],
            'description'  => $data['description'] ?? '',
            'content'      => $data['content'] ?? '',
            'status'       => $status,
            'published_at' => $publishedAt,
        ];

        return $this->executePDO($sql, $params);
    }

    /**
     * Hapus Panduan How-To
     */
    public function deleteHowTo(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->executePDO($sql, ['id' => $id]);
    }
}