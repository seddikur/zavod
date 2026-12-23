(function () {
    'use strict';

    var dataNode = document.getElementById('admin-dashboard-chart-data');
    if (!dataNode || typeof Chart === 'undefined') {
        return;
    }

    var charts;
    try {
        charts = JSON.parse(dataNode.textContent || '{}');
    } catch (error) {
        return;
    }

    var root = document.querySelector('.admin-layout') || document.documentElement;
    var styles = getComputedStyle(root);
    var palette = [
        styles.getPropertyValue('--cc-primary').trim() || '#10b981',
        '#0f766e',
        '#52525b',
    ];
    var muted = styles.getPropertyValue('--cc-muted').trim() || '#71717a';
    var line = styles.getPropertyValue('--cc-line').trim() || '#e4e4e7';
    var font = styles.getPropertyValue('--cc-font').trim() || 'Nunito, Segoe UI, sans-serif';

    Chart.defaults.font.family = font;
    Chart.defaults.color = muted;
    Chart.defaults.borderColor = line;

    Object.keys(charts).forEach(function (key) {
        var config = charts[key];
        var canvas = document.getElementById(config.id);
        if (!canvas) {
            return;
        }

        var datasets = (config.datasets || []).map(function (dataset, index) {
            return {
                label: dataset.label,
                data: dataset.data,
                backgroundColor: palette[index % palette.length],
                borderRadius: 6,
                maxBarThickness: 28,
            };
        });

        var chart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: config.labels || [],
                datasets: datasets,
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: datasets.length > 1,
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            boxHeight: 12,
                            padding: 16,
                        },
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                var unit = config.unit ? ' ' + config.unit : '';
                                return context.dataset.label + ': ' + context.parsed.y + unit;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { maxRotation: 0 },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: line },
                        ticks: {
                            callback: function (value) {
                                return config.unit ? value + ' ' + config.unit : value;
                            },
                        },
                    },
                },
            },
        });

        window.requestAnimationFrame(function () {
            chart.resize();
        });
    });
})();
