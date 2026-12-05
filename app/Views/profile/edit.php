<?php
/**
 * File        : app/Views/profile/edit.php
 * Deskripsi   : View Halaman Edit Profil Pengguna (EMU Japan Standard)
 * Data Payload: $profile (array)
 */

$pageTemplate = 'profile';
$baseUrl      = rtrim(BASE_URL ?? '', '/');

// Resolusi Data Payload Controller
$p = is_array($profile ?? null) ? $profile : [];

// 1. Resolusi Path Avatar User Saat Ini
$currentAvatar = !empty($p['avatar']) ? $p['avatar'] : ($_SESSION['avatar'] ?? 'avatar-1.png');

if (str_contains($currentAvatar, 'http://') || str_contains($currentAvatar, 'https://')) {
    $currentAvatarUrl = $currentAvatar;
} else {
    $cleanPath = ltrim($currentAvatar, '/');
    if (preg_match('/^avatar-\d+\.png$/i', $cleanPath)) {
        $cleanPath = 'assets/images/avatar/' . $cleanPath;
    }
    if (!str_starts_with($cleanPath, 'public/')) {
        $cleanPath = 'public/' . $cleanPath;
    }
    $currentAvatarUrl = function_exists('url') ? url($cleanPath) : $baseUrl . '/' . $cleanPath;
}

$userEmail    = !empty($p['email']) ? $p['email'] : ($_SESSION['email'] ?? 'Belum diisi');
$isGoogleUser = ($p['auth_provider'] ?? '') === 'google';
$birthDateVal = !empty($p['birth_date']) && $p['birth_date'] !== '0000-00-00' ? $p['birth_date'] : '';
?>

