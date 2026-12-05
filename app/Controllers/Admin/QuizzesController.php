<?php

namespace App\Controllers\Admin;

use App\Models\Admin\QuizModel;
use App\Models\Admin\QuizCategoriesModel;
use App\Models\Admin\QuizQuestionsModel;
use App\Services\SortOrderService;
use App\Constants\ContentStatus;

class QuizzesController extends AdminBaseController
{
    private QuizModel $quizModel;
    private QuizCategoriesModel $categoriesModel;
    private QuizQuestionsModel $questionsModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->quizModel        = new QuizModel();
        $this->categoriesModel  = new QuizCategoriesModel();
        $this->questionsModel   = new QuizQuestionsModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Kelola Kuis (Daftar Kuis + KPI)
     */
    public function index(): void
    {
        $search     = trim($_GET['search'] ?? '');
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;
        $levelId    = isset($_GET['level_id']) && $_GET['level_id'] !== '' ? (int) $_GET['level_id'] : null;
        $status     = isset($_GET['status']) && $_GET['status'] !== '' && $_GET['status'] !== null ? (int) $_GET['status'] : null;
        $page       = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage    = 10;

        $filters = [
            'search'      => $search,
            'category_id' => $categoryId,
            'level_id'    => $levelId,
            'status'      => $status,
            'sort'        => strtolower($_GET['sort'] ?? 'desc'),
        ];

        $paginatedData = $this->quizModel->getQuizzesPaginated($filters, $page, $perPage);

        $data = [
            'pageTitle'      => 'Kelola Kuis - EMU Japan',
            'activeMenu'     => 'quizzes',
            'kpi'            => $this->quizModel->getQuizKpiSummary(),
            'quizzes'        => $paginatedData['data'],
            'pagination'     => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'categories'     => $this->categoriesModel->getAllCategories(),
            'levels'         => $this->quizModel->getAllLevels(),
            'filters'        => $filters,
            'recentAttempts' => $this->quizModel->getRecentAttempts(5),
        ];

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if ($isAjax) {
            $this->render('admin/quizzes/table_partial', $data);
        } else {
            $v = time();
            $this->addStyle("css/admin/quizzes.css?v={$v}");
            $this->addScript("js/admin/admin.js?v={$v}");
            $this->addScript("js/admin/admin-sidebar.js?v={$v}");
            $this->addScript("js/admin/quizzes.js?v={$v}");

            $this->renderAdmin('quizzes/index', $data);
        }
    }

