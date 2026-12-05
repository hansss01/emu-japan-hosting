<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\CharacterModel;
use App\Models\LearningProgressModel;
use App\Services\AchievementService;

class CharacterController extends Controller
{
    private CharacterModel $characterModel;
    private LearningProgressModel $progressModel;

    public function __construct()
    {
        $this->characterModel = new CharacterModel();
        $this->progressModel  = new LearningProgressModel();
    }

    public function index(string $type = 'hiragana'): void
    {
        $userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;
        $type   = strtolower($type);

        if (!in_array($type, ['hiragana', 'katakana'], true)) {
            $type = 'hiragana';
        }

        $groups = $this->characterModel->getGroupedCharactersWithProgress($type, $userId);
        $stats  = $this->characterModel->getProgressStats($type, $userId);

        $v = time();
        $this->addStyle("css/pages/characters/character.css?v={$v}");
        $this->addStyle("css/pages/characters/hero.css?v={$v}");
        $this->addStyle("css/pages/characters/card.css?v={$v}");
             $this->addStyle("css/pages/characters/modal.css?v={$v}");
        $this->addScript("js/pages/characters/character.js?v={$v}");
        $this->addScript("js/pages/characters/hero.js?v={$v}");
        $this->addScript("js/pages/characters/card.js?v={$v}");

        $data = [
            'pageTitle'  => 'Huruf ' . ucfirst($type) . ' - EMU Japan',
            'activeMenu' => 'characters',
            'type'       => $type,
            'groups'     => $groups,
            'stats'      => $stats
        ];

        $this->render('characters/index', $data);
    }

    public function hiragana(): void
    {
        $this->index('hiragana');
    }

    public function katakana(): void
    {
        $this->index('katakana');
    }

    public function toggleLearned(): void
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
            http_response_code(401);
            exit;
        }

        $userId = (int)($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
        $itemId = (int)($_POST['item_id'] ?? 0);
        $type   = strtolower(trim($_POST['type'] ?? ''));

        if ($userId <= 0 || $itemId <= 0 || !in_array($type, ['hiragana', 'katakana'], true)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            http_response_code(400);
            exit;
        }

        $character = $this->characterModel->findByIdAndType($itemId, $type);
        if (!$character) {
            echo json_encode(['success' => false, 'message' => 'Karakter tidak ditemukan.']);
            http_response_code(404);
            exit;
        }

        try {
            $isNowCompleted = $this->progressModel->toggleComplete($userId, 'characters', $itemId, $type);
            $newStats       = $this->characterModel->getProgressStats($type, $userId);

            // Integrasi Achievement Service menggunakan class yang sudah di-import
            $achievements = [];
            if (class_exists(AchievementService::class)) {
                $achievementService = new AchievementService();
                $achResponse = $achievementService->checkAndProcessProgress($userId);
                $achievements = $achResponse['achievements'] ?? [];
            }

            echo json_encode([
                'success'      => true,
                'is_completed' => $isNowCompleted,
                'stats'        => $newStats,
                'achievements' => $achievements,
                'message'      => $isNowCompleted ? 'Ditandai sudah dipelajari.' : 'Batal ditandai.'
            ]);
            exit;
        } catch (\Throwable $e) {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan progress.', 'error' => $e->getMessage()]);
            http_response_code(500);
            exit;
        }
    }

    public function resetLearned(): void
    {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJson(['success' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
            return;
        }

        $userId = (int)($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
        $type   = strtolower(trim($_POST['type'] ?? ''));

        if ($userId <= 0 || !in_array($type, ['hiragana', 'katakana'], true)) {
            $this->sendJson(['success' => false, 'message' => 'Tipe karakter tidak valid.'], 400);
            return;
        }

        try {
            $this->characterModel->resetProgress($userId, $type);
            $newStats = $this->characterModel->getProgressStats($type, $userId);

            $this->sendJson([
                'success' => true,
                'stats'   => $newStats,
                'message' => 'Progres ' . ucfirst($type) . ' berhasil direset.'
            ]);
        } catch (\Throwable $e) {
            $this->sendJson(['success' => false, 'message' => 'Gagal mereset progress.', 'error' => $e->getMessage()], 500);
        }
    }

    private function sendJson(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}