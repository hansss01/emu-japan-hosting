<?php
/**
 * File: app/Views/how-to/detail.php
 * View Detail Panduan Praktis & Reader Area (EMU Japan Standard)
 */
$pageTemplate = 'how-to-detail';

$baseUrl      = rtrim(BASE_URL ?? '', '/');
$completeUrl  = $baseUrl . '/how-to/' . (int)($item['id'] ?? 0) . '/toggle-complete';
$loggedIn     = !empty($isLoggedIn);
$sidebarList  = $sidebarItems ?? [];
$isCompleted  = !empty($isCompleted);
?>

<main class="how-to-detail-page py-4 py-lg-5">
    <div class="container-emu">
        <div class="row g-4 g-xl-5">

            <!-- MAIN CONTENT AREA -->
            <div class="col-lg-8">
                <article class="how-to-main p-4 p-md-5 bg-white rounded-4 border shadow-2xs">
                    <div class="how-to-reading-area">

                        <!-- TOP BREADCRUMB / BACK -->
                        <div class="mb-4">
                            <a href="<?= $baseUrl ?>/how-to" class="btn-back-link text-decoration-none text-muted small fw-medium hover-danger transition-all">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Panduan
                            </a>
                        </div>

                        <!-- HOW-TO HEADER -->
                        <header class="how-to-header mb-4 pb-4 border-bottom">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger bg-opacity-10 text-danger fw-semibold px-2.5 py-1" style="font-size: 0.75rem;">
                                    Panduan Praktis
                                </span>
                                <span class="text-muted" style="font-size: 0.75rem;">•</span>
                                <span class="text-muted fw-medium" style="font-size: 0.75rem;">Langkah Dasar</span>
                            </div>

                            <h1 class="how-to-title mb-3 fw-bold text-dark">
                                <?= function_exists('e') ? e($item['title'] ?? '') : htmlspecialchars((string)($item['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </h1>

                            <?php if (!empty($item['description'])): ?>
                                <p class="text-muted fs-6 mb-3 lh-base">
                                    <?= function_exists('e') ? e($item['description']) : htmlspecialchars((string)$item['description'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>

                            <!-- METADATA POSISI & STATUS -->
                            <div class="how-to-meta text-muted d-flex align-items-center gap-3 small">
                                <span>
                                    <i class="bi bi-compass me-1 text-danger"></i> 
                                    Panduan <?= function_exists('e') ? e($item['sort_order'] ?? '1') : htmlspecialchars((string)($item['sort_order'] ?? '1'), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span>•</span>
                                <span id="headerStatusWrapper">
                                    <?php if ($isCompleted): ?>
                                        <span class="text-success fw-medium"><i class="bi bi-check-circle-fill me-1"></i> Sudah Selesai</span>
                                    <?php else: ?>
                                        <span class="text-secondary"><i class="bi bi-circle me-1"></i> Belum Selesai</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </header>

                        <!-- ISI PANDUAN (ARTICLE BODY) -->
                        <div class="how-to-content material-content mb-5">
                            <?= $item['content'] ?? '<p class="text-muted">Konten panduan belum tersedia.</p>' ?>
                        </div>
<!-- ACTION: TOGGLE MARK AS COMPLETE (MATERIAL / GUIDE) -->
<div class="material-complete-card p-4 text-center text-sm-start d-sm-flex align-items-center justify-content-between gap-3 mb-5 rounded-4 bg-light border border-light-subtle shadow-sm">
    <div>
        <h6 class="fw-bold mb-1 text-dark fs-6">Sudah memahami panduan ini?</h6>
        <p class="text-muted small mb-0">Tandai selesai untuk memperbarui progres belajar Anda.</p>
    </div>
    <div class="mt-3 mt-sm-0 flex-shrink-0">
        <?php if ($loggedIn ?? false): ?>
            <button type="button" 
                    id="btnToggleComplete" 
                    class="btn btn-toggle-learn <?= !empty($isCompleted) ? 'btn-success text-white' : 'btn-outline-danger' ?> rounded-pill px-4 py-2.5 fw-bold transition-all fs-xs"
                    data-id="<?= (int)($item['id'] ?? 0) ?>"
                    data-endpoint="<?= !empty($completeUrl) ? function_exists('e') ? e($completeUrl) : htmlspecialchars($completeUrl, ENT_QUOTES, 'UTF-8') : (function_exists('url') ? url('materials/' . (int)($item['id'] ?? 0) . '/toggle-complete') : $baseUrl . '/materials/' . (int)($item['id'] ?? 0) . '/toggle-complete') ?>"
                    data-url="<?= !empty($completeUrl) ? function_exists('e') ? e($completeUrl) : htmlspecialchars($completeUrl, ENT_QUOTES, 'UTF-8') : (function_exists('url') ? url('materials/' . (int)($item['id'] ?? 0) . '/toggle-complete') : $baseUrl . '/materials/' . (int)($item['id'] ?? 0) . '/toggle-complete') ?>">
                <i class="bi <?= !empty($isCompleted) ? 'bi-check-circle-fill' : 'bi-circle' ?> me-1.5" id="completeIcon" aria-hidden="true"></i>
                <span id="completeText" class="btn-text"><?= !empty($isCompleted) ? 'Telah dipelajari' : 'Tandai selesai dipelajari' ?></span>
            </button>
        <?php else: ?>
            <button type="button" 
                    class="btn btn-outline-danger rounded-pill px-4 py-2.5 fw-bold transition-all fs-xs"
                    data-bs-toggle="modal" 
                    data-bs-target="#loginPromptModal"
                    onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk menyimpan status progres panduan belajar ini.');">
                <i class="bi bi-lock-fill me-1.5" aria-hidden="true"></i>
                <span>Tandai selesai dipelajari</span>
            </button>
        <?php endif; ?>
    </div>
</div>

                        <!-- NAVIGATION (PREVIOUS / NEXT) -->
                        <nav class="how-to-navigation pt-2 border-top">
                            <div class="row g-3">
                                <div class="col-6">
                                    <?php if (!empty($previous)): ?>
                                        <a href="<?= $baseUrl ?>/how-to/<?= function_exists('e') ? e($previous['slug']) : htmlspecialchars((string)$previous['slug'], ENT_QUOTES, 'UTF-8') ?>" class="nav-card-link text-decoration-none">
                                            <div class="nav-card p-3 rounded-3 border bg-light-subtle hover-bg-light transition-all">
                                                <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-arrow-left me-1"></i> Sebelumnya
                                                </small>
                                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">
                                                    <?= function_exists('e') ? e($previous['title']) : htmlspecialchars((string)$previous['title'], ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            </div>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= $baseUrl ?>/how-to" class="nav-card-link text-decoration-none">
                                            <div class="nav-card p-3 rounded-3 border bg-light-subtle hover-bg-light transition-all">
                                                <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-grid me-1"></i> Kembali
                                                </small>
                                                <div class="fw-semibold text-dark" style="font-size: 0.9rem;">
                                                    Daftar Panduan
                                                </div>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                </div>

                                <div class="col-6 text-end">
                                    <?php if (!empty($next)): ?>
                                        <a href="<?= $baseUrl ?>/how-to/<?= function_exists('e') ? e($next['slug']) : htmlspecialchars((string)$next['slug'], ENT_QUOTES, 'UTF-8') ?>" class="nav-card-link text-decoration-none">
                                            <div class="nav-card p-3 rounded-3 border bg-light-subtle hover-bg-light transition-all">
                                                <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">
                                                    Berikutnya <i class="bi bi-arrow-right ms-1"></i>
                                                </small>
                                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.9rem;">
                                                    <?= function_exists('e') ? e($next['title']) : htmlspecialchars((string)$next['title'], ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            </div>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= $baseUrl ?>/how-to" class="nav-card-link text-decoration-none">
                                            <div class="nav-card p-3 rounded-3 border bg-light-subtle hover-bg-light transition-all">
                                                <small class="text-success d-block mb-1" style="font-size: 0.75rem;">
                                                    Selesai Panduan <i class="bi bi-check-lg ms-1"></i>
                                                </small>
                                                <div class="fw-semibold text-dark" style="font-size: 0.9rem;">
                                                    Semua Panduan
                                                </div>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </nav>

                    </div>
                </article>
            </div>

            <!-- SIDEBAR: LEARNING NAVIGATOR -->
            <div class="col-lg-4">
                <aside class="sidebar-navigator card border-0 rounded-4 shadow-sm bg-white overflow-hidden sticky-lg-top" style="top: 2rem;">
                    
                    <!-- SIDEBAR HEADER -->
                    <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-uppercase tracking-wider text-muted fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                PEMBELAJARAN
                            </small>
                            <h6 class="mb-0 fw-bold text-dark">Daftar Panduan</h6>
                        </div>
                        <span class="badge bg-light text-secondary rounded-pill border px-2.5 py-1" style="font-size: 0.75rem;">
                            <?= count($sidebarList) ?> Modul
                        </span>
                    </div>

                    <!-- NAVIGATOR LIST ITEM -->
                    <div class="navigator-list">
                        <?php if (!empty($sidebarList)): ?>
                            <?php foreach ($sidebarList as $sbItem): ?>
                                <?php 
                                    $sbId          = (int)($sbItem['id'] ?? 0);
                                    $isCurrent     = $sbId === (int)($item['id'] ?? 0);
                                    $sbCompleted   = !empty($sbItem['is_completed']);
                                ?>
                                <a href="<?= $baseUrl ?>/how-to/<?= function_exists('e') ? e($sbItem['slug'] ?? $sbItem['id']) : htmlspecialchars((string)($sbItem['slug'] ?? $sbItem['id']), ENT_QUOTES, 'UTF-8') ?>" 
                                   class="navigator-item d-flex align-items-center justify-content-between p-3 text-decoration-none border-bottom transition-all <?= $isCurrent ? 'bg-light active' : 'hover-bg-light' ?>"
                                   data-sidebar-id="<?= $sbId ?>">
                                    
                                    <div class="d-flex align-items-center gap-3 me-2 overflow-hidden">
                                        <!-- INDIKATOR STATUS DIPELAJARI DENGAN JARAK PAS -->
                                        <span class="navigator-status-icon flex-shrink-0 js-sidebar-icon">
                                            <?php if ($loggedIn && $sbCompleted): ?>
                                                <i class="bi bi-check-circle-fill status-completed text-success" title="Sudah Dipelajari"></i>
                                            <?php elseif ($isCurrent): ?>
                                                <i class="bi bi-record-circle-fill status-current text-danger" title="Sedang Dibuka"></i>
                                            <?php else: ?>
                                                <i class="bi bi-circle status-pending text-muted" title="Belum Dipelajari"></i>
                                            <?php endif; ?>
                                        </span>
                                        
                                        <span class="text-truncate ms-1 <?= $isCurrent ? 'fw-bold text-dark' : ($sbCompleted && $loggedIn ? 'fw-semibold text-dark' : 'fw-normal text-secondary') ?>" style="font-size: 0.875rem;">
                                            <?= function_exists('e') ? e($sbItem['sort_order'] ?? '') : htmlspecialchars((string)($sbItem['sort_order'] ?? ''), ENT_QUOTES, 'UTF-8') ?>. <?= function_exists('e') ? e($sbItem['title'] ?? '') : htmlspecialchars((string)($sbItem['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                    
                                    <div class="d-flex align-items-center gap-1.5 flex-shrink-0">
                                        <?php if ($loggedIn && $sbCompleted && !$isCurrent): ?>
                                            <span class="badge bg-success-subtle text-success fw-bold px-2 py-0.5" style="font-size: 0.68rem;">
                                                Selesai
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($isCurrent): ?>
                                            <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-0.5" style="font-size: 0.68rem;">
                                                Dibuka
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted small p-3 text-center">Belum ada panduan lainnya.</div>
                        <?php endif; ?>
                    </div>

                </aside>
            </div>

        </div>
    </div>
</main>