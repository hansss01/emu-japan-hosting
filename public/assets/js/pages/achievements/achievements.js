document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.js-badge-filter');
    const badgeCards = document.querySelectorAll('.js-badge-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => {
                b.classList.remove('btn-outline-danger', 'active');
                b.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-outline-danger', 'active');

            const filter = this.getAttribute('data-filter');

            badgeCards.forEach(card => {
                const module = card.getAttribute('data-module');
                if (filter === 'all' || module === filter) {
                    card.classList.remove('d-none');
                } else {
                    card.classList.add('d-none');
                }
            });
        });
    });
});