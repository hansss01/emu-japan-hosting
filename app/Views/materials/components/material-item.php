<?php
/**
 * Component: Material Item Row (Table of Contents Style)
 * File: app/Views/materials/components/material-item.php
 * System: EMU Japan Design System v2.3
 */

// Fallback & Safety Variable Mapping
$material    = $material ?? [];
$orderNum    = $orderNum ?? 1;
$isDone      = !empty($material['is_completed']);
$materialUrl = function_exists('url') 
    ? url('materials/' . ($material['slug'] ?? $material['id'])) 
    : '/materials/' . ($material['slug'] ?? $material['id']);

// Format Kode Level JLPT & Judul
$rawLevel  = $material['level_code'] ?? $material['level_name'] ?? 'N5';
$levelCode = strtoupper(trim(str_replace('JLPT', '', $rawLevel)));
$titleSafe = function_exists('e') ? e($material['title'] ?? '') : htmlspecialchars($material['title'] ?? '', ENT_QUOTES, 'UTF-8');

// Tampilan Nomor Urut Bab / Format (Bab 01, Bab 02)
$chapterLabel = sprintf('Bab %02d', $orderNum);
?>

<a href="<?= $materialUrl ?>" 
   class="material-item-row d-flex justify-content-between align-items-center p-3 rounded-emu-md text-decoration-none bg-emu-surface border-emu-light transition-all hover-shadow-sm <?= $isDone ? 'is-completed bg-light' : '' ?>"
   data-completed="<?= $isDone ? '1' : '0' ?>"
   data-level="<?= function_exists('e') ? e($levelCode) : htmlspecialchars($levelCode, ENT_QUOTES, 'UTF-8') ?>">
    
    <!-- Bagian Kiri: Nomor Bab, Status Bullet, & Judul Materi -->
    <div class="material-content-left d-flex align-items-center gap-2 gap-md-3 min-w-0">
        
        <!-- Status Indicator (Selesai / Belum) -->
        <span class="material-status-bullet flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle <?= $isDone ? 'bg-success text-white' : 'bg-secondary-subtle text-muted' ?>" style="width: 24px; height: 24px;">
            <?php if ($isDone): ?>
                <i class="bi bi-check-lg small"></i>
            <?php else: ?>
                <i class="bi bi-circle small"></i>
            <?php endif; ?>
        </span>

        <!-- Tag Label Bab (Contoh: Bab 01) -->
        <span class="chapter-badge bg-emu-soft text-emu-secondary px-2 py-1 rounded-emu-sm extra-small fw-semibold flex-shrink-0">
            <?= $chapterLabel ?>
        </span>

        <!-- Judul Materi -->
        <span class="material-title text-truncate text-dark fw-medium">
            <?= $titleSafe ?>
        </span>
    </div>

    <!-- Bagian Kanan: Badge JLPT & Action Arrow -->
    <div class="material-indicators-right d-flex align-items-center gap-2 flex-shrink-0 ms-2">
        
        <!-- Badge Level JLPT -->
        <span class="material-level-badge badge bg-emu-red-light text-emu-red rounded-emu-pill px-2 py-1 extra-small fw-bold">
            <?= $levelCode ?>
        </span>

        <?php if ($isDone): ?>
            <span class="status-badge done-badge badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1 extra-small">
                <i class="bi bi-check-circle-fill"></i>
                <span class="d-none d-sm-inline">Selesai</span>
            </span>
        <?php else: ?>
            <i class="bi bi-arrow-right action-arrow text-emu-muted flex-shrink-0 ms-1"></i>
        <?php endif; ?>
    </div>
</a>