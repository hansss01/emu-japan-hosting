<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\QuizModel;
use App\Models\QuizAttemptModel;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Controllers/QuizController.php
 * Deskripsi   : Controller Kuis & Pengerjaan (Sisi Publik / Siswa)
 * View Folder : app/Views/quiz/ (index, list, category, preview, session, result)
 * CSS Folder  : public/assets/css/pages/quiz/
 * JS Folder   : public/assets/js/pages/quiz/
 * ============================================================
 */
class QuizController extends Controller
{
    private QuizModel $quizModel;
    private QuizAttemptModel $quizAttemptModel;

    public function __construct()
    {
        $this->quizModel        = new QuizModel();
        $this->quizAttemptModel = new QuizAttemptModel();
    }

    /**
     * 1. Halaman Utama Kuis
     * View : app/Views/quiz/index.php
     * CSS  : css/pages/quiz/index.css, score-indicator.css
     * JS   : js/pages/quiz/quiz.js
     */
    public function index(): void
    {
        $userId           = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;
        $selectedLevel    = isset($_GET['level']) ? (int)$_GET['level'] : null;
        $selectedProgress = $_GET['progress'] ?? 'all';

        $levels   = $this->quizModel->getLevelsWithCategories($userId, $selectedLevel, $selectedProgress);
        $progress = $this->quizModel->getOverallProgress($userId);

        $v = time();
        $this->addStyle("css/pages/quiz/index.css?v={$v}");
        $this->addStyle("css/pages/quiz/score-indicator.css?v={$v}");

        // Load JS Kuis Utama
        $this->addScript("js/pages/quiz/quiz.js?v={$v}");

        $data = [
            'pageTitle'        => 'Latihan Kuis Bahasa Jepang - EMU Japan',
            'activeMenu'       => 'quiz',
            'levels'           => $levels,
            'overallProgress'  => $progress,
            'selectedLevel'    => $selectedLevel,
            'selectedProgress' => $selectedProgress,
        ];

        $this->render('quiz/index', $data);
    }

    /**
     * 2. Halaman Daftar Kuis per Kategori
     * View : app/Views/quiz/list.php
     * CSS  : css/pages/quiz/index.css
     * JS   : js/pages/quiz/quiz.js
     */
    public function list(): void
    {
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

        if ($categoryId <= 0) {
            $this->redirect('quiz');
            return;
        }

        $userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;

        // Memuat level & kategori via public method getLevelsWithCategories
        $levels = $this->quizModel->getLevelsWithCategories($userId);

        $allQuizzes   = [];
        $categoryName = 'Kategori Kuis';

        foreach ($levels as $lvl) {
            if (!empty($lvl['categories'])) {
                foreach ($lvl['categories'] as $cat) {
                    if ((int)$cat['id'] === $categoryId) {
                        $categoryName = $cat['name'] ?? $categoryName;
                        $allQuizzes   = $cat['quizzes'] ?? [];
                        break 2;
                    }
                }
            }
        }

        $v = time();
        $this->addStyle("css/pages/quiz/index.css?v={$v}");

        // Load JS Kuis Utama
        $this->addScript("js/pages/quiz/quiz.js?v={$v}");

        $data = [
            'pageTitle'  => 'Daftar Kuis - EMU Japan',
            'activeMenu' => 'quiz',
            'quizzes'    => $allQuizzes,
            'category'   => [
                'id'   => $categoryId,
                'name' => $categoryName
            ],
        ];

        $this->render('quiz/list', $data);
    }

    /**
     * Halaman Detail Kategori Kuis
     * View : app/Views/quiz/category.php
     * Endpoint: /quiz/category/{slug}
     */
    public function category(?string $slug = null): void
    {
        if (empty($slug)) {
            $this->redirect('quiz');
            return;
        }

        $userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;

        // Ambil detail kategori berdasarkan slug via QuizModel
        $category = $this->quizModel->getCategoryBySlug($slug);

        if (!$category) {
            $this->redirect('quiz');
            return;
        }

        // Ambil daftar kuis dalam kategori ini
        $publishedQuizzes = $this->quizModel->getQuizzesByCategoryId((int)$category['id'], $userId);
        $completedCount   = count(array_filter($publishedQuizzes, fn($q) => !empty($q['is_completed'])));

        $v = time();
        $this->addStyle("css/pages/quiz/index.css?v={$v}");
        $this->addScript("js/pages/quiz/quiz.js?v={$v}");

        $data = [
            'pageTitle'        => 'Kategori: ' . htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu'       => 'quiz',
            'category'         => $category,
            'publishedQuizzes' => $publishedQuizzes,
            'completedCount'   => $completedCount,
            'totalCount'       => count($publishedQuizzes)
        ];

        $this->render('quiz/category', $data);
    }

