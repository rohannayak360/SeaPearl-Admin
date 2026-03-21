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

<h2 class="fw-bold mb-4">All Bookings</h2>

<div class="card border-0 shadow-sm">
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
                <option>Delete</option>
            </select>

            <button class="btn btn-success">Apply</button>

            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option>All Booking Status</option>
            </select>

            <select class="form-select w-auto booking-filter-select booking-status-select">
                <option>Success</option>
            </select>

            <button class="btn btn-success">Filter</button>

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
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>

                <tr>
                    <td><input type="checkbox"></td>

                    <td class="text-primary fw-semibold">#000000353</td>

                    <td>Aarav</td>

                    <td>
                        <a href="#" class="text-primary">Luxury Villa</a>
                    </td>

                    <td>$ 402.50</td>

                    <td>
                        Jul 1, 2025 ? <br>
                        Jul 2, 2025
                    </td>

                    <td>stripe</td>

                    <td>
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            SUCCESS
                        </span>
                    </td>

                    <td>
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            CONFIRMED
                        </span>
                    </td>

                    <td class="text-end">
                        <a href="{{ route('booking.paid.show', 353) }}" class="btn btn-sm btn-light">
                            <i class="bi bi-eye"></i>
                        </a>

                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>

                </tr>

                </tbody>

            </table>
        </div>
        <div class="px-4 py-3 border-top">
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item disabled"><a class="page-link">Â« Previous</a></li>
                    <li class="page-item active"><a class="page-link">1</a></li>
                    <li class="page-item"><a class="page-link">2</a></li>
                    <li class="page-item"><a class="page-link">3</a></li>
                    <li class="page-item"><a class="page-link">4</a></li>
                    <li class="page-item"><a class="page-link">5</a></li>
                    <li class="page-item"><a class="page-link">Next Â»</a></li>
                </ul>
            </nav>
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


