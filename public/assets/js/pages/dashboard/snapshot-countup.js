/**
 * File: public/assets/js/pages/dashboard/snapshot-countup.js
 * Count-Up Controller - Learning Snapshot EMU Japan
 */

document.addEventListener('DOMContentLoaded', function() {
    const numberElements = document.querySelectorAll('.snapshot-number');
    const section = document.getElementById('emuSnapshotSection');

    if (!numberElements.length || !section) return;

    let hasAnimated = false;

    function formatNumber(val) {
        return new Intl.NumberFormat('id-ID').format(val);
    }

    function animateCountUp(el) {
        const target = parseInt(el.getAttribute('data-count'), 10) || 0;
        const suffix = el.getAttribute('data-suffix') || '';
        const duration = 800; // Durasi pas (0.8 detik)
        const frameRate = 1000 / 60;
        const totalFrames = Math.round(duration / frameRate);

        let frame = 0;

        if (target === 0) {
            el.textContent = '0' + suffix;
            return;
        }

        const counter = setInterval(() => {
            frame++;
            const progress = frame / totalFrames;
            const easeOutQuad = progress * (2 - progress); // Melambat di akhir
            const currentCount = Math.floor(target * easeOutQuad);

            el.textContent = formatNumber(currentCount) + suffix;

            if (frame >= totalFrames) {
                el.textContent = formatNumber(target) + suffix;
                clearInterval(counter);
            }
        }, frameRate);
    }

    // Hanya berjalan SEKALI ketika 20% section terlihat di viewport
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
                hasAnimated = true;
                numberElements.forEach(el => animateCountUp(el));
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.20
    });

    observer.observe(section);
});