<?php

namespace App\Models;

use Core\Model;

class WebsiteSettingModel extends Model
{
    /**
     * Nama tabel di database
     */
    protected string $table = 'website_settings';

    /**
     * Mengambil seluruh pengaturan website dari database (Key-Value)
     *
     * @return array
     */
    public function getAllSettings(): array
    {
        try {
            // Menggunakan sintaks query dari base Model/MySQLi
            $query = "SELECT setting_key, setting_value FROM {$this->table}";
            
            // Eksekusi query (mendukung $this->db->query atau $this->query tergantung metode di Core\Model)
            $result = null;
            if (isset($this->db) && method_exists($this->db, 'query')) {
                $result = $this->db->query($query);
            } elseif (method_exists($this, 'query')) {
                $result = $this->query($query);
            }

            if (!$result) {
                return [];
            }

            $settings = [];

            // Jika hasil berupa mysqli_result
            if ($result instanceof \mysqli_result) {
                while ($row = $result->fetch_assoc()) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
            } elseif (is_array($result)) {
                foreach ($result as $row) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
            }

            return $settings;
        } catch (\mysqli_sql_exception $e) {
            // Tangkap exception MySQLi jika tabel belum ada
            return [];
        } catch (\Throwable $e) {
            // Tangkap exception umum lainnya
            return [];
        }
    }

    /**
     * Mengambil statistik eksternal EMU Japan (Followers, Community Members, dll)
     *
     * @return array
     */
    public function getEmuStats(): array
    {
        $dbSettings = $this->getAllSettings();

        return [
            'tiktok_followers'  => $dbSettings['tiktok_followers']  ?? '15.000+',
            'community_members' => $dbSettings['community_members'] ?? '1.200+',
            'active_learners'   => $dbSettings['active_learners']   ?? '3.500+',
            'satisfaction_rate' => $dbSettings['satisfaction_rate'] ?? '98%'
        ];
    }

    /**
     * Mengambil informasi kontak & sosial media resmi
     *
     * @return array
     */
    public function getSocials(): array
    {
        $dbSettings = $this->getAllSettings();

        return [
            'email'         => $dbSettings['contact_email']   ?? 'info@emujapan.com',
            'tiktok_url'    => $dbSettings['tiktok_url']      ?? 'https://tiktok.com/@emujapan',
            'instagram_url' => $dbSettings['instagram_url']   ?? 'https://instagram.com/emujapan',
            'wa_group_1'    => $dbSettings['wa_group_1']      ?? 'https://chat.whatsapp.com/sample1',
            'wa_group_2'    => $dbSettings['wa_group_2']      ?? 'https://chat.whatsapp.com/sample2',
            'wa_channel'    => $dbSettings['wa_channel']      ?? 'https://whatsapp.com/channel/sample'
        ];
    }
}