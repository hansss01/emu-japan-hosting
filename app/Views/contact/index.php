<?php
/**
 * File: app/Views/pages/contact/index.php
 * Halaman Kontak EMU Japan - Terintegrasi Web3Forms dengan Design System v2.3
 */
$pageTemplate = 'contact';
?>

<div class="emu-contact-wrapper py-3">
    <div class="container-emu">

        <!-- HEADER HALAMAN -->
        <div class="text-center mb-5">
            <div class="emu-contact-pill-badge mb-2 mx-auto">
                <span class="pulse-dot"></span>
                <span>HUBUNGI KAMI</span>
            </div>
            <h1 class="emu-hero-title mb-2">Ada Pertanyaan atau Saran?</h1>
            <p class="emu-hero-sub mx-auto mb-0">
                Kami senang mendengar tanggapanmu! Silakan kirimkan pesan, pertanyaan mengenai materi, atau ajakan kolaborasi melalui form di bawah ini.
            </p>
        </div>

        <div class="row g-4 align-items-start">

            <!-- INFORMASI KONTAK & SOSIAL MEDIA (KOLOM KIRI) -->
            <div class="col-lg-5">
                <div class="d-flex flex-column gap-3">

                    <!-- Card Email -->
                    <div class="emu-contact-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emu-icon-glass flex-shrink-0">
                                <i class="bi bi-envelope-at-fill"></i>
                            </div>
                            <div class="overflow-hidden">
                                <span class="emu-card-label d-block">Email Resmi</span>
                                <a href="mailto:<?= htmlspecialchars($socials['email'] ?? 'emujapan.info@gmail.com', ENT_QUOTES, 'UTF-8') ?>" class="emu-card-link text-truncate d-block">
                                    <?= htmlspecialchars($socials['email'] ?? 'emujapan.info@gmail.com', ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card TikTok -->
                    <div class="emu-contact-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emu-icon-glass flex-shrink-0">
                                <i class="bi bi-tiktok"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <span class="emu-card-label d-block">TikTok Komunitas</span>
                                <span class="emu-card-value d-block text-truncate">@learnwith.emu</span>
                            </div>
                            <a href="<?= htmlspecialchars($socials['tiktok_url'] ?? 'https://www.tiktok.com/@learnwith.emu?_r=1&_t=ZS-99AliqoRk4S', ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-emu-pill-action flex-shrink-0">
                                Ikuti
                            </a>
                        </div>
                    </div>

                    <!-- Card WhatsApp Group -->
                    <div class="emu-contact-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emu-icon-glass flex-shrink-0">
                                <i class="bi bi-whatsapp"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <span class="emu-card-label d-block">Grup Belajar WA</span>
                                <span class="emu-card-value d-block text-truncate">Study Room 1</span>
                            </div>
                            <a href="<?= htmlspecialchars($socials['wa_group_1'] ?? 'https://chat.whatsapp.com/B60zjWDO00X0drgKBPcrpS?s=cl&p=i&mlu=4', ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-emu-glass-red-sm flex-shrink-0">
                                Gabung
                            </a>
                        </div>
                    </div>

                    <!-- Card FAQ Brief -->
                    <div class="emu-faq-box border-start-emu-red p-4">
                        <h3 class="emu-faq-title mb-1"><i class="bi bi-question-circle text-emu-red me-2"></i>Butuh Bantuan Cepat?</h3>
                        <p class="emu-faq-desc mb-0">
                            Pertanyaan seputar modul tata bahasa dan quiz umumnya didiskusikan secara aktif oleh teman-teman di Komunitas WhatsApp.
                        </p>
                    </div>

                </div>
            </div>

            <!-- FORM KIRIM PESAN (KOLOM KANAN) -->
            <div class="col-lg-7">
                <div class="emu-matte-card p-4 p-md-5">
                    <h2 class="emu-form-title mb-1">Kirim Pesan Langsung</h2>
                    <p class="emu-form-subtitle mb-4">Isi formulir di bawah ini dan kami akan membalas via email secepatnya.</p>

                    <!-- Web3Forms Form Handler -->
                    <form action="https://api.web3forms.com/submit" method="POST" id="contactForm" class="contact-form">
                        
                        <!-- Web3Forms Access Key Resmi -->
                        <input type="hidden" name="access_key" value="66292892-8090-4e98-a2a9-edcaf54532f9">
                        <input type="hidden" name="subject" value="Pesan Baru dari Form Kontak EMU Japan">
                        <input type="hidden" name="from_name" value="EMU Japan Contact Form">
                        
                        <!-- Anti-SPAM Honeypot -->
                        <input type="checkbox" name="botcheck" class="d-none" style="display: none;">

                        <div class="row g-3">
                            <!-- Nama Lengkap -->
                            <div class="col-md-6">
                                <label for="name" class="emu-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="emu-form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <!-- Alamat Email -->
                            <div class="col-md-6">
                                <label for="email" class="emu-form-label">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" class="emu-form-control" id="email" name="email" placeholder="nama@email.com" required>
                            </div>

                            <!-- Kategori Subjek -->
                            <div class="col-12">
                                <label for="topic" class="emu-form-label">Subjek / Topik <span class="text-danger">*</span></label>
                                <select class="emu-form-control emu-form-select" id="topic" name="topic" required>
                                    <option value="" selected disabled>-- Pilih Topik Pesan --</option>
                                    <option value="Pertanyaan Materi">Pertanyaan seputar Materi / JLPT</option>
                                    <option value="Kendala Teknis">Kendala Teknis Website</option>
                                    <option value="Saran & Masukan">Saran & Masukan</option>
                                    <option value="Kerjasama & Kolaborasi">Kerjasama & Kolaborasi</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Isi Pesan -->
                            <div class="col-12">
                                <label for="message" class="emu-form-label">Pesan Anda <span class="text-danger">*</span></label>
                                <textarea class="emu-form-control" id="message" name="message" rows="5" placeholder="Tuliskan pesan atau pertanyaanmu secara detail di sini..." required></textarea>
                            </div>

                            <!-- Output Notifikasi Status -->
                            <div class="col-12">
                                <div id="formResult" class="d-none alert rounded-3 py-2 px-3 small my-2"></div>
                            </div>

                            <!-- Tombol Kirim -->
                            <div class="col-12 mt-2">
                                <button type="submit" id="submitBtn" class="btn-emu-glass-red w-100 w-md-auto justify-content-center">
                                    <i class="bi bi-send-fill me-1"></i>
                                    <span id="btnText">Kirim Pesan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- JavaScript Async Submit Handler -->
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const result = document.getElementById('formResult');

    btn.disabled = true;
    btnText.textContent = 'Mengirim...';
    result.className = 'd-none';

    const formData = new FormData(form);
    const object = Object.fromEntries(formData);
    const json = JSON.stringify(object);

    fetch('https://api.web3forms.com/submit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: json
    })
    .then(async (response) => {
        let jsonRes = await response.json();
        result.classList.remove('d-none');
        if (response.status == 200) {
            result.className = 'alert alert-success rounded-3 py-2 px-3 small my-2';
            result.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Terima kasih! Pesanmu berhasil terkirim ke emujapan.info@gmail.com.';
            form.reset();
        } else {
            result.className = 'alert alert-danger rounded-3 py-2 px-3 small my-2';
            result.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> ' + (jsonRes.message || 'Gagal mengirim pesan.');
        }
    })
    .catch(error => {
        result.classList.remove('d-none');
        result.className = 'alert alert-danger rounded-3 py-2 px-3 small my-2';
        result.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi kesalahan koneksi. Silakan coba lagi.';
    })
    .then(function() {
        btn.disabled = false;
        btnText.textContent = 'Kirim Pesan';
    });
});
</script>