    /**
     * 3. Halaman Detail / Persiapan Kuis (Preview Kuis)
     * View : app/Views/quiz/preview.php
     * CSS  : css/pages/quiz/preview.css, score-indicator.css
     * JS   : js/pages/quiz/preview.js
     */
    public function show(string $slug): void
    {
        // Hanya mencari kuis yang dipublikasikan (ContentStatus::PUBLISHED)
        $quiz = $this->quizModel->findBySlug($slug);

        if (!$quiz) {
            $_SESSION['flash_error'] = 'Kuis tidak ditemukan atau belum dipublikasikan.';
            $this->redirect('quiz');
            return;
        }

        $userId    = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;
        $statistic = $this->quizModel->getQuizStatistic((int)$quiz['id'], $userId);
        $history   = $this->quizModel->getAttemptHistory((int)$quiz['id'], $userId);
        $sidebar   = $this->quizModel->getSidebarQuiz((int)$quiz['level_id'], $userId, (int)$quiz['id']);
        $questions = $this->quizModel->getQuestions((int)$quiz['id']);

        $v = time();
        $this->addStyle("css/pages/quiz/preview.css?v={$v}");
        $this->addStyle("css/pages/quiz/score-indicator.css?v={$v}");

        // Load JS Preview Kuis
        $this->addScript("js/pages/quiz/preview.js?v={$v}");

        $data = [
            'pageTitle'      => 'Kuis: ' . htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu'     => 'quiz',
            'quiz'           => $quiz,
            'quizStatistic'  => $statistic,
            'attemptHistory' => $history,
            'sidebarQuiz'    => $sidebar,
            'questions'      => $questions,
        ];

        $this->render('quiz/preview', $data);
    }

    /**
     * Action: Memulai Pengerjaan Kuis (Membuat Attempt Baru + Acak Opsi Presisi)
     * URL: /quiz/start/{slug} atau /quiz/{slug}/start
     */
    public function start(string $slug): void
    {
        if (!isLoggedIn()) {
            $_SESSION['flash_error'] = 'Silakan login terlebih dahulu untuk memulai kuis.';
            $this->redirect('login');
            return;
        }

        // Hanya mengizinkan memulai kuis yang berstatus PUBLISHED
        $quiz = $this->quizModel->findBySlug($slug);
        if (!$quiz) {
            $_SESSION['flash_error'] = 'Kuis tidak ditemukan atau belum dipublikasikan.';
            $this->redirect('quiz');
            return;
        }

        $userId    = $_SESSION['user_id'] ?? $_SESSION['user']['id'];
        $questions = $this->quizModel->getQuestions((int)$quiz['id']);

        if (empty($questions)) {
            $_SESSION['flash_error'] = 'Kuis ini belum memiliki soal.';
            $this->redirect("quiz/{$slug}");
            return;
        }

        // 1. Buat Attempt Baru
        $attemptId = $this->quizModel->createAttempt($userId, (int)$quiz['id']);

        // 2. Acak Soal & Pilihan Jawaban
        shuffle($questions);
        $order = 1;

        foreach ($questions as $q) {
            $options = [
                'A' => $q['option_a'] ?? '',
                'B' => $q['option_b'] ?? '',
                'C' => $q['option_c'] ?? '',
                'D' => $q['option_d'] ?? '',
            ];

            // Deteksi kunci jawaban asli dari DB
            $dbCorrectRaw = trim($q['correct_answer'] ?? '');

            $actualCorrectText = '';
            if (isset($options[strtoupper($dbCorrectRaw)])) {
                $actualCorrectText = trim($options[strtoupper($dbCorrectRaw)]);
            } else {
                $actualCorrectText = $dbCorrectRaw;
            }

            // Acak Opsi Pilihan Jawaban
            $keys = array_keys($options);
            shuffle($keys);

            $shuffledOptions = [];
            $computedCorrectLabel = 'A';

            foreach ($keys as $newIndex => $oldKey) {
                $newLabel   = chr(65 + $newIndex); // A, B, C, D
                $optionText = trim($options[$oldKey]);

                $shuffledOptions[$newLabel] = $optionText;

                if ($optionText !== '' && strtolower($optionText) === strtolower($actualCorrectText)) {
                    $computedCorrectLabel = $newLabel;
                }
            }

            // Simpan State Jawaban Acak yang Valid ke DB
            $this->quizModel->saveAttemptQuestionState([
                'attempt_id'              => $attemptId,
                'question_id'             => $q['id'],
                'question_order'          => $order++,
                'shuffled_options'        => json_encode($shuffledOptions, JSON_UNESCAPED_UNICODE),
                'computed_correct_answer' => $computedCorrectLabel,
            ]);
        }

        // Redirect Clean URL ke Lembar Sesi Kuis
        $this->redirect("quiz/attempt/{$attemptId}");
    }

