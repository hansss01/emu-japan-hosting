<?php

namespace App\Services;

use App\Models\UserAchievementsModel;
use App\Models\AchievementModel;
use App\Models\CharacterModel;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Services/AchievementService.php
 * Deskripsi   : Layanan Pengolah Logika Kualifikasi, Progres, & Global Notification Achievement
 * ============================================================
 */
class AchievementService
{
    private UserAchievementsModel $userAchievementsModel;
    private AchievementModel $achievementModel;
    private CharacterModel $characterModel;

    public function __construct()
    {
        $this->userAchievementsModel = new UserAchievementsModel();
        $this->achievementModel      = new AchievementModel();
        $this->characterModel        = new CharacterModel();
    }

    /**
     * Mengambil daftar seluruh badge beserta progres pencapaian spesifik user.
     * Secara Otomatis melakukan GRANT/UNLOCK jika syarat progres terpenuhi!
     */
    public function getUserAchievementsWithProgress(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        // 1. Ambil seluruh master achievement yang aktif
        $allAchievements = $this->achievementModel->getAllActive();
        if (empty($allAchievements)) {
            return [];
        }

        // 2. Ambil daftar ID achievement yang sudah di-unlock oleh user
        $unlockedMap = $this->userAchievementsModel->getUnlockedMapByUser($userId);

        // 3. Ambil total progres belajar user berdasarkan modul & tipe
        $userProgressCounts = $this->getUserProgressCounts($userId);

        // 4. Ambil total item master per modul
        $masterTotals = $this->getMasterItemTotals();

        $result = [];

        foreach ($allAchievements as $badge) {
            $badgeId   = (int)$badge['id'];
            $module    = strtolower(trim($badge['module'] ?? ''));
            $reqType   = strtolower(trim($badge['requirement_type'] ?? ''));
            $reqValue  = (int)($badge['requirement_value'] ?? 0);

            $isUnlocked = isset($unlockedMap[$badgeId]);
            $unlockedAt = $isUnlocked ? $unlockedMap[$badgeId]['unlocked_at'] : null;

            // Hitung nilai progres saat ini
            $currentProgress = $this->calculateCurrentProgress(
                $module,
                $reqType,
                $userProgressCounts,
                $masterTotals
            );

            // Target penyelesaian badge
            $targetValue = $this->calculateTargetValue(
                $reqType,
                $reqValue,
                $module,
                $masterTotals
            );

            /*
             * OTOMATIS UNLOCK & INSERT KE TABEL user_achievements
             * Jika progres user sudah memenuhi syarat target tetapi belum tercatat
             */
            if (!$isUnlocked && $currentProgress >= $targetValue && $targetValue > 0) {
                $granted = $this->userAchievementsModel->unlockBadge($userId, $badgeId);
                if ($granted) {
                    $isUnlocked = true;
                    $unlockedAt = date('Y-m-d H:i:s');
                }
            }

            // Persentase kemajuan (Maksimal 100%)
            $percentage = ($targetValue > 0) 
                ? min(100, (int)round(($currentProgress / $targetValue) * 100)) 
                : 0;

            if ($isUnlocked) {
                $currentProgress = max($currentProgress, $targetValue);
                $percentage      = 100;
            }

            $badge['is_unlocked']       = $isUnlocked;
            $badge['unlocked_at']       = $unlockedAt;
            $badge['current_progress']  = $currentProgress;
            $badge['target_value']      = $targetValue;
            $badge['progress_percent']  = $percentage;

            $result[] = $badge;
        }

        return $result;
    }

