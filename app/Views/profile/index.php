<?php
/**
 * File        : app/Views/profile/index.php
 * Deskripsi   : View Halaman Utama Profil Pengguna (EMU Japan Standard v2.3)
 * Data Payload: $profile (array), $stats (array), $achievements (array)
 * 
 * @var array|null $profile
 * @var array|null $stats
 * @var array|null $achievements
 */

$pageTemplate = 'profile';
$baseUrl      = rtrim(BASE_URL ?? '', '/');

// Resolusi Data Payload Controller
$p            = is_array($profile ?? null) ? $profile : [];
$stats        = is_array($stats ?? null) ? $stats : [];
$achievements = is_array($achievements ?? null) ? $achievements : [];

// 1. Resolusi Path Avatar User
$rawAvatar = !empty($p['avatar']) ? $p['avatar'] : ($_SESSION['avatar'] ?? 'avatar-1.png');

if (str_contains($rawAvatar, 'http://') || str_contains($rawAvatar, 'https://')) {
    $avatarUrl = $rawAvatar;
} else {
    $cleanPath = ltrim($rawAvatar, '/');
    if (preg_match('/^avatar-\d+\.png$/i', $cleanPath)) {
        $cleanPath = 'assets/images/avatar/' . $cleanPath;
    }
    if (!str_starts_with($cleanPath, 'public/')) {
        $cleanPath = 'public/' . $cleanPath;
    }
    $avatarUrl = function_exists('url') ? url($cleanPath) : $baseUrl . '/' . $cleanPath;
}

// 2. Email & Provider Autentikasi
$userEmail    = !empty($p['email']) ? $p['email'] : ($_SESSION['email'] ?? 'Belum diisi');
$isGoogleUser = ($p['auth_provider'] ?? '') === 'google';

// 3. Formating Tanggal Lahir & Usia
$birthDateText = 'Belum diisi';
if (!empty($p['birth_date']) && $p['birth_date'] !== '0000-00-00') {
    $ts = strtotime($p['birth_date']);
    if ($ts !== false) {
        $birthDateText = date('d F Y', $ts);
        if (isset($p['age']) && $p['age'] !== null) {
            $birthDateText .= ' <span class="emu-text-muted">(' . (int)$p['age'] . ' tahun)</span>';
        }
    }
}

// 4. Formating Bergabung Sejak (created_at)
$createdAtText = '-';
if (!empty($p['created_at']) && $p['created_at'] !== '0000-00-00 00:00:00') {
    $ts = strtotime($p['created_at']);
    if ($ts !== false) {
        $createdAtText = date('d F Y', $ts);
    }
}
?>

