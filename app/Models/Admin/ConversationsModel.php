<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * Conversations Model - EMU Japan
 * File: app/Models/Admin/ConversationsModel.php
 */
class ConversationsModel extends Model
{
    protected string $table = 'conversations';
    protected string $tableLines = 'conversation_lines';

    /**
     * Ambil data Percakapan dengan Paginasi dan Filter
     */
    public function getConversationsPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        // Filter Search (Title, Description)
        if (!empty($filters['search'])) {
            $where[] = "(c.title LIKE :s1 OR c.description LIKE :s2)";
            $searchKeyword = '%' . $filters['search'] . '%';
            $params['s1'] = $searchKeyword;
            $params['s2'] = $searchKeyword;
        }

        // Filter Kategori Percakapan
        if (isset($filters['category_id']) && $filters['category_id'] !== '' && $filters['category_id'] !== null) {
            $where[]               = "c.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        // Filter Level JLPT
        if (isset($filters['level_id']) && $filters['level_id'] !== '' && $filters['level_id'] !== null) {
            $where[]            = "c.level_id = :level_id";
            $params['level_id'] = (int) $filters['level_id'];
        }

        // Filter Status
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[]          = "c.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Hitung total baris
        $countSql    = "SELECT COUNT(*) AS total FROM {$this->table} c {$whereSql}";
        $countResult = $this->fetchPDO($countSql, $params);
        $totalRows   = (int) ($countResult['total'] ?? 0);

        // Sort Direction
        $sortDir = (isset($filters['sort']) && strtolower($filters['sort']) === 'desc') ? 'DESC' : 'ASC';
        $orderBy = "ORDER BY c.sort_order {$sortDir}, c.id ASC";

        // Pagination Calculations
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        $sql = "SELECT c.*, cc.title AS category_name, l.name AS level_name,
                       (SELECT COUNT(*) FROM {$this->tableLines} cl WHERE cl.conversation_id = c.id) AS total_lines
                FROM {$this->table} c
                LEFT JOIN conversation_categories cc ON c.category_id = cc.id
                LEFT JOIN levels l ON c.level_id = l.id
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
                    COUNT(*) AS total_conversations,
                    SUM(CASE WHEN status = " . ContentStatus::PUBLISHED . " THEN 1 ELSE 0 END) AS published_count,
                    SUM(CASE WHEN status = " . ContentStatus::DRAFT . " THEN 1 ELSE 0 END) AS draft_count,
                    SUM(CASE WHEN status = " . ContentStatus::ARCHIVED . " THEN 1 ELSE 0 END) AS archived_count
                FROM {$this->table}";

        $result = $this->fetchPDO($sql);

        return [
            'total_conversations' => (int) ($result['total_conversations'] ?? 0),
            'published_count'     => (int) ($result['published_count'] ?? 0),
            'draft_count'         => (int) ($result['draft_count'] ?? 0),
            'archived_count'      => (int) ($result['archived_count'] ?? 0),
        ];
    }

    /**
     * Ambil Percakapan berdasarkan ID beserta Baris Dialognya
     */
    public function getConversationById(int $id): ?array
    {
        $sql = "SELECT c.*, cc.title AS category_name, l.name AS level_name 
                FROM {$this->table} c 
                LEFT JOIN conversation_categories cc ON c.category_id = cc.id 
                LEFT JOIN levels l ON c.level_id = l.id 
                WHERE c.id = :id";
        
        $conv = $this->fetchPDO($sql, ['id' => $id]) ?: null;

        if ($conv) {
            $conv['lines'] = $this->getLinesByConversationId($id);
        }

        return $conv;
    }

    /**
     * Ambil Baris Dialog (conversation_lines)
     */
    public function getLinesByConversationId(int $conversationId): array
    {
        $sql = "SELECT * FROM {$this->tableLines} 
                WHERE conversation_id = :conversation_id 
                ORDER BY sort_order ASC, id ASC";

        return $this->fetchAllPDO($sql, ['conversation_id' => $conversationId]) ?: [];
    }

