@extends('layouts.admin')
@section('content')

<!-- ===== NAVBAR ===== -->
@include('restaurant.partials.top-nav')

<!-- ===== PAGE CONTENT ===== -->
<div class="qr-page">

    <!-- Heading -->
    <h1 class="qr-page-title">QR Code Generator</h1>
    <p class="qr-page-subtitle">Generate QR codes for tables and rooms to allow customers to order directly</p>

    <!-- Configuration Card -->
    <div class="qr-card">
        <div class="qr-card-title">Configuration</div>
        <label class="field-label">Restaurant Website URL (optional)</label>
        <input type="url" class="field-input" placeholder="https://your-restaurant.com">
        <p class="field-hint">Leave empty to use current domain: https://dine-q-scan.vercel.app</p>
    </div>

    <!-- Tab Toggle -->
    <div class="tab-wrapper">
        <button class="tab-btn active" id="tab-table" onclick="switchTab('table')">Restaurant Tables</button>
        <button class="tab-btn" id="tab-room" onclick="switchTab('room')">Hotel Rooms</button>
    </div>

    <!-- Table Section -->
    <div id="section-table" class="qr-card">
        <div class="qr-card-title">Generate Table QR Codes</div>
        <label class="field-label">Table Number</label>
        <input type="text" class="field-input" placeholder="Enter table number (e.g., 5, A1, etc.)">
    </div>

    <!-- Room Section (hidden by default) -->
    <div id="section-room" class="qr-card" style="display:none;">
        <div class="qr-card-title">Generate Room QR Codes</div>
        <label class="field-label">Room Number</label>
        <input type="text" class="field-input" placeholder="Enter room number (e.g., 101, B2, etc.)">
    </div>

    <!-- Instructions Card -->
    <div class="qr-card">
        <div class="qr-card-title">Instructions</div>
        <div class="instructions-body">
            <p><strong>For Restaurant Tables:</strong> Print and place QR codes on each table. Customers scan to order food for dine-in service.</p>
            <p><strong>For Hotel Rooms:</strong> Print and place QR codes in hotel rooms. Guests scan to order room service.</p>
            <p><strong>How it works:</strong> When customers scan the QR code, they'll be taken directly to your menu with their table/room number pre-filled for easy ordering.</p>
        </div>
    </div>

</div>

<script>
    // Toggle blue active state on nav buttons
    document.addEventListener('DOMContentLoaded', function () {
        const navBtns = [
            document.querySelector('.nav-bell'),
            document.querySelector('.nav-orders'),
            document.querySelector('.nav-settings'),
        ];

        navBtns.forEach(function (btn) {
            if (!btn) return;
            btn.addEventListener('click', function () {
                const isActive = btn.classList.contains('active');
                // Remove active from all
                navBtns.forEach(b => b && b.classList.remove('active'));
                // Toggle current
                if (!isActive) btn.classList.add('active');
            });
        });
    });

    function switchTab(type) {
        document.getElementById('tab-table').classList.remove('active');
        document.getElementById('tab-room').classList.remove('active');
        document.getElementById('section-table').style.display = 'none';
        document.getElementById('section-room').style.display = 'none';

        if (type === 'table') {
            document.getElementById('tab-table').classList.add('active');
            document.getElementById('section-table').style.display = 'block';
        } else {
            document.getElementById('tab-room').classList.add('active');
            document.getElementById('section-room').style.display = 'block';
        }
    }
</script>

@endsection

