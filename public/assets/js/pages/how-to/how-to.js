/**
 * File: public/assets/js/pages/how-to/how-to.js
 * Interaksi AJAX Filter Katalog & Detail Panduan Praktis (EMU Japan Standard)
 */
document.addEventListener("DOMContentLoaded", function() {

    // ============================================================
    // 1. FILTER KATALOG PANDUAN (INDEX VIEW)
    // ============================================================
    const selectStatus = document.getElementById("selectHowToStatus");
    const howToCards = document.querySelectorAll(".howto-item-card");

    function filterHowTo() {
        const statusVal = selectStatus ? selectStatus.value : "all";

        howToCards.forEach(card => {
            const cardStatus = card.getAttribute("data-status");
            const matchStatus = (statusVal === "all") || (cardStatus === statusVal);

            if (matchStatus) {
                card.classList.remove("d-none");
            } else {
                card.classList.add("d-none");
            }
        });
    }

    if (selectStatus) {
        selectStatus.addEventListener("change", filterHowTo);
    }


    // ============================================================
    // 2. TOGGLE COMPLETE / MARK AS LEARNED (AJAX - HOSTING SAFE)
    // ============================================================
    const btnToggleComplete = document.getElementById("btnToggleComplete");
    if (btnToggleComplete) {
        btnToggleComplete.addEventListener("click", async function() {
            const endpoint = this.getAttribute("data-endpoint") || this.getAttribute("data-url");
            const itemId = this.getAttribute("data-id");
            if (!endpoint) return;

            const icon = document.getElementById("completeIcon") || this.querySelector("i");
            const text = document.getElementById("completeText") || this.querySelector(".btn-text");
            const headerStatus = document.getElementById("headerStatusWrapper");
            const originalText = text ? text.textContent : '';

            if (text) text.textContent = "Menyimpan...";
            this.disabled = true;

            try {
                const response = await fetch(endpoint, {
                    method: "POST",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });

                if (response.status === 401) {
                    alert("Silakan login terlebih dahulu untuk menyimpan progres belajar.");
                    window.location.href = window.location.origin + "/login";
                    return;
                }

                // Ambil respons sebagai teks mentah untuk mencegah crash JSON akibat spasi/warning hosting
                const rawText = await response.text();
                let result = {};

                try {
                    result = JSON.parse(rawText);
                } catch (parseErr) {
                    console.warn("Respon server bukan JSON murni:", rawText);
                    if (response.ok) {
                        result = { success: true, isLearned: !this.classList.contains("btn-success") };
                    } else {
                        throw new Error("Format respon server tidak valid.");
                    }
                }

                if (result && (result.success || result.status === 'success')) {
                    const isLearned = Boolean(result.isLearned);

                    // 1. Update Tombol Action Utama (Warna Merah Seragam EMU Japan / Hijau Selesai)
                    if (isLearned) {
                        this.className = "btn btn-success rounded-emu-pill px-5 py-2.5 fw-bold transition-all shadow-none text-white";
                        this.style.backgroundColor = "#198754";
                        this.style.borderColor = "#198754";
                        if (icon) icon.className = "bi bi-check-circle-fill me-2";
                        if (text) text.textContent = "Telah dipelajari";

                        if (headerStatus) {
                            headerStatus.innerHTML = '<span class="text-success fw-medium"><i class="bi bi-check-circle-fill me-1"></i> Sudah Selesai</span>';
                        }
                    } else {
                        this.className = "btn rounded-emu-pill px-5 py-2.5 fw-bold transition-all shadow-none";
                        this.style.backgroundColor = "transparent";
                        this.style.borderColor = "var(--emu-red, #9D0B03)";
                        this.style.color = "var(--emu-red, #9D0B03)";
                        if (icon) icon.className = "bi bi-circle me-2";
                        if (text) text.textContent = "Tandai telah dipelajari";

                        if (headerStatus) {
                            headerStatus.innerHTML = '<span class="text-secondary"><i class="bi bi-circle me-1"></i> Belum Selesai</span>';
                        }
                    }

                    // 2. Update Ikon Status di Sidebar Navigator
                    if (itemId) {
                        const sidebarItem = document.querySelector(`.navigator-item[data-sidebar-id="${itemId}"]`);
                        if (sidebarItem) {
                            const iconContainer = sidebarItem.querySelector(".js-sidebar-icon");
                            if (iconContainer) {
                                if (isLearned) {
                                    iconContainer.innerHTML = '<i class="bi bi-check-circle-fill status-completed text-success" title="Sudah Dipelajari"></i>';
                                } else {
                                    iconContainer.innerHTML = '<i class="bi bi-record-circle-fill status-current text-danger" title="Sedang Dibuka"></i>';
                                }
                            }
                        }
                    }

                    // 3. Update Progress Bar Statistik Global secara Real-Time
                    if (result.stats) {
                        const percentElem = document.getElementById("global-percent-display");
                        const completedElem = document.getElementById("global-completed-count");
                        const totalElem = document.getElementById("global-total-count");
                        const progressBar = document.getElementById("progress-bar-fill");

                        if (percentElem) percentElem.textContent = result.stats.progress + "%";
                        if (completedElem) completedElem.textContent = result.stats.completed;
                        if (totalElem) totalElem.textContent = result.stats.total;
                        if (progressBar) {
                            progressBar.style.width = result.stats.progress + "%";
                            progressBar.setAttribute("aria-valuenow", result.stats.progress);
                        }
                    }
                } else {
                    alert(result.message || "Gagal memperbarui status panduan.");
                    if (text) text.textContent = originalText;
                }
            } catch (error) {
                console.error("Gagal memperbarui status progres panduan:", error);
                // Fallback aman: jika terjadi kendala jaringan/hosting, lakukan reload otomatis agar indikator sinkron
                location.reload();
            } finally {
                this.disabled = false;
            }
        });
    }

});