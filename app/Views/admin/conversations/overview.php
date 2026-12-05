<?php
/**
 * Sub-view: Conversations Overview (KPI Ringkas) - EMU Japan
 * File: app/Views/admin/conversations/overview.php
 *
 * @var array $kpi
 */

$total     = (int) ($kpi['total_conversations'] ?? 0);
$published = (int) ($kpi['published_count'] ?? 0);
$draft     = (int) ($kpi['draft_count'] ?? 0);
$archived  = (int) ($kpi['archived_count'] ?? 0);
?>

<div class="row g-3 mb-4">

    <!-- Total Percakapan -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Total Percakapan</span>
                <i class="bi bi-chat-dots text-primary fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($total) ?></div>
            <div class="text-muted fs-xs">Keseluruhan modul percakapan</div>
        </div>
    </div>

    <!-- Diterbitkan (Published) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Published</span>
                <i class="bi bi-check-circle text-success fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($published) ?></div>
            <div class="text-muted fs-xs">Tampil & dapat dipelajari</div>
        </div>
    </div>

    <!-- Konsep (Draft) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Draft</span>
                <i class="bi bi-file-earmark-text text-warning fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($draft) ?></div>
            <div class="text-muted fs-xs">Masih proses penyusunan</div>
        </div>
    </div>

    <!-- Diarsipkan (Archived) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Arsip</span>
                <i class="bi bi-archive text-secondary fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($archived) ?></div>
            <div class="text-muted fs-xs">Disembunyikan dari sistem</div>
        </div>
    </div>

</div>