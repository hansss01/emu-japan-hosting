<?php
/**
 * View: Detail Pengguna - EMU Japan
 * File: app/Views/admin/users/detail.php
 */

if (!function_exists('get_user_avatar_url')) {
    function get_user_avatar_url(?string $avatar): string {
        if (empty($avatar) || $avatar === 'default-avatar.png' || $avatar === 'default.png') {
            return BASE_URL . 'public/assets/images/avatar/avatar-1.png';
        }

        if (filter_var($avatar, FILTER_VALIDATE_URL)) {
            return $avatar;
        }

        $filename = basename($avatar);
        $filename = preg_replace('/avatar-0*(\d+)\.(png|jpg|jpeg|webp)/i', 'avatar-$1.$2', $filename);

        return BASE_URL . 'public/assets/images/avatar/' . $filename;
    }
}

$name        = htmlspecialchars($user['name'] ?? 'User', ENT_QUOTES, 'UTF-8');
$username    = htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8');
$email       = htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8');
$role        = htmlspecialchars($user['role'] ?? 'user', ENT_QUOTES, 'UTF-8');
$levelName   = htmlspecialchars($user['level_name'] ?? 'Unassigned', ENT_QUOTES, 'UTF-8');
$provider    = strtolower($user['auth_provider'] ?? 'local');

// URL Avatar Safe
$avatarUrl   = get_user_avatar_url($user['avatar'] ?? null);
$initial     = strtoupper(substr($name, 0, 1));

$createdDate = !empty($user['created_at']) ? date('d M Y, H:i', strtotime($user['created_at'])) : '-';
$lastLogin   = !empty($user['last_login_at']) ? date('d M Y, H:i', strtotime($user['last_login_at'])) : 'Belum pernah';

// Ambil Statistik Aktivitas dari user_learning_progress & quiz_attempts
$totalCompleted      = (int) ($activity['completed_items'] ?? 0);
$completedMaterials  = (int) ($activity['completed_materials'] ?? 0);
$completedVocab      = (int) ($activity['completed_vocab'] ?? 0);
$completedFlashcards = (int) ($activity['completed_flashcards'] ?? 0);

// Total Percobaan Kuis Dikerjakan (Prioritas dari quiz_attempts, fallback ke user_learning_progress)
$quizAttempts = (int) ($activity['quiz_attempts'] ?? 0);
if ($quizAttempts === 0 && !empty($activity['completed_quizzes'])) {
    $quizAttempts = (int) $activity['completed_quizzes'];
}
?>

<div class="users-container">
    <!-- Header Section -->
    <div class="admin-page-header mb-4">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-person-badge text-primary me-2" aria-hidden="true"></i>
                <span>Profil Pengguna</span>
            </h1>
            <p>Detail informasi akun dan aktivitas pembelajaran EMU Japan.</p>
        </div>
        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/users" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
            <a href="<?= BASE_URL ?>admin/users/<?= (int)$user['id'] ?>/edit" class="btn-admin btn-admin-primary">
                <i class="bi bi-pencil" aria-hidden="true"></i>
                <span>Edit Akun</span>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Profil -->
        <div class="col-12 col-lg-4">
            <div class="admin-card text-center h-100">
                <div class="mx-auto mb-3">
                    <img src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8') ?>" 
                         alt="<?= $name ?>" 
                         class="rounded-circle object-fit-cover shadow-sm border" 
                         width="96" height="96"
                         onerror="this.onerror=null; this.src='<?= BASE_URL ?>public/assets/images/avatar/avatar-1.png';">
                </div>

                <h5 class="fw-bold text-dark mb-0"><?= $name ?></h5>
                <span class="text-muted small">@<?= $username ?></span>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <span class="badge-admin badge-info"><?= $levelName ?></span>
                    <?php if ($role === 'admin'): ?>
                        <span class="badge-admin badge-danger">
                            <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>Admin
                        </span>
                    <?php else: ?>
                        <span class="badge-admin badge-info">User</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Detail Information & Activity -->
        <div class="col-12 col-lg-8">
            
            <!-- Information Card -->
            <div class="admin-card mb-4">
                <div class="admin-card-header mb-3">
                    <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold">
                        <i class="bi bi-person-vcard me-2 text-primary" aria-hidden="true"></i>
                        <span>Informasi Akun</span>
                    </h6>
                </div>
                <div class="row g-3 fs-7">
                    <div class="col-6 col-md-4 text-muted">Email</div>
                    <div class="col-6 col-md-8 fw-semibold text-dark"><?= $email ?></div>

                    <div class="col-6 col-md-4 text-muted">Metode Autentikasi</div>
                    <div class="col-6 col-md-8">
                        <?php if ($provider === 'google'): ?>
                            <span class="badge-admin badge-danger"><i class="bi bi-google me-1" aria-hidden="true"></i>Google</span>
                        <?php else: ?>
                            <span class="badge-admin badge-info">Local</span>
                        <?php endif; ?>
                    </div>

                    <div class="col-6 col-md-4 text-muted">Usia / Tanggal Lahir</div>
                    <div class="col-6 col-md-8 text-dark">
                        <?= !empty($user['age']) ? $user['age'] . ' Tahun' : '-' ?> 
                        <?= !empty($user['birth_date']) ? '(' . date('d M Y', strtotime($user['birth_date'])) . ')' : '' ?>
                    </div>

                    <div class="col-6 col-md-4 text-muted">Tanggal Terdaftar</div>
                    <div class="col-6 col-md-8 text-dark"><?= $createdDate ?></div>

                    <div class="col-6 col-md-4 text-muted">Login Terakhir</div>
                    <div class="col-6 col-md-8 text-dark"><?= $lastLogin ?></div>
                </div>
            </div>

            <!-- Activity Summary Card -->
            <div class="admin-card">
                <div class="admin-card-header mb-3">
                    <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold">
                        <i class="bi bi-journal-check me-2 text-primary" aria-hidden="true"></i>
                        <span>Ringkasan Progres Belajar</span>
                    </h6>
                </div>

                <div class="row g-3">
                    <!-- Materi Selesai -->
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-2 text-center border h-100">
                            <span class="text-muted fs-xs d-block mb-1">Materi Selesai</span>
                            <h4 class="fw-bold text-success mb-0"><?= number_format($completedMaterials) ?></h4>
                        </div>
                    </div>

                    <!-- Kuis Dikerjakan -->
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-2 text-center border h-100">
                            <span class="text-muted fs-xs d-block mb-1">Kuis Dikerjakan</span>
                            <h4 class="fw-bold text-primary mb-0"><?= number_format($quizAttempts) ?>x</h4>
                        </div>
                    </div>

                    <!-- Kosakata & Kamus -->
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-2 text-center border h-100">
                            <span class="text-muted fs-xs d-block mb-1">Kosakata & Kamus</span>
                            <h4 class="fw-bold text-info mb-0"><?= number_format($completedVocab) ?></h4>
                        </div>
                    </div>

                    <!-- Flashcards -->
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-2 text-center border h-100">
                            <span class="text-muted fs-xs d-block mb-1">Flashcard</span>
                            <h4 class="fw-bold text-warning mb-0"><?= number_format($completedFlashcards) ?></h4>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center fs-xs text-muted">
                    <span>Total Keseluruhan Konten Selesai: <strong class="text-dark"><?= number_format($totalCompleted) ?></strong> item</span>
                </div>
            </div>

        </div>
    </div>
</div>