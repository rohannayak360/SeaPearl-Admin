@extends('layouts.admin')

@section('content')
<style>
.awaiting-wrap{
        padding: 0 8px 12px;
    }

    .awaiting-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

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

    /*--------------------------------------TITLE STYLE---------------------------------------*/
    .table thead{
        background: #f4f6f9 ;
    }

    .table thead th{
        background: #F3F4F6;
        font-size: 14px;
        letter-spacing: 0.3px;
    }
    /*--------------------------------------END OF TITLE STYLE---------------------------------------*/

    .table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .table th,
    .table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 20px;
        vertical-align: middle;
    }

    .table thead th{
        border-top: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
    }

    .table th:first-child,
    .table td:first-child{
        width: 56px;
        text-align: center;
    }

    .table th:nth-child(8),
    .table td:nth-child(8){
        width: 195px;
        text-align: center;
    }

    .table th:nth-child(9),
    .table td:nth-child(9){
        width: 130px;
        text-align: center;
    }

    .table th:last-child,
    .table td:last-child{
        border-right: none;
        width: 130px;
        text-align: left !important;
        padding-left: 22px;
        white-space: nowrap;
    }

    .awaiting-actions{
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
    }

    .awaiting-badge{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        font-size: 13px;
        padding: 8px 12px !important;
    }
</style>

<div class="awaiting-wrap">
<h2 class="fw-bold mb-4">All Bookings</h2>

<div class="card awaiting-card">
    <div class="card-body p-0">

        <!-- HEADER -->
        <div class="awaiting-head d-flex align-items-center justify-content-between border-bottom">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white awaiting-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h6 class="mb-0 fw-semibold">BOOKINGS</h6>
            </div>

            <a href="{{ route('booking.create') }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i> New Bookings
            </a>
        </div>

        <!-- FILTER BAR -->
        <div class="d-flex flex-wrap align-items-center gap-3 px-4 py-3 border-bottom booking-filter-bar">

            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option>Bulk Action</option>
            </select>

            <button class="btn btn-success booking-filter-btn">Apply</button>

            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option>All Booking Status</option>
                <option>Pending</option>
                <option>Confirmed</option>
                <option>Completed</option>
                <option>Cancelled</option>
            </select>

            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option selected>Awaiting Payment</option>
                <option>Paid</option>
                <option>Cancelled</option>
            </select>

            <button class="btn btn-success booking-filter-btn">Filter</button>

            <div class="ms-auto">
                <input type="text" class="form-control booking-filter-search" placeholder="Search...">
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                <tr>
                    <th><input type="checkbox"></th>
                    <th>Booking ID</th>
                    <th>Customer Name</th>
                    <th>Room</th>
                    <th>Amount</th>
                    <th>Booking Period</th>
                    <th>Payment Method</th>
                    <th>Payment Status</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>

                @php
                $bookings = [
                    ['route_id'=>'590','id'=>'#000000590','name'=>'q','room'=>'Signature Room','amount'=>'1,285.00','method'=>'offline'],
                    ['route_id'=>'578','id'=>'#000000578','name'=>'AA','room'=>'Deluxe Rooms','amount'=>'287.50','method'=>'stripe'],
                    ['route_id'=>'566','id'=>'#000000566','name'=>'ABCD','room'=>'Sea View','amount'=>'718.00','method'=>'offline'],
                    ['route_id'=>'441','id'=>'#000000441','name'=>'qwewqewesdf','room'=>'Accessible Room','amount'=>'649.75','method'=>'offline'],
                    ['route_id'=>'435','id'=>'#000000435','name'=>'Demo','room'=>'Deluxe Rooms','amount'=>'287.50','method'=>'offline'],
                ];
                @endphp

                @foreach($bookings as $b)
                <tr>
                    <td><input type="checkbox"></td>
                    <td class="text-primary">{{ $b['id'] }}</td>
                    <td>{{ $b['name'] }}</td>
                    <td class="text-primary">{{ $b['room'] }}</td>
                    <td>$ {{ $b['amount'] }}</td>
                    <td>
                        Sep 1, 2025 → Sep 2, 2025
                    </td>
                    <td>{{ $b['method'] }}</td>

                    <td>
                        <span class="badge awaiting-badge bg-warning-subtle text-warning px-3 py-1">
                            AWAITING PAYMENT
                        </span>
                    </td>

                    <td>
                        <span class="badge awaiting-badge bg-warning-subtle text-warning px-3 py-1">
                            PENDING
                        </span>
                    </td>

                    <td>
                        <div class="awaiting-actions">
                            <a href="{{ route('booking.awaiting.show', $b['route_id']) }}" class="btn btn-sm btn-light">
                                <i class="bi bi-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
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
 </div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // header checkbox
    const selectAll = document.querySelector("thead th input[type='checkbox']");

    // only first checkbox in each row (NOT featured switch)
    const rowCheckboxes = document.querySelectorAll("tbody tr td:first-child input[type='checkbox']");

    // select / deselect all rows
    selectAll.addEventListener("change", function () {
        rowCheckboxes.forEach(function (checkbox) {
            checkbox.checked = selectAll.checked;
        });
    });

    // keep header synced
    rowCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener("change", function () {
            const allChecked = [...rowCheckboxes].every(cb => cb.checked);
            selectAll.checked = allChecked;
        });
    });

});
</script>
@endsection