    /**
     * Detail Kuis beserta Soal dan Statistik
     */
    public function show(int $id): void
    {
        $quiz = $this->quizModel->getQuizById($id);
        if (!$quiz) {
            $_SESSION['flash_error'] = 'Kuis tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/quizzes.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");

        $data = [
            'pageTitle'  => 'Detail Kuis: ' . htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu' => 'quizzes',
            'quiz'       => $quiz,
            'statistics' => $this->quizModel->getQuizStatistics($id),
            'questions'  => $this->questionsModel->getQuestionsByQuizId($id),
            'attempts'   => $this->quizModel->getQuizAttempts(10, 0, $id)
        ];

        $this->renderAdmin('quizzes/show', $data);
    }

    /**
     * Form Tambah Kuis Baru
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/quizzes.css?v={$v}");
        $this->addScript("js/admin/quiz-form.js?v={$v}");

        $categories = $this->categoriesModel->getAllCategories();
        $levels     = $this->quizModel->getAllLevels();
        $old        = $_SESSION['old_input'] ?? [];

        $selectedCategoryId = !empty($old['category_id']) ? (int)$old['category_id'] : null;

        $scopeQuizzes  = $selectedCategoryId ? $this->quizModel->getQuizzesInScope($selectedCategoryId) : [];
        $nextSortOrder = $selectedCategoryId ? $this->sortOrderService->getNextSortOrder('quizzes', ['category_id' => $selectedCategoryId]) : 1;

        $data = [
            'pageTitle'     => 'Tambah Kuis Baru - EMU Japan',
            'activeMenu'    => 'quizzes',
            'categories'    => $categories,
            'levels'        => $levels,
            'quiz'          => null,
            'scopeQuizzes'  => $scopeQuizzes,
            'nextSortOrder' => $nextSortOrder,
        ];

        $this->renderAdmin('quizzes/form', $data);
    }

    /**
     * Proses Simpan Kuis Baru + Bulk Questions (Manual & Excel Import)
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/quizzes/create');
            return;
        }

        $title           = trim($_POST['title'] ?? '');
        $categoryId      = (int) ($_POST['category_id'] ?? 0);
        $levelId         = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $description     = trim($_POST['description'] ?? '');
        $durationMinutes = (int) ($_POST['duration_minutes'] ?? 15);
        $targetOrder     = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : 1;
        $status          = isset($_POST['status']) ? (int) $_POST['status'] : ContentStatus::DRAFT;
        
        $rawQuestions    = $_POST['questions'] ?? [];
        $validQuestions  = [];

        if (empty($title) || $categoryId <= 0) {
            $_SESSION['flash_error'] = 'Judul kuis dan kategori wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/quizzes/create');
            return;
        }

        // 1. CEK PILIHAN IMPORT BERKAS EXCEL / CSV
        if (!empty($_FILES['excel_file']['tmp_name']) && is_uploaded_file($_FILES['excel_file']['tmp_name'])) {
            $validQuestions = $this->parseExcelFile($_FILES['excel_file']['tmp_name']);
        } 
        // 2. CEK INPUT SOAL MANUAL (FORM REPEATER)
        elseif (is_array($rawQuestions) && !empty($rawQuestions)) {
            foreach ($rawQuestions as $q) {
                $qText = trim($q['question'] ?? '');
                $optA  = trim($q['option_a'] ?? '');
                $optB  = trim($q['option_b'] ?? '');
                $optC  = trim($q['option_c'] ?? '');
                $optD  = trim($q['option_d'] ?? '');
                $ans   = strtoupper(trim($q['correct_answer'] ?? 'A'));

                if ($qText !== '' && $optA !== '' && $optB !== '') {
                    $validQuestions[] = [
                        'question'       => $qText,
                        'option_a'       => $optA,
                        'option_b'       => $optB,
                        'option_c'       => $optC,
                        'option_d'       => $optD,
                        'correct_answer' => in_array($ans, ['A', 'B', 'C', 'D'], true) ? $ans : 'A',
                        'explanation'    => trim($q['explanation'] ?? ''),
                    ];
                }
            }
        }

        $targetQuestions = count($validQuestions);

        // Jika status dipublikasikan tetapi tidak ada soal yang berhasil dibaca, batalkan
        if ($status === ContentStatus::PUBLISHED && $targetQuestions < 1) {
            $_SESSION['flash_error'] = 'Kuis tidak dapat dipublikasikan tanpa soal. Tambahkan soal manual atau unggah berkas Excel/CSV.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/quizzes/create');
            return;
        }

        $nextOrder = $this->sortOrderService->getNextSortOrder('quizzes', [
            'category_id' => $categoryId
        ]);

        $postData = [
            'category_id'          => $categoryId,
            'level_id'             => $levelId,
            'title'                => $title,
            'slug'                 => $this->slugify($title),
            'description'          => $description,
            'total_questions'      => !empty($_POST['target_questions']) ? (int)$_POST['target_questions'] : ($targetQuestions > 0 ? $targetQuestions : 20),
            'duration_minutes'     => $durationMinutes,
            'is_shuffle_questions' => isset($_POST['is_shuffle_questions']) ? (int)$_POST['is_shuffle_questions'] : 1,
            'is_shuffle_options'   => isset($_POST['is_shuffle_options']) ? (int)$_POST['is_shuffle_options'] : 1,
            'sort_order'           => $nextOrder,
            'status'               => $status,
        ];

        $newQuizId = $this->quizModel->createQuizWithQuestions($postData, $validQuestions);

        if ($newQuizId !== false && $newQuizId > 0) {
            if ($targetOrder !== $nextOrder) {
                $this->sortOrderService->move('quizzes', $newQuizId, $targetOrder, [
                    'category_id' => $categoryId
                ]);
            }

            unset($_SESSION['debug_db_error']);
            $_SESSION['flash_success'] = "Kuis berhasil dibuat beserta {$targetQuestions} pertanyaan!";
            $this->redirect('admin/quizzes');
        } else {
            $dbError = $_SESSION['debug_db_error'] ?? 'Terjadi kesalahan sistem saat menyimpan ke database.';
            unset($_SESSION['debug_db_error']);

            $_SESSION['flash_error'] = 'Gagal menyimpan data kuis: ' . $dbError;
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/quizzes/create');
        }
    }

    /**
     * Form Edit Kuis
     */
    public function edit(int $id): void
    {
        $quiz = $this->quizModel->getQuizById($id);
        if (!$quiz) {
            $_SESSION['flash_error'] = 'Kuis tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/quizzes.css?v={$v}");
        $this->addScript("js/admin/quiz-form.js?v={$v}");

        $categoryId   = (int) $quiz['category_id'];
        $scopeQuizzes = $this->quizModel->getQuizzesInScope($categoryId);

        $data = [
            'pageTitle'     => 'Edit Kuis: ' . htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu'    => 'quizzes',
            'quiz'          => $quiz,
            'categories'    => $this->categoriesModel->getAllCategories(),
            'levels'        => $this->quizModel->getAllLevels(),
            'scopeQuizzes'  => $scopeQuizzes,
            'nextSortOrder' => (int) $quiz['sort_order'],
        ];

        $this->renderAdmin('quizzes/form', $data);
    }

    /**
     * Proses Update Kuis
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/quizzes/{$id}/edit");
            return;
        }

        $quiz = $this->quizModel->getQuizById($id);
        if (!$quiz) {
            $_SESSION['flash_error'] = 'Kuis tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $title           = trim($_POST['title'] ?? '');
        $categoryId      = (int) ($_POST['category_id'] ?? 0);
        $levelId         = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $description     = trim($_POST['description'] ?? '');
        $durationMinutes = (int) ($_POST['duration_minutes'] ?? 15);
        $targetOrder     = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : (int) $quiz['sort_order'];
        $status          = isset($_POST['status']) ? (int) $_POST['status'] : ContentStatus::DRAFT;

        if (empty($title) || $categoryId <= 0) {
            $_SESSION['flash_error'] = 'Judul kuis dan kategori wajib diisi.';
            $this->redirect("admin/quizzes/{$id}/edit");
            return;
        }

        $actualQuestions = (int) ($quiz['actual_questions'] ?? 0);
        $targetQuestions = !empty($_POST['target_questions']) ? (int)$_POST['target_questions'] : (int) ($quiz['target_questions'] ?? $actualQuestions);

        if ($status === ContentStatus::PUBLISHED && $actualQuestions < 1) {
            $_SESSION['flash_error'] = "Kuis tidak dapat dipublikasikan karena belum memiliki soal. Tambahkan soal terlebih dahulu.";
            $this->redirect("admin/quizzes/{$id}/edit");
            return;
        }

        $slug = $this->slugify($title);

        $postData = [
            'category_id'          => $categoryId,
            'level_id'             => $levelId,
            'title'                => $title,
            'slug'                 => $slug,
            'description'          => $description,
            'total_questions'      => $targetQuestions,
            'duration_minutes'     => $durationMinutes,
            'is_shuffle_questions' => isset($_POST['is_shuffle_questions']) ? (int)$_POST['is_shuffle_questions'] : (int)($quiz['is_shuffle_questions'] ?? 1),
            'is_shuffle_options'   => isset($_POST['is_shuffle_options']) ? (int)$_POST['is_shuffle_options'] : (int)($quiz['is_shuffle_options'] ?? 1),
            'status'               => $status,
        ];

        $this->quizModel->updateQuiz($id, $postData);

        $this->sortOrderService->move('quizzes', $id, $targetOrder, [
            'category_id' => $categoryId
        ]);

        $_SESSION['flash_success'] = 'Kuis berhasil diperbarui.';
        $this->redirect('admin/quizzes');
    }

    /**
     * Hapus Kuis
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/quizzes');
            return;
        }

        $quiz = $this->quizModel->getQuizById($id);
        if (!$quiz) {
            $_SESSION['flash_error'] = 'Kuis tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $deleted = $this->sortOrderService->removeAndReorder('quizzes', $id, [
            'category_id' => (int) $quiz['category_id']
        ]);

        if ($deleted) {
            $_SESSION['flash_success'] = 'Kuis berhasil dihapus dan urutan telah dirapikan.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus kuis dari database.';
        }

        $this->redirect('admin/quizzes');
    }

    /**
     * API JSON Live Preview Scope Quizzes (AJAX)
     */
    public function getScopeQuizzesApi(): void
    {
        if (ob_get_length()) ob_clean();

        header('Content-Type: application/json; charset=utf-8');

        $categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: null;
        $quizzes    = [];

        if ($categoryId && $categoryId > 0) {
            $quizzes = $this->quizModel->getQuizzesInScope($categoryId);
        }

        echo json_encode([
            'status'  => 'success',
            'quizzes' => $quizzes,
            'total'   => count($quizzes)
        ]);
        exit;
    }

    /**
     * AJAX Endpoint: Toggle Setting Shuffle Questions / Options
     */
    public function toggleSetting(int $id): void
    {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        $rawInput = file_get_contents('php://input');
        $input    = json_decode($rawInput, true);

        $field    = $input['field'] ?? '';
        $value    = isset($input['value']) ? (int) $input['value'] : 0;

        $allowedFields = ['is_shuffle_questions', 'is_shuffle_options'];

        if (in_array($field, $allowedFields, true) && $id > 0) {
            $updated = $this->quizModel->updateToggleSetting($id, $field, $value);

            if ($updated) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Pengaturan kuis berhasil diperbarui'
                ]);
                exit;
            }
        }

        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal memperbarui pengaturan kuis'
        ]);
        exit;
    }

    /**
     * Helper Parser Berkas CSV / Excel
     */
    private function parseExcelFile(string $filepath): array
    {
        $questions = [];
        if (!file_exists($filepath) || !is_readable($filepath)) {
            return $questions;
        }

        // Cek ekstensi file yang diunggah
        $originalName = $_FILES['excel_file']['name'] ?? '';
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // Jika user mengunggah file .xlsx atau .xls, fgetcsv tidak bisa membaca file binary ZIP
        if ($ext === 'xlsx' || $ext === 'xls') {
            $_SESSION['flash_error'] = 'Format file .xlsx/.xls binary tidak didukung secara langsung. Silakan "Save As" file Excel Anda ke format CSV (.csv) lalu unggah kembali.';
            return $questions;
        }

        $handle = fopen($filepath, 'r');
        if (!$handle) {
            return $questions;
        }

        // Deteksi Delimiter (Koma ',' atau Titik Koma ';')
        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';

        // Baca Header Baris Pertama
        $header = fgetcsv($handle, 2000, $delimiter);
        if ($header && isset($header[0])) {
            // Hapus BOM UTF-8 jika file CSV diexport dari Microsoft Excel
            $header[0] = preg_replace('/\x{EF}\x{BB}\x{BF}/', '', $header[0]);
        }

        while (($row = fgetcsv($handle, 2000, $delimiter)) !== false) {
            if (empty($row) || count($row) < 2) continue;

            $qText = trim($row[0] ?? '');
            $optA  = trim($row[1] ?? '');
            $optB  = trim($row[2] ?? '');
            $optC  = trim($row[3] ?? '');
            $optD  = trim($row[4] ?? '');
            $ans   = strtoupper(trim($row[5] ?? 'A'));
            $expl  = trim($row[6] ?? '');

            if (!empty($qText) && !empty($optA)) {
                $questions[] = [
                    'question'       => $qText,
                    'option_a'       => $optA,
                    'option_b'       => $optB,
                    'option_c'       => $optC,
                    'option_d'       => $optD,
                    'correct_answer' => in_array($ans, ['A', 'B', 'C', 'D'], true) ? $ans : 'A',
                    'explanation'    => $expl,
                ];
            }
        }

        fclose($handle);
        return $questions;
    }

    private function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'quiz-' . time() : $text;
    }
}