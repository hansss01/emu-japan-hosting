<?php

namespace App\Models;

use Core\Model;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/AdminModel.php
 * Deskripsi   : Model untuk Admin Dashboard
 * ============================================================
 */
class AdminModel extends Model
{
    /**
     * Mengambil ringkasan statistik dashboard admin
     */
    public function getDashboardStats(): array
    {
        $stats = [
            'users'        => 0,
            'materials'    => 0,
            'quizzes'      => 0,
            'vocabularies' => 0,
            'flashcards'   => 0,
            'how_to'       => 0
        ];

        // Total User
        $res = $this->query("SELECT COUNT(*) AS total FROM users");
        $row = $this->fetchOne($res);
        $stats['users'] = (int) ($row['total'] ?? 0);

        // Total Materi
        $res = $this->query("SELECT COUNT(*) AS total FROM materials");
        $row = $this->fetchOne($res);
        $stats['materials'] = (int) ($row['total'] ?? 0);

        // Total Quiz
        $res = $this->query("SELECT COUNT(*) AS total FROM quizzes");
        $row = $this->fetchOne($res);
        $stats['quizzes'] = (int) ($row['total'] ?? 0);

        // Total Kosakata
        $res = $this->query("SELECT COUNT(*) AS total FROM vocabularies");
        $row = $this->fetchOne($res);
        $stats['vocabularies'] = (int) ($row['total'] ?? 0);

        // Total Flashcard
        $res = $this->query("SELECT COUNT(*) AS total FROM flashcards");
        $row = $this->fetchOne($res);
        $stats['flashcards'] = (int) ($row['total'] ?? 0);

        // Total How To
        $res = $this->query("SELECT COUNT(*) AS total FROM how_to WHERE status = 'published'");
        $row = $this->fetchOne($res);
        $stats['how_to'] = (int) ($row['total'] ?? 0);

        return $stats;
    }

    /**
     * Mengambil user terbaru
     */
    public function getRecentUsers(int $limit = 5): array
    {
        $limit = max(1, min($limit, 20));
        $res = $this->query("
            SELECT id, name, username, email, created_at
            FROM users
            ORDER BY created_at DESC
            LIMIT {$limit}
        ");

        return $this->fetchAll($res);
    }

    /**
     * Mengambil How To terbaru
     */
    public function getRecentHowTo(int $limit = 5): array
    {
        $limit = max(1, min($limit, 20));
        $res = $this->query("
            SELECT id, title, slug, status, created_at
            FROM how_to
            ORDER BY created_at DESC
            LIMIT {$limit}
        ");

        return $this->fetchAll($res);
    }
}