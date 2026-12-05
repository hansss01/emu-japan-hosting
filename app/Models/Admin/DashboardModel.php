<?php

namespace App\Models\Admin;

use Core\Model;
use DateTime;

class DashboardModel extends Model
{
    /**
     * 1. Mengambil KPI Utama untuk Overview
     */
    public function getOverviewKPI(int $days = 30): array
    {
        $tables = [
            'users'      => 'users',
            'materials'  => 'materials',
            'quizzes'    => 'quizzes',
            'flashcards' => 'flashcards',
            'vocab'      => 'dictionary'
        ];

        $kpi = [];
        foreach ($tables as $key => $table) {
            $row = $this->fetchPDO("
                SELECT 
                    COUNT(id) AS total,
                    SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL :days DAY) THEN 1 ELSE 0 END) AS new_period
                FROM {$table}
            ", ['days' => $days]);

            $kpi[$key] = [
                'total'      => (int) ($row['total'] ?? 0),
                'new_period' => (int) ($row['new_period'] ?? 0),
            ];
        }

        return $kpi;
    }

    /**
     * 2. Menghasilkan Data Kumulatif untuk Growth Chart
     */
    public function getGrowthData(int $days = 30): array
    {
        $tables = [
            'users'      => 'users',
            'materials'  => 'materials',
            'quizzes'    => 'quizzes',
            'flashcards' => 'flashcards',
            'vocab'      => 'dictionary'
        ];

        // Konfigurasi Timeline Berdasarkan Filter
        $now = new DateTime();
        $start = clone $now;
        
        $points = 0;
        $sqlFormat = "";
        $phpFormat = "";
        $displayFormat = "";
        $modifier = "";

        if ($days === 1) {
            // 24 Jam terakhir
            $start->modify('-23 hours');
            $points = 24;
            $sqlFormat = "%Y-%m-%d %H:00:00";
            $phpFormat = "Y-m-d H:00:00";
            $displayFormat = "H:i";
            $modifier = "+1 hour";
        } elseif ($days === 7) {
            // 7 Hari terakhir
            $start->modify('-6 days');
            $points = 7;
            $sqlFormat = "%Y-%m-%d";
            $phpFormat = "Y-m-d";
            $displayFormat = "d M";
            $modifier = "+1 day";
        } elseif ($days === 365) {
            // 12 Bulan terakhir
            $start->modify('-11 months');
            $points = 12;
            $sqlFormat = "%Y-%m";
            $phpFormat = "Y-m";
            $displayFormat = "M Y";
            $modifier = "+1 month";
        } else {
            // Default: 30 Hari terakhir
            $start->modify('-29 days');
            $points = 30;
            $sqlFormat = "%Y-%m-%d";
            $phpFormat = "Y-m-d";
            $displayFormat = "d M";
            $modifier = "+1 day";
        }

        // Generate Kerangka Timeline Kosong
        $series = [];
        $labels = [];
        $currentDate = clone $start;

        for ($i = 0; $i < $points; $i++) {
            $key = $currentDate->format($phpFormat);
            $series[$key] = 0;
            $labels[] = $currentDate->format($displayFormat);
            $currentDate->modify($modifier);
        }

        $startStr = $start->format('Y-m-d 00:00:00');
        if ($days === 365) $startStr = $start->format('Y-m-01 00:00:00');

        $datasets = [];

        // Kalkulasi Running Total untuk Setiap Modul
        foreach ($tables as $key => $table) {
            // A. Ambil Base Total (Semua data SEBELUM tanggal mulai grafik)
            $baseRow = $this->fetchPDO("SELECT COUNT(id) AS total FROM {$table} WHERE created_at < :start", ['start' => $startStr]);
            $runningTotal = (int) ($baseRow['total'] ?? 0);

            // B. Ambil Jumlah Penambahan yang Dikelompokkan dalam Periode
            $groupData = $this->fetchAllPDO("
                SELECT DATE_FORMAT(created_at, '{$sqlFormat}') AS period, COUNT(id) AS count 
                FROM {$table} 
                WHERE created_at >= :start 
                GROUP BY period
                ORDER BY period ASC
            ", ['start' => $startStr]);

            // C. Map ke Array
            $mappedData = [];
            foreach ($groupData as $row) {
                $mappedData[$row['period']] = (int) $row['count'];
            }

            // D. Hitung Akumulasi Kumulatif
            $dataPoints = [];
            foreach ($series as $periodKey => $val) {
                $added = $mappedData[$periodKey] ?? 0;
                $runningTotal += $added; // Tambahkan data baru ke total sebelumnya
                $dataPoints[] = $runningTotal; // Simpan untuk titik grafik
            }

            $datasets[$key] = $dataPoints;
        }

        return [
            'labels'   => $labels,
            'datasets' => $datasets
        ];
    }
/**
     * 3. Stream Feed Aktivitas Terkini (Versi Ringkas: Nama & Waktu)
     */
    public function getRecentActivities(int $limit = 25): array
    {
        $subLimit = max(10, $limit);

        $sql = "
            SELECT * FROM (
                -- 1. User Mendaftar Baru
                (SELECT 'user_registered' AS type, CONCAT(name, ' mendaftar sebagai pengguna baru') AS title, created_at AS time FROM users ORDER BY created_at DESC LIMIT {$subLimit})
                
                UNION ALL
                
                -- 2. User Menyelesaikan Kuis
                (SELECT 'quiz_attempt' AS type, CONCAT('Pengguna menyelesaikan kuis (Skor: ', score, ')') AS title, finished_at AS time FROM quiz_attempts WHERE status = 'completed' AND finished_at IS NOT NULL ORDER BY finished_at DESC LIMIT {$subLimit})
                
                UNION ALL

                -- 3. Progres Belajar Selesai
                (SELECT 'progress_completed' AS type, CONCAT('Pengguna menyelesaikan modul ', UPPER(module)) AS title, completed_at AS time FROM user_learning_progress WHERE is_completed = 1 AND completed_at IS NOT NULL ORDER BY completed_at DESC LIMIT {$subLimit})

                UNION ALL
                
                -- 4. Materi Pembelajaran Baru
                (SELECT 'material_created' AS type, CONCAT('Materi baru ditambahkan: ', title) AS title, created_at AS time FROM materials ORDER BY created_at DESC LIMIT {$subLimit})
                
                UNION ALL
                
                -- 5. Kuis Baru
                (SELECT 'quiz_created' AS type, CONCAT('Kuis baru dibuat: ', title) AS title, created_at AS time FROM quizzes ORDER BY created_at DESC LIMIT {$subLimit})
                
                UNION ALL
                
                -- 6. Flashcard Baru
                (SELECT 'flashcard_created' AS type, CONCAT('Flashcard baru ditambahkan: ', kanji) AS title, created_at AS time FROM flashcards ORDER BY created_at DESC LIMIT {$subLimit})
                
                UNION ALL
                
                -- 7. Kosakata Baru
                (SELECT 'vocabulary_created' AS type, CONCAT('Kosakata baru ditambahkan: ', japanese) AS title, created_at AS time FROM dictionary ORDER BY created_at DESC LIMIT {$subLimit})

                UNION ALL
                
                -- 8. Panduan How-To Baru
                (SELECT 'howto_created' AS type, CONCAT('Panduan baru ditambahkan: ', title) AS title, created_at AS time FROM how_to ORDER BY created_at DESC LIMIT {$subLimit})

                UNION ALL

                -- 9. Percakapan Kaiwa Baru
                (SELECT 'conversation_created' AS type, CONCAT('Percakapan baru ditambahkan: ', title) AS title, created_at AS time FROM conversations ORDER BY created_at DESC LIMIT {$subLimit})

                UNION ALL

                -- 10. Artikel Baru
                (SELECT 'article_created' AS type, CONCAT('Artikel baru ditambahkan: ', title) AS title, created_at AS time FROM articles ORDER BY created_at DESC LIMIT {$subLimit})
            ) AS combined_activities
            WHERE time IS NOT NULL
            ORDER BY time DESC
            LIMIT " . (int)$limit;

        $rows = $this->fetchAllPDO($sql) ?: [];
        foreach ($rows as &$row) {
            $row['time_formatted'] = $this->timeAgo($row['time']);
        }
        return $rows;
    }
    private function timeAgo(string $datetime): string
    {
        $time = strtotime($datetime);
        if (!$time) return '-';
        $diff = time() - $time;

        if ($diff < 60) return 'Baru saja';
        if ($diff < 3600) return round($diff / 60) . ' menit lalu';
        if ($diff < 86400) return round($diff / 3600) . ' jam lalu';
        if (round($diff / 86400) == 1) return 'Kemarin, ' . date('H:i', $time);
        if (round($diff / 86400) < 7) return round($diff / 86400) . ' hari lalu';

        return date('d M Y, H:i', $time);
    }
}