<?php
/**
 * Component Filter Periode Hari (Analytics)
 * File: app/Views/admin/analytics/filter.php
 * @var int $selectedDays
 */

$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
?>

<div class="btn-group p-1 bg-white rounded-3 shadow-sm border" role="group" aria-label="Periode Analytics">
    <a href="<?= BASE_URL ?>admin/analytics?days=1" 
       class="btn btn-sm <?= ($selectedDays === 1) ? 'btn-primary shadow-xs' : 'btn-light text-secondary border-0' ?> fw-semibold px-3">
       1 Hari
    </a>
    <a href="<?= BASE_URL ?>admin/analytics?days=7" 
       class="btn btn-sm <?= ($selectedDays === 7) ? 'btn-primary shadow-xs' : 'btn-light text-secondary border-0' ?> fw-semibold px-3">
       7 Hari
    </a>
    <a href="<?= BASE_URL ?>admin/analytics?days=30" 
       class="btn btn-sm <?= ($selectedDays === 30) ? 'btn-primary shadow-xs' : 'btn-light text-secondary border-0' ?> fw-semibold px-3">
       30 Hari
    </a>
    <a href="<?= BASE_URL ?>admin/analytics?days=365" 
       class="btn btn-sm <?= ($selectedDays === 365) ? 'btn-primary shadow-xs' : 'btn-light text-secondary border-0' ?> fw-semibold px-3">
       1 Tahun
    </a>
</div>