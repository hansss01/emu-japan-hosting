<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/UserModel.php
 * Deskripsi   : Model Data Pengguna (MySQLi Native)
 * ============================================================
 */

namespace App\Models;

use Core\Model;

class UserModel extends Model
{
    /**
     * Ambil semua data user beserta nama levelnya
     */
    public function all(): array
    {
        $query = "SELECT u.*, l.name AS level_name 
                  FROM users u 
                  LEFT JOIN levels l ON u.level_id = l.id 
                  ORDER BY u.id DESC";
        $result = $this->db->query($query);
        return $result ? $this->fetchAll($result) : [];
    }

    /**
     * Cari user berdasarkan ID
     */
    public function find($id): ?array
    {
        $idInt = (int)$id;
        $stmt = $this->db->prepare("SELECT u.*, l.name AS level_name FROM users u LEFT JOIN levels l ON u.level_id = l.id WHERE u.id = ? LIMIT 1");
        $stmt->bind_param("i", $idInt);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchOne($result);
    }

    /**
     * Cari user berdasarkan Email (untuk Auth & Security)
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT u.*, l.name AS level_name FROM users u LEFT JOIN levels l ON u.level_id = l.id WHERE u.email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchOne($result);
    }

    /**
     * Cari user berdasarkan Username (untuk Auth)
     */
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT u.*, l.name AS level_name FROM users u LEFT JOIN levels l ON u.level_id = l.id WHERE u.username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchOne($result);
    }

    /**
     * Cari user berdasarkan Google ID (OAuth)
     */
    public function findByGoogleId(string $googleId): ?array
    {
        $stmt = $this->db->prepare("SELECT u.*, l.name AS level_name FROM users u LEFT JOIN levels l ON u.level_id = l.id WHERE u.google_id = ? LIMIT 1");
        $stmt->bind_param("s", $googleId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchOne($result);
    }

    /**
     * Tambah User Baru
     */
    public function create(array $data): bool
    {
        $query = "INSERT INTO users (name, username, email, password, avatar, age, birth_date, level_id, role, google_id, auth_provider, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($query);

        $name         = $data['name'] ?? '';
        $username     = $data['username'] ?? '';
        $email        = $data['email'] ?? '';
        $password     = $data['password'] ?? '';
        $avatar       = $data['avatar'] ?? 'avatar-1.png';
        $age          = isset($data['age']) && $data['age'] !== '' ? (int)$data['age'] : null;
        $birthDate    = !empty($data['birth_date']) ? $data['birth_date'] : null;
        $levelId      = isset($data['level_id']) && $data['level_id'] !== '' ? (int)$data['level_id'] : null;
        $role         = $data['role'] ?? 'user';
        $googleId     = $data['google_id'] ?? null;
        $authProvider = $data['auth_provider'] ?? 'local';

        $stmt->bind_param(
            "sssssisisss",
            $name,
            $username,
            $email,
            $password,
            $avatar,
            $age,
            $birthDate,
            $levelId,
            $role,
            $googleId,
            $authProvider
        );

        return $stmt->execute();
    }

    /**
     * Update Data User (Profil & Admin Update)
     */
    public function update($id, array $data): bool
    {
        $idInt = (int)$id;

        // Ambil data user lama untuk fallback
        $currentUser = $this->find($idInt);
        if (!$currentUser) return false;

        $name       = $data['name'] ?? $currentUser['name'];
        $username   = $data['username'] ?? $currentUser['username'];
        $email      = $data['email'] ?? $currentUser['email'];
        $avatar     = $data['avatar'] ?? $currentUser['avatar'];
        $age        = isset($data['age']) && $data['age'] !== '' ? (int)$data['age'] : null;
        $birthDate  = !empty($data['birth_date']) ? $data['birth_date'] : null;
        $levelId    = isset($data['level_id']) && $data['level_id'] !== '' ? (int)$data['level_id'] : $currentUser['level_id'];
        $role       = $data['role'] ?? $currentUser['role'];

        $query = "UPDATE users SET 
                    name = ?, 
                    username = ?, 
                    email = ?, 
                    avatar = ?, 
                    age = ?, 
                    birth_date = ?, 
                    level_id = ?, 
                    role = ? 
                  WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "ssssisisi",
            $name,
            $username,
            $email,
            $avatar,
            $age,
            $birthDate,
            $levelId,
            $role,
            $idInt
        );

        return $stmt->execute();
    }

    /**
     * Update Password User
     */
    public function updatePassword($id, string $newHashPassword): bool
    {
        $idInt = (int)$id;
        $stmt  = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $newHashPassword, $idInt);
        return $stmt->execute();
    }

    /**
     * Hapus User
     */
    public function delete($id): bool
    {
        $idInt = (int)$id;
        $stmt  = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $idInt);
        return $stmt->execute();
    }

    /**
     * Hitung total user (untuk Widget Stat Admin)
     */
    public function count(): int
    {
        $result = $this->db->query("SELECT COUNT(*) AS total FROM users");
        $row    = $result ? $result->fetch_assoc() : [];
        return (int)($row['total'] ?? 0);
    }

    /**
     * Ambil user pendaftar terbaru (untuk Dashboard Admin)
     */
    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare("SELECT u.*, l.name AS level_name FROM users u LEFT JOIN levels l ON u.level_id = l.id ORDER BY u.id DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->fetchAll($result);
    }

    /**
     * Update Waktu Login Terakhir
     */
    public function updateLastLogin($id): bool
    {
        $idInt = (int)$id;
        $stmt  = $this->db->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $idInt);
        return $stmt->execute();
    }
}