<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/MaterialModel.php
 * Deskripsi   : Model Data Materi Pembelajaran Sisi User & Admin (MySQLi Native)
 * System      : EMU Japan Design System v2.3
 * ============================================================
 */

namespace App\Models;

use Core\Model;
use App\Constants\ContentStatus;

class MaterialModel extends Model
{
    /* ============================================================
        METHOD STANDAR UTAMA (Dibutuhkan AdminController / Base)
    ============================================================ */

    public function count(): int
    {
        $result =$this->db->query("SELECT COUNT(*) AS total FROM materials");
        if (!$result) {
            return 0;
        }
        $row =$result->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    public function find(int $id): ?array
    {
        $stmt =$this->db->prepare("
            SELECT 
                m.*, 
                mc.name AS category_name, 
                mc.slug AS category_slug, 
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            INNER JOIN levels l ON l.id = m.level_id
            WHERE m.id = ?
            LIMIT 1
        ");

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);$stmt->execute();
        $result =$stmt->get_result();

        return $this->fetchOne($result) ?: null;
    }

    public function create(array $data): bool
    {
        $stmt =$this->db->prepare("
            INSERT INTO materials (
                category_id, level_id, title, slug, description, content, 
                content_type, file_path, sort_order, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if (!$stmt) {
            return false;
        }

        $categoryId  = (int)$data['category_id'];
        $levelId     = (int)($data['level_id'] ?? 1);
        $title       =$data['title'];
        $slug        =$data['slug'];
        $description =$data['description'] ?? null;
        $content     =$data['content'] ?? null;
        $contentType =$data['content_type'] ?? 'text';
        $filePath    =$data['file_path'] ?? null;
        $sortOrder   = (int)($data['sort_order'] ?? 0);
        $status      = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "iissssssii",
            $categoryId,$levelId, $title,$slug, $description,$content,
            $contentType,$filePath, $sortOrder,$status
        );

        return $stmt->execute();
    }

    public function update(int $id, array$data): bool
    {
        $stmt =$this->db->prepare("
            UPDATE materials 
            SET category_id = ?, 
                level_id = ?, 
                title = ?, 
                slug = ?, 
                description = ?, 
                content = ?, 
                content_type = ?, 
                file_path = ?, 
                sort_order = ?, 
                status = ?
            WHERE id = ?
        ");

        if (!$stmt) {
            return false;
        }

        $categoryId  = (int)$data['category_id'];
        $levelId     = (int)($data['level_id'] ?? 1);
        $title       =$data['title'];
        $slug        =$data['slug'];
        $description =$data['description'] ?? null;
        $content     =$data['content'] ?? null;
        $contentType =$data['content_type'] ?? 'text';
        $filePath    =$data['file_path'] ?? null;
        $sortOrder   = (int)($data['sort_order'] ?? 0);
        $status      = (int)($data['status'] ?? ContentStatus::PUBLISHED);

        $stmt->bind_param(
            "iissssssiii",
            $categoryId, $levelId,$title, $slug,$description, $content,$contentType, $filePath,$sortOrder, $status,$id
        );

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt =$this->db->prepare("DELETE FROM materials WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


    /* ============================================================
        METHOD PUBLIK / LEARNING MODULE (FRONTEND)
    ============================================================ */

    public function getAll(): array
    {
        $publishedStatus = ContentStatus::PUBLISHED;
        
        $stmt =$this->db->prepare("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug,
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            INNER JOIN levels l ON l.id = m.level_id
            WHERE m.status = ? AND mc.status = ? AND l.status = ?
            ORDER BY l.sort_order ASC, mc.sort_order ASC, m.sort_order ASC, m.id ASC
        ");

        $stmt->bind_param("iii", $publishedStatus,$publishedStatus, $publishedStatus);$stmt->execute();

        return $this->fetchAll($stmt->get_result());
    }

    public function getByCategory(int $categoryId): array
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        $stmt =$this->db->prepare("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug,
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            INNER JOIN levels l ON l.id = m.level_id
            WHERE m.category_id = ? AND m.status = ? AND mc.status = ? AND l.status = ?
            ORDER BY m.sort_order ASC, m.id ASC
        ");

        $stmt->bind_param("iiii", $categoryId, $publishedStatus,$publishedStatus, $publishedStatus);$stmt->execute();
        return $this->fetchAll($stmt->get_result());
    }

    public function getPublishedMaterialsByCategoryId(int $categoryId): array
    {
        return $this->getByCategory($categoryId);
    }

    public function findBySlug(string $slug): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        $stmt =$this->db->prepare("
            SELECT 
                m.*, 
                mc.name AS category_name, 
                mc.slug AS category_slug, 
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            INNER JOIN levels l ON l.id = m.level_id
            WHERE m.slug = ? AND m.status = ? AND mc.status = ?
            LIMIT 1
        ");

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("sii", $slug,$publishedStatus, $publishedStatus);$stmt->execute();
        $result =$stmt->get_result();

        return $this->fetchOne($result) ?: null;
    }

    public function getBySlugOrId(string|int $slugOrId, ?int $userId = null): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        if (is_numeric($slugOrId)) {
            $stmt =$this->db->prepare("
                SELECT m.*, mc.name AS category_name, mc.slug AS category_slug 
                FROM materials m
                INNER JOIN material_categories mc ON mc.id = m.category_id
                WHERE m.id = ? AND m.status = ? AND mc.status = ?
                LIMIT 1
            ");
            $id = (int)$slugOrId;
            $stmt->bind_param("iii", $id, $publishedStatus,$publishedStatus);
        } else {
            $stmt =$this->db->prepare("
                SELECT m.*, mc.name AS category_name, mc.slug AS category_slug 
                FROM materials m
                INNER JOIN material_categories mc ON mc.id = m.category_id
                WHERE m.slug = ? AND m.status = ? AND mc.status = ?
                LIMIT 1
            ");
            $stmt->bind_param("sii", $slugOrId, $publishedStatus,$publishedStatus);
        }

        if (!$stmt) {
            return null;
        }

        $stmt->execute();
        return $this->fetchOne($stmt->get_result());
    }

    public function countByCategory(int $categoryId): int
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        $stmt =$this->db->prepare("
            SELECT COUNT(*) AS total
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            WHERE m.category_id = ? AND m.status = ? AND mc.status = ?
        ");

        $stmt->bind_param("iii", $categoryId,$publishedStatus, $publishedStatus);$stmt->execute();
        $result =$stmt->get_result()->fetch_assoc();
        return (int)($result['total'] ?? 0);
    }

    public function total(): int
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        $stmt =$this->db->prepare("
            SELECT COUNT(*) AS total
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            WHERE m.status = ? AND mc.status = ?
        ");

        $stmt->bind_param("ii", $publishedStatus, $publishedStatus);$stmt->execute();
        $result =$stmt->get_result()->fetch_assoc();
        return (int)($result['total'] ?? 0);
    }

    public function getPrevious(int $categoryId, int$sortOrder): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        $stmt =$this->db->prepare("
            SELECT m.*, mc.name AS category_name, mc.slug AS category_slug
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            WHERE m.category_id = ? AND m.sort_order < ? AND m.status = ? AND mc.status = ?
            ORDER BY m.sort_order DESC, m.id DESC
            LIMIT 1
        ");

        $stmt->bind_param("iiii", $categoryId, $sortOrder,$publishedStatus, $publishedStatus);$stmt->execute();
        return $this->fetchOne($stmt->get_result());
    }

    public function getNext(int $categoryId, int$sortOrder): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        $stmt =$this->db->prepare("
            SELECT m.*, mc.name AS category_name, mc.slug AS category_slug
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            WHERE m.category_id = ? AND m.sort_order > ? AND m.status = ? AND mc.status = ?
            ORDER BY m.sort_order ASC, m.id ASC
            LIMIT 1
        ");

        $stmt->bind_param("iiii", $categoryId,$sortOrder, $publishedStatus,$publishedStatus);
        $stmt->execute();$nextMaterial = $this->fetchOne($stmt->get_result());

        if (!$nextMaterial) {
            $stmt =$this->db->prepare("
                SELECT m.*, mc.name AS category_name, mc.slug AS category_slug
                FROM materials m
                INNER JOIN material_categories mc ON mc.id = m.category_id
                WHERE mc.sort_order > (
                    SELECT sort_order FROM material_categories WHERE id = ? LIMIT 1
                )
                AND m.status = ? AND mc.status = ?
                ORDER BY mc.sort_order ASC, m.sort_order ASC, m.id ASC
                LIMIT 1
            ");

            $stmt->bind_param("iii", $categoryId, $publishedStatus,$publishedStatus);
            $stmt->execute();$nextMaterial = $this->fetchOne($stmt->get_result());
        }

        return $nextMaterial;
    }

    public function getOverallProgress(?int $userId = null): array
    {
        $module = 'material';$publishedStatus = ContentStatus::PUBLISHED;

        $stmtTotal =$this->db->prepare("
            SELECT COUNT(*) AS total
            FROM materials m
            INNER JOIN material_categories mc ON mc.id = m.category_id
            WHERE m.status = ? AND mc.status = ?
        ");
        $stmtTotal->bind_param("ii", $publishedStatus, $publishedStatus);$stmtTotal->execute();
        $total = (int)($stmtTotal->get_result()->fetch_assoc()['total'] ?? 0);

        if (!$userId) {
            return ['total' => $total, 'completed' => 0, 'percentage' => 0];
        }

        $stmtCompleted =$this->db->prepare("
            SELECT COUNT(DISTINCT ulp.item_id) AS completed
            FROM user_learning_progress ulp
            INNER JOIN materials m ON m.id = ulp.item_id
            INNER JOIN material_categories mc ON mc.id = m.category_id
            WHERE ulp.user_id = ? AND ulp.module = ? AND ulp.is_completed = 1 AND m.status = ? AND mc.status = ?
        ");

        $stmtCompleted->bind_param("isii", $userId, $module,$publishedStatus, $publishedStatus);$stmtCompleted->execute();
        $completed = (int)($stmtCompleted->get_result()->fetch_assoc()['completed'] ?? 0);

        $percentage =$total > 0 ? (int)round(($completed / $total) * 100) : 0;

        return [
            'total'      => $total,
            'completed'  => $completed,
            'percentage' => $percentage
        ];
    }

    public function isCompleted(?int $userId, int$materialId): bool
    {
        if (!$userId) {
            return false;
        }

        $stmt =$this->db->prepare("
            SELECT id FROM user_learning_progress
            WHERE user_id = ? AND module = 'material' AND item_id = ? AND is_completed = 1
            LIMIT 1
        ");

        $stmt->bind_param("ii", $userId, $materialId);$stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}