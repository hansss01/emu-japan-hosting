<?php

namespace App\Models;

use Core\Model;
use App\Constants\ContentStatus;

class FlashcardModel extends Model
{
    protected string $table = 'flashcards';

    /* ============================================================
       METHOD STANDAR UTAMA (Dibutuhkan AdminController / Admin Panel)
    ============================================================ */

    public function count(): int
    {
        $result = $this->db->query("SELECT COUNT(*) AS total FROM flashcards");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    public function all(): array
    {
        $sql = "
            SELECT f.*, l.name AS level_name, l.slug AS level_slug
            FROM flashcards f
            INNER JOIN levels l ON l.id = f.level_id
            ORDER BY l.sort_order ASC, f.sort_order ASC, f.id ASC
        ";
        $result = $this->db->query($sql);
        return $result ? $this->fetchAll($result) : [];
    }

    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT f.*, l.name AS level_name
            FROM flashcards f
            INNER JOIN levels l ON l.id = f.level_id
            ORDER BY f.id DESC
            LIMIT ?
        ");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchAll($result);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT f.*, l.name AS level_name, l.slug AS level_slug
            FROM flashcards f
            INNER JOIN levels l ON l.id = f.level_id
            WHERE f.id = ?
            LIMIT 1
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchOne($result);
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO flashcards
            (
                level_id, kanji, hiragana, romaji, meaning, 
                onyomi, kunyomi, sort_order, status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $level_id   = (int)($data['level_id'] ?? 1);
        $kanji      = $data['kanji'] ?? '';
        $hiragana   = $data['hiragana'] ?? '';
        $romaji     = $data['romaji'] ?? '';
        $meaning    = $data['meaning'] ?? '';
        $onyomi     = $data['onyomi'] ?? null;
        $kunyomi    = $data['kunyomi'] ?? null;
        $sort_order = (int)($data['sort_order'] ?? 1);
        $status     = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "issssssii",
            $level_id, $kanji, $hiragana, $romaji, $meaning, 
            $onyomi, $kunyomi, $sort_order, $status
        );

        return $stmt->execute();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE flashcards
            SET
                level_id = ?, kanji = ?, hiragana = ?, romaji = ?, 
                meaning = ?, onyomi = ?, kunyomi = ?, sort_order = ?, status = ?
            WHERE id = ?
        ");

        $level_id   = (int)($data['level_id'] ?? 1);
        $kanji      = $data['kanji'] ?? '';
        $hiragana   = $data['hiragana'] ?? '';
        $romaji     = $data['romaji'] ?? '';
        $meaning    = $data['meaning'] ?? '';
        $onyomi     = $data['onyomi'] ?? null;
        $kunyomi    = $data['kunyomi'] ?? null;
        $sort_order = (int)($data['sort_order'] ?? 1);
        $status     = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "issssssiii",
            $level_id, $kanji, $hiragana, $romaji, $meaning, 
            $onyomi, $kunyomi, $sort_order, $status, $id
        );

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM flashcards WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ============================================================
       METHOD PUBLIK / FLASHCARD MODULE
    ============================================================ */

    public function getCards(
        ?int $userId = null,
        string $level = 'ALL',
        string $status = 'all',
        bool $shuffle = false
    ): array {
        $safeUserId = $userId ?? 0;

        $sql = "
            SELECT
                f.*,
                l.name AS level_name,
                l.slug AS level_slug,
                COALESCE(p.is_completed, 0) AS is_completed
            FROM flashcards f

            INNER JOIN levels l
                ON l.id = f.level_id

            LEFT JOIN user_learning_progress p
                ON p.item_id = f.id
                AND p.user_id = ?
                AND p.module = 'flashcard'

            WHERE 1=1
        ";

        $params = [$safeUserId];
        $types  = "i";

        $cleanLevel = strtoupper(trim($level));
        if ($cleanLevel !== 'ALL') {
            $sql .= " AND (UPPER(l.slug) = ? OR UPPER(l.name) = ?)";
            $params[] = $cleanLevel;
            $params[] = $cleanLevel;
            $types   .= "ss";
        }

        if ($status === 'learned') {
            $sql .= " AND COALESCE(p.is_completed, 0) = 1";
        } elseif ($status === 'unlearned') {
            $sql .= " AND COALESCE(p.is_completed, 0) = 0";
        }

        if ($shuffle) {
            $sql .= " ORDER BY RAND()";
        } else {
            $sql .= " ORDER BY l.sort_order ASC, f.sort_order ASC, f.id ASC";
        }

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            error_log('[FlashcardModel::getCards] Prepare failed: ' . $this->db->error);
            return [];
        }

