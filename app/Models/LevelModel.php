<?php

namespace App\Models;

use Core\Model;

class LevelModel extends Model
{
    /* ============================================================
        METHOD STANDAR UTAMA (Dibutuhkan AdminController / Admin Panel)
    ============================================================ */

    /**
     * Hitung total seluruh level (Admin Dashboard)
     */
    public function count(): int
    {
        $result = $this->db->query("SELECT COUNT(*) AS total FROM levels");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Ambil semua data level (Urut berdasarkan sort_order)
     */
    public function all(): array
    {
        $result = $this->db->query("
            SELECT *
            FROM levels
            ORDER BY sort_order ASC, id ASC
        ");
        return $result ? $this->fetchAll($result) : [];
    }

    /**
     * Ambil level terbaru (Admin Dashboard)
     */
    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM levels
            ORDER BY id DESC
            LIMIT ?
        ");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchAll($result);
    }

    /**
     * Cari 1 Level berdasarkan ID (Prepared Statement)
     */
    public function find($id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM levels
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchOne($result);
    }

    /**
     * Tambah Level Baru (Admin CRUD)
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO levels (name, slug, description, sort_order, status, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");

        $name        = $data['name'] ?? '';
        $slug        = $data['slug'] ?? '';
        $description = $data['description'] ?? '';
        $sort_order  = (int)($data['sort_order'] ?? 1);
        $status      = (int)($data['status'] ?? 1);

        $stmt->bind_param("sssii", $name, $slug, $description, $sort_order, $status);
        return $stmt->execute();
    }

    /**
     * Update Level (Admin CRUD)
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE levels
            SET
                name = ?,
                slug = ?,
                description = ?,
                sort_order = ?,
                status = ?
            WHERE id = ?
        ");

        $name        = $data['name'] ?? '';
        $slug        = $data['slug'] ?? '';
        $description = $data['description'] ?? '';
        $sort_order  = (int)($data['sort_order'] ?? 1);
        $status      = (int)($data['status'] ?? 1);

        $stmt->bind_param("sssiii", $name, $slug, $description, $sort_order, $status, $id);
        return $stmt->execute();
    }

    /**
     * Hapus Level (Admin CRUD)
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM levels WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    /* ============================================================
        METHOD PUBLIK / COMPATIBILITY
    ============================================================ */

    /**
     * Alias untuk mengambil semua level yang aktif saja (Front-end)
     */
    public function getAll(): array
    {
        $result = $this->db->query("
            SELECT *
            FROM levels
            WHERE status = 1
            ORDER BY sort_order ASC
        ");
        return $result ? $this->fetchAll($result) : [];
    }

    /**
     * Cari Level berdasarkan Slug
     */
    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM levels
            WHERE slug = ? AND status = 1
            LIMIT 1
        ");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchOne($result);
    }
}