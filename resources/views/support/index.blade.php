@extends('layouts.admin')

@section('content')
<style>
.tickets-wrap{
        padding: 0 8px 12px;
    }

    .tickets-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .tickets-head{
        padding: 14px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .tickets-icon{
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #0d6efd;
    }

    .tickets-tools{
        padding: 18px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .tickets-select{
        min-width: 170px;
        height: 44px;
        padding: 0 40px 0 16px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background-color: #f3f4f6;
        color: #0e0e0e;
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

    .tickets-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .tickets-table th,
    .tickets-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 22px;
        vertical-align: middle;
    }

    .tickets-table thead th{
        border-top: 1px solid #dfe3e8;
    }

    .tickets-table th:first-child,
    .tickets-table td:first-child{
        width: 56px;
        text-align: center;
        padding: 14px 10px;
    }

    .tickets-table th:last-child,
    .tickets-table td:last-child{
        border-right: none;
        width: 140px;
        text-align: left !important;
    }

    .tickets-actions{
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>

<div class="tickets-wrap">
<h3 class="fw-bold mb-4">All Support Tickets</h3>

<div class="card tickets-card">

    <!-- Card Header -->
    <div class="card-header bg-white border-0 d-flex align-items-center tickets-head">
        <div class="me-2 tickets-icon">
            <i class="bi bi-chat-left-text"></i>
        </div>
        <strong>TICKETS</strong>
    </div>

    <div class="card-body p-0">

        <!-- Top Controls -->
        <div class="tickets-tools d-flex justify-content-between align-items-center flex-wrap gap-2">

            <!-- Left -->
            <div class="d-flex align-items-center gap-2">

                <select class="form-select tickets-select">
                    <option selected>Bulk Action</option>
                    <option>Delete</option>
                </select>

                <button class="btn btn-success">
                    Apply
                </button>

            </div>

            <!-- Right -->
            <input type="text"
                   class="form-control"
                   placeholder="Search..."
                   style="width: 220px;">

        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table tickets-table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox">
                        </th>
                        <th>Ticket ID</th>
                        <th>Sending Date</th>
                        <th>Subject</th>
                        <th>User</th>
                        <th>Status</th>
                        <th>Last Reply</th>
                        <th>Options</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td><input type="checkbox"></td>
                        <td>#00000001</td>
                        <td>October 20, 2024 4:27 AM</td>
                        <td>Error 500 When Submitting Payment</td>
                        <td>Mahadi Hasan</td>
                        <td>
                            <span class="badge bg-success">SOLVED</span>
                        </td>
                        <td>February 16, 2026 11:10 AM</td>
                        <td>
                            <div class="tickets-actions">
                                <a href="{{ route('support.show', 1) }}"
                                class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <button type="button"
                                        class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </td>

                    </tr>

                    <tr>
                        <td><input type="checkbox"></td>
                        <td>#00000010</td>
                        <td>October 22, 2024 6:55 AM</td>
                        <td>Website Is Loading Slowly</td>
                        <td>Mahadi Hasan</td>
                        <td>
                            <span class="badge bg-primary">OPEN</span>
                        </td>
                        <td>February 16, 2026 11:10 AM</td>
                        <td>
                            <div class="tickets-actions">
                                <a href="{{ route('support.show', 1) }}"
                                class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <button type="button"
                                        class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </td>

                    </tr>

                    <tr>
                        <td><input type="checkbox"></td>
                        <td>#00000016</td>
                        <td>January 2, 2025 11:17 AM</td>
                        <td>Application Not Loading on My Device</td>
                        <td>Seapearl User</td>
                        <td>
                            <span class="badge bg-warning text-dark">PENDING</span>
                        </td>
                        <td>February 16, 2026 11:10 AM</td>
                        <td>
                            <div class="tickets-actions">
                                <a href="{{ route('support.show', 1) }}"
                                class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <button type="button"
                                        class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-top">
            <ul class="pagination mb-0">
                <li class="page-item disabled">
                    <a class="page-link">« Previous</a>
                </li>
                <li class="page-item active">
                    <a class="page-link">1</a>
                </li>
                <li class="page-item">
                    <a class="page-link">Next »</a>
                </li>
            </ul>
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


