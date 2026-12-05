/**
 * File: public/assets/js/admin/dashboard-overview.js
 * Chart.js Integration with Sync Metric Switching (EMU Japan)
 */

(function() {
    let growthChartInstance = null;

    function initGrowthChart() {
        const canvas = document.getElementById('growthChart');
        if (!canvas) return;

        if (typeof Chart === 'undefined') {
            setTimeout(initGrowthChart, 100);
            return;
        }

        const growthData = window.EMU_GROWTH_DATA || {};

        const metricConfigs = {
            'users': {
                title: 'Users',
                label: 'Total Users',
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.12)'
            },
            'materials': {
                title: 'Materi',
                label: 'Total Materi',
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.12)'
            },
            'quizzes': {
                title: 'Quiz',
                label: 'Total Quiz',
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.12)'
            },
            'flashcards': {
                title: 'Flashcard',
                label: 'Total Flashcard',
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.12)'
            },
            'vocab': {
                title: 'Kosakata',
                label: 'Total Kosakata',
                borderColor: '#9d0b03',
                backgroundColor: 'rgba(157, 11, 3, 0.12)'
            }
        };

        let currentMetric = 'users';
        const ctx = canvas.getContext('2d');

        const labels = growthData.labels || [];
        const datasets = growthData.datasets || {};
        const initialPoints = datasets[currentMetric] || [];

        if (growthChartInstance) {
            growthChartInstance.destroy();
        }

        growthChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['Tidak Ada Data'],
                datasets: [{
                    label: metricConfigs[currentMetric].label,
                    data: initialPoints.length ? initialPoints : [0],
                    borderColor: metricConfigs[currentMetric].borderColor,
                    backgroundColor: metricConfigs[currentMetric].backgroundColor,
                    borderWidth: 2,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: metricConfigs[currentMetric].borderColor,
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { size: 12 },
                        bodyFont: { size: 13, weight: 'bold' },
                        padding: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return (context.raw || 0).toLocaleString('id-ID') + ' ' + context.dataset.label.replace('Total ', '');
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } },
                    y: { border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { color: '#64748b', font: { size: 11 }, precision: 0 }, beginAtZero: false }
                },
                interaction: { intersect: false, mode: 'index' }
            }
        });

        function switchMetric(targetMetric) {
            if (!metricConfigs[targetMetric] || !growthChartInstance) return;

            const config = metricConfigs[targetMetric];
            const newPoints = datasets[targetMetric] || [];

            const titleEl = document.getElementById('selected-metric-title');
            if (titleEl) {
                titleEl.textContent = config.title;
                titleEl.style.color = config.borderColor;
            }

            // Sync Active Class KPI Card
            document.querySelectorAll('.kpi-card-clickable').forEach(card => {
                if (card.getAttribute('data-metric') === targetMetric) {
                    card.classList.add('active-kpi');
                } else {
                    card.classList.remove('active-kpi');
                }
            });

            // Sync Active Button Selector
            document.querySelectorAll('#chart-metric-selector button').forEach(btn => {
                if (btn.getAttribute('data-metric') === targetMetric) {
                    btn.classList.remove('btn-admin-secondary');
                    btn.classList.add('btn-admin-primary');
                } else {
                    btn.classList.remove('btn-admin-primary');
                    btn.classList.add('btn-admin-secondary');
                }
            });

            growthChartInstance.data.datasets[0].label = config.label;
            growthChartInstance.data.datasets[0].data = newPoints;
            growthChartInstance.data.datasets[0].borderColor = config.borderColor;
            growthChartInstance.data.datasets[0].backgroundColor = config.backgroundColor;
            growthChartInstance.data.datasets[0].pointBorderColor = config.borderColor;

            growthChartInstance.update();
        }

        document.querySelectorAll('#chart-metric-selector button').forEach(btn => {
            btn.addEventListener('click', function() {
                switchMetric(this.getAttribute('data-metric'));
            });
        });

        document.querySelectorAll('.kpi-card-clickable').forEach(card => {
            card.addEventListener('click', function() {
                switchMetric(this.getAttribute('data-metric'));
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGrowthChart);
    } else {
        initGrowthChart();
    }
})();