<?php
/**
 * View: Pengaturan Sistem (Single-Page) - EMU Japan
 * File: app/Views/admin/settings/index.php
 *
 * @var array $settings Data konfigurasi sistem
 * @var array $levels   Daftar level JLPT dari DB
 */

$general     = $settings['general'] ?? [];
$learning    = $settings['learning'] ?? [];
$system      = $settings['system'] ?? [];

$appName     = htmlspecialchars($general['app_name'] ?? 'EMU Japan', ENT_QUOTES, 'UTF-8');
$appDesc     = htmlspecialchars($general['app_description'] ?? '', ENT_QUOTES, 'UTF-8');
$appLogo     = $general['app_logo'] ?? 'uploads/settings/logo.png';
$appFavicon  = $general['app_favicon'] ?? 'uploads/settings/favicon.ico';

$defaultLvl  = (int) ($learning['default_level_id'] ?? 1);
$maintMode   = (int) ($system['maintenance_mode'] ?? 0);
$baseUrl     = rtrim(BASE_URL, '/');

// Helper lokal untuk mengarahkan gambar upload langsung ke public/uploads/
$getPublicUploadUrl = function (string $path) use ($baseUrl): string {
    $cleanPath = ltrim($path, '/');
    // Jika path diawali 'public/', bersihkan agar tidak ganda
    if (str_starts_with($cleanPath, 'public/')) {
        $cleanPath = substr($cleanPath, 7);
    }
    return $baseUrl . '/public/' . $cleanPath;
};
?>

<div class="quizzes-container">
    <!-- Header Halaman -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark d-flex align-items-center">
                <i class="bi bi-gear text-primary me-2" aria-hidden="true"></i>
                <span>Pengaturan Sistem</span>
            </h1>
            <p class="text-muted small mb-0">
                Kelola konfigurasi dasar identitas aplikasi, default pembelajaran, dan status sistem.
            </p>
        </div>
    </div>

    <!-- Alert Flash Error & Success -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Form Settings -->
    <form method="POST" action="<?= $baseUrl ?>/admin/settings/update" enctype="multipart/form-data">
        <div class="row g-4">

            <!-- SECTION 1: GENERAL SETTINGS -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="bi bi-sliders me-2 text-primary"></i>
                            <span>1. General Settings</span>
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Website Name -->
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-dark">Nama Website / Aplikasi <span class="text-danger">*</span></label>
                                <input type="text" name="app_name" class="form-control form-control-sm" value="<?= $appName ?>" required placeholder="EMU Japan">
                            </div>

                            <!-- Website Description -->
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-dark">Deskripsi Singkat Website</label>
                                <textarea name="app_description" class="form-control form-control-sm" rows="3" placeholder="Media pembelajaran Bahasa Jepang..."><?= $appDesc ?></textarea>
                            </div>

                            <!-- Logo Upload -->
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-dark">Logo Website</label>
                                <input type="file" name="app_logo" class="form-control form-control-sm mb-2" accept="image/*">
                                <?php if (!empty($appLogo)): ?>
                                    <div class="p-2 bg-light rounded border d-inline-block">
                                        <img src="<?= $getPublicUploadUrl($appLogo) ?>" alt="Logo Preview" style="max-height: 40px; width: auto;">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Favicon Upload -->
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-dark">Favicon Icon</label>
                                <input type="file" name="app_favicon" class="form-control form-control-sm mb-2" accept=".ico,.png,.svg">
                                <?php if (!empty($appFavicon)): ?>
                                    <div class="p-2 bg-light rounded border d-inline-block">
                                        <img src="<?= $getPublicUploadUrl($appFavicon) ?>" alt="Favicon Preview" style="max-height: 24px; width: auto;">
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- SECTION 2: LEARNING SETTINGS -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="bi bi-book me-2 text-primary"></i>
                            <span>2. Learning Settings</span>
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Default Level -->
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-semibold text-dark">Default Level Pembelajaran Pengguna</label>
                                <select name="default_level_id" class="form-select form-select-sm">
                                    <?php if (!empty($levels)): ?>
                                        <?php foreach ($levels as $lvl): ?>
                                            <option value="<?= (int)$lvl['id'] ?>" <?= $defaultLvl === (int)$lvl['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted fs-xs d-block mt-1">Level default saat pengguna baru pertama kali mendaftar.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: SYSTEM & INFORMATION (SIDEBAR) -->
            <div class="col-12 col-lg-4">
                
                <!-- System Configuration -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="bi bi-cpu me-2 text-primary"></i>
                            <span>3. System Configuration</span>
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <!-- Maintenance Mode Toggle -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-dark d-block">Maintenance Mode</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="maintenance_mode" value="1" id="maintenanceSwitch" <?= $maintMode === 1 ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="maintenanceSwitch">
                                    Status: <strong class="<?= $maintMode === 1 ? 'text-danger' : 'text-success' ?>"><?= $maintMode === 1 ? 'MAINTENANCE (OFFLINE)' : 'ONLINE' ?></strong>
                                </label>
                            </div>
                            <small class="text-muted fs-xs d-block mt-1">
                                Jika diaktifkan, pengguna umum tidak dapat mengakses materi/latihan.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Read-Only System Information -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="bi bi-info-square me-2 text-primary"></i>
                            <span>Informasi Sistem (Read-Only)</span>
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush fs-xs">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-2.5">
                                <span class="text-muted">Aplikasi</span>
                                <strong class="text-dark">EMU Japan</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-2.5">
                                <span class="text-muted">Versi Aplikasi</span>
                                <span class="badge bg-secondary-subtle text-dark fw-bold"><?= htmlspecialchars($system['app_version'] ?? '1.0.0', ENT_QUOTES, 'UTF-8') ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-2.5">
                                <span class="text-muted">Versi PHP</span>
                                <strong class="text-dark"><?= PHP_VERSION ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-2.5">
                                <span class="text-muted">Database Engine</span>
                                <strong class="text-dark">MySQL PDO</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-2.5">
                                <span class="text-muted">Environment</span>
                                <span class="badge bg-info-subtle text-info-emphasis fw-bold"><?= htmlspecialchars($system['environment'] ?? 'Development', ENT_QUOTES, 'UTF-8') ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- TOMBOL SIMPAN -->
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between p-3 bg-white border-top rounded-3 shadow-sm">
                    <div class="text-muted fs-xs">
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                        <span>Perubahan akan langsung diterapkan ke seluruh sistem aplikasi.</span>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary fw-medium px-4 d-inline-flex align-items-center gap-1.5 rounded-2 shadow-sm">
                        <i class="bi bi-check-lg fs-6" aria-hidden="true"></i>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>