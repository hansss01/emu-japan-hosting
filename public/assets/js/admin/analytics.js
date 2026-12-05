/**
 * File: public/assets/js/admin/analytics.js
 * Chart.js Implementation for EMU Japan Analytics
 */

(function() {
    // Helper untuk membuat ulang elemen Canvas agar Chart.js tidak pernah Freeze/Collision
    function recreateCanvas(canvasId) {
        const oldCanvas = document.getElementById(canvasId);
        if (!oldCanvas) return null;

        const parent = oldCanvas.parentNode;
        const newCanvas = document.createElement('canvas');
        newCanvas.id = canvasId;

        parent.removeChild(oldCanvas);
        parent.appendChild(newCanvas);

        return newCanvas.getContext('2d');
    }

    function initAnalyticsCharts() {
        const jsonScript = document.getElementById('analytics-json-data');
        if (!jsonScript) return;

        if (typeof Chart === 'undefined') {
            setTimeout(initAnalyticsCharts, 100);
            return;
        }

        let analyticsData = {};
        try {
            analyticsData = JSON.parse(jsonScript.textContent || '{}');
        } catch (e) {
            console.error('Error parsing Analytics JSON data:', e);
            return;
        }

        // =========================================================
        // 1. USER GROWTH CHART
        // =========================================================
        const userCtx = recreateCanvas('userGrowthChart');
        if (userCtx) {
            const userGrowthData = analyticsData.userGrowth || [];

            const userLabels = userGrowthData.map(function(item) {
                return item.date || item.created_at || 'N/A';
            });

            const userTotals = userGrowthData.map(function(item) {
                let val = 0;
                if (item.total !== undefined && item.total !== null) val = item.total;
                else if (item.new_users !== undefined && item.new_users !== null) val = item.new_users;
                else if (item.total_users !== undefined && item.total_users !== null) val = item.total_users;
                else if (item.count !== undefined && item.count !== null) val = item.count;
                return parseInt(val, 10) || 0;
            });

            new Chart(userCtx, {
                type: 'line',
                data: {
                    labels: userLabels.length ? userLabels : ['Tidak Ada Data'],
                    datasets: [{
                        label: 'Pengguna Baru',
                        data: userTotals.length ? userTotals : [0],
                        borderColor: '#9d0b03',
                        backgroundColor: 'rgba(157, 11, 3, 0.08)',
                        borderWidth: 2,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#9d0b03',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(ctx) { return ctx.raw + ' pengguna baru'; }
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } },
                        y: { border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { color: '#64748b', precision: 0 }, beginAtZero: true }
                    }
                }
            });
        }

        // =========================================================
        // 2. CONTENT GROWTH CHART
        // =========================================================
        const contentCtx = recreateCanvas('contentGrowthChart');
        if (contentCtx) {
            const contentData = analyticsData.contentTrend || {};

            const rawDates = new Set();
            Object.keys(contentData).forEach(function(key) {
                const moduleItem = contentData[key];
                const trend = (moduleItem && moduleItem.daily_trend) ? moduleItem.daily_trend : [];
                trend.forEach(function(row) {
                    if (row.date) rawDates.add(row.date);
                });
            });
            const sortedDates = Array.from(rawDates).sort();

            const getDailyMap = function(moduleItem) {
                const trendArray = (moduleItem && moduleItem.daily_trend) ? moduleItem.daily_trend : [];
                const map = {};
                trendArray.forEach(function(row) {
                    let val = 0;
                    if (row.total !== undefined && row.total !== null) val = row.total;
                    else if (row.new_count !== undefined && row.new_count !== null) val = row.new_count;
                    else if (row.count !== undefined && row.count !== null) val = row.count;
                    map[row.date] = parseInt(val, 10) || 0;
                });
                return sortedDates.map(function(date) { return map[date] || 0; });
            };

            new Chart(contentCtx, {
                type: 'line',
                data: {
                    labels: sortedDates.length ? sortedDates : ['Tidak Ada Data'],
                    datasets: [
                        { label: 'Materi', data: getDailyMap(contentData.materials), borderColor: '#9d0b03', borderWidth: 2, pointRadius: 2, tension: 0.3 },
                        { label: 'Quiz', data: getDailyMap(contentData.quizzes), borderColor: '#f59e0b', borderWidth: 2, pointRadius: 2, tension: 0.3 },
                        { label: 'Flashcard', data: getDailyMap(contentData.flashcards), borderColor: '#0ea5e9', borderWidth: 2, pointRadius: 2, tension: 0.3 },
                        { label: 'Kosakata', data: getDailyMap(contentData.vocabulary), borderColor: '#0d9488', borderWidth: 2, pointRadius: 2, tension: 0.3 },
                        { label: 'How-To', data: getDailyMap(contentData.howto), borderColor: '#10b981', borderWidth: 2, pointRadius: 2, tension: 0.3 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true, position: 'top', labels: { boxWidth: 12, font: { size: 11 } } },
                        tooltip: { backgroundColor: '#0f172a', padding: 10 }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } },
                        y: { border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { color: '#64748b', precision: 0 }, beginAtZero: true }
                    }
                }
            });
        }

        // =========================================================
        // 3. QUIZ TREND CHART
        // =========================================================
        const quizCtx = recreateCanvas('quizTrendChart');
        if (quizCtx) {
            const quizTrendData = analyticsData.quizTrend || [];
            const quizLabels = quizTrendData.map(function(item) { return item.date || 'N/A'; });

            const attemptsData = quizTrendData.map(function(item) {
                let val = 0;
                if (item.attempts !== undefined && item.attempts !== null) val = item.attempts;
                else if (item.total_attempts !== undefined && item.total_attempts !== null) val = item.total_attempts;
                else if (item.count !== undefined && item.count !== null) val = item.count;
                return parseInt(val, 10) || 0;
            });

            const avgScoreData = quizTrendData.map(function(item) {
                let val = 0;
                if (item.avg_score !== undefined && item.avg_score !== null) val = item.avg_score;
                else if (item.average_score !== undefined && item.average_score !== null) val = item.average_score;
                return parseFloat(val) || 0;
            });

            new Chart(quizCtx, {
                type: 'line',
                data: {
                    labels: quizLabels.length ? quizLabels : ['Tidak Ada Data'],
                    datasets: [{
                            label: 'Jumlah Pengerjaan',
                            data: attemptsData.length ? attemptsData : [0],
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, 0.1)',
                            borderWidth: 2,
                            yAxisID: 'y',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Rata-rata Skor',
                            data: avgScoreData.length ? avgScoreData : [0],
                            borderColor: '#10b981',
                            borderWidth: 2,
                            borderDash: [5, 5],
                            yAxisID: 'y1',
                            fill: false,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true, position: 'top', labels: { boxWidth: 12, font: { size: 11 } } },
                        tooltip: { backgroundColor: '#0f172a', padding: 10 }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } },
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            border: { display: false },
                            grid: { color: '#f1f5f9' },
                            ticks: { color: '#64748b', precision: 0 },
                            beginAtZero: true
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: { drawOnChartArea: false },
                            ticks: { color: '#10b981', max: 100 },
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAnalyticsCharts);
    } else {
        initAnalyticsCharts();
    }
})();