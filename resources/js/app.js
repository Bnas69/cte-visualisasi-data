import '../css/app.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const data = window.dashboardData || {};

const colors = {
    blue: '#2563eb',
    navy: '#1e3a8a',
    sky: '#38bdf8',
    slate: '#64748b',
    green: '#16a34a',
    amber: '#f59e0b',
    cyan: '#0891b2',
};

const rupiah = (value) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
}).format(value || 0);

const number = (value) => new Intl.NumberFormat('id-ID').format(value || 0);

function canvas(id) {
    return document.getElementById(id);
}

function createMonthlyTrend() {
    const target = canvas('monthlyTrendChart');
    if (!target) return;

    new Chart(target, {
        type: 'line',
        data: {
            labels: (data.monthly_trend || []).map((row) => row.month_label),
            datasets: [{
                label: 'Total Pendapatan',
                data: (data.monthly_trend || []).map((row) => Number(row.total_revenue || 0)),
                borderColor: colors.blue,
                backgroundColor: 'rgba(37, 99, 235, .12)',
                pointBackgroundColor: colors.blue,
                tension: .35,
                fill: true,
                borderWidth: 2,
            }],
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (ctx) => rupiah(ctx.raw) } },
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: (value) => rupiah(value) } },
            },
        },
    });
}

function createCategorySales() {
    const target = canvas('categorySalesChart');
    if (!target) return;

    new Chart(target, {
        type: 'bar',
        data: {
            labels: (data.category_sales || []).map((row) => row.category_name),
            datasets: [{
                label: 'Total Pendapatan',
                data: (data.category_sales || []).map((row) => Number(row.total_revenue || 0)),
                backgroundColor: colors.blue,
                borderRadius: 6,
            }],
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (ctx) => rupiah(ctx.raw) } },
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: (value) => rupiah(value) } },
            },
        },
    });
}

function createPaymentMethods() {
    const target = canvas('paymentMethodChart');
    if (!target) return;

    new Chart(target, {
        type: 'doughnut',
        data: {
            labels: (data.payment_methods || []).map((row) => row.payment_method),
            datasets: [{
                label: 'Transaksi',
                data: (data.payment_methods || []).map((row) => Number(row.total_transactions || 0)),
                backgroundColor: [colors.blue, colors.sky, colors.green, colors.amber],
                borderColor: '#ffffff',
                borderWidth: 2,
            }],
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${number(ctx.raw)} transaksi` } },
            },
        },
    });
}

function createTopProducts() {
    const target = canvas('topProductsChart');
    if (!target) return;

    new Chart(target, {
        type: 'bar',
        data: {
            labels: (data.top_products || []).map((row) => row.product_name),
            datasets: [{
                label: 'Quantity',
                data: (data.top_products || []).map((row) => Number(row.total_quantity || 0)),
                backgroundColor: colors.navy,
                borderRadius: 6,
            }],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${number(ctx.raw)} item`,
                        afterLabel: (ctx) => {
                            const row = data.top_products?.[ctx.dataIndex];

                            return row ? `${row.category_name} - ${rupiah(row.total_revenue)}` : '';
                        },
                    },
                },
            },
            scales: {
                x: { beginAtZero: true },
            },
        },
    });
}

window.addEventListener('DOMContentLoaded', () => {
    createMonthlyTrend();
    createCategorySales();
    createPaymentMethods();
    createTopProducts();
});
