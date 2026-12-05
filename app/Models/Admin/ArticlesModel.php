<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * Articles Model - EMU Japan
 * File: app/Models/Admin/ArticlesModel.php
 */
class ArticlesModel extends Model
{
    protected string $table = 'articles';
    protected string $tableLevels = 'levels';
    protected string $tableContents = 'article_contents';

    /**
     * Ambil data Artikel dengan Paginasi, Filter, dan JOIN Level
     */
    public function getArticlesPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        // Filter Search (Title, Description, Slug)
        if (!empty($filters['search'])) {
            $where[] = "(a.title LIKE :s1 OR a.description LIKE :s2 OR a.slug LIKE :s3)";
            $searchKeyword = '%' . $filters['search'] . '%';
            $params['s1'] = $searchKeyword;
            $params['s2'] = $searchKeyword;
            $params['s3'] = $searchKeyword;
        }

        // Filter Status
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[]          = "a.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        // Filter Level ID
        if (!empty($filters['level_id'])) {
            $where[]            = "a.level_id = :level_id";
            $params['level_id'] = (int) $filters['level_id'];
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Hitung total baris
        $countSql    = "SELECT COUNT(*) AS total FROM {$this->table} a {$whereSql}";
        $countResult = $this->fetchPDO($countSql, $params);
        $totalRows   = (int) ($countResult['total'] ?? 0);

        // Sort Direction
        $sortDir = (isset($filters['sort']) && strtolower($filters['sort']) === 'desc') ? 'DESC' : 'ASC';
        $orderBy = "ORDER BY a.sort_order {$sortDir}, a.id ASC";

        // Pagination Calculations
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        $sql = "SELECT a.*, 
                       l.name AS level_name,
                       l.slug AS level_slug,
                       (SELECT COUNT(*) FROM {$this->tableContents} ac WHERE ac.article_id = a.id) AS total_contents
                FROM {$this->table} a
                LEFT JOIN {$this->tableLevels} l ON a.level_id = l.id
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
     * Ambil KPI Ringkas
     */
    public function getKpiStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_articles,
                    SUM(CASE WHEN status = " . ContentStatus::PUBLISHED . " THEN 1 ELSE 0 END) AS published_count,
                    SUM(CASE WHEN status = " . ContentStatus::DRAFT . " THEN 1 ELSE 0 END) AS draft_count,
                    SUM(CASE WHEN status = " . ContentStatus::ARCHIVED . " THEN 1 ELSE 0 END) AS archived_count
                FROM {$this->table}";

        $result = $this->fetchPDO($sql);

        return [
            'total_articles'  => (int) ($result['total_articles'] ?? 0),
            'published_count' => (int) ($result['published_count'] ?? 0),
            'draft_count'     => (int) ($result['draft_count'] ?? 0),
            'archived_count'  => (int) ($result['archived_count'] ?? 0),
        ];
    }

    /**
     * Ambil Artikel beserta Detail Level dan 4 Konten Versi Bahasanya
     */
    public function getArticleById(int $id): ?array
    {
        $sql = "SELECT a.*, l.name AS level_name, l.slug AS level_slug 
                FROM {$this->table} a
                LEFT JOIN {$this->tableLevels} l ON a.level_id = l.id
                WHERE a.id = :id";
                
        $article = $this->fetchPDO($sql, ['id' => $id]) ?: null;

        if ($article) {
            $article['contents'] = $this->getContentsByArticleId($id);
        }

        return $article;
    }

    /**
     * Ambil daftar article_contents terstruktur berdasarkan language_level
     */
    public function getContentsByArticleId(int $articleId): array
    {
        $sql  = "SELECT * FROM {$this->tableContents} WHERE article_id = :article_id";
        $rows = $this->fetchAllPDO($sql, ['article_id' => $articleId]) ?: [];

        $contents = [
            'id'     => null,
            'easy'   => null,
            'medium' => null,
            'hard'   => null,
        ];

        foreach ($rows as $row) {
            $lvl = $row['language_level'] ?? 'id';
            if (array_key_exists($lvl, $contents)) {
                $contents[$lvl] = $row;
            }
        }

        return $contents;
    }

