<?php
/**
 * View Partial: Profile Header & Identitas
 * Location: app/Views/profile/header.php
 */
$isGoogleUser = ($user['auth_provider'] ?? '') === 'google';
$joinDate     = !empty($user['created_at']) ? date('M Y', strtotime($user['created_at'])) : 'Agustus 2026';
$levelCode    = $user['level_code'] ?? 'JLPT N5';
$levelName    = $user['level_name'] ?? 'Beginner';
$displayAge   = !empty($user['birth_date']) ? $calculatedAge : ($user['age'] ?? '-');
$fullName     = $user['name'] ?? 'User EMU Japan';
$username     = $user['username'] ?? 'user';
$email        = $user['email'] ?? '-';
?>

<section class="profile-header-section mb-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white position-relative overflow-hidden">
        <div class="row align-items-center gy-4">
            
            <!-- Avatar & Identitas -->
            <div class="col-md-8">
                <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-4 text-center text-sm-start">
                    
                    <div class="position-relative flex-shrink-0">
                        <img src="<?= htmlspecialchars($avatarSrc, ENT_QUOTES, 'UTF-8') ?>" 
                             alt="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" 
                             class="rounded-circle img-thumbnail shadow-sm border-3 border-danger-subtle"
                             style="width: 110px; height: 110px; object-fit: cover;">
                        
                        <?php if ($isGoogleUser): ?>
                            <span class="position-absolute bottom-0 end-0 bg-white rounded-circle p-1 shadow-sm" title="Akun Terverifikasi Google">
                                <i class="bi bi-patch-check-fill text-primary fs-5"></i>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2 mb-1">
                            <h3 class="fw-extrabold text-dark mb-0"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></h3>
                            
                            <?php if ($isGoogleUser): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2.5 py-1 extra-small fw-bold">
                                    <i class="bi bi-google me-1"></i> Terverifikasi
                                </span>
                            <?php endif; ?>
                        </div>

                        <p class="text-muted fw-semibold mb-2">@<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></p>

                        <!-- Tag Level Bahasa Jepang -->
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1.5 fw-bold extra-small d-inline-block mb-3">
                            <i class="bi bi-translate me-1"></i> 日本語 <?= htmlspecialchars($levelName, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($levelCode, ENT_QUOTES, 'UTF-8') ?>)
                        </span>

                        <!-- Informasi Data Diri -->
                        <div class="d-flex flex-wrap justify-content-center justify-content-sm-start align-items-center gap-3 text-muted micro-text fw-semibold">
                            <span><i class="bi bi-envelope me-1 text-danger"></i> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></span>
                            <span><i class="bi bi-person me-1 text-danger"></i> Umur: <?= htmlspecialchars((string)$displayAge, ENT_QUOTES, 'UTF-8') ?> Thn</span>
                            <span><i class="bi bi-calendar3 me-1 text-danger"></i> Bergabung <?= htmlspecialchars($joinDate, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Tombol Edit Profil -->
            <div class="col-md-4 text-center text-md-end">
                <a href="<?= function_exists('url') ? url('profile/edit') : '/profile/edit' ?>" 
                   class="btn btn-outline-danger rounded-pill px-4 py-2.5 fw-bold shadow-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profil
                </a>
            </div>

        </div>
    </div>
</section>