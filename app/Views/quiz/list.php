<?php
/**
 * View Component: Collection Bento Cards Kategori Kuis (Clean Footer Layout & Separator Line)
 * File: app/Views/quiz/list.php
 * System: EMU Japan Design System v2.3
 * 
 * @var array $filteredLevels
 * @var array $levels
 */

$levelsData = $filteredLevels ?? $levels ?? [];
$baseUrl    = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');
?>

<?php if (!empty($levelsData)): ?>
    <!-- Grid Responsive Simetris: 12 (HP), 6 (Tablet = 2 Kolom), 4 (Desktop = 3 Kolom) -->
    <div class="row g-3 g-md-4" id="quizCategoryGrid">
        <?php foreach ($levelsData as $levelIndex => $level): ?>
            <?php if (!empty($level['categories'])): ?>
                <?php foreach ($level['categories'] as $catIndex => $category): ?>
                    <?php 
                        $catQuizzes          = $category['quizzes'] ?? [];
                        $totalCatQuizzes     = (int)($category['total_quiz'] ?? count($catQuizzes));
                        $catCompletedQuizzes = (int)($category['completed_quiz'] ?? 0);
                        $catPercent          = $totalCatQuizzes > 0 ? min(100, round(($catCompletedQuizzes / $totalCatQuizzes) * 100)) : 0;

                        $catSlug     = $category['slug'] ?? $category['id'] ?? '';
                        $categoryUrl = function_exists('url') 
                            ? url('quiz/category/' . $catSlug) 
                            : $baseUrl . '/quiz/category/' . $catSlug;

                        $catName     = function_exists('e') ? e($category['name'] ?? '') : htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8');
                        $catDesc     = function_exists('e') ? e($category['description'] ?? '') : htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8');
                        
                        // Formatting Level Badge Simple (N5, N4, N5-N4, dll)
                        $rawLevel    = $level['name'] ?? $category['level_name'] ?? 'N5';
                        $levelBadge  = strtoupper(trim(str_replace('JLPT', '', $rawLevel)));
                    ?>

                    <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                        <!-- Bento Card Clickable Link -->
                        <a href="<?= $categoryUrl ?>" class="quiz-category-card-link w-100">
                            <div class="quiz-category-card card h-100 border-emu rounded-emu-lg bg-white overflow-hidden shadow-emu-sm transition-all d-flex flex-column justify-content-between">
                                
                                <div>
                                    <!-- 1. HEADER BOX MERAH (JUDUL SPOTLIGHT UTAMA) -->
                                    <div class="quiz-card-header-box p-4 d-flex align-items-center justify-content-between">
                                        <h3 class="h6 fw-bold text-white mb-0 text-truncate flex-grow-1" title="<?= $catName ?>">
                                            <?= $catName ?>
                                        </h3>
                                    </div>

                                    <!-- 2. BODY CARD (DESKRIPSI KATEGORI) -->
                                    <div class="quiz-card-body p-4">
                                        <?php if (!empty($catDesc)): ?>
                                            <p class="category-desc text-emu-muted extra-small mb-0 line-clamp-2">
                                                <?= $catDesc ?>
                                            </p>
                                        <?php else: ?>
                                            <p class="category-desc text-emu-muted extra-small mb-0 fst-italic">
                                                Latihan soal dan evaluasi kuis untuk topik <?= $catName ?>.
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- 3. FOOTER CARD (PROGRES + GARIS PEMISAH + BADGE LEVEL KIRI & PANAH KANAN) -->
                                <div class="quiz-card-footer p-4 pt-0">
                                    
                                    <!-- Status Kuantitas & Persentase Progres -->
                                    <div class="d-flex align-items-center justify-content-between extra-small text-emu-muted mb-2">
                                        <span class="category-counter-text">
                                            <strong class="text-dark"><?= $catCompletedQuizzes ?></strong> dari <strong class="text-dark"><?= $totalCatQuizzes ?></strong> dikerjakan
                                        </span>
                                        <span class="fw-semibold text-emu-red ms-2 flex-shrink-0">
                                            <?= $catPercent ?>%
                                        </span>
                                    </div>

                                    <!-- Mini Smooth Progress Bar -->
                                    <div class="progress category-progress mb-3">
                                        <div class="progress-bar"
                                             role="progressbar"
                                             style="width: <?= $catPercent ?>%;"
                                             aria-valuenow="<?= $catPercent ?>"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                        </div>
                                    </div>

                                    <!-- BARIS BAWAH: GARIS PEMISAH + BADGE LEVEL (KIRI) & IKON PANAH (KANAN) -->
                                    <div class="quiz-card-action d-flex align-items-center justify-content-between pt-3 border-top">
                                        <span class="category-footer-badge flex-shrink-0">
                                            <?= $levelBadge ?>
                                        </span>
                                        <span class="action-arrow-icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0">
                                            <i class="bi bi-arrow-right fs-6"></i>
                                        </span>
                                    </div>

                                </div>

                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

<?php else: ?>
    <!-- Empty State -->
    <div class="card border-emu rounded-emu-lg shadow-emu-sm p-4 p-md-5 text-center bg-white my-3">
        <div class="mb-2 text-danger opacity-75">
            <i class="bi bi-inbox fs-1"></i>
        </div>
        <h3 class="fw-bold text-dark fs-6 mb-1">Tidak Ada Kategori Kuis</h3>
        <p class="text-emu-muted small mb-0">Coba ubah kata kunci pencarian atau sesuaikan filter level & status.</p>
    </div>
<?php endif; ?>