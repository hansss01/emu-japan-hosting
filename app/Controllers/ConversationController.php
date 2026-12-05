<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\ConversationModel;

/**
 * ConversationController (Publik / User Interface)
 * EMU Japan - Japanese Learning Reference System
 * Location: app/Controllers/ConversationController.php
 */
class ConversationController extends Controller
{
    private ConversationModel $conversationModel;

    public function __construct()
    {
        $this->conversationModel = new ConversationModel();
    }

    /**
     * Helper Internal: Mengambil User ID secara robust dari sesi/auth helper
     */
    private function getLoggedInUserId(): ?int
    {
        $loggedIn = function_exists('isLoggedIn') ? isLoggedIn() : false;
        $user     = function_exists('currentUser') ? currentUser() : null;

        $userId = null;
        if ($loggedIn) {
            if (is_array($user)) {
                $userId = $user['id'] ?? $user['user_id'] ?? null;
            } elseif (is_object($user)) {
                $userId = $user->id ?? $user->user_id ?? null;
            }

            if (!$userId && isset($_SESSION['user_id'])) {
                $userId = $_SESSION['user_id'];
            }
        }

        return $userId ? (int)$userId : null;
    }

    /**
     * Halaman Utama Percakapan (Index, Hero Progress, & Filter JS)
     * GET /conversation
     */
    public function index(): void
    {
        $loggedIn = function_exists('isLoggedIn') ? isLoggedIn() : false;
        $user     = function_exists('currentUser') ? currentUser() : null;
        $userId   = $this->getLoggedInUserId();

        // 1. Ambil data pohon percakapan & progress keseluruhan
        $categories = $this->conversationModel->getConversationTree($userId);
        $overall    = $this->conversationModel->overallProgress($userId);

        // 2. Load Asset CSS & JS khusus halaman percakapan
        $this->addStyle('css/pages/conversation/index.css');
        $this->addStyle('css/pages/conversation/hero.css');
        $this->addStyle('css/pages/conversation/conversation.css');
        $this->addScript('js/modules/tts.js');
        $this->addScript('js/pages/conversation/conversation.js');

        $data = [
            'pageTitle'  => 'Percakapan Bahasa Jepang - EMU Japan',
            'loggedIn'   => $loggedIn,
            'user'       => $user,
            'categories' => $categories,
            'overall'    => $overall
        ];

        $this->render('conversation/index', $data);
    }

    /**
     * Halaman Detail Percakapan (Show + Sidebar Daftar Percakapan)
     * GET /conversation/{id}
     */
    public function show(int $id): void
    {
        $loggedIn = function_exists('isLoggedIn') ? isLoggedIn() : false;
        $user     = function_exists('currentUser') ? currentUser() : null;
        $userId   = $this->getLoggedInUserId();

        // 1. Ambil detail percakapan utama
        $conversation = $this->conversationModel->getConversation($id, $userId);

        if (!$conversation) {
            http_response_code(404);
            $this->render('errors/404', [
                'pageTitle' => 'Percakapan Tidak Ditemukan'
            ]);
            return;
        }

        // 2. Ambil baris dialog chat bubble
        $lines = $this->conversationModel->getLines($id);

        // 3. Catat jejak waktu dibuka (Last Viewed) jika user login
        if ($userId) {
            $this->conversationModel->updateLastViewed($userId, $id);
        }

        // 4. Ambil daftar percakapan untuk Sidebar (Lengkap dengan flag Active & Completed)
        $sidebarList = $this->conversationModel->getAllConversationsWithStatus($userId, $id);

        // 5. Load Asset CSS & JS
        $this->addStyle('css/pages/conversation/index.css');
        $this->addScript('js/modules/tts.js');
        $this->addScript('js/pages/conversation/conversation.js');

        $data = [
            'pageTitle'    => $conversation['title'] . ' - Percakapan Bahasa Jepang',
            'loggedIn'     => $loggedIn,
            'user'         => $user,
            'conversation' => $conversation,
            'lines'        => $lines,
            'sidebarList'  => $sidebarList
        ];

        $this->render('conversation/show', $data);
    }

    /**
     * Endpoint Action AJAX: Menandai Selesai / Batal Selesai (Simpan Progres)
     * POST /conversation/{id}/complete
     */
    public function complete(int $id): void
    {
        // Bersihkan output buffer agar tidak ada spasi/warning hosting yang mengotori JSON
        if (ob_get_length()) {
            ob_clean();
        }

        header('Content-Type: application/json; charset=utf-8');

        $userId = $this->getLoggedInUserId();

        if (!$userId) {
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu untuk menyimpan progres belajar.'
            ]);
            http_response_code(401);
            exit;
        }

        $conversation = $this->conversationModel->getConversation($id, $userId);

        if (!$conversation) {
            echo json_encode([
                'success' => false,
                'message' => 'Percakapan tidak ditemukan.'
            ]);
            http_response_code(404);
            exit;
        }

        // Toggle status progres
        try {
            $result = $this->conversationModel->toggleComplete($userId, $id);
            
            // Pastikan format struktur balasan standar
            $response = [
                'success' => true,
                'is_completed' => $result['is_completed'] ?? ($result['status'] ?? false),
                'message' => 'Progres berhasil diperbarui.'
            ];
            
            echo json_encode($response);
            exit;
        } catch (\Throwable $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
            http_response_code(500);
            exit;
        }
    }
}