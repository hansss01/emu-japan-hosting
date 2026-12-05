<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * Flashcards Model - EMU Japan
 * File: app/Models/Admin/FlashcardsModel.php
 */
class FlashcardsModel extends Model
{
    protected string $table = 'flashcards';
    protected string $tableExamples = 'flashcard_examples';

    /**
     * Ambil data flashcards dengan Paginasi dan Filter
     */
    public function getFlashcardsPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where  = [];
        $params = [];

        // Filter Search (Kanji, Meaning, Hiragana, Onyomi, Kunyomi)
        if (!empty($filters['search'])) {
            $where[] = "(f.kanji LIKE :s1 OR f.meaning LIKE :s2 OR f.hiragana LIKE :s3 OR f.onyomi LIKE :s4 OR f.kunyomi LIKE :s5)";
            $searchKeyword = '%' . $filters['search'] . '%';
            $params['s1'] = $searchKeyword;
            $params['s2'] = $searchKeyword;
            $params['s3'] = $searchKeyword;
            $params['s4'] = $searchKeyword;
            $params['s5'] = $searchKeyword;
        }

        // Filter Level JLPT
        if (isset($filters['level_id']) && $filters['level_id'] !== '' && $filters['level_id'] !== null) {
            $where[]            = "f.level_id = :level_id";
            $params['level_id'] = (int) $filters['level_id'];
        }

        // Filter Status
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[]          = "f.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Hitung total baris
        $countSql    = "SELECT COUNT(*) AS total FROM {$this->table} f {$whereSql}";
        $countResult = $this->fetchPDO($countSql, $params);
        $totalRows   = (int) ($countResult['total'] ?? 0);

        // Sort Direction
        $sortDir = (isset($filters['sort']) && strtolower($filters['sort']) === 'desc') ? 'DESC' : 'ASC';
        $orderBy = "ORDER BY f.sort_order {$sortDir}, f.id ASC";

        // Pagination Calculations
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        $page       = max(1, min($page, $totalPages));
        $offset     = ($page - 1) * $perPage;

        $sql = "SELECT f.*, l.name AS level_name,
                       (SELECT COUNT(*) FROM {$this->tableExamples} fe WHERE fe.flashcard_id = f.id) AS total_examples
                FROM {$this->table} f
                LEFT JOIN levels l ON f.level_id = l.id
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
                    COUNT(*) AS total_flashcards,
                    SUM(CASE WHEN status = " . ContentStatus::PUBLISHED . " THEN 1 ELSE 0 END) AS published_count,
                    SUM(CASE WHEN status = " . ContentStatus::DRAFT . " THEN 1 ELSE 0 END) AS draft_count,
                    SUM(CASE WHEN status = " . ContentStatus::ARCHIVED . " THEN 1 ELSE 0 END) AS archived_count
                FROM {$this->table}";

        $result = $this->fetchPDO($sql);

