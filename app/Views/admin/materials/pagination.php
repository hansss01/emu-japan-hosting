<?php
/**
 * Sub-view: Materials Pagination Component - EMU Japan
 * File: app/Views/admin/materials/pagination.php
 *
 * @var array $pagination Metadata paginasi
 * @var array $filters    Filter aktif
 */

$totalRows   = (int) ($pagination['total_rows'] ?? 0);
$currentPage = (int) ($pagination['current_page'] ?? 1);
$perPage     = (int) ($pagination['per_page'] ?? 10);
$totalPages  = (int) ($pagination['total_pages'] ?? 1);

if ($totalRows === 0) {
    return; // Sembunyikan pagination jika data kosong
}

$from = ($currentPage - 1) * $perPage + 1;
$to   = min($currentPage * $perPage, $totalRows);

// Rebuild query parameters (Bersihkan parameter kosong dan 'page')
$queryParams = array_filter($filters ?? [], function ($val) {
    return $val !== null && $val !== '';
});
unset($queryParams['page']);
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">
    <!-- Info Text -->
    <div class="text-muted fs-xs text-center text-md-start">
        Menampilkan <strong><?= $from ?></strong> - <strong><?= $to ?></strong> dari <strong><?= number_format($totalRows) ?></strong> materi
    </div>

    <!-- Pagination Links -->
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Materials Page Navigation">
            <ul class="pagination pagination-sm mb-0">
                
                <!-- Previous Button -->
                <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                    <?php 
                        $prevParams = array_merge($queryParams, ['page' => $currentPage - 1]);
                        $prevUrl    = BASE_URL . 'admin/materials?' . http_build_query($prevParams);
                    ?>
                    <a class="page-link" href="<?= $prevUrl ?>" aria-label="Sebelumnya">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </a>
                </li>

                <!-- Page Numbers -->
                <?php
                $startPage = max(1, $currentPage - 2);
                $endPage   = min($totalPages, $currentPage + 2);

                if ($startPage > 1) {
                    $firstParams = array_merge($queryParams, ['page' => 1]);
                    echo '<li class="page-item"><a class="page-link" href="' . BASE_URL . 'admin/materials?' . http_build_query($firstParams) . '">1</a></li>';
                    if ($startPage > 2) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }

                for ($p = $startPage; $p <= $endPage; $p++) {
                    $pageParams  = array_merge($queryParams, ['page' => $p]);
                    $pageUrl     = BASE_URL . 'admin/materials?' . http_build_query($pageParams);
                    $activeClass = ($p === $currentPage) ? 'active fw-bold' : '';
                    echo '<li class="page-item ' . $activeClass . '"><a class="page-link" href="' . $pageUrl . '">' . $p . '</a></li>';
                }

                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    $lastParams = array_merge($queryParams, ['page' => $totalPages]);
                    echo '<li class="page-item"><a class="page-link" href="' . BASE_URL . 'admin/materials?' . http_build_query($lastParams) . '">' . $totalPages . '</a></li>';
                }
                ?>

                <!-- Next Button -->
                <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                    <?php 
                        $nextParams = array_merge($queryParams, ['page' => $currentPage + 1]);
                        $nextUrl    = BASE_URL . 'admin/materials?' . http_build_query($nextParams);
                    ?>
                    <a class="page-link" href="<?= $nextUrl ?>" aria-label="Berikutnya">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                </li>

            </ul>
        </nav>
    <?php endif; ?>
</div>