<?php
/**
 * View: Index Utama Module Quiz (Ultra Clean View)
 * File: app/Views/quiz/index.php
 * System: EMU Japan Design System v2.3
 */

// A. Extract Data & Auto-Calculate Fallbacks
$levelsData       = $levels ?? $data['levels'] ?? $filteredLevels ?? [];
$quizProgressData = $quizProgressData ?? $userProgressData ?? $userProgress ?? $overallProgress ?? [];
$statsInput       = !empty($quizProgressData['quiz_stats']) 
    ? $quizProgressData['quiz_stats'] 
    : (!empty($quizProgressData) ? $quizProgressData : ($quizStats ?? []));

$calcTotalQuiz           = 0;
$calcCompletedQuiz       = 0;
$calcTotalScore          = 0;
$totalScoredQuizzesCount = 0;
$sumCategoryAvgScore     = 0;
$categoryCountWithScore  = 0;

if (!empty($levelsData) && is_array($levelsData)) {
    foreach ($levelsData as $lvl) {
        if (!empty($lvl['categories']) && is_array($lvl['categories'])) {
            foreach ($lvl['categories'] as $cat) {
                $catTotal     = (int)($cat['total_quiz'] ?? count($cat['quizzes'] ?? []));
                $catCompleted = (int)($cat['completed_quiz'] ?? 0);
                
                $calcTotalQuiz     += $catTotal;
                $calcCompletedQuiz += $catCompleted;

                if (isset($cat['average_score']) && $catCompleted > 0) {
                    $sumCategoryAvgScore += (float)$cat['average_score'];
                    $categoryCountWithScore++;
                }

                if (!empty($cat['quizzes']) && is_array($cat['quizzes'])) {
                    foreach ($cat['quizzes'] as $q) {
                        if (!empty($q['is_completed']) || isset($q['user_score']) || isset($q['score']) || isset($q['best_score'])) {
                            $score = (float)($q['user_score'] ?? $q['score'] ?? $q['best_score'] ?? 0);
                            if ($score > 0) {
                                $calcTotalScore += $score;
                                $totalScoredQuizzesCount++;
                            }
                        }
                    }
                }
            }
        }
    }
}

// B. Data Ringkasan Progress Utama
$completedQuiz = (int)(
    $statsInput['quiz_completed'] 
    ?? $statsInput['completed'] 
    ?? $statsInput['completed_quiz'] 
    ?? $completedQuiz 
    ?? $calcCompletedQuiz
);

$totalQuiz = (int)(
    $statsInput['total_quizzes'] 
    ?? $statsInput['total'] 
    ?? $statsInput['total_quiz'] 
    ?? $totalQuiz 
    ?? $calcTotalQuiz
);

$totalUserScore = (float)(
    $statsInput['total_score'] 
    ?? $statsInput['user_total_score'] 
    ?? $statsInput['sum_score'] 
    ?? $totalUserScore 
    ?? $calcTotalScore
);

$maxPossibleScore = (float)(
    $statsInput['max_possible_score'] 
    ?? $statsInput['max_score'] 
    ?? $maxPossibleScore 
    ?? ($totalQuiz > 0 ? $totalQuiz * 100 : 100)
);

$inputAvgScore = $statsInput['avg_score'] 
    ?? $statsInput['average_score'] 
    ?? $statsInput['mean_score'] 
    ?? $averageScore 
    ?? null;

if ($inputAvgScore !== null && (float)$inputAvgScore > 0) {
    $finalAverageScore = (float)$inputAvgScore;
} elseif ($completedQuiz > 0 && $totalUserScore > 0) {
    $finalAverageScore = $totalUserScore / $completedQuiz;
} elseif ($totalScoredQuizzesCount > 0) {
    $finalAverageScore = $calcTotalScore / $totalScoredQuizzesCount;
} elseif ($categoryCountWithScore > 0) {
    $finalAverageScore = $sumCategoryAvgScore / $categoryCountWithScore;
} else {
    $finalAverageScore = 0.0;
}

$averageScore     = min(100, max(0, $finalAverageScore));
$globalPercentage = $totalQuiz > 0 ? min(100, max(0, (int)round(($completedQuiz / $totalQuiz) * 100))) : 0;

$selectedLevel    = $selectedLevel ?? $_GET['level'] ?? '';
$selectedProgress = $selectedProgress ?? $_GET['progress'] ?? 'all';
$levels           = $levelsData;
?>

<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/quiz/quiz.css') : '/assets/css/pages/quiz/quiz.css' ?>?v=<?= time() ?>">
<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/quiz/index.css') : '/assets/css/pages/quiz/index.css' ?>?v=<?= time() ?>">

<main class="quiz-page py-4">
    <div class="container-emu">

        <!-- 1. HERO PROGRESS BANNER (STANDAR EMU DESIGN SYSTEM) -->
        <?php 
        if (file_exists(__DIR__ . '/components/hero.php')) {
            include __DIR__ . '/components/hero.php'; 
        }
        ?>

        <!-- 2. FILTER BAR UNIVERSAL -->
        <?php 
        if (file_exists(__DIR__ . '/components/filter.php')) {
            include __DIR__ . '/components/filter.php'; 
        }
        ?>

        <!-- 3. LIST KATEGORI & SOAL KUIS -->
        <div class="mt-4">
            <?php 
            if (file_exists(__DIR__ . '/list.php')) {
                include __DIR__ . '/list.php'; 
            }
            ?>
        </div>

    </div>
</main>

<script src="<?= function_exists('asset') ? asset('js/pages/quiz/quiz.js') : '/assets/js/pages/quiz/quiz.js' ?>?v=<?= time() ?>"></script>