<?php
/**
 * File: app/Views/dashboard/hero.php
 * Premium Interactive Learning Slider - EMU Japan (8 Core Modules)
 */

$isUserLoggedIn = function_exists('isLoggedIn') ? isLoggedIn() : isset($_SESSION['user_id']);
$user           = function_exists('currentUser') ? currentUser() : [];
$userName       = htmlspecialchars($user['name'] ?? $_SESSION['name'] ?? $_SESSION['user']['name'] ?? 'Sobat', ENT_QUOTES, 'UTF-8');

$getUrl = function($path) {
    return function_exists('url') ? url($path) : (defined('BASE_URL') ? BASE_URL . ltrim($path, '/') : '/' . ltrim($path, '/'));
};

$heroModules = [
    [
        'id'          => 'materi',
        'title'       => 'Materi',
        'subtitle'    => 'Modul Pembelajaran',
        'icon'        => 'bi-journal-text',
        'badge'       => 'Modul Pembelajaran',
        'heading'     => 'Materi Pembelajaran',
        'desc'        => 'Mulai belajar bahasa Jepang secara bertahap dari dasar hingga mahir.',
        'link'        => $getUrl('materials'),
        'btn_text'    => 'Mulai Belajar',
        'visual_type' => 'text',
        'visual_data' => ['primary' => '日本語', 'sub' => 'Bahasa Jepang (Nihongo)']
    ],
    [
        'id'          => 'huruf',
        'title'       => 'Huruf',
        'subtitle'    => 'Hiragana & Katakana',
        'icon'        => 'bi-type',
        'badge'       => 'Huruf',
        'heading'     => 'Huruf Dasar',
        'desc'        => 'Pelajari Hiragana dan Katakana secara bertahap.',
        'link'        => $getUrl('huruf-hiragana'),
        'btn_text'    => 'Pelajari Huruf',
        'visual_type' => 'kana',
        'visual_data' => ['char' => 'あ / ア', 'sub' => 'Hiragana & Katakana']
    ],
    [
        'id'          => 'percakapan',
        'title'       => 'Percakapan',
        'subtitle'    => 'Contoh Percakapan',
        'icon'        => 'bi-chat-quote',
        'badge'       => 'Percakapan',
        'heading'     => 'Percakapan Sehari-hari',
        'desc'        => 'Belajar dengan contoh percakapan sehari-hari.',
        'link'        => $getUrl('conversation'),
        'btn_text'    => 'Buka Percakapan',
        'visual_type' => 'chat',
        'visual_data' => [
            ['speaker' => 'Tanaka', 'text' => '初めまして！'],
            ['speaker' => 'EMU',    'text' => 'よろしくお願いします。']
        ]
    ],
    [
        'id'          => 'kuis',
        'title'       => 'Kuis',
        'subtitle'    => 'Latihan Soal',
        'icon'        => 'bi-patch-question',
        'badge'       => 'Kuis',
        'heading'     => 'Latihan Soal',
        'desc'        => 'Uji pemahamanmu melalui berbagai latihan soal bahasa Jepang.',
        'link'        => $getUrl('quiz'),
        'btn_text'    => 'Coba Kuis',
        'visual_type' => 'quiz',
        'visual_data' => ['question' => '「____」は本です。', 'hint' => 'Pilih kata petunjuk yang tepat']
    ],
    [
        'id'          => 'flashcard',
        'title'       => 'Flashcard',
        'subtitle'    => 'Kosakata',
        'icon'        => 'bi-layers',
        'badge'       => 'Hafalan',
        'heading'     => 'Kartu Hafalan',
        'desc'        => 'Pelajari dan latih kosakata serta Kanji melalui flashcard.',
        'link'        => $getUrl('flashcard'),
        'btn_text'    => 'Buka Flashcard',
        'visual_type' => 'flashcard',
        'visual_data' => ['kanji' => '月', 'hint' => 'Kosakata & Kanji']
    ],
    [
        'id'          => 'kamus',
        'title'       => 'Kamus',
        'subtitle'    => 'Kosakata',
        'icon'        => 'bi-translate',
        'badge'       => 'Kamus',
        'heading'     => 'Kamus Kosakata',
        'desc'        => 'Temukan arti kata, cara baca, dan contoh penggunaannya.',
        'link'        => $getUrl('dictionary'),
        'btn_text'    => 'Cari Kosakata',
        'visual_type' => 'dict',
        'visual_data' => ['word' => '食べる (Taberu)', 'type' => 'Kata Kerja', 'example' => 'ご飯を食べる']
    ],
    [
        'id'          => 'howto',
        'title'       => 'How To',
        'subtitle'    => 'Panduan Praktis',
        'icon'        => 'bi-compass',
        'badge'       => 'Panduan',
        'heading'     => 'Panduan Bahasa Jepang',
        'desc'        => 'Pelajari cara menggunakan bahasa Jepang secara langsung.',
        'link'        => $getUrl('how-to'),
        'btn_text'    => 'Lihat Panduan',
        'visual_type' => 'howto',
        'visual_data' => [
            'jp'     => '初めまして。わたしは EMU です。',
            'romaji' => 'Hajimemashite. Watashi wa EMU desu.',
            'sub'    => 'Cara Perkenalan Diri (Jikoshoukai)'
        ]
    ],
    [
        'id'          => 'artikel',
        'title'       => 'Artikel',
        'subtitle'    => 'Bacaan Jepang',
        'icon'        => 'bi-newspaper',
        'badge'       => 'Wawasan',
        'heading'     => 'Artikel Jepang',
        'desc'        => 'Baca artikel tentang bahasa dan budaya Jepang.',
        'link'        => $getUrl('articles'),
        'btn_text'    => 'Baca Artikel',
        'visual_type' => 'article',
        'visual_data' => ['title' => 'Mengenal Etos Kerja Jepang (Shigoto)', 'category' => 'Kebudayaan']
    ]
];