    /**
     * Ambil Daftar Percakapan dalam Scope category_id untuk Live Preview Sort Order
     */
    public function getConversationsInScope(?int $categoryId): array
    {
        if ($categoryId !== null && $categoryId > 0) {
            $sql = "SELECT id, title, sort_order, status 
                    FROM {$this->table} 
                    WHERE category_id = :category_id 
                    ORDER BY sort_order ASC, id ASC";
            return $this->fetchAllPDO($sql, ['category_id' => $categoryId]) ?: [];
        }

        return [];
    }

    /**
     * Ambil Seluruh Kategori Percakapan
     */
    public function getAllCategories(): array
    {
        $sql = "SELECT id, title FROM conversation_categories ORDER BY sort_order ASC, title ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Ambil Seluruh Master Level JLPT
     */
    public function getAllLevels(): array
    {
        $sql = "SELECT id, name FROM levels ORDER BY id ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * Tambah Percakapan Baru
     */
    public function createConversation(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (category_id, level_id, title, description, estimated_minutes, sort_order, status, created_at, updated_at) 
                VALUES (:category_id, :level_id, :title, :description, :estimated_minutes, :sort_order, :status, NOW(), NOW())";

        $params = [
            'category_id'       => $data['category_id'],
            'level_id'          => $data['level_id'],
            'title'             => $data['title'],
            'description'       => $data['description'] ?? '',
            'estimated_minutes' => (int) ($data['estimated_minutes'] ?? 5),
            'sort_order'        => (int) ($data['sort_order'] ?? 1),
            'status'            => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        if ($this->executePDO($sql, $params)) {
            return $this->getLastInsertId();
        }

        return 0;
    }

    /**
     * Update Percakapan
     */
    public function updateConversation(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET category_id = :category_id,
                    level_id = :level_id,
                    title = :title,
                    description = :description,
                    estimated_minutes = :estimated_minutes,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        $params = [
            'id'                => $id,
            'category_id'       => $data['category_id'],
            'level_id'          => $data['level_id'],
            'title'             => $data['title'],
            'description'       => $data['description'] ?? '',
            'estimated_minutes' => (int) ($data['estimated_minutes'] ?? 5),
            'status'            => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        return $this->executePDO($sql, $params);
    }

    /**
     * Sync Baris Dialog (conversation_lines)
     */
    public function syncLines(int $conversationId, array $lines): void
    {
        $this->executePDO("DELETE FROM {$this->tableLines} WHERE conversation_id = :conversation_id", ['conversation_id' => $conversationId]);

        if (empty($lines)) return;

        $sql = "INSERT INTO {$this->tableLines} (conversation_id, speaker, japanese, kana, romaji, indonesia, sort_order, created_at) 
                VALUES (:conversation_id, :speaker, :japanese, :kana, :romaji, :indonesia, :sort_order, NOW())";

        foreach ($lines as $idx => $line) {
            if (empty(trim($line['japanese'] ?? ''))) continue;

            $this->executePDO($sql, [
                'conversation_id' => $conversationId,
                'speaker'         => trim($line['speaker'] ?? ''),
                'japanese'        => trim($line['japanese'] ?? ''),
                'kana'            => trim($line['kana'] ?? ''),
                'romaji'          => trim($line['romaji'] ?? ''),
                'indonesia'       => trim($line['indonesia'] ?? ''),
                'sort_order'      => $idx + 1,
            ]);
        }
    }

    /**
     * Hapus Percakapan beserta Baris Dialognya
     */
    public function deleteConversation(int $id): bool
    {
        $this->executePDO("DELETE FROM {$this->tableLines} WHERE conversation_id = :id", ['id' => $id]);
        return $this->executePDO("DELETE FROM {$this->table} WHERE id = :id", ['id' => $id]);
    }
}