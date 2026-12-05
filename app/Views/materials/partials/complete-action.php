<?php
/** 
 * View Component: Complete Toggle Card (Modern Minimalist)
 * File: app/Views/materials/components/complete-toggle.php
 * System: EMU Japan Design System v2.3
 * 
 * @var bool $loggedIn 
 * @var bool $isCompleted 
 * @var string $completeUrl 
 * @var array $material 
 */

$matId = (int)($material['id'] ?? 0);
?>

<!-- ACTION: TOGGLE MARK AS COMPLETE -->
<div class="material-complete-card p-3 p-md-4 rounded-emu-lg bg-white border-emu shadow-emu-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
    <div>
        <h6 class="fw-bold mb-1 text-dark">Sudah Paham Materi Ini?</h6>
        <p class="text-emu-muted small mb-0">Tandai selesai untuk menyinkronkan progres belajar kamu.</p>
    </div>

    <div class="flex-shrink-0">
        <?php if ($loggedIn): ?>
            <button type="button" 
                    id="btnToggleComplete" 
                    class="btn btn-sm <?= $isCompleted ? 'btn-success text-white' : 'btn-outline-emu-red' ?> rounded-pill px-3.5 py-2 fw-semibold extra-small d-inline-flex align-items-center justify-content-center gap-2 transition-all w-100 w-sm-auto"
                    data-endpoint="<?= function_exists('e') ? e($completeUrl) : htmlspecialchars($completeUrl, ENT_QUOTES, 'UTF-8') ?>"
                    data-id="<?= $matId ?>">
                <i class="bi <?= $isCompleted ? 'bi-check-circle-fill' : 'bi-circle' ?> fs-6 flex-shrink-0" id="completeIcon"></i>
                <span id="completeText" class="lh-1"><?= $isCompleted ? 'Selesai Dipelajari' : 'Tandai Selesai' ?></span>
            </button>
        <?php else: ?>
            <button type="button" 
                    class="btn btn-sm btn-outline-emu-red rounded-pill px-3.5 py-2 fw-semibold extra-small d-inline-flex align-items-center justify-content-center gap-2 transition-all w-100 w-sm-auto"
                    data-bs-toggle="modal" 
                    data-bs-target="#loginPromptModal"
                    onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Login terlebih dahulu untuk menyimpan progres belajar kamu.');">
                <i class="bi bi-lock-fill fs-6 flex-shrink-0"></i>
                <span class="lh-1">Tandai Selesai</span>
            </button>
        <?php endif; ?>
    </div>
</div>