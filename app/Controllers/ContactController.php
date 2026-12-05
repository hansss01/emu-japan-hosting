<?php

namespace App\Controllers;

use Core\Controller;

class ContactController extends Controller
{
    /**
     * Menampilkan Halaman Utama Kontak
     */
    public function index()
    {
        $pageTitle = 'Kontak Kami - EMU Japan';

        // Panggil CSS Khusus Halaman Contact (jika ada)
        if (method_exists($this, 'addStyle')) {
            $this->addStyle('css/pages/contact/index.css');
        }

        // Data link sosial media & komunitas terpusat
        $socials = [
            'email'         => 'emujapan.info@gmail.com',
            'tiktok_url'    => 'https://www.tiktok.com/@learnwith.emu?_r=1&_t=ZS-99AliqoRk4S',
            'instagram_url' => 'https://www.instagram.com/learnwith.emu?igsi=NDhzNWIzZGVjMW1q',
            'wa_group_1'    => 'https://chat.whatsapp.com/B60zjWDO00X0drgKBPcrpS?s=cl&p=i&mlu=4',
            'wa_group_2'    => 'https://chat.whatsapp.com/Czmo8zcL4Qz70xa8eZoDgY?s=cl&p=i&mlu=4',
            'wa_channel'    => 'https://whatsapp.com/channel/0029Vb7tC23BadmYx3rwp70I',
            'discord_url'   => 'https://discord.gg/WJAfEQBU8',
        ];

        return $this->render('contact/index', compact('pageTitle', 'socials'));
    }

    /**
     * Helper Redireksi internal (Diselaraskan dengan Core\Controller)
     */
    protected function redirect(string $path): void
    {
        $targetUrl = function_exists('url') ? url($path) : '/' . ltrim($path, '/');
        header('Location: ' . $targetUrl);
        exit;
    }
}