<main class="emu-profile-wrapper py-4">
    <div class="container-emu">

        <!-- ALERTS NOTIFIKASI -->
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 bg-success bg-opacity-10 text-success fw-semibold" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars((string)$_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 border-0 bg-danger bg-opacity-10 text-danger fw-semibold" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars((string)$_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- HEADER CARD PROFIL (GLASS HERO ACCENT) -->
        <div class="emu-about-hero-creative p-4 p-md-5 mb-4 position-relative overflow-hidden">
            <div class="hero-bg-glow"></div>
            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4 position-relative z-1">
                
                <!-- Avatar Profil -->
                <div class="position-relative flex-shrink-0">
                    <img src="<?= $avatarUrl ?>" 
                         alt="<?= htmlspecialchars((string)($p['name'] ?? 'User'), ENT_QUOTES, 'UTF-8') ?>" 
                         class="emu-profile-avatar-lg" 
                         onerror="this.onerror=null;this.src='<?= function_exists('url') ? url('public/assets/images/avatar/avatar-1.png') : $baseUrl . '/public/assets/images/avatar/avatar-1.png' ?>';">
                </div>

                <!-- Detail Utama User & Level JLPT -->
                <div class="flex-grow-1 text-center text-md-start">
                    <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-1">
                        <h1 class="emu-hero-title mb-0 fs-3 me-1">
                            <?= htmlspecialchars((string)($p['name'] ?? 'Pengguna'), ENT_QUOTES, 'UTF-8') ?>
                        </h1>

                        <!-- LEVEL BADGE (JLPT) -->
                        <span class="emu-about-pill-badge" title="Level Pembelajaran JLPT">
                            <i class="bi bi-award me-1"></i> <?= htmlspecialchars((string)($p['level_name'] ?? 'JLPT N5'), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <!-- USERNAME DI BAWAH NAMA -->
                    <p class="emu-profile-username mb-3">@<?= htmlspecialchars((string)($p['username'] ?? 'user'), ENT_QUOTES, 'UTF-8') ?></p>

                    <!-- Navigasi Aksi -->
                    <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2">
                        <a href="<?= function_exists('url') ? url('profile/edit') : $baseUrl . '/profile/edit' ?>" class="btn-emu-glass-red-sm text-decoration-none">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profil
                        </a>
                        <a href="<?= function_exists('url') ? url('achievements') : $baseUrl . '/achievements' ?>" class="btn-emu-glass-dark text-decoration-none">
                            <i class="bi bi-trophy text-warning me-1"></i> Lihat Achievement (<?= count($achievements) ?>)
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="row g-4">
            
            <!-- INFORMASI AKUN (LEFT COLUMN) -->
            <div class="col-lg-4">
                <div class="emu-matte-card p-4 h-100">
                    <h2 class="emu-section-title fs-5 mb-4 pb-2 border-bottom">
                        <i class="bi bi-person-lines-fill text-emu-red me-2"></i> Informasi Akun
                    </h2>

                    <div class="d-flex flex-column gap-3">
                        <!-- USERNAME DI INFORMASI AKUN -->
                        <div>
                            <span class="emu-card-label d-block mb-1">Username</span>
                            <div class="emu-card-value">@<?= htmlspecialchars((string)($p['username'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
                        </div>

                        <!-- EMAIL & GOOGLE BADGE -->
                        <div class="overflow-hidden">
                            <span class="emu-card-label d-block mb-1">Email</span>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="emu-card-value text-break mb-0"><?= htmlspecialchars((string)$userEmail, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if ($isGoogleUser): ?>
                                    <span class="emu-badge-google" title="Masuk via Google">
                                        <i class="bi bi-google text-danger me-1"></i> Google
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div>
                            <span class="emu-card-label d-block mb-1">Tanggal Lahir / Usia</span>
                            <div class="emu-card-value">
                                <?= $birthDateText ?>
                            </div>
                        </div>

                        <div>
                            <span class="emu-card-label d-block mb-1">Bergabung Sejak</span>
                            <div class="emu-card-value">
                                <i class="bi bi-calendar-check text-emu-muted me-1"></i>
                                <?= $createdAtText ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RINGKASAN PROGRES BELAJAR (RIGHT COLUMN) -->
            <div class="col-lg-8">
                <div class="emu-matte-card p-4 p-md-5 h-100">
                    <h2 class="emu-section-title fs-5 mb-4 pb-2 border-bottom">
                        <i class="bi bi-bar-chart-steps text-emu-red me-2"></i> Ringkasan Progres Belajar
                    </h2>

                    <div class="row g-3">
                        <div class="col-6 col-sm-4">
                            <div class="emu-stat-box-creative text-center">
                                <div class="emu-icon-glass mx-auto mb-2">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                                <span class="emu-stat-number d-block mb-1"><?= (int)($stats['materials'] ?? 0) ?></span>
                                <span class="emu-stat-label d-block">Materi Selesai</span>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4">
                            <div class="emu-stat-box-creative text-center">
                                <div class="emu-icon-glass mx-auto mb-2">
                                    <i class="bi bi-layers"></i>
                                </div>
                                <span class="emu-stat-number d-block mb-1"><?= (int)($stats['flashcards'] ?? 0) ?></span>
                                <span class="emu-stat-label d-block">Flashcard Kanji</span>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4">
                            <div class="emu-stat-box-creative text-center">
                                <div class="emu-icon-glass mx-auto mb-2">
                                    <i class="bi bi-patch-question"></i>
                                </div>
                                <span class="emu-stat-number d-block mb-1"><?= (int)($stats['quizzes'] ?? 0) ?></span>
                                <span class="emu-stat-label d-block">Kuis Selesai</span>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4">
                            <div class="emu-stat-box-creative text-center">
                                <div class="emu-icon-glass mx-auto mb-2">
                                    <i class="bi bi-translate"></i>
                                </div>
                                <span class="emu-stat-number d-block mb-1"><?= (int)($stats['dictionary'] ?? 0) ?></span>
                                <span class="emu-stat-label d-block">Kosakata Kamus</span>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4">
                            <div class="emu-stat-box-creative text-center">
                                <div class="emu-icon-glass mx-auto mb-2">
                                    <i class="bi bi-newspaper"></i>
                                </div>
                                <span class="emu-stat-number d-block mb-1"><?= (int)($stats['articles'] ?? 0) ?></span>
                                <span class="emu-stat-label d-block">Artikel Dibaca</span>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4">
                            <div class="emu-stat-box-creative text-center">
                                <div class="emu-icon-glass mx-auto mb-2">
                                    <i class="bi bi-compass"></i>
                                </div>
                                <span class="emu-stat-number d-block mb-1"><?= (int)($stats['guides'] ?? 0) ?></span>
                                <span class="emu-stat-label d-block">Panduan / How-To</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</main>