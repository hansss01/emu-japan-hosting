<?php
/**
 * Sub-view: Users Filters & Search Bar - EMU Japan
 * File: app/Views/admin/users/filters.php
 */

$searchVal     = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedLevel = (int) ($filters['level_id'] ?? 0);
$selectedRole  = htmlspecialchars($filters['role'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedSort  = strtolower($filters['sort'] ?? 'desc');
$selectedDays  = (int) ($filters['days'] ?? $selectedDays ?? 30);

$hasActiveFilter = !empty($searchVal) || !empty($selectedLevel) || !empty($selectedRole) || $selectedDays !== 30 || $selectedSort !== 'desc';
?>

<div class="admin-filter mb-4">
    <form method="GET" action="<?= BASE_URL ?>admin/users" id="usersFilterForm" class="w-100">
        <div class="row g-2 align-items-center">
            
            <!-- 1. Input Search Realtime -->
            <div class="col-12 col-md-4 col-lg-3">
                <div class="admin-filter-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" 
                           name="search" 
                           class="form-control-admin" 
                           placeholder="Cari nama, username, email..." 
                           value="<?= $searchVal ?>"
                           autocomplete="off"
                           aria-label="Cari pengguna">
                </div>
            </div>

            <!-- 2. Filter Level JLPT -->
            <div class="col-6 col-md-2 col-lg-2">
                <select name="level_id" class="form-select-admin" onchange="this.form.submit()" aria-label="Filter Level JLPT">
                    <option value="">Semua Level</option>
                    <?php if (!empty($levels)): ?>
                        <?php foreach ($levels as $lvl): ?>
                            <option value="<?= (int)$lvl['id'] ?>" <?= $selectedLevel === (int)$lvl['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- 3. Filter Role -->
            <div class="col-6 col-md-2 col-lg-2">
                <select name="role" class="form-select-admin" onchange="this.form.submit()" aria-label="Filter Role Pengguna">
                    <option value="">Semua Role</option>
                    <option value="user" <?= $selectedRole === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $selectedRole === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <!-- 4. Filter Periode Pendaftaran -->
            <div class="col-6 col-md-2 col-lg-2">
                <select name="days" class="form-select-admin" onchange="this.form.submit()" aria-label="Filter Periode Pendaftaran">
                    <option value="1" <?= $selectedDays === 1 ? 'selected' : '' ?>>1 Hari Terakhir</option>
                    <option value="7" <?= $selectedDays === 7 ? 'selected' : '' ?>>7 Hari Terakhir</option>
                    <option value="30" <?= $selectedDays === 30 ? 'selected' : '' ?>>30 Hari Terakhir</option>
                    <option value="365" <?= $selectedDays === 365 ? 'selected' : '' ?>>365 Hari Terakhir</option>
                </select>
            </div>

            <!-- 5. Urutan (Sort) & Reset Button -->
            <div class="col-6 col-md-2 col-lg-3 ms-auto d-flex gap-2 justify-content-end">
                <select name="sort" class="form-select-admin" onchange="this.form.submit()" aria-label="Urutkan Pengguna">
                    <option value="desc" <?= $selectedSort === 'desc' ? 'selected' : '' ?>>Terbaru ↓</option>
                    <option value="asc" <?= $selectedSort === 'asc' ? 'selected' : '' ?>>Terlama ↑</option>
                </select>

                <?php if ($hasActiveFilter): ?>
                    <a href="<?= BASE_URL ?>admin/users" class="btn-admin btn-admin-secondary text-nowrap" title="Reset Filter" aria-label="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                        <span>Reset</span>
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </form>
</div>