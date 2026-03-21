@extends('layouts.admin')

@section('content')
<style>
.booking-view-page {
    padding-bottom: 32px;
}

.booking-view-header {
    margin-bottom: 26px;
    padding-bottom: 14px;
    border-bottom: 1px solid #d9dde5;
}

.booking-view-header h1 {
    margin: 0;
    font-size: 40px;
    font-weight: 700;
    color: #111827;
}

.booking-view-layout {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(320px, 0.96fr);
    gap: 28px;
    align-items: start;
}

.booking-panel {
    background: #fff;
    border: 1px solid #d9dde5;
    border-radius: 16px;
    overflow: hidden;
}

.booking-panel-head {
    padding: 18px 24px;
    border-bottom: 1px solid #d9dde5;
    font-size: 16px;
    font-weight: 500;
    color: #374151;
    text-transform: uppercase;
}

.booking-panel-body {
    padding: 26px 38px 30px;
}

.booking-info-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 26px 46px;
}

.booking-info-item {
    min-width: 0;
}

.booking-info-label,
.booking-summary-label {
    margin-bottom: 6px;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #111827;
}

.booking-info-value,
.booking-summary-value {
    font-size: 17px;
    line-height: 1.45;
    color: #374151;
}

.booking-info-value a {
    color: #2563eb;
    text-decoration: none;
}

.booking-section {
    margin-top: 56px;
}

.booking-section h2 {
    margin: 0 0 26px;
    font-size: 24px;
    font-weight: 700;
    color: #111827;
}

.booking-table {
    width: 100%;
    border-collapse: collapse;
}

.booking-table th,
.booking-table td {
    border: 1px solid #d9dde5;
    padding: 18px 24px;
    vertical-align: middle;
    color: #374151;
}

.booking-table th {
    background: #f3f4f6;
    font-size: 14px;
    font-weight: 700;
}

.booking-room-thumb {
    width: 170px;
    height: 118px;
    border-radius: 8px;
    background: linear-gradient(145deg, #dbeafe 0%, #f8fafc 45%, #bae6fd 100%);
    position: relative;
    overflow: hidden;
}

.booking-room-thumb::before,
.booking-room-thumb::after {
    content: "";
    position: absolute;
    border-radius: 999px;
    opacity: 0.45;
}

.booking-room-thumb::before {
    inset: auto -24px -34px auto;
    width: 120px;
    height: 120px;
    background: #67e8f9;
}

.booking-room-thumb::after {
    inset: -34px auto auto -26px;
    width: 96px;
    height: 96px;
    background: #bfdbfe;
}

.booking-room-thumb span {
    position: absolute;
    left: 16px;
    bottom: 16px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: #0f172a;
    text-transform: uppercase;
}

.booking-cost-table td:first-child {
    font-weight: 600;
}

.booking-summary-grid {
    margin-top: 44px;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 26px 46px;
}

.booking-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.booking-badge-warning {
    background: #fff4e5;
    color: #f59e0b;
}

.booking-badge-muted {
    background: #eef2f7;
    color: #94a3b8;
}

.booking-actions-row {
    margin-top: 28px;
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
}

.booking-outline-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-width: 210px;
    justify-content: center;
    padding: 13px 20px;
    border: 2px solid #9ca3af;
    border-radius: 12px;
    background: #fff;
    color: #6b7280;
    font-size: 18px;
    font-weight: 700;
    text-decoration: none;
}

.booking-status-form {
    padding: 28px 26px 22px;
}

.booking-status-label {
    display: block;
    margin-bottom: 10px;
    font-size: 16px;
    color: #374151;
}

.booking-status-select {
    width: 100%;
    height: 52px;
    margin-bottom: 22px;
    padding: 0 44px 0 18px;
    border: none;
    border-radius: 10px;
    background: #efefef;
    color: #374151;
    font-size: 17px;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%238b8b8b' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 18px center;
}

.booking-update-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 124px;
    height: 52px;
    border: none;
    border-radius: 10px;
    background: #34c759;
    color: #fff;
    font-size: 18px;
    font-weight: 700;
}

