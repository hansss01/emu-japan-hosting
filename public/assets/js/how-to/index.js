/**
 * File: assets/js/how-to/index.js
 * Interactive logic & smooth transitions for How-To Index Page
 */

document.addEventListener('DOMContentLoaded', function() {
    const roadmapCards = document.querySelectorAll('.roadmap-card');

    roadmapCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const nodeDot = this.parentElement.querySelector('.roadmap-node-dot');
            if (nodeDot) {
                nodeDot.style.transform = 'translateY(-50%) scale(1.15)';
            }
        });

        card.addEventListener('mouseleave', function() {
            const nodeDot = this.parentElement.querySelector('.roadmap-node-dot');
            if (nodeDot) {
                nodeDot.style.transform = 'translateY(-50%) scale(1)';
            }
        });
    });
});