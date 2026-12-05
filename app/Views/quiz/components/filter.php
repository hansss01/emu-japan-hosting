<?php
/**
 * Component: Filter Bar Quiz
 * File: app/Views/quiz/components/filter.php
 * System: EMU Japan Design System v2.3
 */
?>

<div class="quiz-filter-bar mb-4">
    <div class="card border-0 rounded-emu-lg bg-white p-3 shadow-emu-sm transition-all">
        
        <!-- Mobile Toggle Bar -->
        <button type="button" 
                class="d-flex d-md-none align-items-center justify-content-between w-100 bg-transparent border-0 p-0 text-start shadow-none" 
                data-bs-toggle="collapse" 
                data-bs-target="#mobileQuizFilterCollapse" 
                aria-expanded="false" 
                aria-controls="mobileQuizFilterCollapse">
            <div class="d-flex align-items-center gap-2">
                <span class="icon-box-sm bg-emu-red-light text-emu-red rounded-circle flex-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-funnel-fill extra-small"></i>
                </span>
                <span class="fw-semibold text-dark small">Filter</span>
            </div>
            <i class="bi bi-chevron-down text-emu-muted extra-small transition-transform filter-chevron"></i>
        </button>

        <!-- Filter Form Body -->
        <div class="collapse d-md-block" id="mobileQuizFilterCollapse">
            <form method="GET" action="<?= function_exists('url') ? url('quiz') : 'index.php' ?>" id="quizFilterForm">
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3 pt-3 pt-md-0 mt-2 mt-md-0">
                    
                    <div class="d-none d-md-flex align-items-center gap-2 text-dark small fw-semibold flex-shrink-0">
                        <i class="bi bi-funnel-fill text-emu-red"></i>
                        <span>Filter Soal:</span>
                    </div>

                    <div class="filter-group-wrapper d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 w-100 justify-content-md-end">
                        
                        <!-- Dropdown Status -->
                        <div class="filter-select-wrapper">
                            <select name="progress" 
                                    id="selectQuizStatus" 
                                    class="form-select form-select-sm rounded-emu-pill fw-medium text-emu-secondary border-0 bg-emu-soft shadow-none px-3" 
                                    onchange="this.form.submit()">
                                <option value="all" <?= $selectedProgress === 'all' ? 'selected' : '' ?>>Semua Status</option>
                                <option value="completed" <?= $selectedProgress === 'completed' ? 'selected' : '' ?>>Sudah Selesai</option>
                                <option value="uncompleted" <?= $selectedProgress === 'uncompleted' ? 'selected' : '' ?>>Belum Mulai</option>
                            </select>
                        </div>

                        <!-- Dropdown Level JLPT -->
                        <div class="filter-select-wrapper">
                            <select name="level" 
                                    id="selectQuizLevel" 
                                    class="form-select form-select-sm rounded-emu-pill fw-medium text-emu-secondary border-0 bg-emu-soft shadow-none px-3" 
                                    onchange="this.form.submit()">
                                <option value="">Semua Level</option>
                                <?php if (!empty($levels)): ?>
                                    <?php foreach ($levels as $lvlOption): ?>
                                        <option value="<?= $lvlOption['id'] ?? '' ?>" <?= (string)$selectedLevel === (string)($lvlOption['id'] ?? '') ? 'selected' : '' ?>>
                                            <?= function_exists('e') ? e($lvlOption['name'] ?? '') : htmlspecialchars($lvlOption['name'] ?? '') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                    </div>

                </div>
            </form>
        </div>

    </div>
</div>