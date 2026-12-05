<?php
/**
 * View Component: Konten Utama Dialog & Bubble Chat (Simple & Unified EMU Style)
 * File: app/Views/conversation/show/content.php
 */
$baseUrl     = rtrim(BASE_URL ?? '', '/');
$isCompleted = !empty($conversation['is_completed']);
$completeUrl = $baseUrl . "/conversation/{$conversation['id']}/complete";
$loggedIn    = !empty($loggedIn);
?>

<div class="conversation-content">

    <!-- KARTU UTAMA GABUNGAN: HEADER + BUBBLE CHAT -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        
        <!-- Bagian Header Percakapan -->
        <div class="border-bottom pb-3 mb-4">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <?php if (!empty($conversation['category_title'])): ?>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 text-uppercase fw-semibold small">
                        <?= htmlspecialchars($conversation['category_title'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>

                <?php if (!empty($conversation['level_name'])): ?>
                    <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold small">
                        <?= htmlspecialchars($conversation['level_name'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <h2 class="fw-bold text-dark mb-2 fs-4"><?= htmlspecialchars($conversation['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            
            <?php if (!empty($conversation['description'])): ?>
                <p class="text-muted mb-0 small lh-base"><?= htmlspecialchars($conversation['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <!-- Bagian Daftar Bubble Chat Dialog -->
        <div class="conversation-bubbles d-flex flex-column gap-3">
            <?php if (!empty($lines)): ?>
                <?php foreach ($lines as $index => $line): ?>
                    <?php $isRight = ($index % 2 !== 0); ?>
                    <div class="d-flex gap-3 align-items-start <?= $isRight ? 'flex-row-reverse text-end' : '' ?>">
                        
                        <!-- Avatar Penutur -->
                        <div class="avatar-speaker rounded-circle bg-light text-danger fw-bold d-flex align-items-center justify-content-center border flex-shrink-0" style="width: 40px; height: 40px; font-size: 0.9rem;">
                            <?= strtoupper(substr($line['speaker'], 0, 1)) ?>
                        </div>

                        <!-- Bubble Teks (Sisi Kanan Menggunakan Warna Merah EMU, Sisi Kiri Abu-abu Terang) -->
                        <div class="card border-0 shadow-2xs rounded-4 p-3 <?= $isRight ? 'bg-danger text-white' : 'bg-light text-dark border' ?>" style="max-width: 80%;">
                            
                            <div class="d-flex align-items-center justify-content-between mb-1 gap-3 <?= $isRight ? 'flex-row-reverse' : '' ?>">
                                <small class="fw-bold opacity-75"><?= htmlspecialchars($line['speaker'], ENT_QUOTES, 'UTF-8') ?></small>
                                
                                <!-- Tombol TTS Audio -->
                                <button type="button" 
                                        class="btn btn-sm <?= $isRight ? 'btn-outline-light' : 'btn-white border' ?> rounded-circle btn-tts p-0 d-flex align-items-center justify-content-center flex-shrink-0" 
                                        data-text="<?= htmlspecialchars($line['japanese'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rate="0.85"
                                        title="Dengarkan Suara"
                                        style="width: 26px; height: 26px;">
                                    <i class="bi bi-volume-up-fill small"></i>
                                </button>
                            </div>

                            <!-- Bahasa Jepang (Kanji) -->
                            <div class="japanese-text fs-5 fw-bold font-japanese mb-1" style="line-height: 1.3;">
                                <?= htmlspecialchars($line['japanese'], ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <!-- Romaji -->
                            <?php if (!empty($line['romaji'])): ?>
                                <div class="romaji-text extra-small opacity-75 mb-2 font-monospace" style="font-size: 0.78rem;">
                                    <?= htmlspecialchars($line['romaji'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            <?php endif; ?>

                            <!-- Terjemahan Indonesia -->
                            <div class="indonesia-text small border-top pt-2 mt-1 <?= $isRight ? 'border-white border-opacity-25' : 'border-secondary-subtle' ?>">
                                <?= htmlspecialchars($line['indonesia'], ENT_QUOTES, 'UTF-8') ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 text-muted bg-light rounded-4 border">
                    <i class="bi bi-chat-quote fs-2 d-block mb-2"></i>
                    Baris percakapan belum tersedia.
                </div>
            <?php endif; ?>
        </div>

    </div>

<!-- Tombol Action Toggle Complete -->
<div class="conversation-complete-card p-4 text-center text-sm-start d-sm-flex align-items-center justify-content-between gap-3 mb-4 rounded-4 bg-white border shadow-sm">
    <div>
        <h6 class="fw-bold mb-1 text-dark">Sudah memahami percakapan ini?</h6>
        <p class="text-muted small mb-0">Tandai selesai untuk memperbarui progress belajar Anda.</p>
    </div>
    <div class="mt-3 mt-sm-0 flex-shrink-0">
        <?php if ($loggedIn): ?>
            <button type="button" 
                    id="btnToggleComplete" 
                    class="btn <?= $isCompleted ? 'btn-success' : 'btn-outline-danger' ?> rounded-pill px-4 py-2 fw-semibold transition-all shadow-sm small"
                    data-endpoint="<?= $completeUrl ?>">
                <i class="bi <?= $isCompleted ? 'bi-check-circle-fill' : 'bi-circle' ?> me-1" id="completeIcon"></i>
                <span id="completeText"><?= $isCompleted ? '✓ Sudah Dipelajari' : 'Tandai Selesai Dipelajari' ?></span>
            </button>
        <?php else: ?>
            <button type="button" 
                    class="btn btn-outline-danger rounded-pill px-4 py-2 fw-semibold transition-all shadow-sm small"
                    data-bs-toggle="modal" 
                    data-bs-target="#loginPromptModal"
                    onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk menyimpan progress belajar percakapan ini.');">
                <i class="bi bi-lock-fill me-1"></i>
                <span>Tandai Selesai Dipelajari</span>
            </button>
        <?php endif; ?>
    </div>
</div>

</div>