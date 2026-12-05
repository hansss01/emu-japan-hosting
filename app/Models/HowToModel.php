<?php

namespace App\Models;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * ============================================================
 * EMU Japan Web
 * File         : app/Models/HowToModel.php
 * Deskripsi    : Model untuk Panduan Praktis (How To)
 * ============================================================
 */
class HowToModel extends Model
{
    protected string $table = 'how_to';

    /**
     * Mengambil daftar panduan terpublikasi (status = 1) + status progress user
     */
    public function getPublished(?int $userId = null): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        $sql = "SELECT h.id, h.title, h.slug, h.description, h.sort_order, h.published_at,
                       COALESCE(ulp.is_completed, 0) AS is_completed
                FROM how_to h
                LEFT JOIN user_learning_progress ulp 
                       ON ulp.item_id = h.id 
                      AND ulp.module = 'how_to' 
                      AND ulp.type = 'how_to'
                      AND ulp.user_id = ?
                WHERE h.status = ? 
                ORDER BY h.sort_order ASC, h.id ASC";

        return $this->fetchAllPDO($sql, [$currentUserId, $publishedStatus]) ?: [];
    }

    /**
     * Mengambil 1 detail artikel panduan berdasarkan SLUG + status progress user
     */
    public function getBySlug(string $slug, ?int $userId = null): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        $sql = "SELECT h.*, 
                       COALESCE(ulp.is_completed, 0) AS is_completed
                FROM how_to h
                LEFT JOIN user_learning_progress ulp 
                       ON ulp.item_id = h.id 
                      AND ulp.module = 'how_to' 
                      AND ulp.type = 'how_to'
                      AND ulp.user_id = ?
                WHERE h.slug = ? AND h.status = ? 
                LIMIT 1";

        $row = $this->fetchPDO($sql, [$currentUserId, $slug, $publishedStatus]);
        return $row ?: null;
    }

    /**
     * Menyiapkan data navigasi Sebelum & Selanjutnya
     */
    public function getAdjacent(int $currentSortOrder): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $safeOrder       = (int)$currentSortOrder;

        // Artikel Sebelumnya (Previous)
        $sqlPrev = "SELECT slug, title 
                    FROM how_to 
                    WHERE sort_order < ? AND status = ? 
                    ORDER BY sort_order DESC, id DESC 
                    LIMIT 1";
        $previous = $this->fetchPDO($sqlPrev, [$safeOrder, $publishedStatus]);

        // Artikel Selanjutnya (Next)
        $sqlNext = "SELECT slug, title 
                    FROM how_to 
                    WHERE sort_order > ? AND status = ? 
                    ORDER BY sort_order ASC, id ASC 
                    LIMIT 1";
        $next = $this->fetchPDO($sqlNext, [$safeOrder, $publishedStatus]);

        return [
            'previous' => $previous ?: null,
            'next'     => $next ?: null
        ];
    }

    /**
     * Mengambil daftar ringkas untuk Sidebar + status progress user
     */
    public function getSidebar(?int $userId = null): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        $sql = "SELECT h.id, h.title, h.slug, h.sort_order,
                       COALESCE(ulp.is_completed, 0) AS is_completed
                FROM how_to h
                LEFT JOIN user_learning_progress ulp 
                       ON ulp.item_id = h.id 
                      AND ulp.module = 'how_to' 
                      AND ulp.type = 'how_to'
                      AND ulp.user_id = ?
                WHERE h.status = ? 
                ORDER BY h.sort_order ASC, h.id ASC";

        return $this->fetchAllPDO($sql, [$currentUserId, $publishedStatus]) ?: [];
    }

    /**
     * Fitur pencarian panduan praktis
     */
    public function search(string $keyword, ?int $userId = null): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;
        $term            = '%' . trim($keyword) . '%';

        $sql = "SELECT h.id, h.title, h.slug, h.description, h.sort_order,
                       COALESCE(ulp.is_completed, 0) AS is_completed
                FROM how_to h
                LEFT JOIN user_learning_progress ulp 
                       ON ulp.item_id = h.id 
                      AND ulp.module = 'how_to' 
                      AND ulp.type = 'how_to'
                      AND ulp.user_id = ?
                WHERE h.status = ? 
                  AND (h.title LIKE ? OR h.description LIKE ?)
                ORDER BY h.sort_order ASC";

        return $this->fetchAllPDO($sql, [$currentUserId, $publishedStatus, $term, $term]) ?: [];
    }

    /**
     * Menghitung total panduan yang dipublikasikan
     */
    public function count(): int
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $sql = "SELECT COUNT(*) AS total FROM how_to WHERE status = ?";
        $row = $this->fetchPDO($sql, [$publishedStatus]);
        return (int)($row['total'] ?? 0);
    }

    /**
     * Mengambil statistik progres belajar khusus modul Panduan Praktis (How-To)
     */
    public function getOverallProgress(?int $userId = null): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        if (empty($currentUserId)) {
            $totalSql = "SELECT COUNT(*) AS total FROM how_to WHERE status = ?";
            $totalRow = $this->fetchPDO($totalSql, [$publishedStatus]);
            return [
                'total'     => (int)($totalRow['total'] ?? 0),
                'completed' => 0,
                'progress'  => 0
            ];
        }

        $sql = "SELECT 
                    (SELECT COUNT(*) FROM how_to WHERE status = ?) AS total,
                    (SELECT COUNT(DISTINCT ulp.item_id) 
                     FROM user_learning_progress ulp
                     JOIN how_to h ON h.id = ulp.item_id
                     WHERE ulp.user_id = ? 
                       AND ulp.module = 'how_to' 
                       AND ulp.type = 'how_to' 
                       AND ulp.is_completed = 1
                       AND h.status = ?) AS completed";

        $row       = $this->fetchPDO($sql, [$publishedStatus, $currentUserId, $publishedStatus]);
        $total     = (int)($row['total'] ?? 0);
        $completed = (int)($row['completed'] ?? 0);
        $percent   = $total > 0 ? (int)round(($completed / $total) * 100) : 0;

        return [
            'total'     => $total,
            'completed' => $completed,
            'progress'  => min(100, $percent)
        ];
    }
}