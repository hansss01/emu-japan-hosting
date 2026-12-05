<?php
/**
 * File: app/Views/dashboard/stats-counter.php
 * View Learning Snapshot (Realtime Stats & Quick Access)
 * System: EMU Japan Design System v2.3
 */

// Defensive Checking untuk variabel $snapshot & $stats
$snapshot = (isset($snapshot) && is_array($snapshot)) ? $snapshot : [];
$stats    = (isset($stats) && is_array($stats)) ? $stats : [];

// Pengambilan data angka statistik yang aman
$totalMaterials     = (int) ($snapshot['total_materi']        ?? $stats['total_materi']        ?? $stats['total_materials']     ?? 0);
$totalVocab         = (int) ($snapshot['total_vocab']         ?? $stats['total_vocab']         ?? 0);
$totalQuizzes       = (int) ($snapshot['total_quiz']          ?? $stats['total_quiz']          ?? $stats['total_quizzes']       ?? 0);
$totalFlashcards    = (int) ($snapshot['total_flashcard']     ?? $stats['total_flashcard']     ?? $stats['total_flashcards']    ?? 0);
$totalHowTo         = (int) ($snapshot['total_howto']         ?? $stats['total_howto']         ?? $stats['total_guides']        ?? 0);
$totalArticles      = (int) ($snapshot['total_articles']      ?? $stats['total_articles']      ?? 0);
$totalConversations = (int) ($snapshot['total_conversations'] ?? $stats['total_conversations'] ?? 0);

// Helper URL Kompatibel
$getUrl = function($path) {
    if (function_exists('url')) {
        return url($path);
    }
    return (defined('BASE_URL') ? BASE_URL : '/') . ltrim($path, '/');
};

// Teks Keterangan Status Realtime
$lastUpdatedText = !empty($stats['last_updated']) 
    ? 'Konten terakhir diperbarui ' . htmlspecialchars($stats['last_updated'], ENT_QUOTES, 'UTF-8')
    : 'Data diperbarui secara realtime';

// Konfigurasi Card Snapshot (7 Modul Pembelajaran)
$snapshotCards = [
    [
        'id'     => 'materi',
        'icon'   => 'bi-journal-bookmark',
        'number' => $totalMaterials,
        'suffix' => '', 
        'label'  => 'Materi',
        'sub'    => 'Modul Pembelajaran',
        'link'   => $getUrl('materials')
    ],
    [
        'id'     => 'kosakata',
        'icon'   => 'bi-translate',
        'number' => $totalVocab,
        'suffix' => '+',
        'label'  => 'Kosakata',
        'sub'    => 'Kamus Kosakata',
        'link'   => $getUrl('dictionary')
    ],
    [
        'id'     => 'quiz',
        'icon'   => 'bi-patch-check',
        'number' => $totalQuizzes,
        'suffix' => '', 
        'label'  => 'Kuis',
        'sub'    => 'Latihan Soal',
        'link'   => $getUrl('quiz')
    ],
    [
        'id'     => 'flashcard',
        'icon'   => 'bi-layers',
        'number' => $totalFlashcards,
        'suffix' => '+',
        'label'  => 'Flashcard',
        'sub'    => 'Hafalan Kanji',
        'link'   => $getUrl('flashcard')
    ],
    [
        'id'     => 'howto',
        'icon'   => 'bi-compass',
        'number' => $totalHowTo,
        'suffix' => '', 
        'label'  => 'Panduan',
        'sub'    => 'Panduan Praktis',
        'link'   => $getUrl('how-to')
    ],
    [
        'id'     => 'artikel',
        'icon'   => 'bi-newspaper',
        'number' => $totalArticles,
        'suffix' => '', 
        'label'  => 'Artikel',
        'sub'    => 'Teks Bahasa Jepang',
        'link'   => $getUrl('articles')
    ],
    [
        'id'     => 'percakapan',
        'icon'   => 'bi-chat-dots',
        'number' => $totalConversations,
        'suffix' => '', 
        'label'  => 'Percakapan',
        'sub'    => 'Dialog Bahasa Jepang',
        'link'   => $getUrl('conversation')
    ]
];
?>

<div class="emu-stats-wrapper">
    
    <!-- HEADER SECTION -->
    <div class="emu-stats-header mb-4">
        <div class="emu-stats-eyebrow mb-1">
            <span class="emu-stats-dot"></span>
            <span>LEARNING SNAPSHOT</span>
        </div>
        <h2 class="emu-stats-title">Sekilas EMU Japan</h2>
        <p class="emu-stats-sub">Konten pembelajaran yang siap kamu pelajari.</p>
    </div>

    <!-- SNAPSHOT CARDS GRID -->
    <div class="row g-3 justify-content-center mb-4">
        <?php foreach ($snapshotCards as $card) : ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="<?= htmlspecialchars($card['link'], ENT_QUOTES, 'UTF-8') ?>" class="emu-stats-card">
                    <div>
                        <!-- Icon Box Header -->
                        <div class="emu-stats-icon-box mb-3">
                            <i class="bi <?= htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                        </div>

                        <!-- Counter Number -->
                        <div class="emu-stats-number-wrap mb-1">
                            <span class="emu-stats-number" 
                                  data-count="<?= (int) $card['number'] ?>" 
                                  data-suffix="<?= htmlspecialchars($card['suffix'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= number_format($card['number']) ?><?= $card['suffix'] ?>
                            </span>
                        </div>

                        <!-- Labels & Description -->
                        <h3 class="emu-stats-card-label"><?= htmlspecialchars($card['label'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <span class="emu-stats-card-sub"><?= htmlspecialchars($card['sub'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- LIVE STATUS INDICATOR -->
    <div class="text-center">
        <div class="emu-stats-status-text">
            <span class="emu-pulse-dot"></span>
            <span><?= $lastUpdatedText ?></span>
        </div>
    </div>

</div>