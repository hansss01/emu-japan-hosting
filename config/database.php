<?php

require_once __DIR__ . '/config.php';

// Deteksi otomatis environment lokal vs hosting
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
    // KREDENSIAL LOKAL (XAMPP / Laragon Default)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'emu_japan'); // Ubah jika nama database lokal Anda berbeda
    define('DB_USER', 'root');
    define('DB_PASS', '');          // Kosongkan jika pakai XAMPP default
    define('DB_PORT', 3306);
} else {
    // KREDENSIAL HOSTING (Rumahweb)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'emur3484_emu_japan');
    define('DB_USER', 'emur3484_emu');
    define('DB_PASS', 'xianying13A@');
    define('DB_PORT', 3306);
}

$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT
);

if ($conn->connect_error) {
    die("Koneksi database gagal : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");