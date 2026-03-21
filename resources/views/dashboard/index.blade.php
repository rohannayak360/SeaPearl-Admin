@extends('layouts.admin')

@section('content')
<style>
.dashboard-card{
        padding: 22px;
        border-radius: 16px;
        color: white;
    }

    /* icon top right */
    .card-icon{
        position: absolute;
        top: 18px;
        right: 18px;
        font-size: 32px;
        opacity: 0.9;
    }
    /* ---------------------------END OF TOP ICON STYLE--------------------------- */

    /*---------------------------------GRADIENT COLORS---------------------------- */
    /* Base card style */
    .dashboard-card{
        padding: 22px;
        border-radius: 18px;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        transition: 0.25s ease;
    }

    /* hover effect (important for modern admin UI) */
    .dashboard-card:hover{
        transform: translateY(-4px);
        box-shadow: 0 18px 35px rgba(0,0,0,0.18);
    }

    /* ===== GRADIENT COLORS ===== */

    /* Blue */
    .gradient-blue{
        background: linear-gradient(135deg,#4facfe,#1a73e8);
    }

    /* Green */
    .gradient-green{
        background: linear-gradient(135deg,#43e97b,#38c172);
    }
    /* Sky */
    .gradient-sky{
        background: linear-gradient(135deg,#5ee7df,#3fa7d6);
    }

    /* Grey */
    .gradient-grey{
        background: linear-gradient(135deg,#9a9a9a,#7a7a7a);
    }

    /* Dark */
    .gradient-dark{
        background: linear-gradient(135deg,#434343,#2c2c2c);
    }

    /* Teal */
    .gradient-teal{
        background: linear-gradient(135deg,#4facfe,#00c6ff);
    }

    /* Lime */
    .gradient-lime{
        background: linear-gradient(135deg,#56ab2f,#3ecf8e);
    }
    /*----------------------------END OF GRADIENT COLORS---------------------------- */

    /*-------------------------------CARD CONTENT STYLE------------------------------ */
    .dashboard-card{
        padding: 14px 18px;
        border-radius: 14px;
    }
    /*------------------------------END OF CARD CONTENT STYLE--------------------------*/
</style>


<!-- ---------------------TOP ICON UPPER RIGHT---------------------
-->

<h2 class="mb-4"><b>Dashboard</b></h2>

<div class="row g-4">

    <!-- Total Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-blue position-relative">
            <div class="card-content">
                <div class="card-title-small">TOTAL REVENUE</div>
                <div class="card-value"><b style="font-size: 28px;">$ 402.50</b></div>
            </div>
            <i class="bi bi-wallet2 card-icon"></i>
        </div>
    </div>

    <!-- Today's Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-green position-relative">
            <div>
                <div class="card-title-small">TODAY'S REVENUE</div>
                <div class="card-value"><b style="font-size: 28px;">$ 0.00</b></div>
            </div>
            <i class="bi bi-cash card-icon"></i>
        </div>
    </div>

    <!-- This Month Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-grey position-relative">
            <div>
                <div class="card-title-small">THIS MONTH REVENUE</div>
                <div class="card-value"><b style="font-size: 28px;">$ 0.00</b></div>
            </div>
            <i class="bi bi-calendar card-icon"></i>
        </div>
    </div>

    <!-- Last Month Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-sky position-relative">
            <div>
                <div class="card-title-small">LAST MONTH REVENUE</div>
                <div class="card-value"><b style="font-size: 28px;">$ 0.00</b></div>
            </div>
            <i class="bi bi-graph-up card-icon"></i>
        </div>
    </div>

    <!-- Total Posts -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-sky position-relative">
            <div>
                <div class="card-title-small">TOTAL POSTS</div>
                <div class="card-value"><b style="font-size: 28px;">5</b></div>
            </div>
            <i class="bi bi-file-earmark-text card-icon"></i>
        </div>
    </div>

    <!-- Total Users -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-grey position-relative">
            <div>
                <div class="card-title-small">TOTAL USERS</div>
                <div class="card-value"><b style="font-size: 28px;">17</b></div>
            </div>
            <i class="bi bi-people card-icon"></i>
        </div>
    </div>

    <!-- Total Contacts -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-green position-relative">
            <div>
                <div class="card-title-small">TOTAL CONTACTS</div>
                <div class="card-value"><b style="font-size: 28px;">806</b></div>
            </div>
            <i class="bi bi-telephone card-icon"></i>
        </div>
    </div>

    <!-- Total Subscribers -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-blue position-relative">
            <div>
                <div class="card-title-small">TOTAL SUBSCRIBERS</div>
                <div class="card-value"><b style="font-size: 28px;">14</b></div>
            </div>
            <i class="bi bi-bell card-icon"></i>
        </div>
    </div>

    <!-- Available Rooms -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-blue position-relative">
            <div>
                <div class="card-title-small">TODAY'S AVAILABLE ROOMS</div>
                <div class="card-value"><b style="font-size: 28px;">5</b></div>
            </div>
            <i class="bi bi-door-open card-icon"></i>
        </div>
    </div>

    <!-- Booked Rooms -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-green position-relative">
            <div>
                <div class="card-title-small">TODAY'S BOOKED ROOMS</div>
                <div class="card-value"><b style="font-size: 28px;">0</b></div>
            </div>
            <i class="bi bi-check-circle card-icon"></i>
        </div>
    </div>

    <!-- Active Bookings -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-grey position-relative">
            <div>
                <div class="card-title-small">ACTIVE BOOKINGS</div>
                <div class="card-value"><b style="font-size: 28px;">1</b></div>
            </div>
            <i class="bi bi-shield-check card-icon"></i>
        </div>
    </div>

    <!-- Upcoming Check-in -->
    <div class="col-md-3">
        <div class="dashboard-card gradient-sky position-relative">
            <div>
                <div class="card-title-small">UPCOMING CHECK-IN</div>
                <div class="card-value"><b style="font-size: 28px;">11</b></div>
            </div>
            <i class="bi bi-box-arrow-in-right card-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card gradient-sky position-relative">
            <div>
                <div class="card-title-small">UPCOMING CHECKOUTS</div>
                <div class="card-value"><b style="font-size: 28px;">12</b></div>
            </div>
            <i class="bi bi-arrow-right card-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card gradient-grey position-relative">
            <div>
                <div class="card-title-small">TOTAL PENDING BOOKINGS</div>
                <div class="card-value"><b style="font-size: 28px;">142</b></div>
            </div>
            <i class="bi bi-exclamation-triangle card-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card gradient-green position-relative">
            <div>
                <div class="card-title-small">TOTAL CANCELED BOOKINGS</div>
                <div class="card-value"><b style="font-size: 28px;">11</b></div>
            </div>
            <i class="bi bi-x-circle card-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card gradient-blue position-relative">
            <div>
                <div class="card-title-small">TOTAL CHECKED OUT</div>
                <div class="card-value"><b style="font-size: 28px;">0</b></div>
            </div>
            <i class="bi bi-box-arrow-right card-icon"></i>
        </div>
    </div>
</div>

<!-- REPORT SECTION -->
<div class="row mt-5">

    <!-- Booking Report -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <strong>Booking Report (Including Tax)</strong>
            </div>
            <div style="height:350px;">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Payment Report -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <strong>Payment Report</strong>
            </div>
            <div style="height:350px;">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    const labels = [
        "01-Feb-2026","02-Feb-2026","03-Feb-2026","04-Feb-2026",
        "05-Feb-2026","06-Feb-2026","07-Feb-2026","08-Feb-2026",
        "09-Feb-2026","10-Feb-2026","11-Feb-2026","12-Feb-2026",
        "13-Feb-2026","14-Feb-2026","15-Feb-2026","16-Feb-2026"
    ];

    const bookingCtx = document.getElementById('bookingChart');

    if (bookingCtx) {
        new Chart(bookingCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Booking',
                        data: [100,120,90,150,180,200,170,210,190,250,300,270,320,310,280,350],
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78,115,223,0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { display: true } },
                scales: {
                    y: { beginAtZero: true, grid: { color: "#e9ecef" } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const paymentCtx = document.getElementById('paymentChart');

    if (paymentCtx) {
        new Chart(paymentCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Online Payment',
                        data: [80,90,70,100,120,150,140,160,130,180,200,190,210,220,230,240],
                        borderColor: '#1cc88a',
                        backgroundColor: 'rgba(28,200,138,0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Offline Payment',
                        data: [40,50,30,60,70,80,75,90,85,100,120,110,130,125,140,150],
                        borderColor: '#36b9cc',
                        backgroundColor: 'rgba(54,185,204,0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'bottom' } },
                scales: {
                    y: { beginAtZero: true, grid: { color: "#e9ecef" } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endsection

@endsection


