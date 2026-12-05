<?php

namespace App\Controllers\Admin;

use App\Models\Admin\DashboardModel;

class DashboardController extends AdminBaseController
{
    private DashboardModel $dashboardModel;

    public function __construct()
    {
        parent::__construct();
        $this->dashboardModel = new DashboardModel();
    }

    /**
     * Dashboard Overview (Control Center)
     */
    public function index(): void
    {
        // 1. Filter periode hari (1, 7, 30, atau 365 hari - Default: 30 hari)
        $allowedDays = [1, 7, 30, 365];
        $days = (int) filter_input(INPUT_GET, 'days', FILTER_VALIDATE_INT);
        
        if (!in_array($days, $allowedDays, true)) {
            $days = 30;
        }

        // Cache Buster Version (Mencegah masalah HTTP 304 saat file diperbarui)
        $v = time();

        // 2. CSS Stylesheets Setup
$this->addStyle('css/admin/dashboard.css');
        $this->addStyle("css/admin/dashboard-overview.css?v={$v}");

        // 3. JavaScript Assets Setup (Menggunakan Chart.js lokal)
        $this->addScript("js/admin/chart.js?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/dashboard-overview.js?v={$v}");

        // 4. Data Binding untuk View
        $data = [
            'pageTitle'    => 'Control Center Overview - EMU Japan',
            'activeMenu'   => 'overview',
            'selectedDays' => $days,
            'kpi'          => $this->dashboardModel->getOverviewKPI($days),
            'growthData'   => json_encode($this->dashboardModel->getGrowthData($days)),
            'activities'   => $this->dashboardModel->getRecentActivities(25),
        ];

        // 5. Render View Dashboard
        $this->renderAdmin('dashboard/index', $data);
    }
}