@extends('layouts.admin')

@section('content')
<style>
/* {{-- ---------------------------BUTTON ICON DESIGN------------------------------- --}} */
    .panel-title .icon-box{
        width:36px;
        height:36px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:8px;
    }
    /* {{-- ---------------------------END OF BUTTON ICON DESIGN------------------------------- --}} */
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

    .booking-select{
        min-width: 170px;
        width: 170px !important;
        flex: 0 0 170px;
        height: 44px;
        padding: 0 40px 0 16px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background-color: #f3f4f6;
        color: #000000;
        font-size: 16px;
        font-weight: 600;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%23a3a3a3' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 12px 12px;
    }

    .booking-select.wide{
        min-width: 230px;
        width: 230px !important;
        flex: 0 0 230px;
        color: #1f2937;
    }

    .booking-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        width: 100%;
        margin-bottom: 0;
    }

    .booking-table th,
    .booking-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 24px;
        vertical-align: middle;
    }

    .booking-table thead th{
        border-top: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        background: #f3f4f6;
        white-space: normal;
    }

    .booking-table th:first-child,
    .booking-table td:first-child{
        width: 56px;
        text-align: center;
        padding: 14px 10px;
    }

    .booking-table th:nth-child(2),
    .booking-table td:nth-child(2){ width: 120px; }

    .booking-table th:nth-child(3),
    .booking-table td:nth-child(3){ width: 160px; }

    .booking-table th:nth-child(4),
    .booking-table td:nth-child(4){ width: 140px; }

    .booking-table th:nth-child(5),
    .booking-table td:nth-child(5){ width: 110px; }

    .booking-table th:nth-child(6),
    .booking-table td:nth-child(6){ width: 135px; }

    .booking-table th:nth-child(7),
    .booking-table td:nth-child(7){ width: 120px; }

    .booking-table th:nth-child(8),
    .booking-table td:nth-child(8){
        width: 180px;
    }

    .booking-table th:nth-child(9),
    .booking-table td:nth-child(9){
        width: 130px;
    }

    .booking-table th:last-child,
    .booking-table td:last-child{
        border-right: none;
        width: 130px;
        text-align: left !important;
        white-space: nowrap;
    }

    .booking-actions{
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .booking-badge{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        font-size: 13px;
        padding: 7px 12px !important;
    }
</style>

<h2 class="fw-bold mb-4">All Bookings</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">

        <!-- HEADER -->
        <div class="panel-title d-flex justify-content-between align-items-center px-4 py-3 border-bottom">

            <!-- LEFT SIDE -->
            <div class="d-flex align-items-center gap-3">
                <div class="icon-box bg-primary text-white">
                    <i class="bi bi-calendar2-check"></i>
            </div>
            <h6 class="mb-0 fw-semibold">BOOKINGS</h6>
        </div>

        <!-- RIGHT SIDE -->
        <a href="{{ route('booking.create') }}" class="btn btn-primary">
            <i class="bi bi-pencil-square me-1"></i> New Bookings
        </a>

</div>

        <!-- FILTER BAR -->
        <div class="d-flex flex-wrap align-items-center gap-3 px-4 py-3 border-bottom booking-filter-bar">

            <select class="form-select booking-select booking-filter-select">
                <option>Bulk Action</option>
                <option>Delete</option>
            </select>

            <button class="btn btn-success booking-filter-btn">Apply</button>

            <select class="form-select booking-select wide booking-filter-select">
                <option>All Booking Status</option>
                <option>Pending</option>
                <option>Cancelled</option>
                <option>Completed</option>
            </select>

            <select class="form-select booking-select wide booking-filter-select">
                <option>All Payment Status</option>
                <option>Paid</option>
                <option>Unpaid</option>
            </select>

            <button class="btn btn-success booking-filter-btn">Filter</button>

            <div class="ms-auto">
                <input type="text" class="form-control booking-filter-search" placeholder="Search...">
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table booking-table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th width="40"><input type="checkbox"></th>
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
                        ['route_id'=>'590','id'=>'#000000590','name'=>'q','room'=>'Signature Room','amount'=>'1,285.00','method'=>'offline','pstatus'=>'AWAITING PAYMENT','status'=>'PENDING'],
                        ['route_id'=>'579','id'=>'#000000579','name'=>'asdasd dasas','room'=>'Accessible Room','amount'=>'1,922.50','method'=>'paypal','pstatus'=>'CANCELED','status'=>'CANCELED'],
                        ['route_id'=>'578','id'=>'#000000578','name'=>'AA','room'=>'Deluxe Rooms','amount'=>'287.50','method'=>'stripe','pstatus'=>'AWAITING PAYMENT','status'=>'PENDING'],
                        ['route_id'=>'451','id'=>'#000000451','name'=>'Sathish Kumar','room'=>'Sunrise Villa','amount'=>'460.00','method'=>'offline','pstatus'=>'AWAITING PAYMENT','status'=>'PENDING'],
                        ['route_id'=>'443','id'=>'#000000443','name'=>'Veniam consequat','room'=>'Luxury Villa','amount'=>'805.00','method'=>'paypal','pstatus'=>'AWAITING PAYMENT','status'=>'PENDING'],
                        ['route_id'=>'441','id'=>'#000000441','name'=>'qwewqewesdf','room'=>'Accessible Room','amount'=>'649.75','method'=>'offline','pstatus'=>'AWAITING PAYMENT','status'=>'PENDING'],
                    ];
                    @endphp

                    @foreach($bookings as $b)
                    <tr>
                        <td><input type="checkbox"></td>
                        <td class="text-primary fw-semibold">{{ $b['id'] }}</td>
                        <td>{{ $b['name'] }}</td>
                        <td class="text-primary">{{ $b['room'] }}</td>
                        <td>$ {{ $b['amount'] }}</td>

                        <td>
                            Feb 5, 2026 →
                            <br>Feb 6, 2026
                        </td>

                        <td>{{ $b['method'] }}</td>

                        <td>
                            @if($b['pstatus']=='CANCELED')
                                <span class="badge booking-badge bg-danger-subtle text-danger px-3 py-2">CANCELED</span>
                            @else
                                <span class="badge booking-badge bg-warning-subtle text-warning px-3 py-2">AWAITING PAYMENT</span>
                            @endif
                        </td>

                        <td>
                            @if($b['status']=='CANCELED')
                                <span class="badge booking-badge bg-danger-subtle text-danger px-3 py-2">CANCELED</span>
                            @else
                                <span class="badge booking-badge bg-warning-subtle text-warning px-3 py-2">PENDING</span>
                            @endif
                        </td>

                        <td>
                            <div class="booking-actions">
                                <a href="{{ route('booking.show', $b['route_id']) }}" class="btn btn-light btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button class="btn btn-danger btn-sm">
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
            <ul class="pagination mb-0">
                <li class="page-item"><a class="page-link">« Previous</a></li>
                <li class="page-item active"><a class="page-link">1</a></li>
                <li class="page-item"><a class="page-link">2</a></li>
                <li class="page-item"><a class="page-link">3</a></li>
                <li class="page-item"><a class="page-link">4</a></li>
                <li class="page-item"><a class="page-link">5</a></li>
                <li class="page-item"><a class="page-link">6</a></li>
                <li class="page-item"><a class="page-link">Next »</a></li>
            </ul>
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


