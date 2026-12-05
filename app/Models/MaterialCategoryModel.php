<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/MaterialCategoryModel.php
 * Deskripsi   : Model Kategori Materi Pembelajaran (MySQLi Native)
 * System      : EMU Japan Design System v2.3
 * ============================================================
 */

namespace App\Models;

use Core\Model;
use App\Constants\ContentStatus;

class MaterialCategoryModel extends Model
{
    /**
     * Mengambil seluruh kategori berstatus PUBLISHED 
     * beserta materi berstatus PUBLISHED, level materi, dan statistik progres pengguna.
     */
    public function getWithMaterials(?int $userId = null): array
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        // 1. Ambil seluruh kategori berstatus PUBLISHED
        $sql = "
            SELECT *
            FROM material_categories
            WHERE status = ?
            ORDER BY sort_order ASC, name ASC
        ";

        $stmtCat =$this->db->prepare($sql);$stmtCat->bind_param("i", $publishedStatus);$stmtCat->execute();

        $categoriesResult =$stmtCat->get_result();
        $categories       =$categoriesResult ? $this->fetchAll($categoriesResult) : [];

        // 2. Loop setiap kategori untuk mengambil list materi beserta status progres & data level dari tabel `levels`
        foreach ($categories as &$category) {
            $catId = (int)$category['id'];

            if ($userId) {
                // Kueri pengguna terautentikasi (JOIN ke `levels` dan `user_learning_progress`)
                $stmt =$this->db->prepare("
                    SELECT 
                        m.*,
                        COALESCE(l.name, CONCAT('N', m.level_id)) AS level_name,
                        COALESCE(l.slug, CONCAT('n', m.level_id)) AS level_code,
                        COALESCE(ulp.is_completed, 0) AS is_completed
                    FROM materials m
                    LEFT JOIN levels l ON l.id = m.level_id
                    LEFT JOIN user_learning_progress ulp 
                           ON ulp.item_id = m.id 
                          AND ulp.module = 'material' 
                          AND ulp.user_id = ?
                    WHERE m.category_id = ? AND m.status = ?
                    ORDER BY m.sort_order ASC, m.id ASC
                ");
                $stmt->bind_param("iii", $userId, $catId,$publishedStatus);
            } else {
                // Kueri pengguna anonim/guest (JOIN ke `levels`)
                $stmt =$this->db->prepare("
                    SELECT 
                        m.*,
                        COALESCE(l.name, CONCAT('N', m.level_id)) AS level_name,
                        COALESCE(l.slug, CONCAT('n', m.level_id)) AS level_code,
                        0 AS is_completed
                    FROM materials m
                    LEFT JOIN levels l ON l.id = m.level_id
                    WHERE m.category_id = ? AND m.status = ?
                    ORDER BY m.sort_order ASC, m.id ASC
                ");
                $stmt->bind_param("ii", $catId,$publishedStatus);
            }

            $stmt->execute();$materials = $this->fetchAll($stmt->get_result());

            // Hitung statistik progres per kategori
            $totalMaterial     = count($materials);$completedMaterial = 0;

            foreach ($materials as$m) {
                if (!empty($m['is_completed'])) {$completedMaterial++;
                }
            }

            $categoryProgress =$totalMaterial > 0 
                ? min(100, (int)round(($completedMaterial / $totalMaterial) * 100)) 
                : 0;

            // Injeksi hasil statistik & materi ke dalam elemen kategori
            $category['materials']          =$materials;
            $category['total_material']     =$totalMaterial;
            $category['completed_material'] =$completedMaterial;
            $category['progress']           =$categoryProgress;
        }
        unset($category);

        return $categories;
    }

    /**
     * Cari kategori materi berdasarkan slug (Berstatus PUBLISHED)
     */
    public function findBySlug(string $slug): ?array
    {
        $publishedStatus = ContentStatus::PUBLISHED;

        $stmt =$this->db->prepare("
            SELECT *
            FROM material_categories
            WHERE slug = ? AND status = ?
            LIMIT 1
        ");

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("si", $slug, $publishedStatus);$stmt->execute();
        $result =$stmt->get_result();

        return $this->fetchOne($result) ?: null;
    }

    /**
     * Alias pencarian kategori berdasarkan slug
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->findBySlug($slug);
    }
}