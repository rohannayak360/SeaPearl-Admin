@extends('layouts.admin')

@section('content')
@include('restaurant.partials.top-nav')

<div class="analytics-wrapper">

    <!-- Page Header -->
    <div class="analytics-header">
        <h2>Analytics</h2>
        <p>Detailed insights into your restaurant performance</p>
    </div>

    <!-- Top Stats Cards -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span>Total Revenue</span>
                <i class="bi bi-currency-dollar"></i>
            </div>
            <h3>€4980.50</h3>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Total Orders</span>
                <i class="bi bi-receipt"></i>
            </div>
            <h3>246</h3>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Avg Order Value</span>
                <i class="bi bi-graph-up"></i>
            </div>
            <h3>€20.25</h3>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Categories</span>
                <i class="bi bi-people"></i>
            </div>
            <h3>14</h3>
        </div>

    </div>

    <!-- Charts Row -->
    <div class="chart-grid">

        <div class="chart-card">
            <h5>Daily Revenue (Last 7 Days)</h5>
            <div class="chart-canvas-wrap">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="chart-card chart-card--pie">
            <h5>Order Status Distribution</h5>
            <div class="chart-canvas-wrap chart-canvas-pie">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Bottom Chart -->
    <div class="chart-card full-width">
        <h5>Sales by Category</h5>
        <div class="chart-canvas-wrap chart-canvas-bar">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const gridDash  = [4, 4];
    const gridColor = 'rgba(148,163,184,0.22)';

    /* ===== Premium Tooltip Style ===== */
    const premiumTooltip = {
        backgroundColor: '#ffffff',
        borderColor: '#e5e7eb',
        borderWidth: 1,
        titleColor: '#111827',
        titleFont: { size: 14, weight: '600' },
        bodyColor: '#818cf8',
        bodyFont: { size: 14 },
        padding: 14,
        cornerRadius: 10,
        displayColors: false,
        caretSize: 0,
    };

    /* ===== 1. Revenue Line Chart ===== */
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: ['Wed','Thu','Fri','Sat','Sun','Mon','Tue'],
            datasets: [{
                label: 'Revenue',
                data: [0,0,0,0,0,0,0],
                borderColor: '#818cf8',
                backgroundColor: 'transparent',
                tension: 0,
                fill: false,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#818cf8',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                borderWidth: 1.5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    ...premiumTooltip,
                    callbacks: {
                        title: ctx => ctx[0].label,
                        label: ctx => {
                            const v = Number(ctx.parsed.y || 0);
                            return 'Revenue : €' + v.toFixed(2);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: gridColor, borderDash: gridDash },
                    ticks: { color: '#9ca3af', font: { size: 11 } },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: gridColor, borderDash: gridDash },
                    ticks: { color: '#9ca3af', font: { size: 11 } },
                    border: { display: false }
                }
            }
        }
    });


    /* ===== 2. Order Status Pie Chart ===== */
     const pieColors      = ['#f97316', '#f59e0b', '#14b8a6', '#3b82f6'];
    const piePercent     = [72, 9, 9, 11];
    const pieCounts      = [177, 22, 22, 26]; // actual order counts for tooltip
    const pieOuterLabels = ['Pending 72%', 'Ready 9%', 'Preparing 9%', 'Delivered 11%'];
    const pieLabels      = ['Pending', 'Ready', 'Preparing', 'Delivered'];

    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: pieLabels,
            datasets: [{
                data: piePercent,
                backgroundColor: pieColors,
                borderColor: '#fff',
                borderWidth: 2,
                hoverOffset: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 40, right: 40, bottom: 40, left: 40 } },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#ffffff',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    titleColor: '#111827',
                    titleFont: { size: 13, weight: '700' },
                    bodyColor: '#374151',
                    bodyFont: { size: 13 },
                    padding: 14,
                    cornerRadius: 8,
                    displayColors: false,      // no color box — clean like screenshot
                    callbacks: {
                        // Show label name as title (e.g. "Pending")
                        title: ctx => pieLabels[ctx[0].dataIndex],
                        // Show actual count (e.g. "Pending : 177")
                        label: ctx => pieLabels[ctx.dataIndex] + ' : ' + pieCounts[ctx.dataIndex],
                    }
                }
            }
        },
        plugins: [{
            id: 'outsideLabels',
            afterDraw(chart) {
                const ctx  = chart.ctx;
                const meta = chart.getDatasetMeta(0);
                meta.data.forEach((arc, i) => {
                    const mid = (arc.startAngle + arc.endAngle) / 2;
                    const cx  = arc.x;
                    const cy  = arc.y;
                    const r   = arc.outerRadius + 22;
                    const lx  = cx + Math.cos(mid) * r;
                    const ly  = cy + Math.sin(mid) * r;

                    ctx.save();
                    ctx.font         = '600 11.5px -apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif';
                    ctx.fillStyle    = pieColors[i];
                    ctx.textAlign    = lx > cx ? 'left' : 'right';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(pieOuterLabels[i], lx, ly);
                    ctx.restore();
                });
            }
        }]
    });


    /* ===== 3. Sales by Category Bar Chart (Exact Hover Like Screenshot) ===== */
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: [
                'Breakfast','Soups','Omelet','Snack',
                'Vegetarian Meals','Juice','Appetizer',
                'Pasta','Desserts','Fish'
            ],
            datasets: [{
                label: 'Revenue',
                data: [1200, 800, 600, 950, 1100, 700, 650, 900, 750, 500],
                backgroundColor: 'rgba(148,163,184,0.45)',   // soft grey
                hoverBackgroundColor: '#818cf8',             // purple on hover
                borderRadius: 2,
                borderSkipped: false,
                barPercentage: 0.55,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 250 },
            hover: { mode: 'nearest', intersect: true },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#ffffff',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    titleColor: '#111827',
                    titleFont: { size: 14, weight: '600' },
                    bodyColor: '#818cf8',
                    bodyFont: { size: 14 },
                    padding: 14,
                    cornerRadius: 8,
                    displayColors: false,
                    caretSize: 0,
                    callbacks: {
                        title: ctx => ctx[0].label,
                        label: ctx => {
                            const value = Number(ctx.parsed.y || 0);
                            return 'Revenue : €' + value.toFixed(2);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(148,163,184,0.22)',
                        borderDash: [4,4]
                    },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11 }
                    },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(148,163,184,0.22)',
                        borderDash: [4,4]
                    },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11 }
                    },
                    border: { display: false }
                }
            }
        }
    });

});
</script>

@endsection
