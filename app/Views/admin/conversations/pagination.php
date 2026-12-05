<?php
/**
 * View Partial: Conversations Pagination - EMU Japan
 * File: app/Views/admin/conversations/pagination.php
 */

$currentPage = (int) ($pagination['current_page'] ?? 1);
$totalPages  = (int) ($pagination['total_pages'] ?? 1);
$totalRows   = (int) ($pagination['total_rows'] ?? 0);
?>

<?php if ($totalPages > 1): ?>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 fs-xs">
        <div class="text-muted">
            Menampilkan halaman <strong><?= $currentPage ?></strong> dari <strong><?= $totalPages ?></strong> (Total <strong><?= $totalRows ?></strong> percakapan)
        </div>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                <a class="page-link page-ajax" href="#" data-page="<?= $currentPage - 1 ?>">Previous</a>
            </li>
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="page-item <?= ($p === $currentPage) ? 'active' : '' ?>">
                    <a class="page-link page-ajax" href="#" data-page="<?= $p ?>"><?= $p ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link page-ajax" href="#" data-page="<?= $currentPage + 1 ?>">Next</a>
            </li>
        </ul>
    </div>
<?php endif; ?>