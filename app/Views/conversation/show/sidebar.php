<?php
/**
 * View Component: Sidebar Halaman Detail Percakapan (Penyempurnaan Jarak Ikon & Judul)
 * File: app/Views/conversation/show/sidebar.php
 */
$baseUrl = rtrim(BASE_URL ?? '', '/');
?>

<aside class="sidebar-navigator card border-0 rounded-4 shadow-sm bg-white overflow-hidden sticky-lg-top" style="top: 2rem;">
    
    <!-- SIDEBAR HEADER -->
    <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between">
        <div>
            <small class="text-uppercase tracking-wider text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                PEMBELAJARAN
            </small>
            <h6 class="mb-0 fw-bold text-dark">Daftar Percakapan</h6>
        </div>
        <span class="badge bg-light text-secondary rounded-pill border px-2.5 py-1" style="font-size: 0.75rem;">
            <?= count($sidebarList ?? []) ?> Modul
        </span>
    </div>

    <!-- NAVIGATOR LIST ITEM -->
    <div class="navigator-list" style="max-height: calc(100vh - 200px); overflow-y: auto;">
        <?php if (!empty($sidebarList)): ?>
            <?php foreach ($sidebarList as $item): ?>
                <?php 
                    $itemId      = (int)($item['id'] ?? 0);
                    $isActive    = !empty($item['is_active']);
                    $isCompleted = !empty($item['is_completed']);
                ?>
                <a href="<?= $baseUrl ?>/conversation/<?= $itemId ?>" 
                   class="navigator-item d-flex align-items-center justify-content-between p-3 text-decoration-none border-bottom transition-all <?= $isActive ? 'bg-light active' : 'hover-bg-light' ?>"
                   data-sidebar-id="<?= $itemId ?>">
                    
                    <!-- Ditingkatkan jaraknya menggunakan gap-3 agar tidak terlalu dempet -->
                    <div class="d-flex align-items-center gap-3 me-2 overflow-hidden">
                        <!-- INDIKATOR STATUS DIPELAJARI -->
                        <span class="navigator-status-icon flex-shrink-0 js-sidebar-icon fs-6">
                            <?php if ($isCompleted): ?>
                                <i class="bi bi-check-circle-fill status-completed text-success" title="Sudah Dipelajari"></i>
                            <?php elseif ($isActive): ?>
                                <i class="bi bi-record-circle-fill status-current text-danger" title="Sedang Dibuka"></i>
                            <?php else: ?>
                                <i class="bi bi-circle status-pending text-muted" title="Belum Dipelajari"></i>
                            <?php endif; ?>
                        </span>
                        
                        <span class="text-truncate <?= $isActive ? 'fw-bold text-dark' : ($isCompleted ? 'fw-semibold text-dark' : 'fw-normal text-secondary') ?>" style="font-size: 0.875rem;">
                            <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    
                    <div class="d-flex align-items-center gap-1.5 flex-shrink-0">
                        <?php if ($isCompleted && !$isActive): ?>
                            <span class="badge bg-success-subtle text-success fw-bold px-2 py-0.5" style="font-size: 0.68rem;">
                                Selesai
                            </span>
                        <?php endif; ?>

                        <?php if ($isActive): ?>
                            <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-0.5" style="font-size: 0.68rem;">
                                Sedang Dibuka
                            </span>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-muted small p-3 text-center">Belum ada percakapan lainnya.</div>
        <?php endif; ?>
    </div>

</aside>