        return [
            'total_flashcards' => (int) ($result['total_flashcards'] ?? 0),
            'published_count'  => (int) ($result['published_count'] ?? 0),
            'draft_count'      => (int) ($result['draft_count'] ?? 0),
            'archived_count'   => (int) ($result['archived_count'] ?? 0),
        ];
    }

    /**
     * Ambil Flashcard berdasarkan ID beserta Contoh Kalimatnya
     */
    public function getFlashcardById(int $id): ?array
    {
        $sql = "SELECT f.*, l.name AS level_name 
                FROM {$this->table} f 
                LEFT JOIN levels l ON f.level_id = l.id 
                WHERE f.id = :id";
        
        $card = $this->fetchPDO($sql, ['id' => $id]) ?: null;

        if ($card) {
            $card['examples'] = $this->getExamplesByFlashcardId($id);
        }

        return $card;
    }

    /**
     * Ambil Daftar Contoh Kalimat berdasarkan Flashcard ID
     */
    public function getExamplesByFlashcardId(int $flashcardId): array
    {
        $sql = "SELECT * FROM {$this->tableExamples} 
                WHERE flashcard_id = :flashcard_id 
                ORDER BY sort_order ASC, id ASC";

        return $this->fetchAllPDO($sql, ['flashcard_id' => $flashcardId]) ?: [];
    }

    /**
     * Ambil Scope Flashcards berdasarkan Level ID untuk Live Preview Sort Order
     */
    public function getCardsInScope(?int $levelId): array
    {
        if ($levelId !== null && $levelId > 0) {
            $sql = "SELECT id, kanji, meaning, sort_order, status 
                    FROM {$this->table} 
                    WHERE level_id = :level_id 
                    ORDER BY sort_order ASC, id ASC";
            return $this->fetchAllPDO($sql, ['level_id' => $levelId]) ?: [];
        }

        return [];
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
     * Tambah Flashcard Baru
     */
    public function createFlashcard(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (level_id, kanji, meaning, hiragana, onyomi, kunyomi, notes, sort_order, status, created_at, updated_at) 
                VALUES (:level_id, :kanji, :meaning, :hiragana, :onyomi, :kunyomi, :notes, :sort_order, :status, NOW(), NOW())";

        $params = [
            'level_id'   => $data['level_id'],
            'kanji'      => $data['kanji'],
            'meaning'    => $data['meaning'],
            'hiragana'   => $data['hiragana'] ?? '',
            'onyomi'     => $data['onyomi'] ?? '',
            'kunyomi'    => $data['kunyomi'] ?? '',
            'notes'      => $data['notes'] ?? '',
            'sort_order' => (int) ($data['sort_order'] ?? 1),
            'status'     => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        if ($this->executePDO($sql, $params)) {
            return $this->getLastInsertId();
        }

        return 0;
    }

    /**
     * Update Flashcard
     */
    public function updateFlashcard(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET level_id = :level_id,
                    kanji = :kanji,
                    meaning = :meaning,
                    hiragana = :hiragana,
                    onyomi = :onyomi,
                    kunyomi = :kunyomi,
                    notes = :notes,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        $params = [
            'id'       => $id,
            'level_id' => $data['level_id'],
            'kanji'    => $data['kanji'],
            'meaning'  => $data['meaning'],
            'hiragana' => $data['hiragana'] ?? '',
            'onyomi'   => $data['onyomi'] ?? '',
            'kunyomi'  => $data['kunyomi'] ?? '',
            'notes'    => $data['notes'] ?? '',
            'status'   => (int) ($data['status'] ?? ContentStatus::PUBLISHED),
        ];

        return $this->executePDO($sql, $params);
    }

    /**
     * Sync Contoh Kalimat (Replace or Upsert)
     */
    public function syncExamples(int $flashcardId, array $examples): void
    {
        // Hapus contoh kalimat lama
        $this->executePDO("DELETE FROM {$this->tableExamples} WHERE flashcard_id = :flashcard_id", ['flashcard_id' => $flashcardId]);

        if (empty($examples)) return;

        $sql = "INSERT INTO {$this->tableExamples} (flashcard_id, example_jp, example_hiragana, example_romaji, example_id, sort_order, created_at, updated_at) 
                VALUES (:flashcard_id, :example_jp, :example_hiragana, :example_romaji, :example_id, :sort_order, NOW(), NOW())";

        foreach ($examples as $idx => $ex) {
            if (empty(trim($ex['example_jp'] ?? ''))) continue;

            $this->executePDO($sql, [
                'flashcard_id'     => $flashcardId,
                'example_jp'       => trim($ex['example_jp'] ?? ''),
                'example_hiragana' => trim($ex['example_hiragana'] ?? ''),
                'example_romaji'   => trim($ex['example_romaji'] ?? ''),
                'example_id'       => trim($ex['example_id'] ?? ''),
                'sort_order'       => $idx + 1,
            ]);
        }
    }

    /**
     * Hapus Flashcard beserta Contoh Kalimatnya
     */
    public function deleteFlashcard(int $id): bool
    {
        $this->executePDO("DELETE FROM {$this->tableExamples} WHERE flashcard_id = :id", ['id' => $id]);
        return $this->executePDO("DELETE FROM {$this->table} WHERE id = :id", ['id' => $id]);
    }
}