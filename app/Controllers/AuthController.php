<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\AuthModel;
use Google\Client as GoogleClient;
use Google\Service\Oauth2 as GoogleOauth2;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Controllers/AuthController.php
 * Deskripsi   : Controller Autentikasi (Login, Register, OAuth Google, Logout)
 * ============================================================
 */
class AuthController extends Controller
{
    private AuthModel $authModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->authModel = new AuthModel();
    }

    /*
    |--------------------------------------------------------------------------
    | GOOGLE CLIENT CONFIGURATION
    |--------------------------------------------------------------------------
    */

    private function getGoogleClient(): GoogleClient
    {
        $client = new GoogleClient();

        $client->setClientId(GOOGLE_CLIENT_ID);
        $client->setClientSecret(GOOGLE_CLIENT_SECRET);
        $client->setRedirectUri(GOOGLE_REDIRECT_URI);

        $client->addScope('email');
        $client->addScope('profile');

        return $client;
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN (GET & POST)
    |--------------------------------------------------------------------------
    */

    /**
     * Tampilkan Halaman Login (GET /login)
     */
    public function index(): void
    {
        if (function_exists('isLoggedIn') && isLoggedIn()) {
            $user = currentUser();
            if (($user['role'] ?? '') === 'admin') {
                redirect('admin');
            } else {
                redirect('dashboard');
            }
        }

        $v = time();
        $this->addStyle("css/pages/auth/auth.css?v={$v}");
        $this->addScript("js/pages/auth/login.js?v={$v}");

        $data = [
            'pageTitle' => 'Masuk - EMU Japan',
            'error'     => $_SESSION['error'] ?? null,
            'success'   => $_SESSION['success'] ?? null,
        ];

        unset($_SESSION['error'], $_SESSION['success']);

        $this->render('auth/login', $data);
    }

    /**
     * Proses Form Submit Login (POST /login)
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }

        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login === '' || $password === '') {
            $_SESSION['error'] = 'Email/Username dan Password wajib diisi.';
            redirect('login');
        }

        $result = $this->authModel->login($login, $password);

        if ($result === false) {
            $_SESSION['error'] = 'Email/Username atau Password salah.';
            redirect('login');
        }

        if ($result === 'blocked') {
            $_SESSION['error'] = 'Akun Anda sedang diblokir.';
            redirect('login');
        }

        // Set Sesi Root
        $_SESSION['user_id']  = $result['id'];
        $_SESSION['username'] = $result['username'];
        $_SESSION['name']     = $result['name'];
        $_SESSION['email']    = $result['email'] ?? '';
        $_SESSION['role']     = $result['role'] ?? 'user';
        $_SESSION['avatar']   = $result['avatar'] ?? 'avatar-1.png';
        $_SESSION['level_id'] = $result['level_id'] ?? 1;

        // Set Sesi Nested 'user' (Memastikan helper currentUser() terisi)
        $_SESSION['user'] = [
            'id'       => $result['id'],
            'username' => $result['username'],
            'name'     => $result['name'],
            'email'    => $result['email'] ?? '',
            'role'     => $result['role'] ?? 'user',
            'avatar'   => $result['avatar'] ?? 'avatar-1.png',
            'level_id' => $result['level_id'] ?? 1
        ];

        if ($_SESSION['role'] === 'admin') {
            redirect('admin');
        } else {
            redirect('dashboard');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER (GET & POST)
    |--------------------------------------------------------------------------
    */

    /**
     * Tampilkan Halaman Register (GET /register)
     */
    public function showRegister(): void
    {
        if (function_exists('isLoggedIn') && isLoggedIn()) {
            $user = currentUser();
            if (($user['role'] ?? '') === 'admin') {
                redirect('admin');
            } else {
                redirect('dashboard');
            }
        }

        $v = time();
        $this->addStyle("css/pages/auth/auth.css?v={$v}");
        $this->addScript("js/pages/auth/register.js?v={$v}");

        $data = [
            'pageTitle' => 'Daftar - EMU Japan',
            'error'     => $_SESSION['error'] ?? null,
            'success'   => $_SESSION['success'] ?? null,
        ];

        unset($_SESSION['error'], $_SESSION['success']);

        $this->render('auth/register', $data);
    }

    /**
     * Proses Form Submit Register (POST /register)
     */
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('register');
        }

        $name      = trim($_POST['name'] ?? '');
        $username  = trim($_POST['username'] ?? '');
        $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password  = $_POST['password'] ?? '';
        $confirm   = $_POST['confirm_password'] ?? '';
        $birthDate = trim($_POST['birth_date'] ?? '');
        
        $levelId   = 1;

        if (!$name || !$username || !$email || $password === '' || $confirm === '') {
            $_SESSION['error'] = 'Semua kolom wajib diisi dengan format yang benar.';
            redirect('register');
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Konfirmasi kata sandi tidak cocok.';
            redirect('register');
        }

        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Kata sandi minimal harus 8 karakter.';
            redirect('register');
        }

        $data = [
            'name'       => $name,
            'username'   => $username,
            'email'      => $email,
            'password'   => $password,
            'avatar'     => 'avatar-1.png',
            'birth_date' => !empty($birthDate) ? $birthDate : null,
            'level_id'   => $levelId
        ];

        try {
            $result = $this->authModel->register($data);

            if (!$result['status']) {
                switch ($result['message'] ?? '') {
                    case 'EMAIL_EXISTS':
                        $_SESSION['error'] = 'Email sudah digunakan. Silakan gunakan email lain.';
                        break;
                    case 'USERNAME_EXISTS':
                        $_SESSION['error'] = 'Username sudah digunakan. Silakan pilih username lain.';
                        break;
                    case 'DUPLICATE_ENTRY':
                        $_SESSION['error'] = 'Email atau username sudah digunakan.';
                        break;
                    default:
                        $_SESSION['error'] = 'Gagal mendaftar. Silakan coba lagi.';
                }
                redirect('register');
            }

            $_SESSION['success'] = 'Registrasi berhasil. Silakan login menggunakan akun Anda.';
            redirect('login');

        } catch (\Throwable $e) {
            error_log('[AUTH REGISTER] ' . $e->getMessage());
            $_SESSION['error'] = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            redirect('register');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GOOGLE OAUTH
    |--------------------------------------------------------------------------
    */

    public function redirectToGoogle(): void
    {
        $client = $this->getGoogleClient();
        $authUrl = $client->createAuthUrl();

        header('Location: ' . $authUrl);
        exit;
    }

    public function handleGoogleCallback(): void
    {
        if (!isset($_GET['code']) || empty($_GET['code'])) {
            $_SESSION['error'] = 'Kode otorisasi dari Google tidak ditemukan.';
            redirect('login');
        }

        try {
            $client = $this->getGoogleClient();
            $token  = $client->fetchAccessTokenWithAuthCode($_GET['code']);

            if (isset($token['error'])) {
                echo '<div style="background: red; color: white; padding: 20px; font-family: monospace; font-size: 16px;">';
                echo 'ERROR GOOGLE OAUTH: ' . htmlspecialchars($token['error']) . '<br>';
                if (isset($token['error_description'])) {
                    echo 'DESKRIPSI: ' . htmlspecialchars($token['error_description']);
                }
                echo '</div>';
                exit;
            }

            if (!isset($token['access_token'])) {
                echo '<div style="background: red; color: white; padding: 20px;">Access Token tidak ada dalam respon Google!</div>';
                exit;
            }

            $client->setAccessToken($token['access_token']);

            $googleService = new GoogleOauth2($client);
            $googleUser    = $googleService->userinfo->get();

            $email    = $googleUser->getEmail();
            $name     = $googleUser->getName();
            $googleId = $googleUser->getId();
            $avatar   = $googleUser->getPicture();

            $user = $this->authModel->saveGoogleUser([
                'email'     => $email,
                'name'      => $name,
                'google_id' => $googleId,
                'avatar'    => $avatar
            ]);

            if (!$user) {
                $_SESSION['error'] = 'Gagal menyimpan atau memuat data pengguna dari database.';
                redirect('login');
            }

            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'] ?? explode('@', $email)[0];
            $_SESSION['name']     = $user['name'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'] ?? 'user';
            $_SESSION['avatar']   = $user['avatar'] ?? 'avatar-1.png';
            $_SESSION['level_id'] = $user['level_id'] ?? 1;

            $_SESSION['user'] = [
                'id'       => $user['id'],
                'username' => $user['username'] ?? explode('@', $email)[0],
                'name'     => $user['name'],
                'email'    => $user['email'],
                'role'     => $user['role'] ?? 'user',
                'avatar'   => $user['avatar'] ?? 'avatar-1.png',
                'level_id' => $user['level_id'] ?? 1
            ];

            if ($_SESSION['role'] === 'admin') {
                redirect('admin');
            } else {
                redirect('dashboard');
            }

        } catch (\Throwable $e) {
            error_log('[GOOGLE EXCEPTION] ' . $e->getMessage());
            echo '<div style="background: darkred; color: white; padding: 20px; font-family: monospace;">EXCEPTION: ' . htmlspecialchars($e->getMessage()) . '</div>';
            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT & DEBUG
    |--------------------------------------------------------------------------
    */

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_unset();
        session_destroy();

        redirect('login');
    }

    public function testAuth(): void
    {
        echo '<pre style="
            background:#111;
            color:#00ff00;
            padding:30px;
            font-family:monospace;
            font-size:16px;
        ">';

        echo "=== AUTH CONTROLLER HOSTING ===\n\n";

        echo "FILE:\n";
        echo __FILE__ . "\n\n";

        echo "PHP VERSION:\n";
        echo PHP_VERSION . "\n\n";

        echo "GOOGLE_CLIENT_ID:\n";
        echo defined('GOOGLE_CLIENT_ID')
            ? GOOGLE_CLIENT_ID
            : 'NOT DEFINED';

        echo "\n\nGOOGLE_CLIENT_SECRET:\n";
        echo defined('GOOGLE_CLIENT_SECRET')
            ? 'DEFINED (' . strlen(GOOGLE_CLIENT_SECRET) . ' chars)'
            : 'NOT DEFINED';

        echo "\n\nGOOGLE_REDIRECT_URI:\n";
        echo defined('GOOGLE_REDIRECT_URI')
            ? GOOGLE_REDIRECT_URI
            : 'NOT DEFINED';

        echo "\n\nTIME:\n";
        echo date('Y-m-d H:i:s');

        echo "\n\n=== END DEBUG ===";

        echo '</pre>';

        exit;
    }
}