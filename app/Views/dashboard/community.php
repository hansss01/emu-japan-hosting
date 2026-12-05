<?php
/**
 * File: app/Views/dashboard/community.php
 * View Community Hub - Refactored Layout & Unified Design System
 * System: EMU Japan Design System v2.3
 */

$waGroupUrl  = $communityConfig['wa_group_url'] ?? 'https://chat.whatsapp.com/B60zjWDO00X0drgKBPcrpS?s=cl&p=i&mlu=4';
$memberCount = $communityConfig['member_count'] ?? null;
?>

<div class="emu-community-wrapper">
    
    <!-- CARD CONTAINER UTAMA (2 KOLOM DESKTOP) -->
    <div class="emu-community-card">
        
        <!-- DEKORASI KANJI TRANSPARAN (仲間 - Nakama) -->
        <span class="emu-community-bg-kanji" aria-hidden="true">仲間</span>

        <div class="row align-items-center g-4 g-lg-5">
            
            <!-- KOLOM KIRI: IDENTITAS, VALUE, CTA & INLINE BENEFITS -->
            <div class="col-12 col-lg-6 position-relative z-1">
                <div class="pe-lg-2">
                    
                    <!-- Eyebrow Tag -->
                    <div class="emu-community-eyebrow mb-1">
                        <span class="emu-community-dot"></span>
                        <span>COMMUNITY</span>
                    </div>

                    <!-- Title & Subtitle -->
                    <h2 class="emu-community-title mb-2">
                        Belajar bersama,<br class="d-none d-sm-inline"> pembelajar lainnya
                    </h2>
                    <p class="emu-community-subtitle mb-4">
                        Tanya, diskusi, dan belajar bahasa Jepang bersama komunitas EMU Japan.
                    </p>

                    <!-- CTA Button Utama -->
                    <div class="mb-4">
                        <a href="<?= htmlspecialchars($waGroupUrl, ENT_QUOTES, 'UTF-8') ?>" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="btn-emu-whatsapp">
                            <i class="bi bi-whatsapp"></i> 
                            <span>Join Now</span> 
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <!-- 3 Benefits Horizontal -->
                    <div class="emu-community-benefits pt-3">
                        <div class="emu-benefit-item">
                            <span class="emu-benefit-title">
                                <i class="bi bi-chat-dots-fill me-1"></i> Tanya Jawab
                            </span>
                            <span class="emu-benefit-desc">Seputar materi</span>
                        </div>

                        <div class="emu-benefit-item">
                            <span class="emu-benefit-title">
                                <i class="bi bi-pencil-square me-1"></i> Bahas Soal
                            </span>
                            <span class="emu-benefit-desc">Latihan bersama</span>
                        </div>

                        <div class="emu-benefit-item">
                            <span class="emu-benefit-title">
                                <i class="bi bi-compass-fill me-1"></i> Karir
                            </span>
                            <span class="emu-benefit-desc">Info kerja di Jepang</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- KOLOM KANAN: CHAT SIMULATOR (SIMULASI DISKUSI) -->
            <div class="col-12 col-lg-6 position-relative z-1">
                <div class="emu-chat-mockup-window">
                    
                    <!-- Header Chat Window -->
                    <div class="emu-chat-mockup-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="emu-chat-status-dot"></span>
                            <div>
                                <h3 class="emu-chat-group-name mb-0">EMU Japan Community</h3>
                                <span class="emu-chat-group-sub">Komunitas</span>
                            </div>
                        </div>
                        <?php if (!empty($memberCount) && is_numeric($memberCount)): ?>
                            <span class="emu-member-badge">
                                <?= number_format($memberCount) ?>+ Anggota
                            </span>
                        <?php else: ?>
                            <span class="emu-member-badge">Grup Belajar</span>
                        <?php endif; ?>
                    </div>

                    <!-- Chat Slides Container -->
                    <div class="emu-chat-mockup-body">
                        <div class="emu-chat-slides-wrapper">

                            <!-- Slide 1: Grammar (は vs が) -->
                            <div class="emu-chat-slide active" data-slide="0">
                                <div class="emu-chat-bubble emu-chat-left mb-2">
                                    <span class="emu-chat-sender">Rina</span>
                                    <p class="emu-chat-text mb-0">Kak, bedanya は dan が apa ya?</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-right mb-2">
                                    <span class="emu-chat-sender">Budi</span>
                                    <p class="emu-chat-text mb-0">Aku juga masih sering ketukar 😅</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-left emu-chat-highlight mb-2">
                                    <span class="emu-chat-sender emu-sender-red">EMU Japan</span>
                                    <p class="emu-chat-text mb-0">は menandai topik utama, sedangkan が fokus pada penekanan subjeknya 👍</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-right">
                                    <span class="emu-chat-sender">Rina</span>
                                    <p class="emu-chat-text mb-0">Ooh paham! Makasih Kak! 🙌</p>
                                </div>
                            </div>

                            <!-- Slide 2: Kosakata (先生) -->
                            <div class="emu-chat-slide" data-slide="1">
                                <div class="emu-chat-bubble emu-chat-left mb-2">
                                    <span class="emu-chat-sender">Dika</span>
                                    <p class="emu-chat-text mb-0">先生 itu cuma dipakai buat guru aja?</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-right mb-2">
                                    <span class="emu-chat-sender">Rina</span>
                                    <p class="emu-chat-text mb-0">Setahuku dokter juga dipanggil 先生.</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-left emu-chat-highlight mb-2">
                                    <span class="emu-chat-sender emu-sender-red">EMU Japan</span>
                                    <p class="emu-chat-text mb-0">Betul! Profesi ahli seperti guru, dokter, atau pengacara pakai 先生.</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-right">
                                    <span class="emu-chat-sender">Budi</span>
                                    <p class="emu-chat-text mb-0">Ohh baru tahu wkwk 👌</p>
                                </div>
                            </div>

                            <!-- Slide 3: Partikel (に vs で) -->
                            <div class="emu-chat-slide" data-slide="2">
                                <div class="emu-chat-bubble emu-chat-left mb-2">
                                    <span class="emu-chat-sender">Ayu</span>
                                    <p class="emu-chat-text mb-0">Aku sering salah di partikel に dan で 😭</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-right mb-2">
                                    <span class="emu-chat-sender">Budi</span>
                                    <p class="emu-chat-text mb-0">Sama! Kadang bingung bedain tempatnya.</p>
                                </div>
                                <div class="emu-chat-bubble emu-chat-left emu-chat-highlight">
                                    <span class="emu-chat-sender emu-sender-red">EMU Japan</span>
                                    <p class="emu-chat-text mb-0">Trik simpel: に untuk tujuan/keberadaan, で untuk tempat aktivitas terjadi!</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Footer Social Proof -->
                    <div class="emu-chat-mockup-footer">
                        <span class="emu-footer-status">
                            <span class="emu-red-dot"></span> Diskusi aktif
                        </span>
                        <span class="emu-footer-info">Terbuka untuk umum</span>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

<!-- Auto-Slide Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.emu-community-wrapper .emu-chat-slide');
    if (slides.length <= 1) return;

    let currentSlide = 0;
    
    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 5000);
});
</script>