<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\ProfileModel;

/**
 * ============================================================
 * EMU Japan Web
 * File         : app/Controllers/ProfileController.php
 * Deskripsi    : Controller Pengelolaan Profil, Password, & Akun User
 * Arsitektur   : MVC Clean - Tanpa Direct Query & Tanpa Badges
 * ============================================================
 */
class ProfileController extends Controller
{
    private ProfileModel $profileModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Inisialisasi ProfileModel
        $this->profileModel = new ProfileModel();
    }

    /**
     * Helper internal untuk memproteksi halaman (Must be logged in)
     * 
     * @return int User ID yang sedang login
     */
    private function requireAuth(): int
    {
        $userId = $_SESSION['user_id'] 
            ?? $_SESSION['user']['id'] 
            ?? $_SESSION['id'] 
            ?? null;

        if (!$userId || (int)$userId <= 0) {
            $_SESSION['error'] = 'Silakan login terlebih dahulu untuk mengakses profil Anda.';
            
            if (method_exists($this, 'redirect')) {
                $this->redirect('login');
            } else if (function_exists('redirect')) {
                redirect('login');
            } else {
                header('Location: ' . (defined('BASE_URL') ? BASE_URL : '') . '/login');
            }
            exit;
        }

        return (int)$userId;
    }

    /**
     * 1. Halaman Utama Profil
     * GET /profile
     */
    public function index(): void
    {
        $userId = $this->requireAuth();
        
        // 1. Ambil Data Profil Utama (users LEFT JOIN levels)
        $profile = $this->profileModel->getProfileData($userId);

        if (!is_array($profile)) {
            $profile = [];
        }

        // 2. Kalkulasi Usia Dinamis dari birth_date
        $profile['age'] = null;
        if (!empty($profile['birth_date']) && $profile['birth_date'] !== '0000-00-00') {
            try {
                $dob = new \DateTime($profile['birth_date']);
                $now = new \DateTime();
                $profile['age'] = $now->diff($dob)->y;
            } catch (\Throwable $e) {
                $profile['age'] = null;
            }
        }

        // 3. Ambil Statistik Progres Belajar
        $stats = $this->profileModel->getProgressStats($userId);

        // 4. Ambil Achievements yang Sudah Unlocked
        $achievements = $this->profileModel->getUserUnlockedAchievements($userId);

        // Standard Asset Enqueueing
        $v = time();
        $this->addStyle("css/pages/profile/profile.css?v={$v}");
        $this->addScript("js/pages/profile/profile.js?v={$v}");

        // Render View profile/index
        $this->render('profile/index', [
            'pageTitle'    => 'Profil Saya - EMU Japan',
            'profile'      => $profile,
            'stats'        => $stats,
            'achievements' => $achievements
        ]);
    }

    /**
     * 2. Halaman Edit Profil
     * GET /profile/edit
     */
    public function edit(): void
    {
        $userId  = $this->requireAuth();
        $profile = $this->profileModel->getProfileData($userId);

        if (!is_array($profile)) {
            $profile = [];
        }

        $v = time();
        $this->addStyle("css/pages/profile/profile.css?v={$v}");
        $this->addScript("js/pages/profile/profile.js?v={$v}");

        // Render View profile/edit
        $this->render('profile/edit', [
            'pageTitle' => 'Edit Profil - EMU Japan',
            'profile'   => $profile
        ]);
    }

    /**
     * 3. Process Update Profil
     * POST /profile/update
     */
    public function update(): void
    {
        $userId = $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profile');
            return;
        }

        $currentUser = $this->profileModel->getProfileData($userId);

        // Input Sanitization
        $name           = trim($_POST['name'] ?? '');
        $username       = trim($_POST['username'] ?? '');
        $birthDate      = trim($_POST['birth_date'] ?? '');
        $selectedAvatar = trim($_POST['avatar'] ?? '');

        // Validasi Bidang Wajib
        if (empty($name) || empty($username)) {
            $_SESSION['error'] = 'Nama lengkap dan username tidak boleh kosong.';
            $this->redirect('profile/edit');
            return;
        }

        // Validasi Username Unique (Kecuali User Sendiri)
        if ($this->profileModel->isUsernameTaken($username, $userId)) {
            $_SESSION['error'] = 'Username "' . htmlspecialchars($username) . '" sudah digunakan.';
            $this->redirect('profile/edit');
            return;
        }

        // Validasi & Formating Tanggal Lahir
        if (empty($birthDate)) {
            $birthDate = null;
        }

        // Handling Avatar
        $avatarPath = $currentUser['avatar'] ?? $_SESSION['avatar'] ?? 'avatar-1.png';
        if (!empty($selectedAvatar)) {
            $filename = basename($selectedAvatar);
            if (preg_match('/^avatar-(?:[1-9]|1[0-2])\.png$/i', $filename)) {
                $avatarPath = $filename;
            }
        }

        // Simpan Perubahan ke Database via Model
        $updated = $this->profileModel->updateProfile($userId, [
            'name'       => $name,
            'username'   => $username,
            'birth_date' => $birthDate,
            'avatar'     => $avatarPath
        ]);

        if ($updated) {
            // Update Session Data Pengguna Realtime
            $_SESSION['name']     = $name;
            $_SESSION['username'] = $username;
            $_SESSION['avatar']   = $avatarPath;

            if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
                $_SESSION['user']['name']     = $name;
                $_SESSION['user']['username'] = $username;
                $_SESSION['user']['avatar']   = $avatarPath;
            }

            $_SESSION['success'] = 'Profil Anda berhasil diperbarui!';
            $this->redirect('profile');
        } else {
            $_SESSION['error'] = 'Gagal memperbarui profil. Silakan coba lagi.';
            $this->redirect('profile/edit');
        }
    }

    /**
     * 4. Process Change Password
     * POST /profile/password
     */
    public function updatePassword(): void
    {
        $userId = $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profile');
            return;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validasi Input Kosong
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = 'Semua bidang password harus diisi.';
            $this->redirect('profile/edit');
            return;
        }

        // Validasi Konfirmasi Match
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = 'Konfirmasi password baru tidak cocok.';
            $this->redirect('profile/edit');
            return;
        }

        // Validasi Panjang Password
        if (strlen($newPassword) < 6) {
            $_SESSION['error'] = 'Password baru minimal harus 6 karakter.';
            $this->redirect('profile/edit');
            return;
        }

        // Verifikasi Password Saat Ini
        $hashInDb = $this->profileModel->getPasswordHash($userId);
        if (!$hashInDb || !password_verify($currentPassword, $hashInDb)) {
            $_SESSION['error'] = 'Password saat ini tidak sesuai.';
            $this->redirect('profile/edit');
            return;
        }

        // Hash Password Baru dan Simpan
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        if ($this->profileModel->updatePassword($userId, $newHash)) {
            $_SESSION['success'] = 'Password Anda berhasil diperbarui!';
            $this->redirect('profile');
        } else {
            $_SESSION['error'] = 'Gagal memperbarui password.';
            $this->redirect('profile/edit');
        }
    }

    /**
     * 5. Process Delete Account
     * POST /profile/delete
     */
    public function deleteAccount(): void
    {
        $userId = $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profile');
            return;
        }

        $confirmText = trim($_POST['confirm_delete'] ?? '');

        // Teks Konfirmasi Keamanan
        if (strtoupper($confirmText) !== 'HAPUS') {
            $_SESSION['error'] = 'Teks konfirmasi salah. Ketik "HAPUS" untuk melanjutkan.';
            $this->redirect('profile/edit');
            return;
        }

        // Eksekusi Hapus Akun
        if ($this->profileModel->deleteAccount($userId)) {
            session_unset();
            session_destroy();
            session_start();

            $_SESSION['success'] = 'Akun Anda telah berhasil dihapus secara permanen.';
            $this->redirect('login');
        } else {
            $_SESSION['error'] = 'Gagal menghapus akun.';
            $this->redirect('profile');
        }
    }
}