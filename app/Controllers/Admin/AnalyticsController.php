<?php

namespace App\Controllers\Admin;

use App\Models\Admin\AnalyticsModel;

class AnalyticsController extends AdminBaseController
{
    private AnalyticsModel $analyticsModel;

    public function __construct()
    {
        // Jalankan pengecekan otentikasi & inisialisasi model
        parent::__construct();
        $this->analyticsModel = new AnalyticsModel();
    }

    /**
     * Analytics Dashboard Overview
     */
    public function index(): void
    {
        // 1. Filter periode hari (1, 7, 30, atau 365 hari - Default: 30 hari)
        $allowedDays = [1, 7, 30, 365];
        $days = (int) filter_input(INPUT_GET, 'days', FILTER_VALIDATE_INT);

        if (!in_array($days, $allowedDays, true)) {
            $days = 30;
        }

        // Cache Buster Version untuk Aset CSS/JS agar terhindar dari isu HTTP 304
        $v = time();

        // 2. CSS Stylesheets Setup
        $this->addStyle("css/admin/analytics.css?v={$v}");

        // 3. JavaScript Assets Setup (Chart.js lokal & Script khusus Analytics)
        $this->addScript("js/admin/chart.js?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");
        $this->addScript("js/admin/analytics.js?v={$v}");

        // 4. Ambil data analitik lengkap dari AnalyticsModel berdasarkan parameter $days
        $userAnalytics     = $this->analyticsModel->getUserAnalytics($days) ?? [];
        $contentAnalytics  = $this->analyticsModel->getContentAnalytics($days) ?? [];
        $learningAnalytics = $this->analyticsModel->getLearningAnalytics($days) ?? [];
        $quizAnalytics     = $this->analyticsModel->getQuizAnalytics($days) ?? [];

        // 5. Ekstrak data tren secara defensif dengan fallback key alternatif
        $userGrowth = $userAnalytics['growth'] 
            ?? $userAnalytics['daily_growth'] 
            ?? $userAnalytics['user_growth'] 
            ?? [];

        $userLevel = $userAnalytics['level_distribution'] 
            ?? $userAnalytics['levels'] 
            ?? [];

        $quizTrend = $quizAnalytics['daily_trend'] 
            ?? $quizAnalytics['trend'] 
            ?? $quizAnalytics['quiz_trend'] 
            ?? [];

        // Pastikan format berupa Indexed Array yang aman diparse oleh JS
        $chartData = [
            'userGrowth'   => is_array($userGrowth) ? array_values($userGrowth) : [],
            'userLevel'    => is_array($userLevel) ? $userLevel : [],
            'contentTrend' => is_array($contentAnalytics) ? $contentAnalytics : [],
            'quizTrend'    => is_array($quizTrend) ? array_values($quizTrend) : [],
        ];

        // 6. Data Binding untuk dikirim ke View
        $data = [
            'pageTitle'    => 'Learning & Content Analytics - EMU Japan',
            'activeMenu'   => 'analytics',
            'selectedDays' => $days,

            // Raw Data untuk Kartu KPI & Tabel Peringkat
            'user'         => $userAnalytics,
            'content'      => $contentAnalytics,
            'learning'     => $learningAnalytics,
            'quiz'         => $quizAnalytics,

            // Ekspor data tren dalam format JSON murni yang aman untuk Chart.js
            'chartDataJson' => json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)
        ];

        // 7. Render View Orchestrator Analytics
        $this->renderAdmin('analytics/index', $data);
    }
}