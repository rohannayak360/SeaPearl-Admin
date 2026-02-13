@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Dashboard</h2>

<div class="row g-4">


    <!-- Total Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card bg-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">TOTAL REVENUE</div>
                    <div class="card-value">$ 402.50</div>
                </div>
                <i class="bi bi-wallet2 fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Today's Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card bg-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">TODAY'S REVENUE</div>
                    <div class="card-value">$ 0.00</div>
                </div>
                <i class="bi bi-cash fs-2"></i>
            </div>
        </div>
    </div>

    <!-- This Month Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card bg-secondary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">THIS MONTH REVENUE</div>
                    <div class="card-value">$ 0.00</div>
                </div>
                <i class="bi bi-calendar fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Last Month Revenue -->
    <div class="col-md-3">
        <div class="dashboard-card bg-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">LAST MONTH REVENUE</div>
                    <div class="card-value">$ 0.00</div>
                </div>
                <i class="bi bi-graph-up fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Second Row -->

    <!-- Total Posts -->
    <div class="col-md-3">
        <div class="dashboard-card bg-dark">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">TOTAL POSTS</div>
                    <div class="card-value">5</div>
                </div>
                <i class="bi bi-file-earmark-text fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="col-md-3">
        <div class="dashboard-card bg-warning text-dark">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">TOTAL USERS</div>
                    <div class="card-value">17</div>
                </div>
                <i class="bi bi-people fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Total Contacts -->
    <div class="col-md-3">
        <div class="dashboard-card bg-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">TOTAL CONTACTS</div>
                    <div class="card-value">806</div>
                </div>
                <i class="bi bi-telephone fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Total Subscribers -->
    <div class="col-md-3">
        <div class="dashboard-card bg-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-title-small">TOTAL SUBSCRIBERS</div>
                    <div class="card-value">14</div>
                </div>
                <i class="bi bi-bell fs-2"></i>
            </div>
        </div>
    </div>
    <!-- THIRD ROW -->
<!-- <div class="row g-4 mt-2"> -->

    <!-- Available Rooms -->
    <div class="col-md-3">
        <div class="dashboard-card bg-primary">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">TODAY'S AVAILABLE ROOMS</div>
                    <div class="card-value">5</div>
                </div>
                <i class="bi bi-door-open fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Booked Rooms -->
    <div class="col-md-3">
        <div class="dashboard-card bg-success">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">TODAY'S BOOKED ROOMS</div>
                    <div class="card-value">0</div>
                </div>
                <i class="bi bi-check-circle fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Active Bookings -->
    <div class="col-md-3">
        <div class="dashboard-card bg-secondary">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">ACTIVE BOOKINGS</div>
                    <div class="card-value">1</div>
                </div>
                <i class="bi bi-shield-check fs-2"></i>
            </div>
        </div>
    </div>

    <!-- Upcoming Check-in -->
    <div class="col-md-3">
        <div class="dashboard-card bg-info">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">UPCOMING CHECK-IN</div>
                    <div class="card-value">11</div>
                </div>
                <i class="bi bi-box-arrow-in-right fs-2"></i>
            </div>
        </div>
    </div>
    <!-- FOURTH ROW -->
<!-- <div class="row g-4 mt-2"> -->

    <div class="col-md-3">
        <div class="dashboard-card bg-info">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">UPCOMING CHECKOUTS</div>
                    <div class="card-value">12</div>
                </div>
                <i class="bi bi-arrow-right fs-2"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-secondary">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">TOTAL PENDING BOOKINGS</div>
                    <div class="card-value">142</div>
                </div>
                <i class="bi bi-exclamation-triangle fs-2"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-success">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">TOTAL CANCELED BOOKINGS</div>
                    <div class="card-value">11</div>
                </div>
                <i class="bi bi-x-circle fs-2"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-primary">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="card-title-small">TOTAL CHECKED OUT</div>
                    <div class="card-value">0</div>
                </div>
                <i class="bi bi-box-arrow-right fs-2"></i>
            </div>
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
            <div class="card-body">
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
            <div class="card-body">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>
    </div>
    @section('scripts')
<script>

// ===============================
// BOOKING REPORT CHART
// ===============================

const bookingCtx = document.getElementById('bookingChart');

new Chart(bookingCtx, {
    type: 'line',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Bookings ($)',
            data: [100, 200, 150, 300], // Dummy data
            borderWidth: 2,
            fill: false
        }]
    },
    options: {
        responsive: true,
    }
});


// ===============================
// PAYMENT REPORT CHART
// ===============================

const paymentCtx = document.getElementById('paymentChart');

new Chart(paymentCtx, {
    type: 'bar',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Payments ($)',
            data: [80, 120, 90, 250], // Dummy data
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
    }
});

</script>
@endsection


</div>



</div>


</div>

@endsection
