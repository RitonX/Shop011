import './bootstrap';

import Chart from 'chart.js/auto';

document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('salesChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور'],
                datasets: [
                    {
                        label: 'فروش ماهانه',
                        data: [12, 19, 8, 25, 16, 22],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99,102,241,0.15)',
                        tension: 0.3,
                        borderWidth: 3,
                        fill: true,
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

});
