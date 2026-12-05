<?php
/**
 * Sub-view: Materials Overview (KPI Ringkas) - EMU Japan
 * File: app/Views/admin/materials/overview.php
 *
 * @var array $kpi
 */

$total     = (int) ($kpi['total_materials'] ?? 0);
$published = (int) ($kpi['published_count'] ?? 0);
$draft     = (int) ($kpi['draft_count'] ?? 0);
$archived  = (int) ($kpi['archived_count'] ?? 0);
?>

<div class="kpi-slider-wrapper position-relative mb-4">
    <!-- Tombol Navigasi Slider (Tampil hanya di Mobile lewat CSS) -->
    <button type="button" class="kpi-nav-btn kpi-nav-left d-md-none" id="kpiPrevBtn" aria-label="Previous KPI">
        <i class="bi bi-chevron-left"></i>
    </button>

    <div class="kpi-slider-container" id="kpiSliderContainer">
        <div class="row g-3 flex-nowrap flex-md-wrap">

            <!-- Total Materi -->
            <div class="col-9 col-sm-6 col-md-3 kpi-item">
                <div class="kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="kpi-title">Total Materi</span>
                        <i class="bi bi-journal-text text-primary fs-5 ms-2" aria-hidden="true"></i>
                    </div>
                    <div class="kpi-value mb-1"><?= number_format($total) ?></div>
                    <div class="text-muted fs-xs">Keseluruhan modul materi</div>
                </div>
            </div>

            <!-- Diterbitkan (Published) -->
            <div class="col-9 col-sm-6 col-md-3 kpi-item">
                <div class="kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="kpi-title">Published</span>
                        <i class="bi bi-check-circle text-success fs-5 ms-2" aria-hidden="true"></i>
                    </div>
                    <div class="kpi-value mb-1"><?= number_format($published) ?></div>
                    <div class="text-muted fs-xs">Tampil & dapat diakses publik</div>
                </div>
            </div>

            <!-- Konsep (Draft) -->
            <div class="col-9 col-sm-6 col-md-3 kpi-item">
                <div class="kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="kpi-title">Draft</span>
                        <i class="bi bi-file-earmark-text text-warning fs-5 ms-2" aria-hidden="true"></i>
                    </div>
                    <div class="kpi-value mb-1"><?= number_format($draft) ?></div>
                    <div class="text-muted fs-xs">Masih proses penyusunan</div>
                </div>
            </div>

            <!-- Diarsipkan (Archived) -->
            <div class="col-9 col-sm-6 col-md-3 kpi-item">
                <div class="kpi-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="kpi-title">Arsip</span>
                        <i class="bi bi-archive text-secondary fs-5 ms-2" aria-hidden="true"></i>
                    </div>
                    <div class="kpi-value mb-1"><?= number_format($archived) ?></div>
                    <div class="text-muted fs-xs">Disembunyikan dari sistem</div>
                </div>
            </div>

        </div>
    </div>

    <button type="button" class="kpi-nav-btn kpi-nav-right d-md-none" id="kpiNextBtn" aria-label="Next KPI">
        <i class="bi bi-chevron-right"></i>
    </button>
</div>