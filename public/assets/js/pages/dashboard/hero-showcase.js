/**
 * File: public/assets/js/pages/dashboard/hero-showcase.js
 * Controller untuk Interactive Hero Slider EMU Japan (Revised Bugfixes)
 */

document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.carousel-card');
    const panels = document.querySelectorAll('.preview-panel');
    const prevBtn = document.getElementById('heroPrevBtn');
    const nextBtn = document.getElementById('heroNextBtn');
    const currentStepText = document.getElementById('heroCurrentStep');
    const progressBar = document.getElementById('heroProgressBar');
    const trackContainer = document.getElementById('heroTrackContainer');

    if (!cards.length) return;

    let currentIndex = 0;
    const totalItems = cards.length;
    let touchStartX = 0;
    let touchEndX = 0;

    /**
     * Mengaktifkan modul berdasarkan index dan memperbarui counter & progress
     * @param {number} index 
     */
    function activateModule(index) {
        if (index < 0 || index >= totalItems) return;
        currentIndex = index;

        // 1. Update active card state
        cards.forEach(card => card.classList.remove('active'));
        const activeCard = cards[currentIndex];
        activeCard.classList.add('active');

        // 2. Update panel state
        panels.forEach(panel => panel.classList.remove('active'));
        const targetId = activeCard.getAttribute('data-target');
        const activePanel = document.getElementById('panel-' + targetId);
        if (activePanel) {
            activePanel.classList.add('active');
        }

        // 3. Update Progress Bar & Counter (Fixed Bug 01 / 08)
        if (currentStepText) {
            currentStepText.textContent = String(currentIndex + 1).padStart(2, '0');
        }
        if (progressBar) {
            const percentage = ((currentIndex + 1) / totalItems) * 100;
            progressBar.style.width = `${percentage}%`;
        }

        // 4. Smooth Scroll card ke tengah viewport track
        activeCard.scrollIntoView({
            behavior: 'smooth',
            inline: 'center',
            block: 'nearest'
        });
    }

    // Event Listener: Klik Card
    cards.forEach((card, idx) => {
        card.addEventListener('click', () => activateModule(idx));
    });

    // Event Listener: Tombol Navigasi
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => {
            let newIndex = currentIndex - 1;
            if (newIndex < 0) newIndex = totalItems - 1;
            activateModule(newIndex);
        });

        nextBtn.addEventListener('click', () => {
            let newIndex = currentIndex + 1;
            if (newIndex >= totalItems) newIndex = 0;
            activateModule(newIndex);
        });
    }

    // Keyboard Navigation
    document.addEventListener('keydown', (e) => {
        const heroSection = document.getElementById('heroShowcaseSection');
        if (!heroSection) return;

        const rect = heroSection.getBoundingClientRect();
        const isVisible = rect.top < window.innerHeight && rect.bottom >= 0;

        if (isVisible) {
            if (e.key === 'ArrowLeft') {
                let newIndex = currentIndex - 1;
                if (newIndex < 0) newIndex = totalItems - 1;
                activateModule(newIndex);
            } else if (e.key === 'ArrowRight') {
                let newIndex = currentIndex + 1;
                if (newIndex >= totalItems) newIndex = 0;
                activateModule(newIndex);
            }
        }
    });

    // Touch Swipe Support
    if (trackContainer) {
        trackContainer.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        trackContainer.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
    }

    function handleSwipe() {
        const swipeThreshold = 35;
        if (touchEndX < touchStartX - swipeThreshold) {
            let newIndex = currentIndex + 1;
            if (newIndex >= totalItems) newIndex = 0;
            activateModule(newIndex);
        } else if (touchEndX > touchStartX + swipeThreshold) {
            let newIndex = currentIndex - 1;
            if (newIndex < 0) newIndex = totalItems - 1;
            activateModule(newIndex);
        }
    }

    // Inisialisasi awal
    activateModule(0);
});