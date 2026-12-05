<?php
/**
 * View: Form Tambah / Edit Pengguna - EMU Japan
 * File: app/Views/admin/users/form.php
 */

$isEdit = !empty($user) && isset($user['id']);
$formAction = $isEdit 
    ? BASE_URL . "admin/users/{$user['id']}/edit" 
    : BASE_URL . "admin/users/create";

$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

$name      = htmlspecialchars($old['name'] ?? $user['name'] ?? '', ENT_QUOTES, 'UTF-8');
$username  = htmlspecialchars($old['username'] ?? $user['username'] ?? '', ENT_QUOTES, 'UTF-8');
$email     = htmlspecialchars($old['email'] ?? $user['email'] ?? '', ENT_QUOTES, 'UTF-8');
$role      = $old['role'] ?? $user['role'] ?? 'user';
$levelId   = (int) ($old['level_id'] ?? $user['level_id'] ?? 0);
$age       = $old['age'] ?? $user['age'] ?? '';
$birthDate = $old['birth_date'] ?? $user['birth_date'] ?? '';
$avatar    = htmlspecialchars($old['avatar'] ?? $user['avatar'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<div class="users-container">
    <!-- Header Page -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-person-badge text-primary me-2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' ?></span>
            </h1>
            <p>
                <?= $isEdit ? 'Perbarui peran akses, level JLPT, atau atur ulang password pengguna.' : 'Isi formulir di bawah untuk menambahkan pengguna baru ke platform.' ?>
            </p>
        </div>
        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/users" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    <!-- Flash Error Notification -->
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="admin-card">
        <form method="POST" action="<?= $formAction ?>">
            <div class="row g-3">
                <div class="col-12">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-person-badge me-2 text-primary" aria-hidden="true"></i>
                        <span>Informasi Akun</span>
                    </h6>
                </div>

                <?php if ($isEdit): ?>
                    <div class="col-12 col-md-4">
                        <label class="form-label small text-muted mb-1">Nama Pengguna</label>
                        <input type="text" class="form-control-admin bg-light" value="<?= $name ?>" disabled readonly>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small text-muted mb-1">Username</label>
                        <input type="text" class="form-control-admin bg-light" value="@<?= $username ?>" disabled readonly>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small text-muted mb-1">Email</label>
                        <input type="text" class="form-control-admin bg-light" value="<?= $email ?>" disabled readonly>
                    </div>
                <?php else: ?>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control-admin" value="<?= $name ?>" required placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control-admin" value="<?= $username ?>" required placeholder="Masukkan username">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control-admin" value="<?= $email ?>" required placeholder="Masukkan alamat email">
                    </div>
                <?php endif; ?>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-dark">
                        <?= $isEdit ? 'Atur Ulang Password <span class="text-muted fw-normal">(Kosongkan jika tidak diganti)</span>' : 'Password <span class="text-danger">*</span>' ?>
                    </label>
                    <input type="password" name="password" class="form-control-admin" <?= $isEdit ? '' : 'required' ?> placeholder="••••••••">
                </div>

                <div class="col-12"><hr class="my-2 border-subtle"></div>
                <div class="col-12">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-sliders me-2 text-primary" aria-hidden="true"></i>
                        <span>Level & Hak Akses (Otoritas Admin)</span>
                    </h6>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-dark">Level JLPT</label>
                    <select name="level_id" class="form-select-admin" aria-label="Pilih Level JLPT">
                        <option value="">-- Pilih Level --</option>
                        <?php foreach ($levels as $lvl): ?>
                            <option value="<?= (int)$lvl['id'] ?>" <?= $levelId === (int)$lvl['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-dark">Peran System (Role)</label>
                    <select name="role" class="form-select-admin" aria-label="Pilih Peran Sistem">
                        <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>User (Pengguna Biasa)</option>
                        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin (Pengelola Platform)</option>
                    </select>
                </div>

                <?php if (!$isEdit): ?>
                    <div class="col-12"><hr class="my-2 border-subtle"></div>
                    <div class="col-12">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="bi bi-card-heading me-2 text-primary" aria-hidden="true"></i>
                            <span>Profil Tambahan</span>
                        </h6>
                    </div>

                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold text-dark">Usia (Tahun)</label>
                        <input type="number" name="age" class="form-control-admin" value="<?= $age ?>" min="1" max="100" placeholder="Masukkan usia">
                    </div>

                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold text-dark">Tanggal Lahir</label>
                        <input type="date" name="birth_date" class="form-control-admin" value="<?= $birthDate ?>">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">URL Photo Avatar</label>
                        <input type="url" name="avatar" class="form-control-admin" value="<?= $avatar ?>" placeholder="https://">
                    </div>
                <?php endif; ?>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="<?= BASE_URL ?>admin/users" class="btn-admin btn-admin-secondary">Batal</a>
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                    <span>Simpan Data</span>
                </button>
            </div>
        </form>
    </div>
</div>