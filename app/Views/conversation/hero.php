<?php
/**
 * View Component: Hero Progress Belajar Percakapan
 * File: app/Views/conversation/hero.php
 * System: EMU Japan Design System v2.3
 */

// Inisialisasi variabel fallback untuk static analysis & keamanan runtime
$completedConversations = (int) ($completedConversations ?? $overall['completed'] ?? 0);
$totalConversations     = (int) ($totalConversations ?? $overall['total'] ?? 0);
$globalPercentage       = (int) ($globalPercentage ?? ($totalConversations > 0 ? min(100, (int) round(($completedConversations / $totalConversations) * 100)) : 0));
?>

<div class="conversation-hero-card mb-4" id="conversationHero">
    <div class="position-relative z-1">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 gap-md-3 mb-3">
            
            <!-- Box Teks Rata Kiri -->
            <div class="text-start">
                <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-1 mb-md-2">
                    <i class="bi bi-chat-dots-fill text-danger"></i>
                    <span class="fw-bold text-uppercase letter-spacing-1 text-danger">KAIWA</span>
                </div>

                <h1 class="conversation-hero-title mb-1 h3">Percakapan Bahasa Jepang</h1>
                <p class="conversation-hero-sub text-muted mb-0 small">
                    Latih kemampuan percakapan harian kamu melalui simulasi dialog praktis dan kontekstual.
                </p>
            </div>

            <!-- Progress Counter (Mobile: Row Ringkas Horizontal, Desktop: Stacked Rata Kanan) -->
            <div class="conversation-stats-wrapper flex-shrink-0">
                <div class="stat-percent-box">
                    <span class="conversation-progress-percent lh-1 d-block" id="global-percent-display">
                        <?= $globalPercentage ?>%
                    </span>
                </div>
                <div class="stat-text-box">
                    <p class="text-muted small mb-0">
                        <strong class="text-dark"><?= function_exists('e') ? e($completedConversations) : htmlspecialchars((string) $completedConversations, ENT_QUOTES, 'UTF-8') ?></strong> 
                        dari 
                        <strong class="text-dark"><?= function_exists('e') ? e($totalConversations) : htmlspecialchars((string) $totalConversations, ENT_QUOTES, 'UTF-8') ?></strong> Selesai
                    </p>
                </div>
            </div>

        </div>

        <!-- Mini Smooth Progress Bar -->
        <div class="progress conversation-hero-progress">
            <div class="progress-bar" 
                 role="progressbar" 
                 style="width: <?= $globalPercentage ?>%;" 
                 aria-valuenow="<?= $globalPercentage ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>
    </div>
</div>