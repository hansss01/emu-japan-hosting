<?php

namespace App\Models;

use Core\Model;
use PDO;
use PDOException;

class AuthModel extends Model
{
    protected string $table = 'users';

    // ==========================================
    // HELPER & SECURITY
    // ==========================================

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public function verifyPassword(string $password, string $hashedPassword): bool
    {
        return password_verify($password, $hashedPassword);
    }

    public function isEmailExist(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function isUsernameExist(string $username): bool
    {
        return $this->findByUsername($username) !== null;
    }

    public function isUsernameTakenByOther(string $username, int $currentUserId): bool
    {
        $sql = "SELECT id FROM users WHERE LOWER(username) = LOWER(:username) AND id != :id LIMIT 1";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':id'       => $currentUserId
        ]);
        return $stmt->fetch() !== false;
    }

    // ==========================================
    // FINDER METHODS (PDO)
    // ==========================================

    public function findById(int $id)
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findByEmail(string $email)
    {
        $sql = "SELECT * FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findByUsername(string $username)
    {
        $sql = "SELECT * FROM users WHERE LOWER(username) = LOWER(:username) LIMIT 1";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findByLogin(string $login)
    {
        $sql = "SELECT * FROM users 
                WHERE LOWER(email) = LOWER(:login1) OR LOWER(username) = LOWER(:login2) 
                LIMIT 1";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([
            ':login1' => $login,
            ':login2' => $login
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findByGoogleId(string $googleId)
    {
        $sql = "SELECT * FROM users WHERE google_id = :google_id LIMIT 1";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([':google_id' => $googleId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // ==========================================
    // AUTHENTICATION LOGIC (PDO)
    // ==========================================

    /**
     * Registrasi Pengguna Lokal Manual
     */
    public function register(array $data): array
    {
        $email    = trim($data['email']);
        $username = trim($data['username']);

        if ($this->isEmailExist($email)) {
            return ['status' => false, 'message' => 'EMAIL_EXISTS'];
        }

        if ($this->isUsernameExist($username)) {
            return ['status' => false, 'message' => 'USERNAME_EXISTS'];
        }

        $name         = trim($data['name']);
        $passwordHash = $this->hashPassword($data['password']);
        $avatar       = !empty($data['avatar']) ? $data['avatar'] : 'assets/images/avatar/avatar-1.png';
        $birthDate    = !empty($data['birth_date']) ? $data['birth_date'] : null;
        $levelId      = !empty($data['level_id']) ? (int)$data['level_id'] : 1; // Default JLPT N5 (1)
        $role         = 'user';
        $authProvider = 'local';

        $sql = "INSERT INTO users 
                (username, name, email, password, avatar, birth_date, level_id, role, google_id, auth_provider, last_login_at, created_at, updated_at) 
                VALUES (:username, :name, :email, :password, :avatar, :birth_date, :level_id, :role, NULL, :auth_provider, NULL, NOW(), NOW())";

        try {
            $stmt = self::$pdo->prepare($sql);

            $success = $stmt->execute([
                ':username'      => $username,
                ':name'          => $name,
                ':email'         => $email,
                ':password'      => $passwordHash,
                ':avatar'        => $avatar,
                ':birth_date'    => $birthDate,
                ':level_id'      => $levelId,
                ':role'          => $role,
                ':auth_provider' => $authProvider
            ]);

            if (!$success) {
                return ['status' => false, 'message' => 'INSERT_FAILED'];
            }

            $insertId = (int)self::$pdo->lastInsertId();

            return [
                'status'    => true,
                'message'   => 'SUCCESS',
                'insert_id' => $insertId
            ];

        } catch (PDOException $e) {
            // Tangani Entri Duplikat (MySQL error 1062 / SQLSTATE 23000)
            if ($e->getCode() === '23000' || strpos($e->getMessage(), '1062') !== false) {
                return ['status' => false, 'message' => 'DUPLICATE_ENTRY'];
            }
            throw $e;
        }
    }

    /**
     * Login Pengguna
     */
    public function login(string $login, string $password)
    {
        $user = $this->findByLogin($login);

        if (!$user) {
            return false;
        }

        if (!$this->verifyPassword($password, $user['password'])) {
            return false;
        }

        if ((isset($user['status']) && $user['status'] === 'blocked') || 
            (isset($user['is_blocked']) && (int)$user['is_blocked'] === 1)) {
            return 'blocked';
        }

        $this->updateLastLogin((int)$user['id']);

        return $user;
    }

    public function updateLastLogin(int $id): void
    {
        $sql = "UPDATE users SET last_login_at = NOW() WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function updateGoogleId(int $id, string $googleId): bool
    {
        $sql = "UPDATE users 
                SET google_id = :google_id, 
                    auth_provider = 'google', 
                    updated_at = NOW() 
                WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([
            ':google_id' => $googleId,
            ':id'        => $id
        ]);
    }

    public function findOrCreateGoogleUser(array $data)
    {
        return $this->saveGoogleUser($data);
    }

    /**
     * Registrasi / Otentikasi Pengguna via Google OAuth
     */
    public function saveGoogleUser(array $data)
    {
        $email    = $data['email'];
        $googleId = $data['google_id'];

        $userByGoogle = $this->findByGoogleId($googleId);
        if ($userByGoogle) {
            $this->updateLastLogin((int)$userByGoogle['id']);
            return $userByGoogle;
        }

        $existingUser = $this->findByEmail($email);
        if ($existingUser) {
            $this->updateGoogleId((int)$existingUser['id'], $googleId);
            $this->updateLastLogin((int)$existingUser['id']);
            return $this->findById((int)$existingUser['id']);
        }

        $name     = $data['name'] ?? null;
        $baseUser = $data['username'] ?? explode('@', $email)[0];
        $username = $baseUser;
        
        $counter = 1;
        while ($this->isUsernameExist($username)) {
            $username = $baseUser . $counter;
            $counter++;
        }

        $avatar         = !empty($data['avatar']) ? $data['avatar'] : 'assets/images/avatar/avatar-1.png';
        $randomPassword = $this->hashPassword(bin2hex(random_bytes(16)));
        $birthDate      = null;
        $levelId        = 1; // Default JLPT N5
        $role           = 'user';
        $authProvider   = 'google';

        $sql = "INSERT INTO users 
                (google_id, email, name, username, avatar, password, birth_date, level_id, role, auth_provider, last_login_at, created_at, updated_at) 
                VALUES (:google_id, :email, :name, :username, :avatar, :password, :birth_date, :level_id, :role, :auth_provider, NOW(), NOW(), NOW())";

        $stmt = self::$pdo->prepare($sql);
        $success = $stmt->execute([
            ':google_id'     => $googleId,
            ':email'         => $email,
            ':name'          => $name,
            ':username'      => $username,
            ':avatar'        => $avatar,
            ':password'      => $randomPassword,
            ':birth_date'    => $birthDate,
            ':level_id'      => $levelId,
            ':role'          => $role,
            ':auth_provider' => $authProvider
        ]);

        if ($success) {
            $newUserId = (int)self::$pdo->lastInsertId();
            return $this->findById($newUserId);
        }

        return false;
    }

    // ==========================================
    // PROFILE MANAGEMENT (PDO)
    // ==========================================

    public function updateProfile(int $userId, array $data): bool
    {
        $currentUser = $this->findById($userId);
        if (!$currentUser) {
            return false;
        }

        $name            = $data['name'] ?? $currentUser['name'];
        $username        = $data['username'] ?? $currentUser['username'];
        $avatar          = !empty($data['avatar']) ? $data['avatar'] : $currentUser['avatar'];
        $birthDate       = !empty($data['birth_date']) ? $data['birth_date'] : $currentUser['birth_date'];
        $selectedBadgeId = isset($data['selected_badge_id']) ? $data['selected_badge_id'] : ($currentUser['selected_badge_id'] ?? null);

        $sql = "UPDATE users 
                SET name              = :name, 
                    username          = :username, 
                    avatar            = :avatar, 
                    birth_date        = :birth_date, 
                    selected_badge_id = :badge_id, 
                    updated_at        = NOW() 
                WHERE id = :id";
        
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([
            ':name'       => $name,
            ':username'   => $username,
            ':avatar'     => $avatar,
            ':birth_date' => $birthDate,
            ':badge_id'   => $selectedBadgeId,
            ':id'         => $userId
        ]);
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        $hashedPassword = $this->hashPassword($newPassword);

        $sql = "UPDATE users SET password = :password, updated_at = NOW() WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([
            ':password' => $hashedPassword,
            ':id'        => $userId
        ]);
    }

    public function deleteAccount(int $userId): bool
    {
        try {
            $sqlProgress = "DELETE FROM user_learning_progress WHERE user_id = :user_id";
            $stmtProgress = self::$pdo->prepare($sqlProgress);
            $stmtProgress->execute([':user_id' => $userId]);
        } catch (\Throwable $e) {}

        try {
            $sqlAchieve = "DELETE FROM user_achievements WHERE user_id = :user_id";
            $stmtAchieve = self::$pdo->prepare($sqlAchieve);
            $stmtAchieve->execute([':user_id' => $userId]);
        } catch (\Throwable $e) {}

        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([':id' => $userId]);
    }
}