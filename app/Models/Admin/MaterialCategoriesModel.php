<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

class MaterialCategoriesModel extends Model
{
    /**
     * 1. CATEGORY KPI SUMMARY
     */
    public function getCategoryKpiSummary(int $days = 30): array
    {
        $days = max(1, $days);
        $publishedStatus = ContentStatus::PUBLISHED;

        $summary = $this->fetchPDO("
            SELECT
                COUNT(id) AS total_categories,
                SUM(
                    CASE 
                        WHEN status = {$publishedStatus} THEN 1 
                        ELSE 0 
                    END
                ) AS active_categories,
                SUM(
                    CASE 
                        WHEN created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)
                        THEN 1 
                        ELSE 0 
                    END
                ) AS new_categories
            FROM material_categories
        ") ?: [];

        return [
            'total_categories'  => (int) ($summary['total_categories'] ?? 0),
            'active_categories' => (int) ($summary['active_categories'] ?? 0),
            'new_categories'    => (int) ($summary['new_categories'] ?? 0),
        ];
    }

   /**
     * 2. PAGINATED CATEGORY LIST & FILTERS (SORT REALTIME)
     */
    public function getCategoriesPaginated(
        array $filters = [],
        int $page = 1,
        int $perPage = 10
    ): array {
        $page    = max(1, $page);
        $perPage = max(1, $perPage);
        $offset  = ($page - 1) * $perPage;

        $where  = [];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = "(mc.name LIKE :search OR mc.description LIKE :search)";
            $params['search'] = '%' . trim($filters['search']) . '%';
        }

        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[] = "mc.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        // Query Total Rows
        $countQuery = "
            SELECT COUNT(mc.id) AS total
            FROM material_categories mc
            {$whereSql}
        ";

        $totalRow  = $this->fetchPDO($countQuery, $params);
        $totalRows = (int) ($totalRow['total'] ?? 0);

        // Query Data (Tanpa level_id di material_categories)
        $dataQuery = "
            SELECT
                mc.id,
                mc.name,
                mc.slug,
                mc.description,
                mc.sort_order,
                mc.status,
                mc.created_at,
                mc.updated_at,
                COUNT(m.id) AS total_materials
            FROM material_categories mc
            LEFT JOIN materials m ON m.category_id = mc.id
            {$whereSql}
            GROUP BY
                mc.id,
                mc.name,
                mc.slug,
                mc.description,
                mc.sort_order,
                mc.status,
                mc.created_at,
                mc.updated_at
            ORDER BY mc.sort_order ASC, mc.id ASC
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $categories = $this->fetchAllPDO($dataQuery, $params) ?: [];

        foreach ($categories as &$cat) {
            $cat['materials_list'] = $this->getMaterialsByCategoryId((int)$cat['id']);
        }
        unset($cat);

        return [
            'data'         => $categories,
            'total_rows'   => $totalRows,
            'current_page' => $page,
            'per_page'     => $perPage,
            'total_pages'  => (int) ceil($totalRows / $perPage),
        ];
    }

    public function getMaterialsByCategoryId(int $categoryId): array
    {
        $sql = "
            SELECT id, title, status, sort_order, updated_at
            FROM materials
            WHERE category_id = :category_id
            ORDER BY sort_order ASC
        ";
        return $this->fetchAllPDO($sql, ['category_id' => $categoryId]) ?: [];
    }

    public function getCategoryById(int $id): ?array
    {
        $category = $this->fetchPDO("
            SELECT
                mc.*,
                COUNT(m.id) AS total_materials
            FROM material_categories mc
            LEFT JOIN materials m ON m.category_id = mc.id
            WHERE mc.id = :id
            GROUP BY
                mc.id
            LIMIT 1
        ", [
            'id' => $id
        ]);

        return $category ?: null;
    }

    public function createCategory(array $data): int|false
    {
        $sql = "
            INSERT INTO material_categories (
                name, slug, description, sort_order, status, created_at, updated_at
            ) VALUES (
                :name, :slug, :description, :sort_order, :status, NOW(), NOW()
            )
        ";

        $executed = $this->executePDO($sql, [
            'name'        => trim($data['name']),
            'slug'        => trim($data['slug']),
            'description' => !empty($data['description']) ? trim($data['description']) : null,
            'sort_order'  => (int) ($data['sort_order'] ?? 1),
            'status'      => isset($data['status']) ? (int) $data['status'] : ContentStatus::DRAFT,
        ]);

        if (!$executed) {
            return false;
        }

        if (property_exists($this, 'db') && $this->db instanceof \PDO) {
            $lastId = (int) $this->db->lastInsertId();
            if ($lastId > 0) return $lastId;
        }

        $lastRow = $this->fetchPDO("SELECT MAX(id) AS last_id FROM material_categories");
        $lastId  = (int) ($lastRow['last_id'] ?? 0);

        return $lastId > 0 ? $lastId : false;
    }

    public function updateCategory(int $id, array $data): bool
    {
        $sql = "
            UPDATE material_categories SET
                name        = :name,
                slug        = :slug,
                description = :description,
                status      = :status,
                updated_at  = NOW()
            WHERE id = :id
        ";

        return $this->executePDO($sql, [
            'id'          => $id,
            'name'        => trim($data['name']),
            'slug'        => trim($data['slug']),
            'description' => !empty($data['description']) ? trim($data['description']) : null,
            'status'      => (int) $data['status'],
        ]);
    }

    public function deleteCategory(int $id): bool
    {
        return $this->executePDO("DELETE FROM material_categories WHERE id = :id", ['id' => $id]);
    }

    public function hasMaterials(int $categoryId): bool
    {
        $row = $this->fetchPDO("
            SELECT COUNT(id) AS total
            FROM materials
            WHERE category_id = :category_id
        ", [
            'category_id' => $categoryId
        ]);

        return ((int) ($row['total'] ?? 0)) > 0;
    }

    public function isSlugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql    = "SELECT COUNT(id) AS total FROM material_categories WHERE slug = :slug";
        $params = ['slug' => trim($slug)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $row = $this->fetchPDO($sql, $params);
        return ((int) ($row['total'] ?? 0)) > 0;
    }
    /**
     * Ambil daftar seluruh kategori untuk pratinjau urutan (sort order scope)
     */
    public function getCategoriesInScope(): array
    {
        $sql = "
            SELECT id, name, sort_order 
            FROM material_categories 
            ORDER BY sort_order ASC
        ";
        return $this->fetchAllPDO($sql) ?: [];
    }
}