    /**
     * Ambil Seluruh Artikel untuk Live Preview Sort Order
     */
    public function getArticlesInScope(): array
    {
        $sql = "SELECT id, title, sort_order, status 
                FROM {$this->table} 
                ORDER BY sort_order ASC, id ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Ambil semua data Level (untuk Dropdown Form Admin)
     */
    public function getAllLevels(): array
    {
        $sql = "SELECT id, name, slug, description FROM {$this->tableLevels} WHERE status = 1 ORDER BY sort_order ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Tambah Artikel Baru
     */
    public function createArticle(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (slug, level_id, title, description, status, sort_order, published_at, created_at, updated_at) 
                VALUES (:slug, :level_id, :title, :description, :status, :sort_order, :published_at, NOW(), NOW())";

        $status = (int) ($data['status'] ?? ContentStatus::PUBLISHED);
        $publishedAt = ($status === ContentStatus::PUBLISHED) ? date('Y-m-d H:i:s') : null;

        $params = [
            'slug'        => $data['slug'],
            'level_id'    => !empty($data['level_id']) ? (int) $data['level_id'] : null,
            'title'       => $data['title'],
            'description' => $data['description'] ?? '',
            'status'      => $status,
            'sort_order'  => (int) ($data['sort_order'] ?? 1),
            'published_at'=> $publishedAt,
        ];

        if ($this->executePDO($sql, $params)) {
            return $this->getLastInsertId();
        }

        return 0;
    }

    /**
     * Update Artikel Header
     */
    public function updateArticle(int $id, array $data): bool
    {
        $existing = $this->getArticleById($id);
        $status   = (int) ($data['status'] ?? ContentStatus::PUBLISHED);

        $publishedAt = $existing['published_at'] ?? null;
        if ($status === ContentStatus::PUBLISHED && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $sql = "UPDATE {$this->table} 
                SET slug = :slug,
                    level_id = :level_id,
                    title = :title,
                    description = :description,
                    status = :status,
                    published_at = :published_at,
                    updated_at = NOW()
                WHERE id = :id";

        $params = [
            'id'          => $id,
            'slug'        => $data['slug'],
            'level_id'    => !empty($data['level_id']) ? (int) $data['level_id'] : null,
            'title'       => $data['title'],
            'description' => $data['description'] ?? '',
            'status'      => $status,
            'published_at'=> $publishedAt,
        ];

        return $this->executePDO($sql, $params);
    }

    /**
     * Sync 4 Versi Konten Bahasa (id, easy, medium, hard)
     */
    public function syncContents(int $articleId, array $contentsData): void
    {
        $levels = ['id', 'easy', 'medium', 'hard'];

        foreach ($levels as $level) {
            $item = $contentsData[$level] ?? [];
            $title   = trim($item['title'] ?? '');
            $content = trim($item['content'] ?? '');
            $summary = !empty($item['summary']) ? trim($item['summary']) : null;

            // Cek apakah konten versi bahasa ini sudah ada di DB
            $checkSql = "SELECT id FROM {$this->tableContents} WHERE article_id = :article_id AND language_level = :lvl";
            $existing = $this->fetchPDO($checkSql, ['article_id' => $articleId, 'lvl' => $level]);

            if ($existing) {
                $updateSql = "UPDATE {$this->tableContents} 
                              SET title = :title, content = :content, summary = :summary, updated_at = NOW() 
                              WHERE id = :id";
                $this->executePDO($updateSql, [
                    'id'      => $existing['id'],
                    'title'   => $title,
                    'content' => $content,
                    'summary' => $summary,
                ]);
            } else {
                $insertSql = "INSERT INTO {$this->tableContents} (article_id, language_level, title, content, summary, sort_order, created_at, updated_at) 
                              VALUES (:article_id, :lvl, :title, :content, :summary, 1, NOW(), NOW())";
                $this->executePDO($insertSql, [
                    'article_id' => $articleId,
                    'lvl'        => $level,
                    'title'      => $title,
                    'content'    => $content,
                    'summary'    => $summary,
                ]);
            }
        }
    }

    /**
     * Hapus Artikel beserta seluruh konten versinya
     */
    public function deleteArticle(int $id): bool
    {
        $this->executePDO("DELETE FROM {$this->tableContents} WHERE article_id = :id", ['id' => $id]);
        return $this->executePDO("DELETE FROM {$this->table} WHERE id = :id", ['id' => $id]);
    }
}