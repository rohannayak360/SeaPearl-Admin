@extends('layouts.admin')

@section('content')
<style>
.newsletter-wrap{
        padding: 0 8px 12px;
    }

    .newsletter-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .newsletter-tools{
        padding: 18px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .newsletter-select{
        min-width: 176px;
        height: 40px;
        padding: 0 40px 0 16px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background-color: #f3f4f6;
        color: #0f0f0f;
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

    .newsletter-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .newsletter-table th,
    .newsletter-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 14px 24px;
        vertical-align: middle;
    }

    .newsletter-table thead th{
        background: #f3f4f6;
        font-size: 14px;
        letter-spacing: 0.3px;
        border-top: 1px solid #dfe3e8;
    }

    .newsletter-table th:first-child,
    .newsletter-table td:first-child{
        width: 56px;
        text-align: center;
        padding: 14px 10px;
    }

    .newsletter-table th:last-child,
    .newsletter-table td:last-child{
        border-right: none;
        width: 120px;
        text-align: center;
    }

    .newsletter-delete-btn{
        background: #f6e1e1;
        color: #ff3b30;
        border: 0;
    }

    .newsletter-delete-btn:hover{
        background: #efcfcf;
        color: #e02424;
    }

    .newsletter-export-btn{
        height: 40px;
        padding: 0 18px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        font-size: 15px;
        font-weight: 600;
        line-height: 1;
    }

    .newsletter-apply-btn{
        height: 40px;
        padding: 0 18px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        font-size: 15px;
        line-height: 1;
    }
</style>

<div class="container-fluid newsletter-wrap">

    <!-- PAGE TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">All Newsletters</h3>
    </div>

    <!-- CARD -->
    <div class="card newsletter-card">

        <!-- CARD HEADER -->
        <div class="card-header bg-white newsletter-tools">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <!-- LEFT SIDE (Bulk + Export) -->
                <div class="d-flex align-items-center gap-2">

                    <select class="form-select newsletter-select">
                        <option>Bulk Action</option>
                        <option>Delete</option>
                    </select>

                    <button class="btn btn-success newsletter-apply-btn">
                        Apply
                    </button>

                    <button class="btn btn-success newsletter-export-btn">
                        <i class="bi bi-cloud-arrow-down"></i> Export As CSV
                    </button>

                </div>

                <!-- RIGHT SIDE (Search) -->
                <div>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="Search...">
                    </div>
                </div>

            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table newsletter-table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th width="40">
                            <input type="checkbox" class="form-check-input">
                        </th>
                        <th>Email</th>
                        <th width="180">Date</th>
                        <th width="100" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @for ($i = 0; $i < 10; $i++)
                    <tr>
                        <td>
                            <input type="checkbox" class="form-check-input">
                        </td>
                        <td>example{{$i}}@gmail.com</td>
                        <td>Oct 22, 2024</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endfor

                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        <div class="card-footer bg-white px-4 py-3">
            <div class="d-flex">

                <nav>
                    <ul class="pagination pagination-sm mb-0">

                        <li class="page-item disabled">
                            <a class="page-link" href="#">« Previous</a>
                        </li>

                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">Next »</a>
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


