<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

class MaterialsModel extends Model
{
    public function getMaterialKpiSummary(): array
    {
        $published = ContentStatus::PUBLISHED;
        $draft     = ContentStatus::DRAFT;
        $archived  = ContentStatus::ARCHIVED;

        $summary = $this->fetchPDO("
            SELECT
                COUNT(id) AS total_materials,
                SUM(CASE WHEN status = {$published} THEN 1 ELSE 0 END) AS published_count,
                SUM(CASE WHEN status = {$draft} THEN 1 ELSE 0 END) AS draft_count,
                SUM(CASE WHEN status = {$archived} THEN 1 ELSE 0 END) AS archived_count
            FROM materials
        ") ?: [
            'total_materials' => 0,
            'published_count' => 0,
            'draft_count'     => 0,
            'archived_count'  => 0
        ];

        return [
            'total_materials' => (int) ($summary['total_materials'] ?? 0),
            'published_count' => (int) ($summary['published_count'] ?? 0),
            'draft_count'     => (int) ($summary['draft_count'] ?? 0),
            'archived_count'  => (int) ($summary['archived_count'] ?? 0),
        ];
    }

    public function getKpiSummary(): array
    {
        return $this->getMaterialKpiSummary();
    }

    public function getMaterialsPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page    = max(1, $page);
        $perPage = max(1, $perPage);
        $offset  = ($page - 1) * $perPage;

        $where  = [];
        $params = [];

        if (!empty($filters['search'])) {
            $searchTerm = '%' . trim($filters['search']) . '%';
            $where[]    = "(m.title LIKE :search_title OR m.description LIKE :search_desc)";
            $params['search_title'] = $searchTerm;
            $params['search_desc']  = $searchTerm;
        }

        // Filter Level JLPT (langsung dari m.level_id)
        if (!empty($filters['level_id'])) {
            $where[] = "m.level_id = :level_id";
            $params['level_id'] = (int) $filters['level_id'];
        }

        if (!empty($filters['category_id'])) {
            $where[] = "m.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[] = "m.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        $sortFilter = strtolower($filters['sort'] ?? 'desc');
        $orderBySql = match ($sortFilter) {
            'asc'   => 'm.created_at ASC, m.id ASC',      
            'order' => 'm.sort_order ASC, m.created_at ASC', 
            default => 'm.updated_at DESC, m.id DESC',      
        };

        $countQuery = "
            SELECT COUNT(m.id) AS total 
            FROM materials m 
            LEFT JOIN material_categories mc ON mc.id = m.category_id
            LEFT JOIN levels l ON l.id = m.level_id
            {$whereSql}
        ";
        $totalRowsRow = $this->fetchPDO($countQuery, $params);
        $totalRows    = (int) ($totalRowsRow['total'] ?? 0);

        $dataQuery = "
            SELECT 
                m.id,
                m.title,
                m.slug,
                m.description,
                m.content_type,
                m.file_path,
                m.category_id,
                m.level_id,
                m.status,
                m.sort_order,
                m.created_at,
                m.updated_at,
                mc.name AS category_name,
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            LEFT JOIN material_categories mc ON mc.id = m.category_id
            LEFT JOIN levels l ON l.id = m.level_id
            {$whereSql}
            ORDER BY {$orderBySql}
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $materials = $this->fetchAllPDO($dataQuery, $params) ?: [];

        return [
            'data'         => $materials,
            'total_rows'   => $totalRows,
            'current_page' => $page,
            'per_page'     => $perPage,
            'total_pages'  => (int) ceil($totalRows / $perPage),
        ];
    }

