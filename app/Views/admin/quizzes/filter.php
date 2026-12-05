<?php
/**
 * Sub-view: Quizzes Filter Component - EMU Japan
 * File: app/Views/admin/quizzes/filter.php
 *
 * @var array $filters    Filter aktif
 * @var array $levels     Daftar level JLPT
 * @var array $categories Daftar kategori kuis
 */

use App\Constants\ContentStatus;

$searchVal        = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedLevel    = (int) ($filters['level_id'] ?? 0);
$selectedCategory = (int) ($filters['category_id'] ?? 0);
$selectedStatus   = isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null ? (int)$filters['status'] : '';
$selectedSort     = strtolower($filters['sort'] ?? 'desc');

$hasActiveFilter  = !empty($searchVal) || !empty($selectedLevel) || !empty($selectedCategory) || $selectedStatus !== '' || $selectedSort !== 'desc';
?>

<div class="admin-filter mb-4">
    <form method="GET" action="<?= BASE_URL ?>admin/quizzes" id="quizzesFilterForm" class="w-100">
        <div class="row g-2 align-items-center">
            
            <!-- 1. Search Bar -->
            <div class="col-12 col-md-3">
                <div class="admin-filter-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" 
                           name="search" 
                           id="searchInput"
                           class="form-control-admin" 
                           placeholder="Cari judul kuis, deskripsi..." 
                           value="<?= $searchVal ?>"
                           autocomplete="off">
                </div>
            </div>

            <!-- 2. Level JLPT -->
            <div class="col-6 col-md-2">
                <select name="level_id" id="filterLevel" class="form-select-admin">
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

            <!-- 3. Kategori -->
            <div class="col-6 col-md-2">
                <select name="category_id" id="filterCategory" class="form-select-admin">
                    <option value="">Semua Kategori</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" data-level="<?= (int)($cat['level_id'] ?? 0) ?>" <?= $selectedCategory === (int)$cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- 4. Status -->
            <div class="col-6 col-md-2">
                <select name="status" id="filterStatus" class="form-select-admin">
                    <option value="">Semua Status</option>
                    <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= $selectedStatus === $val ? 'selected' : '' ?>>
                            <?= $lbl ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 5. Urutan & Reset Button -->
            <div class="col-12 col-md-3 d-flex gap-2 justify-content-end">
                <select name="sort" id="filterSort" class="form-select-admin">
                    <option value="desc" <?= $selectedSort === 'desc' ? 'selected' : '' ?>>Terbaru Diperbarui ↓</option>
                    <option value="asc" <?= $selectedSort === 'asc' ? 'selected' : '' ?>>Terlama Dibuat ↑</option>
                    <option value="order" <?= $selectedSort === 'order' ? 'selected' : '' ?>>Urutan Posisi (1, 2, 3...)</option>
                </select>

                <a href="<?= BASE_URL ?>admin/quizzes" id="resetFilterBtn" class="btn-admin btn-admin-secondary text-nowrap <?= !$hasActiveFilter ? 'd-none' : '' ?>" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            </div>

        </div>
    </form>
</div>

<!-- Script Auto Submit Filter -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('quizzesFilterForm');
    if (!filterForm) return;

    const autoSubmitElements = filterForm.querySelectorAll('select');
    autoSubmitElements.forEach(select => {
        select.addEventListener('change', function () {
            filterForm.submit();
        });
    });

    // Enter Key on Search Input
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let timeout = null;
        searchInput.addEventListener('keyup', function (e) {
            if (e.key === 'Enter') {
                filterForm.submit();
                return;
            }
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                filterForm.submit();
            }, 600);
        });
    }
});
</script>