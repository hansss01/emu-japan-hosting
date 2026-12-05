<?php
/**
 * File: app/Views/pages/about/index.php
 * Halaman About EMU Japan - Creative Glass & Matte Accent Refactor
 * System: EMU Japan Design System v2.3
 */
$pageTemplate = 'about';
?>

<div class="emu-about-wrapper py-3">
    <div class="container-emu">
        
        <!-- 1. HERO SECTION (GLASS HERO WITH RED ACCENT) -->
        <section class="emu-about-hero-creative mb-4 position-relative overflow-hidden">
            <div class="hero-bg-glow"></div>
            <div class="text-center py-4 px-3 position-relative z-1">
                <div class="emu-about-pill-badge mb-3 mx-auto">
                    <span class="pulse-dot"></span>
                    <span>EMU JAPAN</span>
                </div>
                
                <h1 class="emu-hero-title mb-3">
                    Belajar Bahasa Jepang <br class="d-none d-md-inline">dari Nol Lebih Terstruktur
                </h1>
                
                <p class="emu-hero-sub mx-auto mb-4">
                    Pelajari materi tata bahasa, kuis latihan, flashcard interaktif, dan kamus kosakata dengan alur belajar modern & gratis.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3">
                    <a href="<?= function_exists('url') ? url('materials') : '/materials' ?>" class="btn-emu-glass-red w-100 w-sm-auto justify-content-center">
                        <i class="bi bi-book-half me-1"></i>
                        <span>Mulai Belajar Sekarang</span>
                    </a>
                    <a href="#cerita-emu" class="btn-emu-glass-dark w-100 w-sm-auto justify-content-center">
                        <span>Mengenal EMU Lebih Dekat</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 2. APA ITU EMU JAPAN? (MATTE SURFACE CARD) -->
        <section id="cerita-emu" class="emu-matte-card p-4 p-md-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="emu-about-pill-badge mb-2">
                        <span>PLATFORM EDUKASI</span>
                    </div>
                    <h2 class="emu-section-title mb-3">Solusi Belajar Bahasa Jepang untuk Pemula</h2>
                    <p class="emu-section-text mb-3">
                        <strong>EMU Japan</strong> merupakan media pembelajaran bahasa Jepang tingkat dasar yang dikembangkan untuk membantu pemula belajar secara lebih terstruktur melalui kombinasi edukasi media sosial (TikTok) dan platform website interaktif.
                    </p>
                    <p class="emu-section-text mb-0">
                        Kami menyajikan modul materi, latihan quiz, flashcard kanji, kamus kosakata, dan konten terapan lainnya dengan pelacakan progres belajar yang sistematis.
                    </p>
                </div>
                
                <div class="col-lg-6">
                    <div class="emu-glass-box-featured p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="emu-icon-glass flex-shrink-0">
                                <i class="bi bi-journal-check"></i>
                            </div>
                            <div>
                                <h3 class="emu-feature-box-title mb-0">Fokus Pembelajaran</h3>
                                <span class="emu-feature-box-sub">JLPT N5-N3 & Persiapan Karir</span>
                            </div>
                        </div>
                        <p class="emu-feature-box-desc mb-0">
                            Dirancang khusus untuk pembelajar mandiri yang ingin menguasai bahasa Jepang dari dasar sebagai bekal ujian kelulusan JLPT maupun karier di Jepang.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. STATISTIK SISTEM (VIBRANT STAT COUNTERS) -->
        <section class="mb-4">
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-1"><?= number_format($internalStats['total_materials'] ?? 0) ?>+</h3>
                        <p class="emu-stat-label mb-0">Modul Materi</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-1"><?= number_format($internalStats['total_vocabularies'] ?? 0) ?>+</h3>
                        <p class="emu-stat-label mb-0">Kosakata Kamus</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-1"><?= number_format($internalStats['total_quizzes'] ?? 0) ?>+</h3>
                        <p class="emu-stat-label mb-0">Soal & Latihan Quiz</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-1"><?= number_format($internalStats['total_flashcards'] ?? 0) ?>+</h3>
                        <p class="emu-stat-label mb-0">Flashcard Hafalan</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. KENAPA MEMILIH EMU? (INTERACTIVE GLASS GRID CARDS) -->
        <section class="emu-matte-card p-4 p-md-5 mb-4">
            <div class="text-center mb-4">
                <h2 class="emu-section-title mb-1">Mengapa Belajar di EMU Japan?</h2>
                <p class="emu-section-subtitle mb-0">Fitur dan keunggulan yang dirancang untuk mendukung kenyamanan belajarmu.</p>
            </div>
            
            <div class="row g-3 g-md-4">
                <?php 
                $features = [
                    ['icon' => 'bi-graph-up-arrow', 'title' => 'Progress Belajar', 'desc' => 'Tandai materi selesai & pantau statistik belajarmu secara mendalam.'],
                    ['icon' => 'bi-list-ol', 'title' => 'Materi Bertahap', 'desc' => 'Disusun rinci dari konsep huruf dasar hingga pola tata bahasa.'],
                    ['icon' => 'bi-patch-question', 'title' => 'Quiz Interaktif', 'desc' => 'Evaluasi pemahaman instan dengan penilaian otomatis dan kunci jawaban.'],
                    ['icon' => 'bi-layers', 'title' => 'Flashcard Memory', 'desc' => 'Metode mengingat cepat kata dan karakter Kanji secara visual.'],
                    ['icon' => 'bi-translate', 'title' => 'Kamus Lengkap', 'desc' => 'Pencarian perbendaharaan kosakata beserta contoh penggunaan kalimat.'],
                    ['icon' => 'bi-gift', 'title' => '100% Gratis', 'desc' => 'Seluruh modul & latihan dapat diakses penuh tanpa ada biaya tersembunyi.'],
                    ['icon' => 'bi-phone', 'title' => 'Mobile Friendly', 'desc' => 'Tampilan ultra-responsif, nyaman diakses baik di smartphone maupun desktop.'],
                    ['icon' => 'bi-tiktok', 'title' => 'Terintegrasi TikTok', 'desc' => 'Video penjelasan durasi singkat yang terhubung langsung ke modul website.'],
                    ['icon' => 'bi-people', 'title' => 'Komunitas Belajar', 'desc' => 'Grup diskusi WhatsApp aktif untuk interaksi dan sesi tanya jawab.']
                ];
                foreach ($features as $f): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="emu-glass-card-interactive">
                            <div class="d-flex align-items-start gap-3">
                                <div class="emu-icon-glass flex-shrink-0">
                                    <i class="bi <?= $f['icon'] ?>"></i>
                                </div>
                                <div>
                                    <h3 class="emu-grid-card-title mb-1"><?= function_exists('e') ? e($f['title']) : htmlspecialchars($f['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p class="emu-grid-card-desc mb-0"><?= function_exists('e') ? e($f['desc']) : htmlspecialchars($f['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 5. ALUR EKOSISTEM BELAJAR (FLOW PIPELINE) -->
        <section class="emu-about-hero-creative p-4 p-md-5 mb-4 position-relative">
            <div class="text-center mb-4">
                <h2 class="emu-section-title mb-1">Ekosistem Belajar EMU</h2>
                <p class="emu-section-subtitle mb-0">Satu alur terintegrasi dari media sosial hingga komunitas diskusi.</p>
            </div>
            
            <div class="row g-3 text-center justify-content-center align-items-center">
                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <div class="emu-flow-glass-box">
                        <div class="emu-icon-glass mx-auto mb-2">
                            <i class="bi bi-tiktok"></i>
                        </div>
                        <span class="emu-flow-title d-block">1. TikTok</span>
                        <span class="emu-flow-sub">Edukasi Ringkas</span>
                    </div>
                </div>

                <div class="col-lg-1 d-none d-lg-block text-danger opacity-50 fs-4"><i class="bi bi-arrow-right"></i></div>
                
                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <div class="emu-flow-glass-box">
                        <div class="emu-icon-glass mx-auto mb-2">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <span class="emu-flow-title d-block">2. Website</span>
                        <span class="emu-flow-sub">Modul Pendalaman</span>
                    </div>
                </div>

                <div class="col-lg-1 d-none d-lg-block text-danger opacity-50 fs-4"><i class="bi bi-arrow-right"></i></div>

                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <div class="emu-flow-glass-box">
                        <div class="emu-icon-glass mx-auto mb-2">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <span class="emu-flow-title d-block">3. Evaluasi</span>
                        <span class="emu-flow-sub">Quiz & Flashcard</span>
                    </div>
                </div>

                <div class="col-lg-1 d-none d-lg-block text-danger opacity-50 fs-4"><i class="bi bi-arrow-right"></i></div>

                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <div class="emu-flow-glass-box">
                        <div class="emu-icon-glass mx-auto mb-2">
                            <i class="bi bi-whatsapp"></i>
                        </div>
                        <span class="emu-flow-title d-block">4. Komunitas</span>
                        <span class="emu-flow-sub">Diskusi Harian</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. STATISTIK KOMUNITAS & MEDIA SOSIAL (SOCIAL PROOF CARDS) -->
        <section class="emu-matte-card p-4 p-md-5 mb-4">
            <div class="text-center mb-4">
                <h2 class="emu-section-title mb-1">Dampak & Jangkauan EMU</h2>
                <p class="emu-section-subtitle mb-0">Kepercayaan dari ribuan pembelajar bahasa Jepang di Indonesia.</p>
            </div>

            <div class="row g-3 text-center mb-4">
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-0"><?= function_exists('e') ? e($emuStats['tiktok_followers'] ?? '11.6K+') : htmlspecialchars($emuStats['tiktok_followers'] ?? '11.6K+', ENT_QUOTES, 'UTF-8') ?></h3>
                        <span class="emu-stat-label">Followers TikTok</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-0">2.1M+</h3>
                        <span class="emu-stat-label">Total Views Konten</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-0"><?= function_exists('e') ? e($emuStats['community_members'] ?? '1,000+') : htmlspecialchars($emuStats['community_members'] ?? '1,000+', ENT_QUOTES, 'UTF-8') ?></h3>
                        <span class="emu-stat-label">Member WhatsApp</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="emu-stat-box-creative">
                        <h3 class="emu-stat-number mb-0">125+</h3>
                        <span class="emu-stat-label">Konten Edukasi</span>
                    </div>
                </div>
            </div>

            <!-- CARD MEDIA SOSIAL & KONTAK -->
            <div class="row g-3 justify-content-center">
                <!-- TIKTOK RESMI -->
                <div class="col-12 col-md-4">
                    <div class="emu-social-glass-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emu-icon-glass flex-shrink-0">
                                <i class="bi bi-tiktok"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="emu-social-card-title mb-1">TikTok Resmi</h3>
                                <p class="emu-social-card-desc mb-2 text-truncate">Konten tata bahasa & tips singkat</p>
                                <a href="<?= htmlspecialchars($socials['tiktok_url'] ?? 'https://www.tiktok.com/@learnwith.emu?_r=1&_t=ZS-99AliqoRk4S', ENT_QUOTES, 'UTF-8') ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="btn-emu-pill-action">
                                    Kunjungi TikTok
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STUDY ROOM WA -->
                <div class="col-12 col-md-4">
                    <div class="emu-social-glass-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emu-icon-glass flex-shrink-0">
                                <i class="bi bi-whatsapp"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="emu-social-card-title mb-1">Study Room (WA)</h3>
                                <p class="emu-social-card-desc mb-2 text-truncate">Grup diskusi & teman belajar</p>
                                <a href="<?= htmlspecialchars($socials['wa_group_1'] ?? 'https://chat.whatsapp.com/B60zjWDO00X0drgKBPcrpS?s=cl&p=i&mlu=4', ENT_QUOTES, 'UTF-8') ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="btn-emu-pill-action">
                                    Gabung Grup
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EMAIL HUBUNGI KAMI -->
                <div class="col-12 col-md-4">
                    <div class="emu-social-glass-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emu-icon-glass flex-shrink-0">
                                <i class="bi bi-envelope-at"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="emu-social-card-title mb-1">Hubungi Kami</h3>
                                <p class="emu-social-card-desc mb-2 text-truncate">Pertanyaan, saran, atau kolaborasi</p>
                                <a href="mailto:<?= htmlspecialchars($socials['email'] ?? 'emujapan.info@gmail.com', ENT_QUOTES, 'UTF-8') ?>" 
                                   class="btn-emu-pill-action">
                                    Kirim Email
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. PENUTUP & CALL TO ACTION (CTA) -->
        <section class="emu-about-hero-creative text-center p-4 p-md-5 mb-4 position-relative">
            <div class="py-2 px-3 position-relative z-1">
                <div class="emu-about-pill-badge mb-3 mx-auto">
                    <span>GABUNG SEKARANG</span>
                </div>

                <h2 class="emu-cta-quote mb-3">
                    "Belajar bahasa Jepang bukan tentang menghafal,<br class="d-none d-md-inline"> melainkan tentang membangun kebiasaan belajar setiap hari."
                </h2>

                <p class="emu-hero-sub mx-auto mb-4">
                    Mulai langkah pertamamu hari ini bersama EMU Japan. Siapkan fondasimu untuk studi dan karir di Jepang.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3">
                    <a href="<?= function_exists('url') ? url('materials') : '/materials' ?>" class="btn-emu-glass-red w-100 w-sm-auto justify-content-center">
                        <i class="bi bi-book-half me-1"></i>
                        <span>Mulai Belajar Sekarang</span>
                    </a>
                    <a href="<?= function_exists('e') ? e($socials['wa_group_1'] ?? 'https://chat.whatsapp.com/B60zjWDO00X0drgKBPcrpS?s=cl&p=i&mlu=4') : htmlspecialchars($socials['wa_group_1'] ?? 'https://chat.whatsapp.com/B60zjWDO00X0drgKBPcrpS?s=cl&p=i&mlu=4', ENT_QUOTES, 'UTF-8') ?>" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn-emu-glass-dark w-100 w-sm-auto justify-content-center">
                        <i class="bi bi-whatsapp me-1"></i>
                        <span>Join Komunitas</span>
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>