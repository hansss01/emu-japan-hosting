<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : functions.php
 * Deskripsi   : Global Helper Functions
 * Author      : Raihan
 * Version     : 1.1.0 (MVC Public Refactor)
 * ============================================================
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/database.php';

/* ============================================================
   SECURITY
============================================================ */

/**
 * Membersihkan input pengguna
 */
if (!function_exists('sanitize')) {
    function sanitize($data)
    {
        global $conn;

        return htmlspecialchars(
            mysqli_real_escape_string($conn, trim($data)),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

/**
 * Escape output HTML
 */
if (!function_exists('e')) {
    function e($text)
    {
        return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
    }
}


/* ============================================================
   URL HELPER
============================================================ */

/* ============================================================
   URL HELPER
============================================================ */

if (!function_exists('asset')) {
    function asset(string $path = ''): string
    {
        // Menghasilkan: http://localhost:8080/emu-japan/public/assets/path-file
        return rtrim(BASE_URL, '/') . '/public/assets/' . ltrim($path, '/');
    }
}

/**
 * Redirect
 */
if (!function_exists('redirect')) {
    function redirect($url)
    {
        header("Location: " . BASE_URL . ltrim($url, '/'));
        exit;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return BASE_URL . ltrim($path, '/');
    }
}


/* ============================================================
   AUTH
============================================================ */

/**
 * Cek login (Mendukung format session lama dan baru)
 */
if (!function_exists('isLoggedIn')) {
    function isLoggedIn(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Cek struktur session lama
        if (isset($_SESSION['user']['is_login']) && $_SESSION['user']['is_login'] === true) {
            return true;
        }

        // Cek struktur session baru
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}

/**
 * Cek admin
 */
if (!function_exists('isAdmin')) {
    function isAdmin(): bool
    {
        if (!isLoggedIn()) {
            return false;
        }

        $user = currentUser();
        return ($user['role'] ?? '') === 'admin';
    }
}

/**
 * User Data Helper
 * Mengambil data user aktif tanpa merusak struktur Session lama atau baru
 */
if (!function_exists('currentUser')) {
    function currentUser(): ?array
    {
        if (!isLoggedIn()) {
            return null;
        }

        // 1. Jika $_SESSION['user'] ada, berupa array, DAN TIDAK KOSONG
        if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
            if (!isset($_SESSION['user']['id']) && isset($_SESSION['user']['user_id'])) {
                $_SESSION['user']['id'] = $_SESSION['user']['user_id'];
            }
            return $_SESSION['user'];
        }

        // 2. Fallback: Jika $_SESSION['user'] kosong tapi ada $_SESSION['user_id']
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            return [
                'id'       => $_SESSION['user_id'],
                'username' => $_SESSION['username'] ?? '',
                'name'     => $_SESSION['user_name'] ?? $_SESSION['name'] ?? 'Pengguna',
                'email'    => $_SESSION['email'] ?? '',
                'role'     => $_SESSION['role'] ?? 'user'
            ];
        }

        return null;
    }
}


/* ============================================================
   PATH HELPER (Disesuaikan dengan Struktur View Baru app/Views)
============================================================ */

if (!function_exists('root')) {
    function root($path = '')
    {
        return ROOT_PATH . '/' . ltrim($path, '/');
    }
}

if (!function_exists('component')) {
    function component($path = '')
    {
        return root('app/Views/partials/components/' . ltrim($path, '/'));
    }
}

if (!function_exists('partial')) {
    function partial($path = '')
    {
        return root('app/Views/partials/' . ltrim($path, '/'));
    }
}

if (!function_exists('layout')) {
    function layout($path = '')
    {
        return root('app/Views/layouts/' . ltrim($path, '/'));
    }
}

if (!function_exists('viewPath')) {
    function viewPath($path = '')
    {
        return root('app/Views/' . ltrim($path, '/'));
    }
}
if (!function_exists('get_avatar_url')) {
    function get_avatar_url(?string $avatar = null): string
    {
        $baseUrl = rtrim(BASE_URL, '/');

        // 1. Jika kosong / null, gunakan avatar default
        if (empty($avatar)) {
            return $baseUrl . '/public/assets/images/avatar/avatar-1.png';
        }

        // 2. Jika sudah berupa URL eksternal lengkap (misal Google Auth)
        if (str_contains($avatar, '://')) {
            return $avatar;
        }

        $clean = ltrim($avatar, '/');

        // 3. Jika hanya berisi nama file (contoh: "avatar-10.png" atau "avatar-5.png")
        if (!str_contains($clean, '/')) {
            return $baseUrl . '/public/assets/images/avatar/' . $clean;
        }

        // 4. Jika menyertakan path relatif
        $clean = str_replace('public/', '', $clean);
        return $baseUrl . '/public/' . ltrim($clean, '/');
    }
}


/* ============================================================
LOAD MODEL & VIEWS
============================================================ */

if (!function_exists('model')) {
    function model(string $name)
    {
        static $models = [];

        if (isset($models[$name])) {
            return $models[$name];
        }

        $baseModel = ROOT_PATH . '/app/Models/Model.php';
        $modelFile = ROOT_PATH . '/app/Models/' . $name . '.php';

        if (file_exists($baseModel)) {
            require_once $baseModel;
        }

        if (!file_exists($modelFile)) {
            die("Model '{$name}' tidak ditemukan di: " . $modelFile);
        }

        require_once $modelFile;

        // Susun nama class lengkap dengan namespace-nya
        $namespacedClass = "\\App\\Models\\" . $name;

        // 1. Cek dengan namespace standar
        if (class_exists($namespacedClass)) {
            $models[$name] = new $namespacedClass();
            return $models[$name];
        }

        // 2. Fallback cek class tanpa namespace (jika ada model lama)
        if (class_exists($name)) {
            $models[$name] = new $name();
            return $models[$name];
        }

        die("Class <code>{$namespacedClass}</code> (atau <code>{$name}</code>) tidak ditemukan di dalam file model.");
    }
}


/* ============================================================
   UI HELPERS
============================================================ */

if (!function_exists('renderBreadcrumb')) {
    function renderBreadcrumb(array $items = []): void
    {
        if (empty($items)) return;

        echo '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
        foreach ($items as $title => $link) {
            if ($link) {
                echo '<li class="breadcrumb-item"><a href="' . e($link) . '">' . e($title) . '</a></li>';
            } else {
                echo '<li class="breadcrumb-item active" aria-current="page">' . e($title) . '</li>';
            }
        }
        echo '</ol></nav>';
    }
}

if (!function_exists('scoreBadgeClass')) {
    function scoreBadgeClass(int $score): string
    {
        if ($score >= 100) return 'score-blue';
        if ($score >= 80)  return 'score-green';
        if ($score >= 70)  return 'score-yellow';
        if ($score >= 60)  return 'score-orange';
        return 'score-red';
    }
}