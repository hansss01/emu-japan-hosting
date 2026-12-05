<?php
/**
 * Sub-view: Users Table Component - EMU Japan
 * File: app/Views/admin/users/table.php
 */function get_user_avatar_url(?string $avatar): ?string {
    if (empty($avatar)) {
        return null;
    }

    // 1. Jika sudah berupa URL eksternal penuh (misal photo Google OAuth)
    if (filter_var($avatar, FILTER_VALIDATE_URL)) {
        return $avatar;
    }

    // 2. Extrak hanya nama file saja (menghapus path liar seperti admin/ar-1.png atau avatar/avatar-01.png)
    $filename = basename($avatar);

    // 3. Normalisasi format nama file: hilangkan nol berlebih jika ada (misal avatar-01.png -> avatar-1.png)
    $filename = preg_replace('/avatar-0*(\d+)\.(png|jpg|jpeg|webp)/i', 'avatar-$1.$2', $filename);

    // 4. Bangun URL publik yang valid mengarah ke folder assets/images/avatar/
    return BASE_URL . 'public/assets/images/avatar/' . $filename;
}
?>

<div class="admin-table-container mb-3">
    <?php if (!empty($users)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>PENGGUNA</th>
                        <th>EMAIL & AUTH</th>
                        <th>LEVEL</th>
                        <th>ROLE</th>
                        <th>LOGIN TERAKHIR</th>
                        <th>TERDAFTAR</th>
                        <th class="text-end" style="min-width: 140px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($users as $u): 
    $userId    = (int) $u['id'];
    $name      = htmlspecialchars($u['name'] ?? 'User', ENT_QUOTES, 'UTF-8');
    $username  = htmlspecialchars($u['username'] ?? '', ENT_QUOTES, 'UTF-8');
    $email     = htmlspecialchars($u['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $role      = htmlspecialchars($u['role'] ?? 'user', ENT_QUOTES, 'UTF-8');
    $levelName = htmlspecialchars($u['level_name'] ?? 'Unassigned', ENT_QUOTES, 'UTF-8');
    $provider  = strtolower($u['auth_provider'] ?? 'local');
    
    // PEMANGGILAN AVATAR URL DENGAN HELPER AMAN
    $avatarUrl = get_user_avatar_url($u['avatar'] ?? null);
    $initial   = strtoupper(substr($name, 0, 1));

    $createdDate = !empty($u['created_at']) ? date('d M Y', strtotime($u['created_at'])) : '-';
    $lastLogin   = !empty($u['last_login_at']) ? date('d M Y, H:i', strtotime($u['last_login_at'])) : 'Belum pernah';
?>
                        <tr>
                            <!-- 1. User Info -->
                            <td>
        <div class="d-flex align-items-center gap-2">
            <?php if ($avatarUrl): ?>
                <img src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8') ?>" 
                     alt="<?= $name ?>" 
                     class="rounded-circle object-fit-cover border" 
                     width="36" height="36"
                     onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <!-- Fallback Initial jika gambar lokal tidak terjangkau -->
                <div class="rounded-circle bg-light text-primary fw-bold align-items-center justify-content-center border" 
                     style="width: 36px; height: 36px; font-size: 0.85rem; display: none;">
                    <?= $initial ?>
                </div>
            <?php else: ?>
                <div class="rounded-circle bg-light text-primary fw-bold d-flex align-items-center justify-content-center border" 
                     style="width: 36px; height: 36px; font-size: 0.85rem;">
                    <?= $initial ?>
                </div>
            <?php endif; ?>

            <div>
                <div class="fw-semibold text-dark lh-sm"><?= $name ?></div>
                <div class="text-muted fs-xs">@<?= $username ?></div>
            </div>
        </div>
    </td>

                            <!-- 2. Email & Auth Provider -->
                            <td>
                                <span class="d-block"><?= $email ?></span>
                                <?php if ($provider === 'google'): ?>
                                    <span class="badge-admin badge-danger" title="Login via Google">
                                        <i class="bi bi-google me-1" aria-hidden="true"></i>Google
                                    </span>
                                <?php else: ?>
                                    <span class="badge-admin badge-info">Local</span>
                                <?php endif; ?>
                            </td>

                            <!-- 3. Level JLPT -->
                            <td>
                                <span class="badge-admin badge-info"><?= $levelName ?></span>
                            </td>

                            <!-- 4. Role -->
                            <td>
                                <?php if ($role === 'admin'): ?>
                                    <span class="badge-admin badge-danger">
                                        <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge-admin badge-info">User</span>
                                <?php endif; ?>
                            </td>

                            <!-- 5. Login Terakhir -->
                            <td class="text-muted fs-xs"><?= $lastLogin ?></td>

                            <!-- 6. Terdaftar -->
                            <td class="text-muted fs-xs"><?= $createdDate ?></td>

                            <!-- 7. Action Buttons -->
                            <td class="text-end">
                                <div class="btn-action-group justify-content-end">
                                    <a href="<?= BASE_URL ?>admin/users/<?= $userId ?>/show" 
                                       class="btn-action btn-action-view" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>

                                    <a href="<?= BASE_URL ?>admin/users/<?= $userId ?>/edit" 
                                       class="btn-action btn-action-edit" 
                                       title="Edit Pengguna">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>

                                    <button type="button" 
                                            class="btn-action btn-action-delete" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteUserModal<?= $userId ?>"
                                            title="Hapus Pengguna">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <!-- Delete Confirmation Modal -->
                                <div class="modal fade text-start" id="deleteUserModal<?= $userId ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-body p-4 text-center">
                                                <div class="rounded-circle bg-light text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                    <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                                </div>
                                                <h6 class="fw-bold text-dark mb-1">Hapus Pengguna?</h6>
                                                <p class="text-muted fs-xs mb-3">
                                                    Akun <strong><?= $name ?></strong> (@<?= $username ?>) akan dihapus permanen beserta seluruh riwayat belajarnya.
                                                </p>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                                        Batal
                                                    </button>
                                                    <form method="POST" action="<?= BASE_URL ?>admin/users/<?= $userId ?>/delete" class="w-100">
                                                        <button type="submit" class="btn-admin btn-admin-primary w-100">
                                                            Ya, Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="admin-empty-state">
            <i class="bi bi-person-x icon" aria-hidden="true"></i>
            <h5>Pengguna Tidak Ditemukan</h5>
            <p>Coba ubah kata kunci pencarian atau sesuaikan filter yang digunakan.</p>
        </div>
    <?php endif; ?>
</div>