<?php
/**
 * File: app/Views/admin/analytics/index.php
 * Analytics Dashboard Orchestrator - EMU Japan Admin
 *
 * Data dari AnalyticsController:
 * @var array  $user
 * @var array  $content
 * @var array  $learning
 * @var array  $quiz
 * @var int    $selectedDays
 * @var string $chartDataJson
 */

// Fallback aman untuk periode filter
$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
?>

<div class="analytics-container">
    <!-- 1. PAGE HEADER & FILTER SERAGAM DENGAN OVERVIEW -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark d-flex align-items-center">
                <span>Learning & Content Analytics</span>
            </h1>
            <p class="text-muted small mb-0">
                Analisis aktivitas pengguna, perkembangan konten, dan performa pembelajaran EMU Japan.
            </p>
        </div>

        <div>
            <?php include __DIR__ . '/filter.php'; ?>
        </div>
    </div>

    <!-- Raw JSON Data Safe Injection untuk Chart.js JavaScript -->
    <script id="analytics-json-data" type="application/json">
        <?= $chartDataJson ?? '{}' ?>
    </script>

    <!-- 2. USER OVERVIEW (KPI Ringkasan User) -->
    <?php include __DIR__ . '/user-overview.php'; ?>

    <!-- 3. USER GROWTH & LEVEL DISTRIBUTION CHART -->
    <?php include __DIR__ . '/user-growth.php'; ?>

    <!-- 4. CONTENT GROWTH TRENDS -->
    <?php include __DIR__ . '/content-growth.php'; ?>

    <!-- 5. LEARNING ANALYTICS (Aktivitas Belajar & Materi Terpopuler) -->
    <?php include __DIR__ . '/learning-overview.php'; ?>

    <!-- 6. QUIZ PERFORMANCE (Performa Quiz, Quiz Populer & Tersulit) -->
    <?php include __DIR__ . '/quiz-performance.php'; ?>
</div>