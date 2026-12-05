<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/Model.php
 * Deskripsi   : Base Model Induk untuk seluruh Model
 * ============================================================
 */

abstract class Model
{
    protected mysqli $db;

    public function __construct()
    {
        global $conn;

        if (!$conn) {
            die("Koneksi database (\$conn) tidak ditemukan. Periksa config/database.php");
        }

        $this->db = $conn;
    }

    /**
     * Helper internal untuk menjalankan query murni
     */
    protected function query(string $sql)
    {
        return mysqli_query($this->db, $sql);
    }

    /**
     * Helper internal untuk mengambil banyak baris data
     */
    protected function fetchAll($result): array
    {
        if (!$result) return [];
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    /**
     * Helper internal untuk mengambil 1 baris data
     */
    protected function fetchOne($result): ?array
    {
        if (!$result) return null;
        return mysqli_fetch_assoc($result) ?: null;
    }

    /**
     * Helper internal untuk sanitasi string (Mencegah SQL Injection)
     */
    protected function escape(string $value): string
    {
        return mysqli_real_escape_string($this->db, trim($value));
    }
}