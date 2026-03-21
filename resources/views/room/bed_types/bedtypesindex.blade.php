@extends('layouts.admin')

@section('content')
<style>
/* icon box adjust */
    .panel-title .icon-box{
        width:36px;
        height:36px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:8px;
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

    /*---------------------------------COLUMN BORDER STYLE-----------------------------------*/
    .table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .table th,
    .table td {
        border-right: 1px solid #edf0f2;
    }

    .table th:last-child,
    .table td:last-child {
        border-right: none;
    }   

    /*---------------------------------COLUMN BORDER STYLE-----------------------------------*/

    .table {
        border-collapse: separate !important;
        border-spacing: 0;
    }

    /* Add vertical border between columns */
    .table th:not(:last-child),
    .table td:not(:last-child) {
        border-right: 1px solid #edf0f2;
    }

    /* Keep header bottom border */
    .table thead th {
        border-bottom: 2px solid #e9ecef;
    }

    .table th,
    .table td {
        border-left: none !important;
    }
    /*-----------------------------------END OF COLUMN BORDER STYLE----------------------------*/
    /* keep action column compact on right side */
    .table td:last-child,
    .table th:last-child {
        width: 180px;
        white-space: nowrap;
        text-align: left !important;
        padding-left: 24px;
    }

    .table th:first-child,
    .table td:first-child {
        width: 50px;
        text-align: center;
    }

    .table th:nth-child(2),
    .table td:nth-child(2) {
        padding-left: 24px;
    }

    .action-btns {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 14px;
    }

    .bed-select{
        min-width: 170px;
        width: 170px !important;
        flex: 0 0 170px;
        height: 40px;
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

    .bed-select.lang-select{
        min-width: 140px;
        width: 140px !important;
        flex: 0 0 140px;
        color: #1f2937;
    }

    .filter-btn{
        height: 40px;
        min-width: 104px;
        padding: 0 18px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        white-space: nowrap;
        flex: 0 0 auto;
        font-size: 16px;
        font-weight: 700;
        color: #fff !important;
        background: #22c55e !important;
        border: 1px solid #22c55e !important;
    }

    .filter-btn.change-btn{
        min-width: 190px;
    }

    .filter-btn:hover{
        background: #16a34a !important;
        border: 1px solid #16a34a !important;
    }
</style>

<div class="container-fluid">

    <!-- PAGE TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">All Bed Types</h2>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <!-- HEADER -->
            <div class="panel-title d-flex align-items-center gap-3 px-4 py-3">
                <div class="icon-box bg-primary">
                    <i class="bi bi-list-ul"></i>
                </div>
                <h6 class="mb-0 fw-semibold">BED TYPES</h6>
            </div>

            <!-- ACTION BAR -->
            <div class="d-flex flex-wrap align-items-center gap-3 px-4 py-3 border-bottom">

                <select class="form-select bed-select">
                    <option>Bulk Action</option>
                    <option>Delete</option>
                </select>

                <button class="btn filter-btn">Apply</button>

                <select class="form-select bed-select lang-select">
                    <option>English</option>
                    <option>Bangla</option>
                    <option>Arabic</option>
                </select>

                <button class="btn filter-btn change-btn">Change language</button>

                <div class="ms-auto d-flex gap-2">
                    <input type="text" class="form-control" placeholder="Search..." style="width: 200px;" />
                    <a href="{{ route('room.bedtypes.create') }}" class="btn btn-success d-inline-flex align-items-center justify-content-center gap-1">
                        <i class="bi bi-plus-lg me-1"></i><b> Create New </b> 
                    </a>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="40"><input type="checkbox"></th>
                            <th>Bed Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                        $bedtypes = [
                            ['name'=>'Single Bed','icon'=>'bi-person'],
                            ['name'=>'Double Bed','icon'=>'bi-people'],
                            ['name'=>'Triple Bed','icon'=>'bi-people-fill'],
                            ['name'=>'Queen Bed','icon'=>'bi-gem'],
                        ];
                        @endphp

                        @foreach($bedtypes as $bed)
                        <tr>
                            <td><input type="checkbox"></td>

                            <td>{{ $bed['name'] }}</td>

                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('room.bedtypes.edit', $loop->index+1) }}"
                                        onclick="window.location.href=this.href; return false;"
                                        class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square"></i>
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
                        <li class="page-item disabled">
                            <a class="page-link">&laquo; Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link">Next &raquo;</a>
                        </li>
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


