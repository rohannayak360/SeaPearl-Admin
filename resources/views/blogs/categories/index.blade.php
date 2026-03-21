@extends('layouts.admin')

@section('content')
<style>
.table-select{
        height: 44px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background-color: #f3f4f6;
        color: #111827;
        font-weight: 600;
        padding: 0 40px 0 14px;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%236b7280' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 12px 12px;
    }

    .table-select.bulk{
        width: 150px;
    }

    .table-select.lang{
        width: 120px;
    }
</style>

<h3 class="fw-bold mb-4">All Blog Categories</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <!-- TOP CONTROLS -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

            <!-- LEFT SIDE -->
            <div class="d-flex align-items-center gap-2 flex-wrap">

                <!-- Bulk Action -->
                <select class="form-select table-select bulk">
                    <option>Bulk Action</option>
                    <option>Delete</option>
                </select>

                <button class="btn btn-success">
                    Apply
                </button>

                <!-- Language -->
                <select class="form-select table-select lang">
                    <option>English</option>
                    <option>Bangla</option>
                    <option>Arabic</option>
                </select>

                <button class="btn btn-success">
                    Change Language
                </button>

            </div>

            <!-- RIGHT SIDE -->
            <div class="d-flex align-items-center gap-2">

                <input type="text"
                       class="form-control"
                       placeholder="Search..."
                       style="width:220px;">

                <a href="{{ route('blogs.categories.create') }}"
                   class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Create New
                </a>

            </div>

        </div>

        <!-- TABLE -->
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:40px;">
                        <input type="checkbox">
                    </th>
                    <th>Blog Category</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td><input type="checkbox"></td>
                    <td>Travel</td>
                    <td>
                        <span class="badge bg-success">ENABLE</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('blogs.categories.edit', 1) }}"
                           class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>

        </table>
        <!-- Pagination -->
<div class="d-flex justify-content-start mt-3">

    <nav>
        <ul class="pagination mb-0">

            <li class="page-item">
                <a class="page-link" href="#">
                    &laquo; Previous
                </a>
            </li>

            <li class="page-item active">
                <a class="page-link" href="#">1</a>
            </li>

            <li class="page-item">
                <a class="page-link" href="#">
                    Next &raquo;
                </a>
            </li>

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


