<?php

namespace App\Models;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * ============================================================
 * EMU Japan Web
 * File         : app/Models/ArticleModel.php
 * Deskripsi    : Model Manajemen Data Artikel Bahasa Jepang (Status Fixed)
 * ============================================================
 */
class ArticleModel extends Model
{
    protected string $table = 'articles';

    /**
     * Mengambil daftar seluruh artikel yang telah dipublikasikan (status = 1)
     * Disertai flag is_completed berdasarkan user_id (module='article', type='article')
     */
    public function getPublishedArticles(?int $userId = null): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        $sql = "SELECT a.*, 
                       COALESCE(ulp.is_completed, 0) AS is_completed
                FROM articles a
                LEFT JOIN user_learning_progress ulp 
                       ON ulp.item_id = a.id 
                      AND ulp.module = 'article' 
                      AND ulp.type = 'article'
                      AND ulp.user_id = ?
                WHERE a.status = ?
                ORDER BY a.published_at DESC, a.id DESC";

        return $this->fetchAllPDO($sql, [$currentUserId, $publishedStatus]);
    }

    /**
     * Mengambil 1 artikel terpublikasi berdasarkan Slug
     * Disertai flag is_completed berdasarkan user_id (module='article', type='article')
     */
    public function getPublishedArticleBySlug(string $slug, ?int $userId = null): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        $sql = "SELECT a.*, 
                       COALESCE(ulp.is_completed, 0) AS is_completed
                FROM articles a
                LEFT JOIN user_learning_progress ulp 
                       ON ulp.item_id = a.id 
                      AND ulp.module = 'article' 
                      AND ulp.type = 'article'
                      AND ulp.user_id = ?
                WHERE a.slug = ? AND a.status = ?
                LIMIT 1";

        $row = $this->fetchPDO($sql, [$currentUserId, $slug, $publishedStatus]);
        return $row ?: null;
    }

    /**
     * Mengambil statistik progres belajar khusus modul Artikel
     */
    public function getOverallProgress(?int $userId = null): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1
        $currentUserId   = $userId ?? 0;

        if (empty($currentUserId)) {
            $totalSql = "SELECT COUNT(*) AS total FROM articles WHERE status = ?";
            $totalRow = $this->fetchPDO($totalSql, [$publishedStatus]);
            return [
                'total'     => (int)($totalRow['total'] ?? 0),
                'completed' => 0,
                'progress'  => 0
            ];
        }

        $sql = "SELECT 
                    (SELECT COUNT(*) FROM articles WHERE status = ?) AS total,
                    (SELECT COUNT(DISTINCT ulp.item_id) 
                     FROM user_learning_progress ulp
                     JOIN articles a ON a.id = ulp.item_id
                     WHERE ulp.user_id = ? 
                       AND ulp.module = 'article' 
                       AND ulp.type = 'article' 
                       AND ulp.is_completed = 1
                       AND a.status = ?) AS completed";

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

    /**
     * Mengambil konten artikel per versi level bahasa (id, easy, medium, hard)
     */
    public function getArticleContents(int $articleId): array
    {
        $sql  = "SELECT * FROM article_contents WHERE article_id = ? ORDER BY FIELD(language_level, 'id', 'easy', 'medium', 'hard')";
        $rows = $this->fetchAllPDO($sql, [$articleId]);

        $result = [];
        foreach ($rows as $row) {
            $key = $row['language_level'] ?? $row['level'] ?? 'id';
            $result[$key] = $row;
        }

        return $result;
    }

    /**
     * Mengambil daftar kosakata penting yang terkait dengan artikel ini
     */
    public function getArticleVocabulary(int $articleId): array
    {
        $sql = "SELECT d.id, d.japanese, d.kana, d.romaji, d.meaning, dc.name AS category_name
                FROM article_vocabulary av
                JOIN dictionary d ON d.id = av.dictionary_id
                LEFT JOIN dictionary_categories dc ON dc.id = d.category_id
                WHERE av.article_id = ?
                ORDER BY av.sort_order ASC, av.id ASC";

        return $this->fetchAllPDO($sql, [$articleId]);
    }
}