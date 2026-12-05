<?php

namespace App\Models;

use Core\Model;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/AchievementModel.php
 * Deskripsi   : Model Master Badge Achievement
 * ============================================================
 */
class AchievementModel extends Model
{
    /**
     * Ambil Seluruh Badge Master Aktif
     */
    public function getAllActive(): array
    {
        try {
            $sql = "SELECT * FROM achievements WHERE status = 1 ORDER BY sort_order ASC, id ASC";
            return $this->fetchAllPDO($sql) ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Ambil Badge Berdasarkan Modul
     */
    public function getByModule(string $module): array
    {
        try {
            $sql = "SELECT * FROM achievements WHERE LOWER(module) = LOWER(?) AND status = 1 ORDER BY sort_order ASC";
            return $this->fetchAllPDO($sql, [trim($module)]) ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Ambil Total Master Item per Modul (Safe Fallback jika tabel belum dibuat)
     */
    /**
     * Ambil Total Master Item per Modul (Hitung Master Kanji/Flashcards)
     */
    public function getMasterCount(string $module): int
    {
        $module = strtolower(trim($module));

        try {
            if ($module === 'kanji' || $module === 'flashcard' || $module === 'flashcards') {
                // Pengecekan tabel flashcards
                $sql = "SELECT COUNT(*) AS total FROM flashcards";
                $row = $this->fetchPDO($sql);
                return (int)($row['total'] ?? 0);
            } 
            
            if ($module === 'vocabulary' || $module === 'dictionary') {
                $sql = "SELECT COUNT(*) AS total FROM vocabulary";
                $row = $this->fetchPDO($sql);
                return (int)($row['total'] ?? 0);
            }
        } catch (\Throwable $e) {
            return 0;
        }

        return 0;
    }
}