    /**
     * 4. Halaman Lembar Sesi Pengerjaan Soal Kuis
     * View : app/Views/quiz/session.php
     * CSS  : css/pages/quiz/session.css
     * JS   : js/pages/quiz/session.js
     */
    public function attempt(int $attemptId): void
    {
        if (!isLoggedIn()) {
            $this->redirect('login');
            return;
        }

        $userId  = $_SESSION['user_id'] ?? $_SESSION['user']['id'];
        $attempt = $this->quizModel->getAttempt($attemptId, $userId);

        if (!$attempt || $attempt['status'] === 'completed') {
            $this->redirect('quiz');
            return;
        }

        $quiz      = $this->quizModel->find((int)$attempt['quiz_id']);
        $questions = $this->quizModel->getAttemptQuestionsWithState($attemptId);

        // Decode JSON shuffled_options ke Array PHP untuk session.php
        foreach ($questions as &$q) {
            if (!empty($q['shuffled_options']) && is_string($q['shuffled_options'])) {
                $q['shuffled_options'] = json_decode($q['shuffled_options'], true) ?: [];
            }
        }
        unset($q);

        $v = time();
        $this->addStyle("css/pages/quiz/session.css?v={$v}");

        // Load JS Sesi Kuis
        $this->addScript("js/pages/quiz/session.js?v={$v}");

        $data = [
            'pageTitle'  => 'Mengerjakan Kuis: ' . htmlspecialchars($quiz['title'] ?? '', ENT_QUOTES, 'UTF-8'),
            'activeMenu' => 'quiz',
            'attempt'    => $attempt,
            'attemptId'  => $attemptId,
            'quiz'       => $quiz,
            'questions'  => $questions,
        ];

        $this->render('quiz/session', $data);
    }

    /**
     * Action: Submit Jawaban & Hitung Skor Pengerjaan Kuis
     * URL: /quiz/{slug}/submit ATAU /quiz/submit/{attemptId}
     */
    public function submit(string $slugOrAttemptId = ''): void
    {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('quiz');
            return;
        }

        $attemptId = (int)($_POST['attempt_id'] ?? (is_numeric($slugOrAttemptId) ? $slugOrAttemptId : 0));
        $userId    = $_SESSION['user_id'] ?? $_SESSION['user']['id'];
        $attempt   = $this->quizModel->getAttempt($attemptId, $userId);

        if (!$attempt || $attempt['status'] === 'completed') {
            $this->redirect('quiz');
            return;
        }

        $questions   = $this->quizModel->getAttemptQuestionsWithState($attemptId);
        $userAnswers = $_POST['answers'] ?? [];

        $totalQuestions = count($questions);
        $correctCount   = 0;
        $wrongCount     = 0;

        foreach ($questions as $q) {
            $qId            = (int)($q['question_id'] ?? $q['id']);
            $selectedAnswer = isset($userAnswers[$qId]) ? trim((string)$userAnswers[$qId]) : null;
            $correctAnswer  = trim((string)$q['computed_correct_answer']);

            $isCorrect = ($selectedAnswer !== null && strtoupper($selectedAnswer) === strtoupper($correctAnswer)) ? 1 : 0;

            if ($isCorrect) {
                $correctCount++;
            } else {
                $wrongCount++;
            }

            $this->quizModel->updateAttemptAnswer($attemptId, $qId, $selectedAnswer, $isCorrect);
        }

        $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;

        $startedAt       = strtotime($attempt['started_at']);
        $durationSeconds = max(1, time() - $startedAt);

        $this->quizModel->finishAttempt(
            $attemptId,
            $score,
            $totalQuestions,
            $correctCount,
            $wrongCount,
            $durationSeconds
        );

        $this->redirect("quiz/result/{$attemptId}");
    }

    /**
     * 5. Halaman Hasil & Pembahasan Kuis
     * View : app/Views/quiz/result.php
     * CSS  : css/pages/quiz/session.css, result.css, score-indicator.css
     * JS   : js/pages/quiz/result.js
     */
    public function result(int $attemptId): void
    {
        if (!isLoggedIn()) {
            $this->redirect('login');
            return;
        }

        $userId  = $_SESSION['user_id'] ?? $_SESSION['user']['id'];
        $attempt = $this->quizModel->getAttempt($attemptId, $userId);

        if (!$attempt) {
            $_SESSION['flash_error'] = 'Hasil kuis tidak ditemukan.';
            $this->redirect('quiz');
            return;
        }

        $quiz      = $this->quizModel->find((int)$attempt['quiz_id']);
        $questions = $this->quizModel->getReviewQuestionsOrdered($attemptId);

        $v = time();
        $this->addStyle("css/pages/quiz/session.css?v={$v}");
        $this->addStyle("css/pages/quiz/result.css?v={$v}");
        $this->addStyle("css/pages/quiz/score-indicator.css?v={$v}");

        // Load JS Hasil/Result Kuis
        $this->addScript("js/pages/quiz/result.js?v={$v}");

        $data = [
            'pageTitle'  => 'Hasil Kuis: ' . htmlspecialchars($quiz['title'] ?? '', ENT_QUOTES, 'UTF-8'),
            'activeMenu' => 'quiz',
            'attempt'    => $attempt,
            'quiz'       => $quiz,
            'questions'  => $questions,
        ];

        $this->render('quiz/result', $data);
    }
}