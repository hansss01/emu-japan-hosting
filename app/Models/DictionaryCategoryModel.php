<?php

namespace App\Models;

use Core\Model;
use App\Constants\ContentStatus;

class DictionaryCategoryModel extends Model
{
    /**
     * Mengambil seluruh kategori (Pola konsisten seperti QuizModel::all)
     */
    public function all(): array
    {
        $sql = "
            SELECT *
            FROM dictionary_categories
            ORDER BY sort_order ASC, name ASC
        ";

        $result = $this->query($sql);
        return $result ? $this->fetchAll($result) : [];
    }

    /**
     * Mengambil seluruh kategori aktif / Published (User Front-end)
     */
    public function getAll(): array
    {
        $publishedStatus = ContentStatus::PUBLISHED; // 1

        $stmt = $this->db->prepare("
            SELECT *
            FROM dictionary_categories
            WHERE status = ?
            ORDER BY sort_order ASC, name ASC
        ");
        $stmt->bind_param("i", $publishedStatus);
        $stmt->execute();

        return $this->fetchAll($stmt->get_result());
    }

    /**
     * Mengambil seluruh kategori (termasuk draft/inactive untuk Admin Panel)
     */
    public function getAllAdmin(): array
    {
        return $this->all();
    }

    /**
     * Mencari kategori berdasarkan ID
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM dictionary_categories
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $this->fetchOne($stmt->get_result());
    }

    /**
     * Mengambil kategori berdasarkan nama
     */
    public function findByName(string $name): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM dictionary_categories
            WHERE name = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $name);
        $stmt->execute();

        return $this->fetchOne($stmt->get_result());
    }

    /**
     * Menambah kategori baru (Admin)
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO dictionary_categories
            (name, description, sort_order, status)
            VALUES (?, ?, ?, ?)
        ");

        $name        = $data['name'] ?? '';
        $description = $data['description'] ?? null;
        $sortOrder   = (int)($data['sort_order'] ?? 1);
        $status      = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "ssii",
            $name,
            $description,
            $sortOrder,
            $status
        );

        return $stmt->execute();
    }

    /**
     * Memperbarui data kategori (Admin)
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE dictionary_categories
            SET
                name = ?,
                description = ?,
                sort_order = ?,
                status = ?,
                updated_at = NOW()
            WHERE id = ?
        ");

        $name        = $data['name'] ?? '';
        $description = $data['description'] ?? null;
        $sortOrder   = (int)($data['sort_order'] ?? 1);
        $status      = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "ssiii",
            $name,
            $description,
            $sortOrder,
            $status,
            $id
        );

        return $stmt->execute();
    }

    /**
     * Menghapus kategori berdasarkan ID (Admin)
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM dictionary_categories
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}