<main class="profile-page py-4 py-md-5">
    <div class="container-emu">

        <!-- ALERTS NOTIFIKASI -->
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 border-0 bg-success bg-opacity-10 text-success fw-semibold" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars((string)$_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 border-0 bg-danger bg-opacity-10 text-danger fw-semibold" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars((string)$_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- HEADER NAVIGATION -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Edit Profil</h3>
                <p class="text-muted small mb-0">Kelola informasi pribadi dan keamanan akun Anda</p>
            </div>
            <a href="<?= function_exists('url') ? url('profile') : $baseUrl . '/profile' ?>" class="btn btn-outline-secondary rounded-pill px-3 py-1.5 small fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Profil
            </a>
        </div>

        <div class="row g-4">
            
            <!-- LEFT COLUMN: EDIT DATA PROFIL UTAMA -->
            <div class="col-lg-8">
                <div class="card border-0 rounded-4 bg-white p-4 p-md-5 shadow-sm border border-light-subtle">
                    <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">
                        <i class="bi bi-person-gear text-danger me-2"></i> Informasi Pribadi
                    </h5>

                    <form action="<?= function_exists('url') ? url('profile/update') : $baseUrl . '/profile/update' ?>" method="POST">
                        
                        <!-- Pilihan Avatar -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase d-block mb-3">Pilih Avatar Profil</label>
                            
                            <!-- Avatar Preview Aktif -->
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img id="selectedAvatarPreview" 
                                     src="<?= $currentAvatarUrl ?>" 
                                     alt="Preview Avatar" 
                                     class="rounded-circle object-fit-cover shadow-2xs border border-2 border-danger" 
                                     style="width: 70px; height: 70px;"
                                     onerror="this.onerror=null;this.src='<?= function_exists('url') ? url('public/assets/images/avatar/avatar-1.png') : $baseUrl . '/public/assets/images/avatar/avatar-1.png' ?>';">
                                <div>
                                    <span class="fw-semibold text-dark d-block">Avatar Saat Ini</span>
                                    <small class="text-muted">Klik opsi avatar di bawah untuk mengganti</small>
                                </div>
                            </div>

                            <!-- List Pilihan Avatar (avatar-1.png s/d avatar-12.png) -->
                            <input type="hidden" name="avatar" id="avatarInput" value="<?= htmlspecialchars((string)$currentAvatar, ENT_QUOTES, 'UTF-8') ?>">
                            
                            <div class="d-flex flex-wrap gap-2 p-3 bg-light rounded-4 border border-light-subtle">
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                    <?php 
                                        $avName = "avatar-{$i}.png";
                                        $avUrl  = function_exists('url') 
                                            ? url("public/assets/images/avatar/{$avName}") 
                                            : $baseUrl . "/public/assets/images/avatar/{$avName}";
                                        $isSelected = ($currentAvatar === $avName);
                                    ?>
                                    <button type="button" 
                                            class="btn p-1 rounded-circle border-0 avatar-option <?= $isSelected ? 'active-avatar' : '' ?>" 
                                            data-avatar="<?= $avName ?>" 
                                            data-url="<?= $avUrl ?>"
                                            onclick="selectAvatar(this)"
                                            style="transition: transform 0.2s;">
                                        <img src="<?= $avUrl ?>" 
                                             alt="Avatar <?= $i ?>" 
                                             class="rounded-circle object-fit-cover border <?= $isSelected ? 'border-danger border-2' : 'border-white' ?>" 
                                             style="width: 48px; height: 48px;">
                                    </button>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control form-control-lg rounded-3 fs-6" 
                                   id="name" 
                                   name="name" 
                                   value="<?= htmlspecialchars((string)($p['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" 
                                   required>
                        </div>

                        <!-- Username -->
                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold small text-muted text-uppercase">Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3 bg-light text-muted">@</span>
                                <input type="text" 
                                       class="form-control form-control-lg rounded-end-3 fs-6" 
                                       id="username" 
                                       name="username" 
                                       value="<?= htmlspecialchars((string)($p['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" 
                                       required>
                            </div>
                        </div>

                        <!-- Email (Readonly) -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Email</label>
                            <input type="email" 
                                   class="form-control form-control-lg rounded-3 fs-6 bg-light text-muted" 
                                   value="<?= htmlspecialchars((string)$userEmail, ENT_QUOTES, 'UTF-8') ?>" 
                                   disabled>
                            <small class="text-muted extra-small">Email tidak dapat diubah secara langsung demi keamanan akun.</small>
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="mb-4">
                            <label for="birth_date" class="form-label fw-bold small text-muted text-uppercase">Tanggal Lahir</label>
                            <input type="date" 
                                   class="form-control form-control-lg rounded-3 fs-6" 
                                   id="birth_date" 
                                   name="birth_date" 
                                   value="<?= htmlspecialchars((string)$birthDateVal, ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="<?= function_exists('url') ? url('profile') : $baseUrl . '/profile' ?>" class="btn btn-light rounded-pill px-4 py-2 fw-semibold">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 fw-bold">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- RIGHT COLUMN: GANTI PASSWORD & HAPUS AKUN -->
            <div class="col-lg-4 d-flex flex-column gap-4">
                
                <!-- GANTI PASSWORD -->
                <div class="card border-0 rounded-4 bg-white p-4 shadow-sm border border-light-subtle">
                    <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                        <i class="bi bi-shield-lock text-danger me-2"></i> Ubah Password
                    </h5>

                    <?php if ($isGoogleUser): ?>
                        <div class="p-3 bg-light rounded-3 text-center border border-light-subtle">
                            <i class="bi bi-google text-danger fs-3 d-block mb-2"></i>
                            <p class="small text-muted mb-0">
                                Anda mendaftar menggunakan **Google Login**. Pengaturan password tidak tersedia untuk metode login ini.
                            </p>
                        </div>
                    <?php else: ?>
                        <form action="<?= function_exists('url') ? url('profile/password') : $baseUrl . '/profile/password' ?>" method="POST">
                            <div class="mb-3">
                                <label for="current_password" class="form-label fw-bold small text-muted text-uppercase">Password Saat Ini</label>
                                <input type="password" class="form-control rounded-3" id="current_password" name="current_password" required>
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label fw-bold small text-muted text-uppercase">Password Baru</label>
                                <input type="password" class="form-control rounded-3" id="new_password" name="new_password" required minlength="6">
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label fw-bold small text-muted text-uppercase">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control rounded-3" id="confirm_password" name="confirm_password" required minlength="6">
                            </div>

                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill py-2 fw-bold small mt-2">
                                Update Password
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- HAPUS AKUN -->
                <div class="card border-0 rounded-4 bg-white p-4 shadow-sm border border-danger-subtle bg-danger bg-opacity-10">
                    <h5 class="fw-bold text-danger mb-2">
                        <i class="bi bi-exclamation-octagon me-2"></i> Hapus Akun
                    </h5>
                    <p class="small text-muted mb-3">
                        Tindakan ini permanen. Semua data progres belajar dan pencapaian Anda akan dihapus.
                    </p>

                    <button type="button" class="btn btn-danger w-100 rounded-pill py-2 fw-bold small" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        Hapus Akun Saya
                    </button>
                </div>

            </div>

        </div>

    </div>
</main>

<!-- MODAL KONFIRMASI HAPUS AKUN -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="deleteAccountModalLabel">Konfirmasi Hapus Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= function_exists('url') ? url('profile/delete') : $baseUrl . '/profile/delete' ?>" method="POST">
                <div class="modal-body py-3">
                    <p class="small text-muted mb-3">
                        Ketik kata <strong class="text-danger">HAPUS</strong> di bawah ini untuk mengonfirmasi penghapusan akun Anda secara permanen.
                    </p>
                    <input type="text" class="form-control rounded-3 text-center fw-bold" name="confirm_delete" placeholder="HAPUS" required>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Ya, Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/**
 * Helper JavaScript untuk memilih Avatar
 */
function selectAvatar(btn) {
    // Reset border pada pilihan avatar lain
    document.querySelectorAll('.avatar-option').forEach(el => {
        el.classList.remove('active-avatar');
        const img = el.querySelector('img');
        if (img) {
            img.classList.remove('border-danger', 'border-2');
            img.classList.add('border-white');
        }
    });

    // Highlight opsi yang dipilih
    btn.classList.add('active-avatar');
    const selectedImg = btn.querySelector('img');
    if (selectedImg) {
        selectedImg.classList.remove('border-white');
        selectedImg.classList.add('border-danger', 'border-2');
    }

    // Update hidden input dan image preview
    const avatarName = btn.getAttribute('data-avatar');
    const avatarUrl  = btn.getAttribute('data-url');

    document.getElementById('avatarInput').value = avatarName;
    const previewImg = document.getElementById('selectedAvatarPreview');
    if (previewImg && avatarUrl) {
        previewImg.src = avatarUrl;
    }
}
</script>