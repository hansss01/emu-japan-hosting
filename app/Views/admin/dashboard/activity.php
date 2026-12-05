<?php
/** 
 * @var array $activities 
 */
$activities = $activities ?? [];
?>

<div class="admin-card h-100 p-0">
    <!-- Header Card -->
    <div class="admin-card-header p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="admin-card-title mb-0 fw-bold text-dark">
            Aktivitas Terkini
        </h6>
        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 fs-2xs fw-bold">
            <?= count($activities) ?> Aktivitas
        </span>
    </div>

    <!-- Scrollable Feed Container Minimalis & Clean -->
    <div class="activity-feed-scroll" style="max-height: 420px; overflow-y: auto;">
        <?php if (!empty($activities)): ?>
            <ul class="list-group list-group-flush border-0">
                <?php foreach ($activities as $act): ?>
                    <li class="list-group-item px-3 py-2.5 border-bottom">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            
                            <!-- Nama Aktivitas Singkat -->
                            <div class="min-w-0">
                                <span class="fw-semibold fs-xs text-dark text-truncate d-block">
                                    <?= htmlspecialchars($act['title'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>

                            <!-- Waktu Relatif -->
                            <small class="text-muted flex-shrink-0 fs-2xs ms-2">
                                <?= htmlspecialchars($act['time_formatted'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                            </small>

                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="admin-empty-state py-5 text-center">
                <h6 class="fw-bold text-dark">Belum Ada Aktivitas</h6>
                <p class="text-muted fs-xs mb-0">Belum terdapat rekam aktivitas terbaru pada platform.</p>
            </div>
        <?php endif; ?>
    </div>
</div>