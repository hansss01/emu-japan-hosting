<?php
/** 
 * Component: Material Detail Sidebar Navigator (Fixed Grid Position)
 * File: app/Views/materials/components/sidebar.php
 * System: EMU Japan Design System v2.3
 */

$sidebarMaterials = $sidebarMaterials ?? [];
$material         = $material ?? [];
$currentId        = (int)($material['id'] ?? 0);
?>

<aside class="sidebar-navigator-card" id="sidebarNavigator">
    
    <!-- Sidebar Header -->
    <div class="sidebar-header d-flex align-items-center justify-content-between">
        <div>
            <span class="sidebar-eyebrow text-uppercase fw-bold d-block">
                PEMBELAJARAN
            </span>
            <h6 class="mb-0 fw-bold sidebar-title">Daftar Modul</h6>
        </div>
        <span class="sidebar-count-badge">
            <?= count($sidebarMaterials) ?> Modul
        </span>
    </div>

    <!-- Navigator List Items (Grid Fixed Layout) -->
    <div class="navigator-list">
        <?php if (!empty($sidebarMaterials)): ?>
            <?php foreach ($sidebarMaterials as $item): ?>
                <?php 
                    $itemId        = (int)($item['id'] ?? 0);
                    $isCurrent     = ($itemId === $currentId);
                    $itemCompleted = !empty($item['is_completed']);
                    $itemTitle     = function_exists('e') ? e($item['title'] ?? '') : htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8');
                    $itemUrl       = function_exists('url') ? url('materials/' . ($item['slug'] ?? $item['id'])) : '/materials/' . ($item['slug'] ?? $item['id']);
                ?>
                <a href="<?= $itemUrl ?>" 
                   class="navigator-item <?= $isCurrent ? 'is-active' : '' ?>"
                   data-sidebar-id="<?= $itemId ?>">
                    
                    <!-- Slot 1: Status Icon (Fixed 20px) -->
                    <span class="navigator-status-icon js-sidebar-icon">
                        <?php if ($itemCompleted): ?>
                            <i class="bi bi-check-circle-fill status-completed" title="Sudah Dipelajari"></i>
                        <?php elseif ($isCurrent): ?>
                            <i class="bi bi-record-circle-fill status-current" title="Sedang Dibuka"></i>
                        <?php else: ?>
                            <i class="bi bi-circle status-pending" title="Belum Dipelajari"></i>
                        <?php endif; ?>
                    </span>
                    
                    <!-- Slot 2: Judul Modul (Auto Truncate) -->
                    <span class="navigator-item-title <?= $isCurrent ? 'fw-bold' : ($itemCompleted ? 'fw-semibold' : 'fw-normal') ?>">
                        <?= $itemTitle ?>
                    </span>
                    
                    <!-- Slot 3: Fixed Status Badge Slot -->
                    <span class="navigator-badge-slot">
                        <?php if ($isCurrent): ?>
                            <span class="badge-reading">Dibaca</span>
                        <?php elseif ($itemCompleted): ?>
                            <span class="badge-done">Selesai</span>
                        <?php endif; ?>
                    </span>

                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-muted small p-3 text-center">Belum ada modul lainnya.</div>
        <?php endif; ?>
    </div>

</aside>