<?php

namespace App\Controllers\Admin;

use App\Models\Admin\QuizModel;
use App\Models\Admin\QuizQuestionsModel;
use App\Services\SortOrderService;

/**
 * Quiz Questions Controller - EMU Japan
 * File: app/Controllers/Admin/QuizQuestionsController.php
 */
class QuizQuestionsController extends AdminBaseController
{
    protected QuizQuestionsModel $questionModel;
    protected QuizModel $quizModel;
    protected SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->questionModel    = new QuizQuestionsModel();
        $this->quizModel        = new QuizModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Store Pertanyaan Baru (Via Modal pada Halaman Show Kuis)
     */
    public function store(int $quizId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/quizzes/{$quizId}/show");
            return;
        }

        $question      = trim($_POST['question'] ?? '');
        $optionA       = trim($_POST['option_a'] ?? '');
        $optionB       = trim($_POST['option_b'] ?? '');
        $optionC       = trim($_POST['option_c'] ?? '');
        $optionD       = trim($_POST['option_d'] ?? '');
        $rawCorrect    = strtoupper(trim($_POST['correct_answer'] ?? 'A'));
        $correctAnswer = in_array($rawCorrect, ['A', 'B', 'C', 'D'], true) ? $rawCorrect : 'A';
        $explanation   = trim($_POST['explanation'] ?? '');
        $targetOrder   = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;

        if (empty($question) || empty($optionA) || empty($optionB)) {
            $_SESSION['flash_error'] = 'Soal pertanyaan serta Opsi A & B wajib diisi.';
            $this->redirect("admin/quizzes/{$quizId}/show");
            return;
        }

        // Ambil urutan terakhir untuk quiz_id ini
        $nextOrder = $this->sortOrderService->getNextSortOrder('quiz_questions', [
            'quiz_id' => $quizId
        ]);

        $data = [
            'quiz_id'        => $quizId,
            'question'       => $question,
            'option_a'       => $optionA,
            'option_b'       => $optionB,
            'option_c'       => $optionC,
            'option_d'       => $optionD,
            'correct_answer' => $correctAnswer,
            'explanation'    => $explanation,
            'sort_order'     => $nextOrder
        ];

        $newQuestionId = $this->questionModel->createQuestion($data);

        if ($newQuestionId) {
            // Geser urutan jika admin menentukan posisi spesifik
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('quiz_questions', $newQuestionId, $targetOrder, [
                    'quiz_id' => $quizId
                ]);
            }

            // Sync jumlah pertanyaan di tabel quizzes
            $this->syncQuizQuestionCount($quizId);

            $_SESSION['flash_success'] = 'Pertanyaan berhasil ditambahkan!';
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan pertanyaan baru.';
        }

        $this->redirect("admin/quizzes/{$quizId}/show");
    }

    /**
     * Update Pertanyaan (Via Modal)
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/quizzes');
            return;
        }

        $questionData = $this->questionModel->getQuestionById($id);
        if (!$questionData) {
            $_SESSION['flash_error'] = 'Data pertanyaan tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $quizId        = (int) $questionData['quiz_id'];
        $question      = trim($_POST['question'] ?? '');
        $optionA       = trim($_POST['option_a'] ?? '');
        $optionB       = trim($_POST['option_b'] ?? '');
        $optionC       = trim($_POST['option_c'] ?? '');
        $optionD       = trim($_POST['option_d'] ?? '');
        $rawCorrect    = strtoupper(trim($_POST['correct_answer'] ?? 'A'));
        $correctAnswer = in_array($rawCorrect, ['A', 'B', 'C', 'D'], true) ? $rawCorrect : 'A';
        $explanation   = trim($_POST['explanation'] ?? '');
        $targetOrder   = isset($_POST['sort_order']) ? (int) $_POST['sort_order'] : (int) $questionData['sort_order'];

        if (empty($question) || empty($optionA) || empty($optionB)) {
            $_SESSION['flash_error'] = 'Soal pertanyaan serta Opsi A & B wajib diisi.';
            $this->redirect("admin/quizzes/{$quizId}/show");
            return;
        }

        $updateData = [
            'question'       => $question,
            'option_a'       => $optionA,
            'option_b'       => $optionB,
            'option_c'       => $optionC,
            'option_d'       => $optionD,
            'correct_answer' => $correctAnswer,
            'explanation'    => $explanation,
        ];

        $updated = $this->questionModel->updateQuestion($id, $updateData);

        if ($updated) {
            // Reorder jika posisi berubah
            if ($targetOrder !== (int) $questionData['sort_order']) {
                $this->sortOrderService->move('quiz_questions', $id, $targetOrder, [
                    'quiz_id' => $quizId
                ]);
            }

            $_SESSION['flash_success'] = 'Pertanyaan berhasil diperbarui!';
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui pertanyaan.';
        }

        $this->redirect("admin/quizzes/{$quizId}/show");
    }
/**
     * Form Edit Pertanyaan (Halaman Terpisah)
     * URL: GET /admin/quizzes/questions/{id}/edit
     */
    public function edit(int $id): void
    {
        $question = $this->questionModel->getQuestionById($id);
        if (!$question) {
            $_SESSION['flash_error'] = 'Data pertanyaan tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $quizId = (int) $question['quiz_id'];
        $quiz   = $this->quizModel->getQuizById($quizId);

        if (!$quiz) {
            $_SESSION['flash_error'] = 'Data kuis tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/quizzes.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");

        $data = [
            'pageTitle'    => 'Edit Soal - ' . htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8'),
            'activeMenu'   => 'quizzes',
            'quiz'         => $quiz,
            'question'     => $question,
            'formAction'   => BASE_URL . "admin/quizzes/questions/{$id}/edit",
        ];

        // Render view admin pada folder questions
        $this->renderAdmin('quizzes/questions/edit', $data);
    }
    /**
     * Delete Pertanyaan
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/quizzes');
            return;
        }

        $questionData = $this->questionModel->getQuestionById($id);
        if (!$questionData) {
            $_SESSION['flash_error'] = 'Pertanyaan tidak ditemukan.';
            $this->redirect('admin/quizzes');
            return;
        }

        $quizId = (int) $questionData['quiz_id'];

        // Hapus & Otomatis Rapikan Urutan (Re-index)
        $deleted = $this->sortOrderService->removeAndReorder('quiz_questions', $id, [
            'quiz_id' => $quizId
        ]);

        if ($deleted) {
            // Sync jumlah pertanyaan setelah ada yang dihapus
            $this->syncQuizQuestionCount($quizId);

            $_SESSION['flash_success'] = 'Pertanyaan berhasil dihapus!';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus pertanyaan.';
        }

        $this->redirect("admin/quizzes/{$quizId}/show");
    }

    /**
     * Helper privat untuk memperbarui jumlah total pertanyaan di tabel quizzes
     */
    private function syncQuizQuestionCount(int $quizId): void
    {
        $questions = $this->questionModel->getQuestionsByQuizId($quizId);
        $count     = is_array($questions) ? count($questions) : 0;

        $this->quizModel->updateQuiz($quizId, [
            'actual_questions' => $count,
            'total_questions'  => $count
        ]);
    }
}