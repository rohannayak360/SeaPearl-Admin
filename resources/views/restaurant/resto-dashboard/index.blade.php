@extends('layouts.admin')

@section('content')
@include('restaurant.partials.top-nav')

<div class="dq-wrapper">

    <!-- HEADER -->
    <div class="dq-header">
        <div>
            <h2 class="dq-title">Dashboard</h2>
            <p class="dq-subtitle">
                Scan the QR code on your table to browse our menu and place your order - Monday, February 23rd, 2026
            </p>
        </div>

        <div class="dq-actions">
            <button class="btn dq-btn-light">
                <i class="bi bi-bar-chart"></i> Analytics
            </button>
            <button class="btn dq-btn-primary">
                <i class="bi bi-plus-lg"></i> Menu Management
            </button>
        </div>
    </div>

    <!-- STATS GRID -->
    <div class="dq-stats-grid">

        @foreach([
            ['Order Summary','0','+0.0% from yesterday'],
            ['Today\'s Revenue','$0.00','+0.0% from yesterday'],
            ['Active Menu','31','14 categories active'],
            ['Pending Orders','201','Need attention'],
            ['This Week','€0.00','0 orders'],
            ['This Month','€452.00','24 orders'],
            ['Avg Order Value','€0.00','Today\'s average'],
            ['Success Rate','11%','Orders completed']
        ] as $card)

        <div class="dq-stat-card">
            <div class="dq-stat-title">{{ $card[0] }}</div>
            <div class="dq-stat-value">{{ $card[1] }}</div>
            <div class="dq-stat-sub">{{ $card[2] }}</div>
        </div>

        @endforeach

    </div>

    <!-- REVENUE + DONUT -->
    <div class="dq-grid-2">

        <div class="dq-card">
            <h5>Revenue Trend</h5>
            <p class="dq-card-sub">Daily revenue for the last 7 days</p>
            <canvas id="revenueChart" height="120"></canvas>
        </div>

        <div class="dq-card">
            <h5>Order Status Distribution</h5>
            <p class="dq-card-sub">Current order status breakdown</p>
            <canvas id="statusDonut" height="200"></canvas>
        </div>

    </div>

    <!-- HOURLY + STATUS SUMMARY -->
    <div class="dq-grid-2">

        <div class="dq-card">
            <h5>Hourly Order Distribution</h5>
            <p class="dq-card-sub">Orders placed by hour of day</p>
            <canvas id="hourlyChart" height="140"></canvas>
        </div>

        <div class="dq-card">
            <h5>Order Status Summary</h5>
            <p class="dq-card-sub">Current order distribution</p>

            <div class="dq-status-row">
                <span>Pending</span>
                <span class="dq-badge yellow">180</span>
            </div>

            <div class="dq-status-row">
                <span>Preparing</span>
                <span class="dq-badge blue">21</span>
            </div>

            <div class="dq-status-row">
                <span>Ready</span>
                <span class="dq-badge green">19</span>
            </div>

            <div class="dq-status-row">
                <span>Delivered</span>
                <span class="dq-badge gray">26</span>
            </div>

            <div class="dq-status-row">
                <span>Cancelled</span>
                <span class="dq-badge red">0</span>
            </div>

        </div>

    </div>

    <!-- RECENT + QUICK -->
    <div class="dq-grid-2">

        <div class="dq-card">
            <h5>Recent Orders</h5>
            <p class="dq-card-sub">Latest orders from customers</p>

            @foreach([30,28,12,10,5] as $price)
            <div class="dq-order">
                <div>
                    <strong>#ORD-20260212-0297</strong>
                    <div class="dq-order-meta">Table 1 • 11 days ago</div>
                </div>
                <div class="dq-order-price">€{{ $price }}.00</div>
            </div>
            @endforeach

        </div>

        <div class="dq-card">
            <h5>Quick Actions</h5>
            <p class="dq-card-sub">Common management tasks</p>

            <div class="dq-action">+ Add New Menu Item</div>
            <div class="dq-action">Manage Categories</div>
            <div class="dq-action">View All Orders</div>
            <div class="dq-action">Sales Reports</div>
        </div>

    </div>

    <!-- URGENT -->
    <div class="dq-urgent">
        <h5>Urgent Orders</h5>
        <p class="dq-card-sub">Orders that need immediate attention</p>

        @foreach([12,10,5] as $price)
        <div class="dq-urgent-row">
            <div>#ORD-20260212-0296</div>
            <div>€{{ $price }}.00</div>
        </div>
        @endforeach
    </div>

</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ─── 1. REVENUE TREND — Line Chart ───────────────────────────────────────
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');

    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Feb 18', 'Feb 19', 'Feb 20', 'Feb 21', 'Feb 22', 'Feb 23', 'Feb 24'],
            datasets: [{
                label: 'Revenue (€)',
                data: [0, 0, 0, 0, 0, 0, 0],
                borderColor: '#7c3aed',
                backgroundColor: 'rgba(124, 58, 237, 0.08)',
                pointBackgroundColor: '#7c3aed',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 2,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' €' + ctx.parsed.y.toFixed(2)
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af', font: { size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11 },
                        callback: val => '€' + val
                    }
                }
            }
        }
    });


    // ─── 2. ORDER STATUS DISTRIBUTION — Donut Chart ──────────────────────────
    const donutCtx = document.getElementById('statusDonut').getContext('2d');

    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Delivered', 'Pending', 'Preparing', 'Ready', 'Cancelled'],
            datasets: [{
                data: [26, 180, 21, 19, 0],
                backgroundColor: [
                    '#6b7280', // Delivered — gray
                    '#f59e0b', // Pending   — amber/orange
                    '#3b82f6', // Preparing — blue
                    '#10b981', // Ready     — green
                    '#ef4444', // Cancelled — red
                ],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            cutout: '62%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#374151',
                        font: { size: 12 },
                        padding: 16,
                        usePointStyle: true,
                        pointStyleWidth: 10,
                    }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.label + ': ' + ctx.parsed
                    }
                }
            }
        }
    });


    // ─── 3. HOURLY ORDER DISTRIBUTION — Bar Chart ────────────────────────────
    const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');

    new Chart(hourlyCtx, {
        type: 'bar',
        data: {
            labels: [
                '1:00','2:00','3:00','4:00','5:00','6:00',
                '7:00','8:00','9:00','10:00','11:00','12:00',
                '13:00','14:00','15:00','16:00','17:00','18:00',
                '19:00','20:00','21:00','22:00','23:00'
            ],
            datasets: [{
                label: 'Orders',
                data: [
                    15, 10, 9,  8,  9,  2,
                    3,  9,  9,  3,  4,  4,
                    7,  8,  9,  11, 25, 13,
                    13, 28, 24, 9,  16
                ],
                backgroundColor: '#22d3ee',
                borderRadius: 4,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y + ' orders'
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 10 },
                        maxRotation: 45,
                        minRotation: 45,
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11 },
                        stepSize: 8,
                    }
                }
            }
        }
    });

});
</script>

@endsection