@media (max-width: 1199px) {
    .booking-view-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767px) {
    .booking-view-header h1 {
        font-size: 32px;
    }

    .booking-panel-body,
    .booking-status-form {
        padding: 22px 18px;
    }

    .booking-info-grid,
    .booking-summary-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .booking-table th,
    .booking-table td {
        padding: 14px;
    }

    .booking-outline-btn {
        width: 100%;
        min-width: 0;
    }
}
</style>

<div class="booking-view-page">
    <div class="booking-view-header">
        <h1>Booking Information</h1>
    </div>

    <div class="booking-view-layout">
        <div class="booking-panel">
            <div class="booking-panel-head">Booking Information</div>

            <div class="booking-panel-body">
                <div class="booking-info-grid">
                    <div class="booking-info-item">
                        <div class="booking-info-label">Booking ID</div>
                        <div class="booking-info-value">{{ $booking['booking_id'] }}</div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Time</div>
                        <div class="booking-info-value">{{ $booking['time'] }}</div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Full Name</div>
                        <div class="booking-info-value">{{ $booking['full_name'] }}</div>
                    </div>

                    <div class="booking-info-item">
                        <div class="booking-info-label">Email</div>
                        <div class="booking-info-value"><a href="mailto:{{ $booking['email'] }}">{{ $booking['email'] }}</a></div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Phone</div>
                        <div class="booking-info-value"><a href="tel:{{ preg_replace('/\s+/', '', $booking['phone']) }}">{{ $booking['phone'] }}</a></div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Address</div>
                        <div class="booking-info-value">{{ $booking['address'] }}</div>
                    </div>

                    <div class="booking-info-item">
                        <div class="booking-info-label">Room</div>
                        <div class="booking-info-value">{{ $booking['room'] }}</div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Checkin Date</div>
                        <div class="booking-info-value">{{ $booking['checkin'] }}</div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Checkout Date</div>
                        <div class="booking-info-value">{{ $booking['checkout'] }}</div>
                    </div>

                    <div class="booking-info-item">
                        <div class="booking-info-label">Number Of Children</div>
                        <div class="booking-info-value">{{ $booking['children'] }}</div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Number Of Adult</div>
                        <div class="booking-info-value">{{ $booking['adults'] }}</div>
                    </div>
                    <div class="booking-info-item">
                        <div class="booking-info-label">Number Of Rooms</div>
                        <div class="booking-info-value">{{ $booking['rooms'] }}</div>
                    </div>
                </div>

                <div class="booking-section">
                    <h2>Room</h2>
                    <div class="table-responsive">
                        <table class="booking-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Number Of Rooms</th>
                                    <th>Price</th>
                                    <th>Tax</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="booking-room-thumb">
                                            <span>{{ $booking['room'] }}</span>
                                        </div>
                                    </td>
                                    <td><a href="#" class="text-decoration-none">{{ $booking['room'] }}</a></td>
                                    <td>{{ $booking['room_count'] }}</td>
                                    <td>₹ {{ $booking['price'] }}</td>
                                    <td>₹ {{ $booking['tax'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="booking-section">
                    <h2>Extra Services</h2>
                    <div class="table-responsive">
                        <table class="booking-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($booking['extra_services'] as $service)
                                    <tr>
                                        <td>{{ $service['name'] }}</td>
                                        <td>₹ {{ $service['price'] }}</td>
                                        <td>₹ {{ $service['total'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td>-</td>
                                        <td>₹ 0.00</td>
                                        <td>₹ 0.00</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="booking-section">
                    <h2>Cost Breakdown</h2>
                    <div class="table-responsive">
                        <table class="booking-table booking-cost-table">
                            <tbody>
                                <tr>
                                    <td>Base Rate</td>
                                    <td>₹ {{ $booking['base_rate'] }}</td>
                                </tr>
                                <tr>
                                    <td>Number of Nights</td>
                                    <td>{{ $booking['nights'] }}</td>
                                </tr>
                                <tr>
                                    <td>Room Subtotal</td>
                                    <td>₹ {{ $booking['room_subtotal'] }}</td>
                                </tr>
                                <tr>
                                    <td>Extra Services</td>
                                    <td>₹ {{ $booking['extras_total'] }}</td>
                                </tr>
                                <tr>
                                    <td>Discount</td>
                                    <td>- ₹ {{ $booking['discount'] }}</td>
                                </tr>
                                <tr>
                                    <td>(10%)</td>
                                    <td>₹ {{ $booking['service_fee'] }}</td>
                                </tr>
                                <tr>
                                    <td>(5%)</td>
                                    <td>₹ {{ $booking['processing_fee'] }}</td>
                                </tr>
                                <tr>
                                    <td>Grand Total</td>
                                    <td>₹ {{ $booking['grand_total'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="booking-summary-grid">
                    <div>
                        <div class="booking-summary-label">Total Room Cost</div>
                        <div class="booking-summary-value">₹ {{ $booking['total_room_cost'] }}</div>
                    </div>
                    <div>
                        <div class="booking-summary-label">Discount Amount</div>
                        <div class="booking-summary-value">₹ {{ $booking['discount_amount'] }}</div>
                    </div>
                    <div>
                        <div class="booking-summary-label">Tax Amount</div>
                        <div class="booking-summary-value">₹ {{ $booking['tax_amount'] }}</div>
                    </div>

                    <div>
                        <div class="booking-summary-label">Grand Total</div>
                        <div class="booking-summary-value">₹ {{ $booking['grand_total'] }}</div>
                    </div>
                    <div>
                        <div class="booking-summary-label">Status</div>
                        <div class="booking-summary-value">
                            <span class="booking-badge booking-badge-warning">{{ strtoupper($booking['status']) }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="booking-summary-label">Booking ID</div>
                        <div class="booking-summary-value">{{ $booking['booking_id'] }}</div>
                    </div>

                    <div>
                        <div class="booking-summary-label">Payment Method</div>
                        <div class="booking-summary-value">{{ $booking['payment_method'] }}</div>
                    </div>
                    <div>
                        <div class="booking-summary-label">Payment Status</div>
                        <div class="booking-summary-value">
                            <span class="booking-badge booking-badge-warning">{{ strtoupper($booking['payment_status']) }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="booking-summary-label">Gateway Type</div>
                        <div class="booking-summary-value">
                            <span class="booking-badge booking-badge-muted">{{ strtoupper($booking['gateway_type']) }}</span>
                        </div>
                    </div>
                </div>

                <div class="booking-actions-row">
                    <a href="#" class="booking-outline-btn">
                        <i class="bi bi-printer"></i>
                        <span>View Invoice</span>
                    </a>
                    <a href="#" class="booking-outline-btn">
                        <i class="bi bi-download"></i>
                        <span>Download Invoice</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="booking-panel">
            <div class="booking-panel-head">Status</div>
            <div class="booking-status-form">
                <label class="booking-status-label" for="bookingStatus">Booking Status *</label>
                <select id="bookingStatus" class="booking-status-select">
                    <option {{ $booking['status'] === 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option {{ $booking['status'] === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option {{ $booking['status'] === 'Canceled' ? 'selected' : '' }}>Canceled</option>
                    <option {{ $booking['status'] === 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>

                <label class="booking-status-label" for="paymentStatus">Payment Status *</label>
                <select id="paymentStatus" class="booking-status-select">
                    <option {{ $booking['payment_status'] === 'Awaiting payment' ? 'selected' : '' }}>Awaiting payment</option>
                    <option {{ $booking['payment_status'] === 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option {{ $booking['payment_status'] === 'Canceled' ? 'selected' : '' }}>Canceled</option>
                    <option {{ $booking['payment_status'] === 'Refunded' ? 'selected' : '' }}>Refunded</option>
                </select>

                <button type="button" class="booking-update-btn">Update</button>
            </div>
        </div>
    </div>
</div>
@endsection
