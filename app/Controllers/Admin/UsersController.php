<?php

namespace App\Controllers\Admin;

use App\Models\Admin\UsersModel;

class UsersController extends AdminBaseController
{
    private UsersModel $usersModel;

    public function __construct()
    {
        parent::__construct();
        $this->usersModel = new UsersModel();
    }

    /**
     * Halaman Utama User Management (KPI + Filter + Tabel Paginasi)
     */
    public function index(): void
    {
        // 1. Filter Periode Hari (Strict Allowed Values)
        $allowedDays = [1, 7, 30, 365];
        $rawDays = filter_input(INPUT_GET, 'days', FILTER_VALIDATE_INT);
        $selectedDays = in_array($rawDays, $allowedDays, true) ? $rawDays : 30;

        $filters = [
            'search'   => filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW) ?? '',
            'level_id' => filter_input(INPUT_GET, 'level_id', FILTER_VALIDATE_INT) ?: null,
            'role'     => filter_input(INPUT_GET, 'role', FILTER_UNSAFE_RAW) ?? '',
            'days'     => $selectedDays,
            'sort'     => filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? 'desc',
        ];

        $page = (int) (filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
        $perPage = 10;

        // 2. Fetch Data dari UsersModel
        $kpi = $this->usersModel->getUserKpiSummary($selectedDays);
        $paginatedData = $this->usersModel->getUsersPaginated($filters, $page, $perPage);
        $levels = $this->usersModel->getAllLevels();

// Assets Setup dengan Cache Buster untuk CSS & JS User Management
$v = time();
$this->addStyle("css/admin/users.css?v={$v}");
$this->addScript("js/admin/admin.js?v={$v}");
$this->addScript("js/admin/admin-sidebar.js?v={$v}");
$this->addScript("js/admin/users.js?v={$v}"); // Script Live Search & Interaktivitas Users

        // 3. Data Binding untuk Orchestrator View
        $data = [
            'pageTitle'    => 'Manajemen Pengguna - EMU Japan',
            'activeMenu'   => 'users',
            'kpi'          => $kpi,
            'users'        => $paginatedData['data'],
            'pagination'   => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'      => $filters,
            'levels'       => $levels,
            'selectedDays' => $selectedDays,
        ];

        $this->renderAdmin('users/index', $data);
    }

    /**
     * Halaman Detail User & Activity Summary
     */
    public function show(int $id): void
    {
        $user = $this->usersModel->getUserById($id);

        if (!$user) {
            $_SESSION['flash_error'] = 'Pengguna tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $activity = $this->usersModel->getUserActivitySummary($id);

        $v = time();
        $this->addStyle("css/admin/users.css?v={$v}");

        $data = [
            'pageTitle'  => 'Detail Pengguna - ' . htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'),
            'activeMenu' => 'users',
            'user'       => $user,
            'activity'   => $activity,
        ];

        $this->renderAdmin('users/detail', $data);
    }

    /**
     * Form Tambah User Baru
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/users.css?v={$v}");

        $data = [
            'pageTitle'  => 'Tambah Pengguna Baru - EMU Japan',
            'activeMenu' => 'users',
            'levels'     => $this->usersModel->getAllLevels(),
            'user'       => null, // Mode Create
        ];

        $this->renderAdmin('users/form', $data);
    }

    /**
     * Proses Simpan Data User Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $postData = [
            'name'       => trim($_POST['name'] ?? ''),
            'username'   => trim($_POST['username'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'password'   => $_POST['password'] ?? '',
            'role'       => $_POST['role'] ?? 'user',
            'level_id'   => !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null,
            'age'        => !empty($_POST['age']) ? (int) $_POST['age'] : null,
            'birth_date' => !empty($_POST['birth_date']) ? $_POST['birth_date'] : null,
            'avatar'     => trim($_POST['avatar'] ?? ''),
        ];

        // Validasi Dasar
        if (empty($postData['name']) || empty($postData['username']) || empty($postData['email']) || empty($postData['password'])) {
            $_SESSION['flash_error'] = 'Nama, Username, Email, dan Password wajib diisi.';
            $_SESSION['old_input'] = $postData;
            header('Location: ' . BASE_URL . 'admin/users/create');
            exit;
        }

        // Cek Keunikan Email & Username
        if ($this->usersModel->isEmailExists($postData['email'])) {
            $_SESSION['flash_error'] = 'Email sudah terdaftar di sistem.';
            $_SESSION['old_input'] = $postData;
            header('Location: ' . BASE_URL . 'admin/users/create');
            exit;
        }

        if ($this->usersModel->isUsernameExists($postData['username'])) {
            $_SESSION['flash_error'] = 'Username sudah digunakan.';
            $_SESSION['old_input'] = $postData;
            header('Location: ' . BASE_URL . 'admin/users/create');
            exit;
        }

        if ($this->usersModel->createUser($postData)) {
            $_SESSION['flash_success'] = 'Pengguna berhasil ditambahkan.';
            header('Location: ' . BASE_URL . 'admin/users');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan data pengguna ke database.';
            header('Location: ' . BASE_URL . 'admin/users/create');
        }
        exit;
    }

    /**
     * Form Edit User
     */
    public function edit(int $id): void
    {
        $user = $this->usersModel->getUserById($id);

        if (!$user) {
            $_SESSION['flash_error'] = 'Pengguna tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $v = time();
        $this->addStyle("css/admin/users.css?v={$v}");

        $data = [
            'pageTitle'  => 'Edit Pengguna - ' . htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'),
            'activeMenu' => 'users',
            'levels'     => $this->usersModel->getAllLevels(),
            'user'       => $user, // Mode Edit
        ];

        $this->renderAdmin('users/form', $data);
    }

    /**
     * Proses Update Data User (Privasi Dilindungi: Hanya Update Level, Role, & Reset Password)
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $user = $this->usersModel->getUserById($id);
        if (!$user) {
            $_SESSION['flash_error'] = 'Pengguna tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        // Hanya menangkap data yang menjadi otoritas Admin
        $postData = [
            'role'     => $_POST['role'] ?? 'user',
            'level_id' => !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null,
            'password' => $_POST['password'] ?? '', // Reset password opsional
        ];

        if ($this->usersModel->updateUser($id, $postData)) {
            $_SESSION['flash_success'] = 'Pengaturan akun pengguna berhasil diperbarui.';
            header('Location: ' . BASE_URL . 'admin/users');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui data pengguna.';
            header("Location: " . BASE_URL . "admin/users/{$id}/edit");
        }
        exit;
    }

    /**
     * Proses Hapus User
     */
    public function delete(int $id): void
    {
        $user = $this->usersModel->getUserById($id);

        if (!$user) {
            $_SESSION['flash_error'] = 'Pengguna tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        if ($this->usersModel->deleteUser($id)) {
            $_SESSION['flash_success'] = 'Pengguna berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus pengguna dari database.';
        }

        header('Location: ' . BASE_URL . 'admin/users');
        exit;
    }
}