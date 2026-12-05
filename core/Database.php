<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    /**
     * Private constructor untuk mencegah instansiasi langsung dari luar (Singleton Pattern)
     */
    private function __construct() {}

    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}

    /**
     * Mengembalikan satu-satunya instance koneksi PDO
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            // Sesuaikan kredensial koneksi database Anda di sini
            $host     = $_ENV['DB_HOST'] ?? '127.0.0.1';
            $dbname   = $_ENV['DB_NAME'] ?? 'emu_japan';
            $username = $_ENV['DB_USER'] ?? 'root';
            $password = $_ENV['DB_PASS'] ?? '';
            $charset  = 'utf8mb4';

            $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $username, $password, $options);
            } catch (PDOException $e) {
                // Hentikan eksekusi dan tampilkan pesan error jika koneksi gagal
                die("Koneksi Database Gagal: " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}