<!-- ==========================================================
     EMU JAPAN - CLEAN & ELEGANT APP FOOTER
========================================================== -->
<footer class="app-footer">
    <div class="container-emu">
        <div class="row gy-4 gx-lg-5">
            
            <!-- Kolom 1: Profil Brand -->
            <div class="col-lg-4 col-md-6">
                <a href="<?= function_exists('url') ? url() : (defined('BASE_URL') ? BASE_URL : '/') ?>" class="footer-brand text-decoration-none d-inline-block mb-2">
                    <span class="brand-text fw-bold fs-4">EMU Japan</span>
                </a>
                <p class="footer-about-text mb-3">
                    Platform belajar Bahasa Jepang interaktif dan gratis untuk pemula hingga tingkat lanjutan.
                </p>
                <div class="footer-contact">
                    <a href="mailto:emujapan.info@gmail.com" class="footer-contact-link text-decoration-none">
                        <i class="bi bi-envelope me-2 footer-contact-icon"></i>emujapan.info@gmail.com
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Belajar (Navigasi Utama) -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-title fw-bold mb-3">Belajar</h6>
                <ul class="footer-menu list-unstyled p-0 m-0 d-flex flex-column gap-2">
                    <li><a href="<?= function_exists('url') ? url('materials') : BASE_URL . 'materials' ?>" class="footer-link">Materi</a></li>
                    <li><a href="<?= function_exists('url') ? url('conversation') : BASE_URL . 'conversation' ?>" class="footer-link">Percakapan</a></li>
                    <li><a href="<?= function_exists('url') ? url('quiz') : BASE_URL . 'quiz' ?>" class="footer-link">Quiz</a></li>
                    <li><a href="<?= function_exists('url') ? url('flashcard') : BASE_URL . 'flashcard' ?>" class="footer-link">Flashcard</a></li>
                    <li><a href="<?= function_exists('url') ? url('dictionary') : BASE_URL . 'dictionary' ?>" class="footer-link">Kamus</a></li>
                    <li><a href="<?= function_exists('url') ? url('about') : BASE_URL . 'about' ?>" class="footer-link">Tentang EMU</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Komunitas Belajar -->
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="footer-title fw-bold mb-3">Komunitas</h6>
                <ul class="footer-menu list-unstyled p-0 m-0 d-flex flex-column gap-2">
                    <li>
                        <a href="https://chat.whatsapp.com/B60zjWDO00X0drgKBPcrpS?s=cl&p=i&mlu=4" target="_blank" rel="noopener noreferrer" class="footer-link d-inline-flex align-items-center">
                            <i class="bi bi-whatsapp me-2 footer-list-icon"></i>Study Room 1
                        </a>
                    </li>
                    <li>
                        <a href="https://chat.whatsapp.com/Czmo8zcL4Qz70xa8eZoDgY?s=cl&p=i&mlu=4" target="_blank" rel="noopener noreferrer" class="footer-link d-inline-flex align-items-center">
                            <i class="bi bi-whatsapp me-2 footer-list-icon"></i>Study Room 2
                        </a>
                    </li>
                    <li>
                        <a href="https://whatsapp.com/channel/0029Vb7tC23BadmYx3rwp70I" target="_blank" rel="noopener noreferrer" class="footer-link d-inline-flex align-items-center">
                            <i class="bi bi-broadcast me-2 footer-list-icon"></i>WhatsApp Channel
                        </a>
                    </li>

                    <li>
                        <a href="https://discord.gg/WJAfEQBU8" target="_blank" rel="noopener noreferrer" class="footer-link d-inline-flex align-items-center">
                            <i class="bi bi-discord me-2 footer-list-icon"></i>Discord Server
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Ikuti Kami -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title fw-bold mb-3">Ikuti Kami</h6>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <a href="https://www.tiktok.com/@learnwith.emu?_r=1&_t=ZS-99AliqoRk4S" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>
                    <a href="https://www.instagram.com/learnwith.emu?igsi=NDhzNWIzZGVjMW1q" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://www.facebook.com/share/1C9purbhiB/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="Facebook Page">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://whatsapp.com/channel/0029Vb7tC23BadmYx3rwp70I" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="Saluran WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="https://discord.gg/WJAfEQBU8" target="_blank" rel="noopener noreferrer" class="social-icon-btn" title="Discord">
                        <i class="bi bi-discord"></i>
                    </a>
                </div>
            </div>

        </div>

        <hr class="footer-divider my-4">

        <!-- Bottom Bar: Copyright & Legal -->
        <div class="row align-items-center justify-content-between py-1">
            <div class="col-md-6 text-center text-md-start">
                <p class="footer-copyright mb-0 small">
                    &copy; <?= date('Y'); ?> EMU Japan. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <div class="d-flex justify-content-center justify-content-md-end gap-3 small">
                    <?php if (function_exists('url') && defined('ROOT_PATH') && file_exists(ROOT_PATH . '/pages/faq.php')): ?>
                        <a href="<?= url('faq') ?>" class="footer-bottom-link">FAQ</a>
                    <?php endif; ?>
                    <a href="<?= function_exists('url') ? url('privacy') : BASE_URL . 'privacy' ?>" class="footer-bottom-link">Privasi</a>
                    <a href="<?= function_exists('url') ? url('terms') : BASE_URL . 'terms' ?>" class="footer-bottom-link">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<?php if (!empty($scripts)): ?>
    <?php foreach ($scripts as $script): ?>
        <script src="<?= function_exists('asset') ? asset($script) : $script ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

<!-- 1. Vendor Dependencies -->
<script src="<?= function_exists('asset') ? asset('vendor/bootstrap/js/bootstrap.bundle.min.js') : '/public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js' ?>"></script>

<!-- 2. Global Modules (Engine TTS Universal) -->
<script src="<?= function_exists('asset') ? asset('js/modules/tts.js') : '/public/assets/js/modules/tts.js' ?>"></script>
<script src="<?= function_exists('asset') ? asset('js/components/tts-player.js') : '/public/assets/js/components/tts-player.js' ?>"></script>

<!-- 3. Global Application Script -->
<script src="<?= function_exists('asset') ? asset('js/app.js') : '/public/assets/js/app.js' ?>"></script>
<script src="<?= function_exists('asset') ? asset('js/components/achievement-notification.js') : '/public/assets/js/components/achievement-notification.js' ?>"></script>
</body>
</html>
<?php include dirname(__DIR__) . '/partials/login_prompt_modal.php'; ?>