    public function getMaterialById(int $id): ?array
    {
        $material = $this->fetchPDO("
            SELECT 
                m.*, 
                mc.name AS category_name, 
                l.name AS level_name
            FROM materials m
            LEFT JOIN material_categories mc ON mc.id = m.category_id
            LEFT JOIN levels l ON l.id = m.level_id
            WHERE m.id = :id
            LIMIT 1
        ", ['id' => $id]);

        return $material ?: null;
    }

    public function insertMaterial(array $data): int|false
    {
        $sql = "
            INSERT INTO materials (
                title, slug, description, content, content_type, file_path, category_id, level_id, status, sort_order, created_at, updated_at
            ) VALUES (
                :title, :slug, :description, :content, :content_type, :file_path, :category_id, :level_id, :status, :sort_order, NOW(), NOW()
            )
        ";

        $params = [
            'title'        => trim($data['title']),
            'slug'         => trim($data['slug']),
            'description'  => trim($data['description'] ?? ''),
            'content'      => $data['content'] ?? '',
            'content_type' => $data['content_type'] ?? 'text',
            'file_path'    => !empty($data['file_path']) ? trim($data['file_path']) : null,
            'category_id'  => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            'level_id'     => !empty($data['level_id']) ? (int) $data['level_id'] : null,
            'status'       => isset($data['status']) ? (int) $data['status'] : ContentStatus::DRAFT,
            'sort_order'   => (int) ($data['sort_order'] ?? 1),
        ];

        $executed = $this->executePDO($sql, $params);

        if (!$executed) {
            return false;
        }

        if (property_exists($this, 'pdo') && $this->pdo instanceof \PDO) {
            return (int) $this->pdo->lastInsertId();
        }

        $row = $this->fetchPDO("SELECT id FROM materials WHERE slug = :slug ORDER BY id DESC LIMIT 1", ['slug' => trim($data['slug'])]);
        return !empty($row['id']) ? (int) $row['id'] : false;
    }

    public function createMaterial(array $data): int|false
    {
        return $this->insertMaterial($data);
    }

    public function updateMaterial(int $id, array $data): bool
    {
        $sql = "
            UPDATE materials SET
                title        = :title,
                slug         = :slug,
                description  = :description,
                content      = :content,
                content_type = :content_type,
                file_path    = :file_path,
                category_id  = :category_id,
                level_id     = :level_id,
                status       = :status,
                sort_order   = :sort_order,
                updated_at   = NOW()
            WHERE id = :id
        ";

        return $this->executePDO($sql, [
            'id'           => $id,
            'title'        => trim($data['title']),
            'slug'         => trim($data['slug']),
            'description'  => trim($data['description'] ?? ''),
            'content'      => $data['content'] ?? '',
            'content_type' => $data['content_type'] ?? 'text',
            'file_path'    => !empty($data['file_path']) ? trim($data['file_path']) : null,
            'category_id'  => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            'level_id'     => !empty($data['level_id']) ? (int) $data['level_id'] : null,
            'status'       => (int) $data['status'],
            'sort_order'   => (int) ($data['sort_order'] ?? 1),
        ]);
    }

    public function deleteMaterial(int $id): bool
    {
        return $this->executePDO("DELETE FROM materials WHERE id = :id", ['id' => $id]);
    }

    public function isSlugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql    = "SELECT COUNT(id) AS total FROM materials WHERE slug = :slug";
        $params = ['slug' => trim($slug)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $row = $this->fetchPDO($sql, $params);
        return ((int) ($row['total'] ?? 0)) > 0;
    }

    public function getAllCategories(): array
    {
        return $this->fetchAllPDO("
            SELECT id, name, slug 
            FROM material_categories 
            ORDER BY name ASC
        ") ?: [];
    }
/**
 * Ambil daftar materi berdasarkan category_id untuk preview urutan (sort order)
 */
public function getMaterialsInScope(?int $categoryId): array
{
    if ($categoryId !== null && $categoryId > 0) {
        $sql = "SELECT id, title, sort_order 
                FROM materials 
                WHERE category_id = :category_id 
                ORDER BY sort_order ASC";
        return $this->fetchAllPDO($sql, ['category_id' => $categoryId]) ?: [];
    }

    return [];
}
    public function getAllLevels(): array
    {
        return $this->fetchAllPDO("SELECT id, name, slug FROM levels ORDER BY sort_order ASC") ?: [];
    }
}