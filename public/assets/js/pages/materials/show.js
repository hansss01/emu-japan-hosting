/**
 * ============================================================
 * EMU Japan Web
 * File        : public/assets/js/pages/materials/show.js
 * Deskripsi   : Logic Reading Progress Bar & Toggle Complete Materi (Clean & Modern)
 * System      : EMU Japan Design System v2.3
 * ============================================================
 */

document.addEventListener('DOMContentLoaded', function() {
    initReadingProgressBar();
    initToggleComplete();
});

/**
 * Reading Progress Bar di bagian paling atas halaman
 */
function initReadingProgressBar() {
    const progressBar = document.getElementById('readingProgressBar');
    if (!progressBar) return;

    window.addEventListener('scroll', function() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = height > 0 ? (winScroll / height) * 100 : 0;
        progressBar.style.width = scrolled + '%';
    });
}

/**
 * Handle Toggle Complete via AJAX (Optimized UI & Spacing)
 */
function initToggleComplete() {
    const btnToggle = document.getElementById('btnToggleComplete');
    if (!btnToggle) return;

    btnToggle.addEventListener('click', function() {
        const targetEndpoint = this.getAttribute('data-endpoint');
        const materialId = this.getAttribute('data-id');
        const completeIcon = document.getElementById('completeIcon');
        const completeText = document.getElementById('completeText');
        const headerStatus = document.getElementById('headerStatusWrapper');

        if (!targetEndpoint) return;

        // Disable tombol untuk mencegah klik ganda
        btnToggle.disabled = true;

        fetch(targetEndpoint, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded'
                }
            })
            .then(async response => {
                const rawText = await response.text();
                let data = {};

                try {
                    data = JSON.parse(rawText);
                } catch (e) {
                    console.warn('Response server bukan JSON murni:', rawText);
                    if (response.ok) {
                        data = { success: true };
                    }
                }

                btnToggle.disabled = false;

                if (data.success || response.ok) {
                    const isCurrentlyCompleted = btnToggle.classList.contains('btn-success');
                    const isNowCompleted = (typeof data.is_completed !== 'undefined') ? Boolean(data.is_completed) : !isCurrentlyCompleted;

                    // 1. Update Tombol Utama (Jarak Gap-2 dan Line-Height Rapi)
                    if (isNowCompleted) {
                        btnToggle.className = 'btn btn-sm btn-success text-white rounded-pill px-3.5 py-2 fw-semibold extra-small d-inline-flex align-items-center justify-content-center gap-2 transition-all w-100 w-sm-auto';
                        if (completeIcon) completeIcon.className = 'bi bi-check-circle-fill fs-6 flex-shrink-0';
                        if (completeText) completeText.textContent = 'Selesai Dipelajari';
                    } else {
                        btnToggle.className = 'btn btn-sm btn-outline-emu-red rounded-pill px-3.5 py-2 fw-semibold extra-small d-inline-flex align-items-center justify-content-center gap-2 transition-all w-100 w-sm-auto';
                        if (completeIcon) completeIcon.className = 'bi bi-circle fs-6 flex-shrink-0';
                        if (completeText) completeText.textContent = 'Tandai Selesai';
                    }

                    // 2. Update Status Visual di Header Detail (Jarak Spacing Diberi Gap-1.5)
                    if (headerStatus) {
                        if (isNowCompleted) {
                            headerStatus.innerHTML = '<span class="text-success fw-semibold extra-small d-inline-flex align-items-center gap-1.5"><i class="bi bi-check-circle-fill fs-6"></i><span>Selesai</span></span>';
                        } else {
                            headerStatus.innerHTML = '<span class="text-emu-muted extra-small d-inline-flex align-items-center gap-1.5"><i class="bi bi-circle fs-6"></i><span>Belum Selesai</span></span>';
                        }
                    }

                    // 3. Update Indikator Status di Sidebar Navigator
                    const currentSidebarItem = document.querySelector(`.navigator-item[data-sidebar-id="${materialId}"]`);
                    if (currentSidebarItem) {
                        const iconContainer = currentSidebarItem.querySelector('.js-sidebar-icon');
                        if (iconContainer) {
                            if (isNowCompleted) {
                                iconContainer.innerHTML = '<i class="bi bi-check-circle-fill status-completed text-success"></i>';
                            } else {
                                iconContainer.innerHTML = '<i class="bi bi-record-circle-fill status-current text-danger"></i>';
                            }
                        }
                    }

                    // 4. Trigger Achievement Notifier (Jika Ada)
                    if (data.achievements && window.EmuNotifier) {
                        window.EmuNotifier.handleResponse(data);
                    }

                } else {
                    alert(data.message || 'Gagal memperbarui status materi.');
                }
            })
            .catch(err => {
                btnToggle.disabled = false;
                console.error('Toggle Error:', err);
                location.reload();
            });
    });
}