$totalModules = count($heroModules);
?>

<div class="hero-red-bg-wrapper position-relative text-white pt-4 pb-5 mb-4" 
     style="background-color: var(--emu-red, #7D0802); border-bottom-left-radius: 50% 28px; border-bottom-right-radius: 50% 28px;">

    <section class="hero-showcase-section py-2 py-lg-3 position-relative" id="heroShowcaseSection">
        <div class="container-emu position-relative z-2">

            <!-- ① HEADLINE SECTION -->
            <div class="hero-header text-center mb-4">
<?php if ($isUserLoggedIn) : ?>
                    <div class="hero-welcome-badge mb-2">
                        おかえりなさい、<strong><?= $userName ?></strong>
                    </div>
                <?php endif; ?>

                <h1 class="hero-title mb-2 text-white fw-bold">
                    Belajar Bahasa Jepang <br>
                    <span style="color: rgba(255, 255, 255, 0.85);">mulai dari sini.</span>
                </h1>
                <p class="hero-subtitle mx-auto mb-0" style="color: rgba(255, 255, 255, 0.75);">
                    Pelajari bahasa Jepang melalui materi, latihan, kosakata, dan berbagai konten pembelajaran.
                </p>
            </div>

            <!-- ② MODULE EXPLORER (GRID NAVIGASI + TRACK) -->
            <div class="hero-carousel-wrapper mb-3">
                <button class="carousel-nav-btn prev-btn" id="heroPrevBtn" aria-label="Modul Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="carousel-track-container" id="heroTrackContainer">
                    <div class="carousel-track" id="heroCarouselTrack">
                        <?php foreach ($heroModules as $index => $mod) : ?>
                            <!-- BERSIH TANPA INLINE STYLE APAPUN -->
                            <div class="carousel-card <?= $index === 0 ? 'active' : '' ?>" 
                                 data-index="<?= $index ?>" 
                                 data-target="<?= $mod['id'] ?>">
                                <div class="card-icon">
                                    <i class="bi <?= $mod['icon'] ?>"></i>
                                </div>
                                <div class="card-text-wrapper">
                                    <h5 class="card-module-title mb-0 text-white"><?= $mod['title'] ?></h5>
                                    <p class="card-module-sub mb-0"><?= $mod['subtitle'] ?></p>
                                </div>
                                <div class="active-indicator"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button class="carousel-nav-btn next-btn" id="heroNextBtn" aria-label="Modul Selanjutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

