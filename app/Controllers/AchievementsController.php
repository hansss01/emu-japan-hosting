<?php

namespace App\Controllers;

use Core\Controller;
use App\Services\AchievementService;

class AchievementsController extends Controller
{
    private AchievementService $achievementService;

    public function __construct()
    {
        $this->achievementService = new AchievementService();
    }

    public function index(): void
    {
        if (!function_exists('isLoggedIn') || !isLoggedIn()) {
            redirect('login');
            return;
        }

        $userId = (int)($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);

        $achievements = $this->achievementService->getUserAchievementsWithProgress($userId);

        $v = time();
        $this->addStyle("css/pages/achievements/index.css?v={$v}");

        $data = [
            'pageTitle'    => 'Achievement & Badge Saya - EMU Japan',
            'activeMenu'   => 'profile',
            'achievements' => $achievements
        ];

        $this->render('achievements/index', $data);
    }
}