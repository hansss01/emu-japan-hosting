<?php
/**
 * View: Edit Soal - EMU Japan
 * File: app/Views/admin/quizzes/questions/edit.php
 *
 * @var array $quiz
 * @var array $question
 * @var int|null $nextSortOrder
 * @var string $formAction
 */
?>

<div class="quiz-question-form-container">
    <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb fs-xs mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>admin/quizzes" class="text-decoration-none">Kelola Kuis</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>admin/quizzes/<?= (int) $quiz['id'] ?>/show" class="text-decoration-none"><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">Edit Soal</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1 text-dark d-flex align-items-center">
            <i class="bi bi-pencil-square text-warning me-2" aria-hidden="true"></i>
            <span>Edit Soal</span>
        </h1>
        <p class="text-muted small mb-0">
            Kuis: <strong><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></strong>
        </p>
    </div>

    <?php include __DIR__ . '/_form.php'; ?>
</div>