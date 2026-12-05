<?php

namespace Core;

use PDO;
use PDOException;
use mysqli;

/**
 * EMU Japan - Core Base Model (Hybrid Standard)
 * Lokasi: core/Model.php
 * * Mampu melayani query PDO (Modern) sekaligus method legacy (mysqli)
 * selama masa migrasi bertahap.
 */
abstract class Model
{
    /** @var PDO|null Connection PDO utama */
    protected static ?PDO $pdo = null;

    /** @var mysqli|null Connection MySQLi legacy */
    protected ?mysqli $db = null;

    public function __construct()
    {
        // 1. Inisialisasi PDO (Modern Standard)
        if (self::$pdo === null) {
            self::$pdo = self::initPDOConnection();
        }

        // 2. Inisialisasi Fallback MySQLi untuk Model Legacy
        global $conn;
        if ($conn instanceof mysqli) {
            $this->db = $conn;
        }
    }

    /**
     * Inisialisasi Koneksi PDO (Singleton)
     */
    private static function initPDOConnection(): ?PDO
    {
        // Menggunakan \ untuk memastikan pencarian konstanta di Global Namespace
        $host    = defined('\DB_HOST') ? \DB_HOST : 'localhost';
        $dbname  = defined('\DB_NAME') ? \DB_NAME : 'emu_japan';
        $user    = defined('\DB_USER') ? \DB_USER : 'root';
        $pass    = defined('\DB_PASS') ? \DB_PASS : '';
        $charset = defined('\DB_CHARSET') ? \DB_CHARSET : 'utf8mb4';

        $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // Jika koneksi PDO gagal, abaikan dulu agar mysqli bisa coba jalan
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | METHOD MODERN (PDO / PREPARED STATEMENTS) - RECOMMENDED
    |--------------------------------------------------------------------------
    */

    /**
     * Eksekusi Query Prepared Statement dengan PDO
     */
    protected function queryPDO(string $sql, array $params = []): \PDOStatement
    {
        if (!self::$pdo) {
            throw new \Exception("Koneksi PDO belum terkonfigurasi dengan benar.");
        }
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Eksekusi Query CUD menggunakan PDO
     *
     * Digunakan untuk:
     * - INSERT
     * - UPDATE
     * - DELETE
     */
    protected function executePDO(string $sql, array $params = []): bool
    {
        if (!self::$pdo) {
            throw new \Exception("Koneksi PDO belum terkonfigurasi dengan benar.");
        }
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Fetch Banyak Baris (PDO)
     */
    protected function fetchAllPDO(string $sql, array $params = []): array
    {
        return $this->queryPDO($sql, $params)->fetchAll();
    }

    /**
     * Fetch Satu Baris (PDO)
     */
    protected function fetchPDO(string $sql, array $params = []): array|false
    {
        return $this->queryPDO($sql, $params)->fetch();
    }

    /*
    |--------------------------------------------------------------------------
    | METHOD LEGACY (MYSQLI HELPER) - UNTUK COMPATIBILITY MODEL LAMA
    |--------------------------------------------------------------------------
    */

    /**
     * Helper internal untuk menjalankan query murni (MySQLi)
     */
    protected function query(string $sql)
    {
        if ($this->db) {
            return mysqli_query($this->db, $sql);
        }
        // Fallback jika dipanggil via PDO murni
        return $this->queryPDO($sql);
    }

    /**
     * Helper internal untuk mengambil banyak baris data (MySQLi / PDO)
     */
    protected function fetchAll($resultOrSql, array $params = []): array
    {
        // Jika input berupa String SQL -> Eksekusi via PDO
        if (is_string($resultOrSql)) {
            return $this->fetchAllPDO($resultOrSql, $params);
        }

        // Jika input berupa resource result MySQLi
        if (!$resultOrSql) return [];
        return mysqli_fetch_all($resultOrSql, MYSQLI_ASSOC);
    }

    /**
     * Helper internal untuk mengambil 1 baris data (MySQLi)
     */
    protected function fetchOne($result): ?array
    {
        if (!$result) return null;
        return mysqli_fetch_assoc($result) ?: null;
    }

    /**
     * Helper internal untuk sanitasi string (MySQLi)
     */
    protected function escape(string $value): string
    {
        if ($this->db) {
            return mysqli_real_escape_string($this->db, trim($value));
        }
        return addslashes(trim($value));
    }
    /**
     * Ambil Last Insert ID dari PDO Connection
     */
    protected function getLastInsertId(): int
    {
        if (!self::$pdo) {
            throw new \Exception("Koneksi PDO belum terkonfigurasi dengan benar.");
        }
        return (int) self::$pdo->lastInsertId();
    }
}

// Alias Global agar Model lama tanpa namespace (class X extends Model) tetap tidak error
if (!class_exists('Model')) {
    class_alias(Model::class, 'Model');
}