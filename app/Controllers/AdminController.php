<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Controllers/AdminController.php
 * Deskripsi   : Controller Utama Panel Admin
 * ============================================================
 */

use Core\Controller;
use App\Models\UserModel;
use App\Models\LevelModel;
use App\Models\MaterialModel;
use App\Models\QuizModel;
use App\Models\DictionaryModel;
use App\Models\FlashcardModel;
use App\Models\MaterialCategoryModel;
use App\Models\DictionaryCategoryModel;
use App\Models\QuizQuestionModel;

class AdminController extends Controller
{
    /**
     * Guard: Proteksi seluruh endpoint di Admin Controller
     */
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            http_response_code(404);
            $this->render('errors/404', [], 'app');
            exit;
        }
    }

    private function buildUrl(string $path): string
    {
        return function_exists('url') ? url($path) : BASE_URL . ltrim($path, '/');
    }

    /* =====================================================================
     * DASHBOARD ADMIN
     * ================================================================== */

    public function dashboard()
    {
        $userModel       = $this->model('UserModel');
        $levelModel      = $this->model('LevelModel');
        $materialModel   = $this->model('MaterialModel');
        $quizModel       = $this->model('QuizModel');
        $dictionaryModel = $this->model('DictionaryModel');
        $flashcardModel  = $this->model('FlashcardModel');

        // Opsional: Cek jika QuizAttemptModel tersedia
        $totalQuizAttempts  = 0;
        $recentQuizAttempts = [];
        if (file_exists(ROOT_PATH . '/app/Models/QuizAttemptModel.php')) {
            $quizAttemptModel   = $this->model('QuizAttemptModel');
            $totalQuizAttempts  = method_exists($quizAttemptModel, 'count') ? $quizAttemptModel->count() : 0;
            $recentQuizAttempts = method_exists($quizAttemptModel, 'recent') ? $quizAttemptModel->recent(5) : [];
        }

        $data = [
            'title'              => 'Dashboard Admin',
            'pageScript'         => 'dashboard',
            'lastUpdated'        => date('d M Y, H:i'),
            'totalUsers'         => method_exists($userModel, 'count') ? $userModel->count() : 0,
            'totalMaterials'     => method_exists($materialModel, 'count') ? $materialModel->count() : 0,
            'totalQuizzes'       => method_exists($quizModel, 'count') ? $quizModel->count() : 0,
            'totalQuizAttempt'   => $totalQuizAttempts,
            'totalDictionary'    => method_exists($dictionaryModel, 'count') ? $dictionaryModel->count() : 0,
            'totalFlashcards'    => method_exists($flashcardModel, 'count') ? $flashcardModel->count() : 0,
            'totalLevels'        => method_exists($levelModel, 'count') ? $levelModel->count() : 0,
            'recentUsers'        => method_exists($userModel, 'recent') ? $userModel->recent(5) : [],
            'recentQuizAttempts' => $recentQuizAttempts,
            'recentActivities'   => [],
        ];

        $this->addStyle('css/pages/admin/dashboard.css');
        $this->render('admin/dashboard', $data);
    }

    /* =====================================================================
     * MANAJEMEN USERS
     * ================================================================== */

    public function users()
    {
        $userModel = $this->model('UserModel');

        $data = [
            'title' => 'Manajemen Users',
            'users' => method_exists($userModel, 'all') ? $userModel->all() : [],
        ];

        $this->render('admin/users/index', $data);
    }

    public function createUser()
    {
        $data = ['title' => 'Tambah User'];
        $this->render('admin/users/create', $data);
    }

    public function storeUser()
    {
        $userModel = $this->model('UserModel');

        $userModel->create([
            'username' => trim($_POST['username'] ?? ''),
            'name'     => trim($_POST['name'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
            'level_id' => !empty($_POST['level_id']) ? (int)$_POST['level_id'] : null,
            'role'     => $_POST['role'] ?? 'user',
        ]);

        $_SESSION['flash_success'] = "User berhasil ditambahkan.";
        $this->redirect($this->buildUrl('admin/users'));
    }

    public function editUser($id)
    {
        $userModel = $this->model('UserModel');

        $data = [
            'title' => 'Edit User',
            'user'  => $userModel->find($id),
        ];

        $this->render('admin/users/edit', $data);
    }

    public function updateUser($id)
    {
        $userModel = $this->model('UserModel');

        $payload = [
            'username' => trim($_POST['username'] ?? ''),
            'name'     => trim($_POST['name'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'level_id' => !empty($_POST['level_id']) ? (int)$_POST['level_id'] : null,
            'role'     => $_POST['role'] ?? 'user',
        ];

        if (!empty($_POST['password'])) {
            $payload['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $userModel->update($id, $payload);

        $_SESSION['flash_success'] = "Data user berhasil diperbarui.";
        $this->redirect($this->buildUrl('admin/users'));
    }

    public function deleteUser($id)
    {
        $userModel = $this->model('UserModel');
        $userModel->delete($id);

        $_SESSION['flash_success'] = "User berhasil dihapus.";
        $this->redirect($this->buildUrl('admin/users'));
    }

    /* =====================================================================
     * MANAJEMEN LEVELS
     * ================================================================== */

    public function levels()
    {
        $levelModel = $this->model('LevelModel');

        $data = [
            'title'  => 'Manajemen Levels',
            'levels' => method_exists($levelModel, 'all') ? $levelModel->all() : [],
        ];

        $this->render('admin/levels/index', $data);
    }

    /* =====================================================================
     * KATEGORI KOSAKATA (DICTIONARY CATEGORIES)
     * ================================================================== */

    public function dictionaryCategories()
    {
        $categoryModel = $this->model('DictionaryCategoryModel');

        $data = [
            'title'      => 'Kategori Kosakata',
            'categories' => method_exists($categoryModel, 'all') ? $categoryModel->all() : [],
        ];

        $this->render('admin/dictionary-categories/index', $data);
    }

    /* =====================================================================
     * KOSAKATA (DICTIONARY)
     * ================================================================== */

    public function dictionary()
    {
        $dictionaryModel = $this->model('DictionaryModel');

        $data = [
            'title' => 'Manajemen Kosakata',
            'words' => method_exists($dictionaryModel, 'all') ? $dictionaryModel->all() : [],
        ];

        $this->render('admin/dictionary/index', $data);
    }

    /* =====================================================================
     * KATEGORI MATERI (MATERIAL CATEGORIES)
     * ================================================================== */

    public function materialCategories()
    {
        $categoryModel = $this->model('MaterialCategoryModel');

        $data = [
            'title'      => 'Kategori Materi',
            'categories' => method_exists($categoryModel, 'all') ? $categoryModel->all() : [],
        ];

        $this->render('admin/material-categories/index', $data);
    }

    /* =====================================================================
     * MATERI (MATERIALS)
     * ================================================================== */

    public function materials()
    {
        $materialModel = $this->model('MaterialModel');

        $data = [
            'title'     => 'Manajemen Materi',
            'materials' => method_exists($materialModel, 'all') ? $materialModel->all() : [],
        ];

        $this->render('admin/materials/index', $data);
    }

    /* =====================================================================
     * KUIS (QUIZ)
     * ================================================================== */

    public function quiz()
    {
        $quizModel = $this->model('QuizModel');

        $data = [
            'title'   => 'Manajemen Kuis',
            'quizzes' => method_exists($quizModel, 'all') ? $quizModel->all() : [],
        ];

        $this->render('admin/quiz/index', $data);
    }

    /* =====================================================================
     * SOAL KUIS (QUESTIONS)
     * ================================================================== */

    public function questions()
    {
        $questionModel = $this->model('QuizQuestionModel');

        $data = [
            'title'     => 'Soal Kuis',
            'questions' => method_exists($questionModel, 'all') ? $questionModel->all() : [],
        ];

        $this->render('admin/questions/index', $data);
    }

    /* =====================================================================
     * FLASHCARDS
     * ================================================================== */

    public function flashcards()
    {
        $flashcardModel = $this->model('FlashcardModel');

        $data = [
            'title'      => 'Manajemen Flashcard',
            'flashcards' => method_exists($flashcardModel, 'all') ? $flashcardModel->all() : [],
        ];

        $this->render('admin/flashcards/index', $data);
    }

    /* =====================================================================
     * PERCAKAPAN (CONVERSATIONS)
     * ================================================================== */

    public function conversations()
    {
        $data = [
            'title' => 'Manajemen Percakapan',
        ];

        $this->render('admin/conversations/index', $data);
    }

    /* =====================================================================
     * PENGATURAN (SETTINGS)
     * ================================================================== */

    public function settings()
    {
        $data = [
            'title' => 'Pengaturan Aplikasi',
        ];

        $this->render('admin/settings/index', $data);
    }
}