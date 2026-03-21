@extends('layouts.admin')

@section('content')
<style>
.pages-wrap{
        padding: 0 8px 12px;
    }

    .pages-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .pages-head{
        padding: 14px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .pages-icon{
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #0d6efd;
    }

    .pages-tools{
        padding: 18px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .pages-select{
        min-width: 175px;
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
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%236b7280' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 12px 12px;
    }

    .pages-select.lang-select{
        min-width: 140px;
        color: #1f2937;
    }

    .pages-apply-btn,
    .pages-change-btn{
        height: 44px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .pages-change-btn{
        min-width: 185px;
        padding: 0 22px;
        font-size: 16px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
        border-radius: 10px;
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

    .pages-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .pages-table th,
    .pages-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 22px;
        vertical-align: middle;
    }

    .pages-table thead th{
        border-top: 1px solid #dfe3e8;
    }

    .pages-table th:first-child,
    .pages-table td:first-child{
        width: 56px;
        text-align: center;
        padding: 14px 10px;
    }

    .pages-table th:last-child,
    .pages-table td:last-child{
        border-right: none;
        width: 200px;
        text-align: left !important;
        white-space: nowrap;
    }

    .pages-actions{
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>

<div class="pages-wrap">
<h3 class="fw-bold mb-4">All Pages</h3>

<div class="card pages-card">

    <!-- Card Header -->
    <div class="card-header bg-white border-0 d-flex align-items-center pages-head">
        <div class="me-2 pages-icon">
            <i class="bi bi-file-earmark-text"></i>
        </div>
        <strong>PAGES</strong>
    </div>

    <div class="card-body p-0">

        <!-- Top Controls -->
        <div class="pages-tools d-flex justify-content-between align-items-center gap-3">

            <!-- Left Controls -->
            <div class="d-flex align-items-center gap-2">

                <!-- Bulk Action -->
                <select class="form-select pages-select">
                    <option selected>Bulk Action</option>
                    <option>Delete</option>
                </select>

                <button class="btn btn-success pages-apply-btn">
                    Apply
                </button>

                <!-- Language -->
                <select class="form-select pages-select lang-select">
                    <option selected>English</option>
                    <option>Bangla</option>
                    <option>Arabic</option>
                </select>

                <button class="btn btn-success pages-change-btn">
                    Change language
                </button>

            </div>

            <!-- Right Controls -->
            <div class="d-flex align-items-center gap-2">

                <input type="text"
                       class="form-control"
                       placeholder="Search..."
                       style="width:220px;">

                <a href="{{ route('pages.create') }}"
                   class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Create New
                </a>

            </div>

        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table pages-table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox">
                        </th>
                        <th>Title</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td><input type="checkbox"></td>
                        <td>
                            Contact Us
                            <small class="text-primary">(Slug)</small>
                        </td>
                        <td>
                            <div class="pages-actions">
                                <a href="#"
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button class="btn btn-sm btn-light">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button class="btn btn-sm btn-danger">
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


