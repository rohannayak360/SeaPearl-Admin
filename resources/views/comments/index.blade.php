@extends('layouts.admin')

@section('content')
<style>
.comments-wrap{
        padding: 0 8px 12px;
    }

    .comments-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .comments-head{
        padding: 14px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #dfe3e8;
    }

    .comments-icon{
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #0d6efd;
    }

    .comments-tools{
        padding: 18px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .comments-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .comments-table th,
    .comments-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 24px;
        vertical-align: middle;
    }

    .comments-table thead th{
        background: #f3f4f6;
        font-size: 14px;
        letter-spacing: 0.3px;
        border-top: 1px solid #dfe3e8;
    }

    .comments-table th:first-child,
    .comments-table td:first-child{
        width: 54px;
        text-align: center;
        padding: 16px 12px;
    }

    .comments-table th:last-child,
    .comments-table td:last-child{
        border-right: none;
        width: 130px;
        text-align: left !important;
        white-space: nowrap;
    }

    .comments-actions{
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
    }

    .comments-select{
        min-width: 190px;
        height: 44px;
        padding: 0 44px 0 18px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background-color: #f3f4f6;
        color: #374151;
        font-size: 16px;
        font-weight: 600;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image:
            linear-gradient(to bottom, transparent, transparent),
            linear-gradient(#d1d5db, #d1d5db),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%236b7280' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left top, right 34px center, right 12px center;
        background-size: auto, 1px 60%, 12px 12px;
    }

    .comment-btn{
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color .2s ease, color .2s ease, transform .15s ease;
    }

    .comment-btn:hover{
        transform: translateY(-1px);
    }

    .comment-btn-pending{
        background: #f4ebdd;
        color: #f59e0b;
    }

    .comment-btn-pending:hover{
        background: #efdfc3;
        color: #d97706;
    }

    .comment-btn-approved{
        background: #e3efdc;
        color: #22c55e;
    }

    .comment-btn-approved:hover{
        background: #d7e8ce;
        color: #16a34a;
    }

    .comment-btn-delete{
        background: #f6e1e1;
        color: #ff3b30;
    }

    .comment-btn-delete:hover{
        background: #efcfcf;
        color: #e02424;
    }

    .comments-apply-btn{
        height: 44px;
        min-width: 90px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 20px;
        line-height: 1;
    }
</style>

<div class="comments-wrap">
<h3 class="fw-bold mb-4">All Comments</h3>

<div class="card comments-card">
    <div class="card-body p-0">
        <div class="comments-head">
            <span class="comments-icon"><i class="bi bi-chat-left"></i></span>
            <h6 class="mb-0 fw-semibold">COMMENTS</h6>
        </div>

        <!-- Top Controls -->
        <div class="comments-tools d-flex justify-content-between align-items-center flex-wrap gap-2">

            <!-- Left Controls -->
            <div class="d-flex align-items-center gap-2">
                <select class="form-select comments-select">
                    <option selected>Bulk Action</option>
                    <option value="approve">Approve</option>
                    <option value="delete">Delete</option>
                </select>

                <button class="btn btn-success comments-apply-btn">
                    Apply
                </button>
            </div>

            <!-- Right Search -->
            <input type="text" class="form-control" placeholder="Search..." style="width: 265px;">
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table comments-table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox">
                        </th>
                        <th>Author</th>
                        <th>Comment</th>
                        <th>In Response To</th>
                        <th>Submitted on</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Approved Comment -->
                    <tr>
                        <td><input type="checkbox"></td>

                        <td>
                            <div class="fw-semibold">Rakibul Islam</div>
                            <small class="text-muted">rakib@gmail.com</small>
                        </td>

                        <td>
                            Hello, it's a nice blog. Well done!
                        </td>

                        <td>
                            <a href="#" class="text-primary fw-semibold">
                                A Journey into Our Luxurious Resort
                            </a>
                            <br>
                            <small>
                                <a href="#" class="text-primary fw-semibold">
                                    View Blog
                                </a>
                            </small>
                        </td>

                        <td>
                            Oct 21, 2024 <br>
                            <small>4:25 AM</small>
                        </td>

                        <td>
                            <div class="comments-actions">
                                <button class="comment-btn comment-btn-pending">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                <button class="comment-btn comment-btn-delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Unapproved Comment -->
                    <tr>
                        <td><input type="checkbox"></td>

                        <td>
                            <div class="fw-semibold">Hasan Mahmud</div>
                            <small class="text-muted">hasan@gmail.com</small>
                        </td>

                        <td>
                            Waiting for more updates!
                        </td>

                        <td>
                            <a href="#" class="text-primary fw-semibold">
                                Exploring Premium Sea View Rooms
                            </a>
                            <br>
                            <small>
                                <a href="#" class="text-primary fw-semibold">
                                    View Blog
                                </a>
                            </small>
                        </td>

                        <td>
                            Oct 22, 2024 <br>
                            <small>9:10 AM</small>
                        </td>

                        <td>
                            <div class="comments-actions">
                                <button class="comment-btn comment-btn-approved">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                                <button class="comment-btn comment-btn-delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>
        <!-- Pagination -->
        <!-- Pagination -->
            <div class="px-4 py-3 border-top">

                <ul class="pagination mb-0">

                    <li class="page-item disabled">
                        <a class="page-link" href="#">
                            « Previous
                        </a>
                    </li>

                    <li class="page-item active">
                        <a class="page-link" href="#">
                            1
                        </a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">
                            Next »
                        </a>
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