    /**
     * Memeriksa dan otomatis membuka badge baru jika kualifikasi progres terpenuhi.
     * Mengembalikan daftar achievement BARU yang baru saja terbuka untuk ditampilkan di Global Notification (Toast).
     */
    public function checkAndProcessProgress(int $userId): array
    {
        if ($userId <= 0) {
            return ['success' => true, 'achievements' => ['unlocked' => false, 'items' => []]];
        }

        $allAchievements = $this->achievementModel->getAllActive();
        if (empty($allAchievements)) {
            return ['success' => true, 'achievements' => ['unlocked' => false, 'items' => []]];
        }

        $unlockedMap        = $this->userAchievementsModel->getUnlockedMapByUser($userId);
        $userProgressCounts = $this->getUserProgressCounts($userId);
        $masterTotals       = $this->getMasterItemTotals();

        $newlyUnlockedItems = [];

        foreach ($allAchievements as $badge) {
            $badgeId  = (int)$badge['id'];
            $badgeMod = strtolower(trim($badge['module'] ?? ''));

            // Jika sudah di-unlock sebelumnya, lewati (agar tidak memunculkan notifikasi berulang)
            if (isset($unlockedMap[$badgeId])) {
                continue;
            }

            $reqType  = strtolower(trim($badge['requirement_type'] ?? ''));
            $reqValue = (int)($badge['requirement_value'] ?? 0);

            $currentProgress = $this->calculateCurrentProgress(
                $badgeMod,
                $reqType,
                $userProgressCounts,
                $masterTotals
            );

            $targetValue = $this->calculateTargetValue(
                $reqType,
                $reqValue,
                $badgeMod,
                $masterTotals
            );

            // Jika memenuhi syarat dan belum pernah unlocked
            if ($currentProgress >= $targetValue && $targetValue > 0) {
                $granted = $this->userAchievementsModel->unlockBadge($userId, $badgeId);
                if ($granted) {
                    $unlockedAt = date('Y-m-d H:i:s');
                    
                    // Masukkan ke array badge baru untuk Global Toast Notifier
                    $newlyUnlockedItems[] = [
                        'id'          => $badgeId,
                        'name'        => $badge['name'] ?? 'Achievement Baru',
                        'description' => $badge['description'] ?? '',
                        'icon'        => !empty($badge['icon']) ? $badge['icon'] : 'bi-award-fill',
                        'unlocked_at' => $unlockedAt
                    ];
                }
            }
        }

        return [
            'success'      => true,
            'achievements' => [
                'unlocked' => !empty($newlyUnlockedItems),
                'items'    => $newlyUnlockedItems
            ]
        ];
    }

    /**
     * Memeriksa dan otomatis membuka badge baru (Kompatibilitas fungsi lama)
     */
    public function checkAndGrantAchievements(int $userId, string $module, string $type = ''): array
    {
        $result = $this->checkAndProcessProgress($userId);
        return $result['achievements']['items'] ?? [];
    }

    /**
     * Menghitung total hitungan item yang SUDAH SELESAI dipelajari user per modul & tipe
     */
    private function getUserProgressCounts(int $userId): array
    {
        return [
            'hiragana'   => $this->userAchievementsModel->getLearnedCountByType($userId, 'characters', 'hiragana'),
            'katakana'   => $this->userAchievementsModel->getLearnedCountByType($userId, 'characters', 'katakana'),
            'kanji'      => $this->userAchievementsModel->getLearnedCountByType($userId, 'flashcard', 'flashcard'),
            'vocabulary' => $this->userAchievementsModel->getLearnedCountByType($userId, 'vocabulary', 'vocabulary'),
            'grammar'    => $this->userAchievementsModel->getLearnedCountByType($userId, 'material', 'grammar'),
            'quiz'       => $this->userAchievementsModel->getPassedQuizCount($userId)
        ];
    }

    /**
     * Menghitung total seluruh item MASTER aktif yang ada di sistem
     */
    private function getMasterItemTotals(): array
    {
        return [
            'hiragana'   => $this->characterModel->getProgressStats('hiragana')['total'] ?? 46,
            'katakana'   => $this->characterModel->getProgressStats('katakana')['total'] ?? 46,
            'kanji'      => $this->achievementModel->getMasterCount('kanji') ?? 0,
            'vocabulary' => $this->achievementModel->getMasterCount('vocabulary') ?? 0
        ];
    }

    /**
     * Menghitung nilai progres aktual user berdasarkan tipe syarat
     */
    private function calculateCurrentProgress(
        string $module,
        string $reqType,
        array $progressCounts,
        array $masterTotals
    ): int {
        $moduleKey = $this->normalizeModuleKey($module);
        $count     = $progressCounts[$moduleKey] ?? 0;

        if ($reqType === 'percentage') {
            $totalMaster = $masterTotals[$moduleKey] ?? 0;
            if ($totalMaster <= 0) {
                return 0;
            }
            return (int)round(($count / $totalMaster) * 100);
        }

        return $count;
    }

    /**
     * Menghitung nilai target penyelesaian badge
     */
    private function calculateTargetValue(
        string $reqType,
        int $reqValue,
        string $module,
        array $masterTotals
    ): int {
        if ($reqType === 'percentage') {
            return min(100, $reqValue);
        }

        return $reqValue;
    }

    /**
     * Normalisasi nama modul menjadi kunci array yang seragam
     */
    private function normalizeModuleKey(string $module): string
    {
        $module = strtolower(trim($module));

        return match ($module) {
            'hiragana', 'characters_hiragana', 'character_hiragana' => 'hiragana',
            'katakana', 'characters_katakana', 'character_katakana' => 'katakana',
            'flashcard', 'kanji', 'flashcards'                      => 'kanji',
            'material', 'grammar', 'materials'                      => 'grammar',
            'vocabulary', 'dictionary'                              => 'vocabulary',
            'quiz'                                                  => 'quiz',
            default                                                 => $module
        };
    }
}