<!-- ③ PROGRESS INDICATOR BAR (CENTERED & COMPACT) -->
            <div class="hero-progress-wrapper mb-4 mx-auto d-flex align-items-center justify-content-center gap-3" style="max-width: 260px;">
                <div class="progress-counter text-white flex-shrink-0 fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                    <span id="heroCurrentStep">01</span> / 0<?= $totalModules ?>
                </div>
                <div class="progress-track flex-grow-1" style="height: 4px; background: rgba(255, 255, 255, 0.18); border-radius: 999px; overflow: hidden;">
                    <div class="progress-bar-fill" id="heroProgressBar" style="width: <?= (1 / $totalModules) * 100 ?>%; height: 100%; background: #FFFFFF; transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                </div>
            </div>

            <!-- ④ FIXED HEIGHT PREVIEW PANEL -->
            <div class="preview-panel-wrapper">
                <?php foreach ($heroModules as $index => $mod) : ?>
                    <div class="preview-panel <?= $index === 0 ? 'active' : '' ?>" id="panel-<?= $mod['id'] ?>">
                        <div class="card preview-card emu-glass-card p-3 p-md-4 text-start rounded-emu-lg">
                            <div class="row align-items-center h-100 gy-3">
                                
                                <div class="col-lg-7 d-flex flex-column justify-content-between h-100 py-1">
                                    <div>
                                        <span class="badge mb-2 hero-panel-badge" style="background-color: rgba(255,255,255,0.2); color: #FFF;"><?= $mod['badge'] ?></span>
                                        <h3 class="fw-bold text-white mb-2 hero-panel-heading"><?= $mod['heading'] ?></h3>
                                        <p class="small mb-0 hero-panel-desc" style="color: rgba(255,255,255,0.85);"><?= $mod['desc'] ?></p>
                                    </div>
                                    <div class="pt-3">
                                        <a href="<?= $mod['link'] ?>" class="btn fw-bold px-4 hero-panel-btn rounded-emu-pill shadow-sm" style="background-color: #FFFFFF; color: var(--emu-red, #7D0802); border: none;">
                                            <?= $mod['btn_text'] ?> <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-lg-5 d-flex align-items-center h-100">
                                    <div class="preview-visual-box emu-glass-inner text-start w-100 p-3 rounded-emu-md d-flex flex-column justify-content-center">
                                        
                                        <?php if ($mod['visual_type'] === 'text'): ?>
                                            <div class="text-center py-2">
                                                <div class="fs-2 fw-bold text-white mb-1"><?= $mod['visual_data']['primary'] ?></div>
                                                <div class="small" style="color: rgba(255,255,255,0.75);"><?= $mod['visual_data']['sub'] ?></div>
                                            </div>

                                        <?php elseif ($mod['visual_type'] === 'kana'): ?>
                                            <div class="text-center py-2">
                                                <div class="fs-3 fw-bold text-white mb-1"><?= $mod['visual_data']['char'] ?></div>
                                                <small style="color: rgba(255,255,255,0.75);"><?= $mod['visual_data']['sub'] ?></small>
                                            </div>

                                        <?php elseif ($mod['visual_type'] === 'chat'): ?>
                                            <div class="d-flex flex-column gap-2">
                                                <?php foreach ($mod['visual_data'] as $chat): ?>
                                                    <div>
                                                        <span class="badge mb-1" style="background-color: rgba(255,255,255,0.2); color: #FFF;"><?= $chat['speaker'] ?></span>
                                                        <div class="small text-white fw-medium"><?= $chat['text'] ?></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                        <?php elseif ($mod['visual_type'] === 'quiz'): ?>
                                            <div class="text-center py-1">
                                                <span class="badge mb-2" style="background-color: rgba(255,255,255,0.2); color: #FFF;">Simulasi Soal</span>
                                                <div class="fw-bold text-white mb-1"><?= $mod['visual_data']['question'] ?></div>
                                                <small style="color: rgba(255,255,255,0.75);"><?= $mod['visual_data']['hint'] ?></small>
                                            </div>

                                        <?php elseif ($mod['visual_type'] === 'flashcard'): ?>
                                            <div class="text-center py-2">
                                                <div class="display-6 fw-bold text-white mb-1"><?= $mod['visual_data']['kanji'] ?></div>
                                                <small style="color: rgba(255,255,255,0.75);"><?= $mod['visual_data']['hint'] ?></small>
                                            </div>

                                        <?php elseif ($mod['visual_type'] === 'dict'): ?>
                                            <div>
                                                <div class="fw-bold text-white"><?= $mod['visual_data']['word'] ?></div>
                                                <small class="d-block mb-2" style="color: rgba(255,255,255,0.75);"><?= $mod['visual_data']['type'] ?></small>
                                                <div class="p-2 rounded small text-white" style="background-color: rgba(255,255,255,0.12);">Contoh: <?= $mod['visual_data']['example'] ?></div>
                                            </div>

                                        <?php elseif ($mod['visual_type'] === 'howto'): ?>
                                            <div class="text-center py-1">
                                                <span class="badge mb-2" style="background-color: rgba(255,255,255,0.2); color: #FFF;"><?= $mod['visual_data']['sub'] ?></span>
                                                <div class="fw-bold text-white mb-1 fs-6"><?= $mod['visual_data']['jp'] ?></div>
                                                <small class="fst-italic d-block" style="color: rgba(255,255,255,0.75);"><?= $mod['visual_data']['romaji'] ?></small>
                                            </div>

                                        <?php elseif ($mod['visual_type'] === 'article'): ?>
                                            <div>
                                                <span class="badge mb-1" style="background-color: rgba(255,255,255,0.2); color: #FFF;"><?= $mod['visual_data']['category'] ?></span>
                                                <div class="fw-bold text-white small"><?= $mod['visual_data']['title'] ?></div>
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>
</div>

<script src="<?= $getUrl('public/assets/js/pages/dashboard/hero-showcase.js') ?>"></script>