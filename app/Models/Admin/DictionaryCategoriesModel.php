<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * Dictionary Categories Model - EMU Japan
 * File: app/Models/Admin/DictionaryCategoriesModel.php
 */
class DictionaryCategoriesModel extends Model
{
    protected string $table = 'dictionary_categories';

    /**
     * Ambil data kategori kamus dengan Paginasi dan Filter
     */
    public function getCategoriesPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        // Filter Search (Name/Description)
        if (!empty($filters['search'])) {
            $where[] = "(dc.name LIKE :s1 OR dc.description LIKE :s2)";
            $searchKeyword = '%' . $filters['search'] . '%';
            $params['s1'] = $searchKeyword;
            $params['s2'] = $searchKeyword;
        }

        // Filter ContentStatus Integer (0, 1, 2)
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[]          = "dc.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Hitung total baris
        $countSql    = "SELECT COUNT(*) AS total FROM {$this->table} dc {$whereSql}";
        $countResult = $this->fetchPDO($countSql, $params);
        $totalRows   = (int) ($countResult['total'] ?? 0);

        // Sort Order
        $sortDir = (isset($filters['sort']) && strtolower($filters['sort']) === 'desc') ? 'DESC' : 'ASC';
        $orderBy = "ORDER BY dc.sort_order {$sortDir}, dc.id ASC";

        // Calculate Offset
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        $sql = "SELECT dc.*,
                       (SELECT COUNT(*) FROM dictionary d WHERE d.category_id = dc.id) AS total_words
                FROM {$this->table} dc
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
     * Ambil kategori berdasarkan ID
     */
    public function getCategoryById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        return $this->fetchPDO($sql, ['id' => $id]) ?: null;
    }

    /**
     * Ambil seluruh kategori untuk Live Preview Sort Order
     */
    public function getCategoriesInScope(): array
    {
        $sql = "SELECT id, name, sort_order, status 
                FROM {$this->table} 
                ORDER BY sort_order ASC, id ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Tambah Kategori Kamus Baru
     */
    public function createCategory(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (name, description, sort_order, status, created_at, updated_at) 
                VALUES (:name, :description, :sort_order, :status, NOW(), NOW())";

        $params = [
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'sort_order'  => (int) ($data['sort_order'] ?? 1),
            'status'      => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        if ($this->executePDO($sql, $params)) {
            return $this->getLastInsertId();
        }

        return 0;
    }

    /**
     * Update Kategori Kamus
     */
    public function updateCategory(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET name = :name,
                    description = :description,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        $params = [
            'id'          => $id,
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'status'      => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        return $this->executePDO($sql, $params);
    }

    /**
     * Hapus Kategori Kamus
     */
    public function deleteCategory(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->executePDO($sql, ['id' => $id]);
    }
}