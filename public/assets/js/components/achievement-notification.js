/**
 * Global Achievement Notification Handler & Sound Player
 * Location: public/assets/js/components/achievement-notification.js
 */
class AchievementNotifier {
    constructor() {
        this.initContainer();
        this.audio = new Audio(this.getBaseUrl() + 'public/assets/audio/achievement-unlock.mp3');
        this.audio.volume = 0.6; // Lembut dan tidak keras
    }

    getBaseUrl() {
        const scriptTags = document.querySelectorAll('script');
        let baseUrl = '/';
        // Deteksi path dasar aplikasi secara fleksibel
        return window.location.origin + '/';
    }

    initContainer() {
        if (!document.getElementById('emuAchievementToastContainer')) {
            const container = document.createElement('div');
            container.id = 'emuAchievementToastContainer';
            container.className = 'emu-achievement-toast-container';
            document.body.appendChild(container);
        }
    }

    playAudio() {
        try {
            this.audio.currentTime = 0;
            this.audio.play().catch(e => {
                // Autoplay policy browser handle
            });
        } catch (err) {}
    }

    triggerConfetti() {
        if (typeof confetti === 'function') {
            confetti({
                particleCount: 40,
                spread: 60,
                origin: { y: 0.2, x: 0.85 },
                colors: ['#dc3545', '#ffc107', '#198754']
            });
        }
    }

    show(badge) {
        const container = document.getElementById('emuAchievementToastContainer');
        if (!container) return;

        // Mainkan suara & confetti
        this.playAudio();
        this.triggerConfetti();

        const toast = document.createElement('div');
        toast.className = 'emu-achievement-toast';
        toast.innerHTML = `
            <div class="emu-toast-icon-box">
                <i class="bi ${badge.icon || 'bi-award-fill'}"></i>
            </div>
            <div class="emu-toast-content">
                <div class="emu-toast-header">
                    <span class="emu-toast-title">🏆 Achievement Terbuka!</span>
                    <button type="button" class="emu-toast-close" aria-label="Close">&times;</button>
                </div>
                <div class="emu-toast-badge-name">${badge.name}</div>
                <div class="emu-toast-badge-desc">${badge.description}</div>
                <a href="${this.getBaseUrl()}achievements" class="emu-toast-link">Lihat Achievement →</a>
            </div>
        `;

        container.appendChild(toast);

        // Animasi masuk
        setTimeout(() => toast.classList.add('show'), 50);

        // Tombol Close
        const closeBtn = toast.querySelector('.emu-toast-close');
        closeBtn.addEventListener('click', () => this.dismiss(toast));

        // Auto dismiss setelah 5 detik
        const dismissTimer = setTimeout(() => this.dismiss(toast), 5000);

        toast.addEventListener('mouseenter', () => clearTimeout(dismissTimer));
    }

    dismiss(toast) {
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    }

    handleResponse(responseData) {
        if (responseData && responseData.achievements && responseData.achievements.unlocked) {
            const items = responseData.achievements.items || [];
            items.forEach((badge, index) => {
                // Tampilkan berurutan jika ada lebih dari 1 badge terbuka sekaligus
                setTimeout(() => {
                    this.show(badge);
                }, index * 1000);
            });
        }
    }
}

// Inisialisasi Global Instance
window.EmuNotifier = new AchievementNotifier();