<?php
/**
 * View: Auth Login
 * File: app/Views/auth/login.php
 */
?>
<div class="container-fluid p-0 auth-wrapper">
    <div class="row g-0 min-vh-100">

        <!-- SIDEBAR BRAND -->
        <?php include ROOT_PATH . '/app/Views/auth/sidebar.php'; ?>

        <!-- FORM LOGIN -->
        <div class="col-12 col-lg-6 auth-form-section d-flex justify-content-center align-items-center p-4 position-relative bg-light">

            <div class="auth-card w-100 bg-white p-4 p-md-5 position-relative rounded-4 shadow-sm" style="max-width: 440px;">

                <!-- Tombol Kembali ke Beranda -->
                <a href="<?= url('') ?>"
                   class="btn-close-auth position-absolute top-0 end-0 m-4 text-decoration-none text-muted"
                   title="Kembali ke Beranda">
                    <i class="bi bi-x-lg fs-5"></i>
                </a>

                <!-- Header Form -->
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1" style="color: var(--emu-text, #000000);">Selamat Datang</h3>
                    <p class="text-muted small mb-0">
                        Masuk ke akun Anda untuk melanjutkan belajar.
                    </p>
                </div>

                <!-- ALERT ERROR -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-4 py-2 px-3 small" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- ALERT SUCCESS -->
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4 py-2 px-3 small" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- FORM UTAMA LOGIN -->
                <form action="<?= url('login') ?>" method="POST" id="loginForm">

                    <!-- USERNAME / EMAIL -->
                    <div class="mb-3">
                        <label for="login" class="form-label small fw-semibold">Username atau Email</label>
                        <div class="input-icon-group">
                            <i class="bi bi-person icon-left"></i>
                            <input type="text"
                                   id="login"
                                   name="login"
                                   class="form-control"
                                   placeholder="Username atau Email"
                                   autocomplete="username"
                                   required>
                        </div>
                    </div>

                    <!-- KATA SANDI (LINK LUPA SANDI DIHAPUS) -->
                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                        <div class="input-icon-group">
                            <i class="bi bi-lock icon-left"></i>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control has-toggle"
                                   placeholder="Kata sandi Anda"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="btn-toggle-password" data-target="password" tabindex="-1" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- TOMBOL SUBMIT -->
                    <button type="submit" class="btn btn-danger-emu w-100 py-2 fw-semibold" id="btnLogin">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                    </button>

                </form>

                <!-- PEMISAH / DIVIDER -->
                <div class="d-flex align-items-center my-4">
                    <hr class="flex-grow-1 my-0 text-muted opacity-25">
                    <span class="px-3 text-muted micro-text text-uppercase">atau</span>
                    <hr class="flex-grow-1 my-0 text-muted opacity-25">
                </div>

                <!-- GOOGLE OAUTH -->
                <a href="<?= url('auth/google') ?>" class="btn btn-outline-secondary w-100 rounded-3 py-2 fw-semibold extra-small d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-google text-danger"></i> Masuk dengan Google
                </a>

                <!-- FOOTER LINK UNTUK DAFTAR -->
                <div class="text-center mt-4 pt-2">
                    <p class="text-muted small mb-0">
                        Belum punya akun?
                        <a href="<?= url('register') ?>" class="fw-bold text-decoration-none" style="color: var(--emu-red, #7D0802);">
                            Daftar di sini
                        </a>
                    </p>
                </div>

            </div>

        </div>

    </div>
</div>