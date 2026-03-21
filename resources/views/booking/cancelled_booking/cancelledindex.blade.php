@extends('layouts.admin')

@section('content')
<style>
.awaiting-head{
        padding: 14px 24px;
    }

    .booking-filter-bar{
        padding: 18px 24px !important;
        gap: 5px !important;
    }

    .booking-status-select{
        min-width: 200px;
        height: 40px;
        padding: 0 42px 0 24px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background-color: #f3f4f6;
        color: #374151;
        font-size: 16px;
        font-weight: 600;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M1.5 5.5 8 12l6.5-6.5'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 12px;
    }

    .awaiting-icon{
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }
</style>

<div class="booking-list-page">
    <div class="booking-list-head">
        <h2>All Bookings</h2>
    </div>

    <div class="card booking-list-card border-0 shadow-sm">
        <div class="awaiting-head d-flex align-items-center justify-content-between border-bottom">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white awaiting-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h6 class="mb-0 fw-semibold">BOOKINGS</h6>
            </div>
            <a href="{{ route('booking.create') }}" class="btn booking-new-btn">
                <i class="bi bi-pencil-square me-2"></i> New Bookings
            </a>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3 px-4 py-3 border-bottom booking-filter-bar">
            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option>Bulk Action</option>
                <option>Delete</option>
            </select>

            <button class="btn booking-apply-btn">Apply</button>

            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option>All Booking Status</option>
                <option>Pending</option>
                <option selected>Canceled</option>
                <option>Confirmed</option>
            </select>

            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option selected>Canceled</option>
                <option>Paid</option>
                <option>Awaiting Payment</option>
            </select>

            <button class="btn booking-filter-btn">Filter</button>

            <div class="ms-auto">
                <input type="text" class="form-control booking-filter-search" placeholder="Search...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table booking-table align-middle mb-0">
                <thead>
                    <tr>
                        <th width="70"><input type="checkbox" class="form-check-input"></th>
                        <th>Booking<br>ID</th>
                        <th>Customer Name</th>
                        <th>Room</th>
                        <th>Amount</th>
                        <th>Booking Period</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $bookings = [
                        ['route_id'=>'579','id'=>'#000000579','name'=>'asdasd dasas','room'=>'Accessible Room','amount'=>'1,922.50','method'=>'Paypal'],
                        ['route_id'=>'568','id'=>'#000000568','name'=>'John Doe','room'=>'Sunrise Villa','amount'=>'820.00','method'=>'Stripe'],
                        ['route_id'=>'551','id'=>'#000000551','name'=>'Rahul Sharma','room'=>'Sea View','amount'=>'640.00','method'=>'Offline'],
                    ];
                    @endphp

                    @foreach($bookings as $b)
                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td class="text-primary fw-semibold">{{ $b['id'] }}</td>
                        <td>{{ $b['name'] }}</td>
                        <td class="text-primary">{{ $b['room'] }}</td>
                        <td>$ {{ $b['amount'] }}</td>
                        <td>Jul 1, 2025 -> Jul 2, 2025</td>
                        <td>{{ $b['method'] }}</td>
                        <td><span class="badge bg-danger-subtle text-danger px-3 py-2">CANCELED</span></td>
                        <td><span class="badge bg-danger-subtle text-danger px-3 py-2">CANCELED</span></td>
                        <td class="text-center">
                            <a href="{{ route('booking.cancelled.show', $b['route_id']) }}" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></a>
                            <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-top">
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item disabled"><a class="page-link">« Previous</a></li>
                    <li class="page-item active"><a class="page-link">1</a></li>
                    <li class="page-item"><a class="page-link">2</a></li>
                    <li class="page-item"><a class="page-link">3</a></li>
                    <li class="page-item"><a class="page-link">4</a></li>
                    <li class="page-item"><a class="page-link">5</a></li>
                    <li class="page-item"><a class="page-link">Next »</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection


