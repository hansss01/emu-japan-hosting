<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * Quiz Categories Model - EMU Japan
 * File: app/Models/Admin/QuizCategoriesModel.php
 */
class QuizCategoriesModel extends Model
{
    protected string $table = 'quiz_categories';

    /**
     * Ambil data kategori dengan Paginasi dan Filter (Tanpa level_id)
     */
    public function getCategoriesPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        // Filter Search (Nama/Deskripsi)
        if (!empty($filters['search'])) {
            $where[]          = "(qc.name LIKE :search OR qc.description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        // Filter ContentStatus Integer
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[]          = "qc.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Hitung total baris
        $countSql    = "SELECT COUNT(*) AS total FROM {$this->table} qc {$whereSql}";
        $countResult = $this->fetchPDO($countSql, $params);
        $totalRows   = (int) ($countResult['total'] ?? 0);

        // Sort Order
        $sortDir = (isset($filters['sort']) && strtolower($filters['sort']) === 'desc') ? 'DESC' : 'ASC';
        $orderBy = "ORDER BY qc.sort_order {$sortDir}, qc.id ASC";

        // Calculate Offset
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        $sql = "SELECT qc.*,
                       (SELECT COUNT(*) FROM quizzes q WHERE q.category_id = qc.id) AS total_quizzes
                FROM {$this->table} qc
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
        $sql = "SELECT qc.* 
                FROM {$this->table} qc 
                WHERE qc.id = :id";
        
        return $this->fetchPDO($sql, ['id' => $id]) ?: null;
    }

    /**
     * Ambil seluruh kategori untuk Sort Order Scope Global
     */
    public function getCategoriesInScope(): array
    {
        $sql = "SELECT id, name, sort_order, status 
                FROM {$this->table} 
                ORDER BY sort_order ASC, id ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Tambah Kategori Baru (Tanpa level_id)
     */
    public function createCategory(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (name, slug, description, sort_order, status, created_at, updated_at) 
                VALUES (:name, :slug, :description, :sort_order, :status, NOW(), NOW())";

        $params = [
            'name'        => $data['name'],
            'slug'        => $data['slug'],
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
     * Update Kategori (Tanpa level_id)
     */
    public function updateCategory(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET name = :name,
                    slug = :slug,
                    description = :description,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        $params = [
            'id'          => $id,
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'description' => $data['description'] ?? '',
            'status'      => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        return $this->executePDO($sql, $params);
    }

    /**
     * Ambil seluruh data kategori kuis (untuk dropdown/filter)
     */
    public function getAllCategories(): array
    {
        $sql = "SELECT id, name FROM {$this->table} ORDER BY sort_order ASC, name ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Hapus Kategori
     */
    public function deleteCategory(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->executePDO($sql, ['id' => $id]);
    }
}