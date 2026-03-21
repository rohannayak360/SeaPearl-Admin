@extends('layouts.admin')

@section('content')
<style>
.contacts-wrap{
        padding: 0 8px 12px;
    }

    .contacts-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .contacts-head{
        padding: 14px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .contacts-icon{
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #0d6efd;
    }

    .contacts-tools{
        padding: 18px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .contacts-select{
        min-width: 170px;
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

    .contacts-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .contacts-table th,
    .contacts-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 22px;
        vertical-align: middle;
    }

    .contacts-table thead th{
        border-top: 1px solid #dfe3e8;
    }

    .contacts-table th:first-child,
    .contacts-table td:first-child{
        width: 56px;
        text-align: center;
        padding: 14px 10px;
    }

    .contacts-table th:last-child,
    .contacts-table td:last-child{
        border-right: none;
        width: 170px;
        text-align: left !important;
        white-space: nowrap;
    }

    .contacts-actions{
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .contacts-status{
        background: #dcefe0 !important;
        color: #22c55e !important;
        font-weight: 500;
    }
</style>

<div class="contacts-wrap">
<h2 class="mb-4">All Contacts</h2>

<div class="card contacts-card">

    <!-- Card Header -->
    <div class="card-header bg-white border-0 d-flex align-items-center contacts-head">
        <div class="me-2 contacts-icon">
            <i class="bi bi-envelope-paper"></i>
        </div>
        <strong>CONTACTS</strong>
    </div>

    <div class="card-body p-0">

        <!-- Top Controls -->
        <div class="contacts-tools d-flex justify-content-between align-items-center flex-wrap gap-2">

            <!-- Left -->
            <div class="d-flex gap-2">
                <select class="form-select contacts-select">
                    <option>Bulk Action</option>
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
                   style="width:220px;">
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table contacts-table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox">
                        </th>
                        <th>Ticket Id</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td><input type="checkbox"></td>
                        <td>000002</td>
                        <td>
                            <span class="badge contacts-status">OPENED</span>
                        </td>
                        <td>Nov 2, 2024 5:09 AM</td>
                        <td>
                            <div class="contacts-actions">
                                <a href="{{ route('contacts.show', 1) }}"
                                class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox"></td>
                        <td>000003</td>
                        <td>
                            <span class="badge contacts-status">OPENED</span>
                        </td>
                        <td>Nov 6, 2024 6:23 AM</td>
                        <td>
                            <div class="contacts-actions">
                                <a href="{{ route('contacts.show', 1) }}"
                                class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox"></td>
                        <td>000004</td>
                        <td>
                            <span class="badge contacts-status">OPENED</span>
                        </td>
                        <td>Nov 14, 2024 10:29 AM</td>
                        <td>
                            <div class="contacts-actions">
                                <a href="{{ route('contacts.show', 1) }}"
                                class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><input type="checkbox"></td>
                        <td>000004</td>
                        <td>
                            <span class="badge bg-danger">NOT OPENED</span>
                        </td>
                        <td>Nov 6, 2024 6:30 AM</td>
                        <td>
                            <div class="contacts-actions">
                                <a href="{{ route('contacts.show', 1) }}"
                                class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>


                </tbody>
            </table>
            <!-- Pagination -->
<div class="px-4 py-3 border-top d-flex justify-content-between align-items-center">

    <!-- Left Info (Optional) -->
    <div class="text-muted small">
        Showing 1 to 10 of 50 entries
    </div>

    <!-- Pagination -->
    <ul class="pagination mb-0">

        <!-- Previous -->
        <li class="page-item disabled">
            <a class="page-link">« Previous</a>
        </li>

        <!-- Page 1 -->
        <li class="page-item active">
            <a class="page-link">1</a>
        </li>

        <!-- Dots -->
        <li class="page-item disabled">
            <a class="page-link">...</a>
        </li>

        <!-- Next -->
        <li class="page-item">
            <a class="page-link">Next »</a>
        </li>

    </ul>

</div>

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