        $stmt->bind_param($types, ...$params);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getCardByFilter(
        string $level = 'ALL',
        string $status = 'all',
        int $index = 0,
        int $shuffle = 0,
        ?int $userId = null
    ): array {
        $cards = $this->getCards($userId, $level, $status, (bool)$shuffle);
        $totalCards = count($cards);

        if ($index >= $totalCards && $totalCards > 0) {
            $index = $totalCards - 1;
        }

        $card = $cards[$index] ?? null;
        $examples = $card ? $this->getExamples((int)$card['id']) : [];
        $isLearned = ($card && $userId) ? ((int)($card['is_completed'] ?? 0) === 1) : false;
        $stats = $this->getProgressStats($userId, $level);

        return [
            'card'         => $card,
            'examples'     => $examples,
            'currentIndex' => $index,
            'totalCards'   => $totalCards,
            'isLearned'    => $isLearned,
            'stats'        => [
                'learned' => $stats['learned_count'] ?? 0,
                'total'   => $stats['total_cards'] ?? 0,
                'percent' => $stats['progress_percent'] ?? 0
            ]
        ];
    }

    public function getExamples(int $flashcardId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM flashcard_examples
            WHERE flashcard_id = ?
            ORDER BY sort_order, id
        ");

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $flashcardId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getProgressStats(
        ?int $userId = null,
        string $level = 'ALL'
    ): array {
        $safeUserId = $userId ?? 0;

        $sql = "
            SELECT
                COUNT(f.id) AS total_cards,
                SUM(
                    CASE
                        WHEN p.is_completed = 1 THEN 1
                        ELSE 0
                    END
                ) AS learned_count

            FROM flashcards f

            INNER JOIN levels l
                ON l.id = f.level_id

            LEFT JOIN user_learning_progress p
                ON p.item_id = f.id
                AND p.user_id = ?
                AND p.module = 'flashcard'

            WHERE 1=1
        ";

        $params = [$safeUserId];
        $types  = "i";

        $cleanLevel = strtoupper(trim($level));
        if ($cleanLevel !== 'ALL') {
            $sql .= " AND (UPPER(l.slug) = ? OR UPPER(l.name) = ?)";
            $params[] = $cleanLevel;
            $params[] = $cleanLevel;
            $types   .= "ss";
        }

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return [
                'learned_count'    => 0,
                'total_cards'      => 0,
                'progress_percent' => 0
            ];
        }

        $stmt->bind_param($types, ...$params);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $total   = (int)($row['total_cards'] ?? 0);
        $learned = $userId ? (int)($row['learned_count'] ?? 0) : 0;

        return [
            'learned_count'    => $learned,
            'total_cards'      => $total,
            'progress_percent' => ($total > 0 && $userId)
                ? (int)round(($learned / $total) * 100)
                : 0
        ];
    }

    public function search(string $keyword): array
    {
        $keyword = "%" . $keyword . "%";

        $stmt = $this->db->prepare("
            SELECT f.*, l.name, l.slug
            FROM flashcards f
            INNER JOIN levels l ON l.id = f.level_id
            WHERE (f.kanji LIKE ? OR f.meaning LIKE ? OR f.hiragana LIKE ?)
            ORDER BY l.sort_order, f.sort_order
        ");

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("sss", $keyword, $keyword, $keyword);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getItemIdsByLevel(string $level): array
    {
        $stmt = $this->db->prepare("
            SELECT f.id 
            FROM flashcards f
            INNER JOIN levels l ON f.level_id = l.id
            WHERE (UPPER(TRIM(l.slug)) = UPPER(TRIM(?)) OR UPPER(TRIM(l.name)) = UPPER(TRIM(?)))
        ");

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("ss", $level, $level);
        $stmt->execute();
        $result = $stmt->get_result();

        $ids = [];
        while ($row = $result->fetch_assoc()) {
            $ids[] = (int)$row['id'];
        }

        return $ids;
    }

    public function getDbConnection()
    {
        return $this->db;
    }
}