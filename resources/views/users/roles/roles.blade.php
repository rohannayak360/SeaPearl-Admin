@extends('layouts.admin')

@section('content')
<style>
.roles-wrap{
        padding: 0 8px 12px;
    }

    .roles-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .roles-head{
        padding: 14px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .roles-tools{
        padding: 18px 24px;
        border-bottom: 1px solid #dfe3e8;
    }

    .roles-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .roles-table th,
    .roles-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 22px;
        vertical-align: middle;
    }

    .roles-table thead th{
        background: #f3f4f6;
        font-size: 14px;
        letter-spacing: 0.3px;
        border-top: 1px solid #dfe3e8;
    }

    .roles-table th:first-child,
    .roles-table td:first-child{
        width: 56px;
        text-align: center;
        padding: 14px 10px;
    }

    .roles-table th:last-child,
    .roles-table td:last-child{
        border-right: none;
        width: 130px;
        text-align: left !important;
        white-space: nowrap;
    }

    .roles-actions{
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .roles-select{
        min-width: 180px;
        width: 180px !important;
        flex: 0 0 180px;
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

    .roles-apply-btn{
        height: 44px;
        min-width: 104px;
        flex: 0 0 auto;
        padding: 0 18px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 700;
        line-height: 1;
    }

    .role-delete-modal{
        position: fixed;
        inset: 0;
        z-index: 1050;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .role-delete-backdrop{
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
    }

    .role-delete-dialog{
        position: relative;
        background: #ffffff;
        border-radius: 12px;
        padding: 28px 32px;
        width: min(520px, 92vw);
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    .role-delete-icon{
        width: 72px;
        height: 72px;
        margin: 0 auto 14px;
        border-radius: 50%;
        border: 4px solid #f4b183;
        color: #f4b183;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        font-weight: 700;
    }
</style>

<div class="roles-wrap">
<h2 class="mb-4">All roles</h2>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card roles-card">

    <!-- Card Header -->
    <div class="card-header bg-white border-0 roles-head d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success p-2">
                <i class="bi bi-people"></i>
            </span>
            <strong>ROLES</strong>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form action="{{ route('roles.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="text" class="form-control" name="search" value="{{ $search ?? '' }}" placeholder="Search title or description..." style="width:260px;">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </form>
            <a href="{{ route('roles.create') }}" class="btn btn-success d-inline-flex align-items-center justify-content-center gap-1">
                <i class="bi bi-plus"></i> Create New
            </a>
        </div>
    </div>

    <form action="{{ route('roles.bulk') }}" method="POST">
        @csrf
        <!-- Bulk Action -->
        <div class="roles-tools">
            <div class="d-flex gap-2">
            <select class="form-select roles-select" name="bulk_action">
                <option value="">Bulk Action</option>
                <option value="delete">Delete</option>
            </select>
                <button class="btn btn-success roles-apply-btn" type="submit">Apply</button>
            </div>
        </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table roles-table align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th style="width:40px;">
                        <input type="checkbox">
                    </th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($roles as $role)
                <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $role->id }}"></td>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->description }}</td>
                    <td>{{ optional($role->created_at)->format('M d, Y') }}</td>
                    <td>
                        <div class="roles-actions">
                            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button class="btn btn-sm btn-danger role-delete-btn" type="button" data-role-id="{{ $role->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                @if(!empty($search))
                <tr>
                    <td colspan="5" class="text-center py-4 text-danger">
                        No roles found for "{{ $search }}".
                    </td>
                </tr>
                @else
                <tr>
                    <td colspan="5" class="text-center py-4">No roles found.</td>
                </tr>
                @endif
                @endforelse

            </tbody>
        </table>
    </div>
    </form>

    <!-- Pagination -->
    <div class="px-4 py-3 border-top">
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item">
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

<form id="role-delete-form" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<div class="role-delete-modal d-none" id="role-delete-modal" aria-hidden="true">
    <div class="role-delete-backdrop"></div>
    <div class="role-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="role-delete-title">
        <div class="role-delete-icon">!</div>
        <h4 id="role-delete-title" class="mb-2">Are you sure?</h4>
        <p class="text-muted mb-4">You want to delete this role?</p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-primary" id="role-delete-confirm">Delete!</button>
            <button type="button" class="btn btn-danger" id="role-delete-cancel">Cancel</button>
        </div>
    </div>
</div>
<!-- Select All Script (Same as Bookings) -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const deleteModal = document.getElementById("role-delete-modal");
    const deleteForm = document.getElementById("role-delete-form");
    const deleteConfirm = document.getElementById("role-delete-confirm");
    const deleteCancel = document.getElementById("role-delete-cancel");

    function openDeleteModal(roleId) {
        if (!deleteModal || !deleteForm) return;
        deleteForm.setAttribute("action", "{{ url('/roles') }}/" + roleId);
        deleteModal.classList.remove("d-none");
        deleteModal.setAttribute("aria-hidden", "false");
    }

    function closeDeleteModal() {
        if (!deleteModal) return;
        deleteModal.classList.add("d-none");
        deleteModal.setAttribute("aria-hidden", "true");
    }

    document.querySelectorAll(".role-delete-btn").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const roleId = btn.getAttribute("data-role-id");
            if (!roleId) return;
            openDeleteModal(roleId);
        });
    });

    if (deleteCancel) {
        deleteCancel.addEventListener("click", closeDeleteModal);
    }

    if (deleteConfirm && deleteForm) {
        deleteConfirm.addEventListener("click", function () {
            deleteForm.submit();
        });
    }

    if (deleteModal) {
        const backdrop = deleteModal.querySelector(".role-delete-backdrop");
        if (backdrop) {
            backdrop.addEventListener("click", closeDeleteModal);
        }
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape") closeDeleteModal();
        });
    }

    const bulkForm = document.querySelector("form[action*='roles/bulk']");
    if (bulkForm) {
        bulkForm.addEventListener("submit", function (e) {
            e.preventDefault();
            const formData = new FormData();
            const token = bulkForm.querySelector("input[name='_token']");
            const actionSelect = bulkForm.querySelector("select[name='bulk_action']");
            const checkedIds = bulkForm.querySelectorAll("input[name='ids[]']:checked");
            if (token) {
                formData.append("_token", token.value);
            }
            if (actionSelect) {
                formData.append("bulk_action", actionSelect.value);
            }
            checkedIds.forEach(function (cb) {
                formData.append("ids[]", cb.value);
            });
            fetch(bulkForm.getAttribute("action"), {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": bulkForm.querySelector("input[name='_token']").value,
                    "Accept": "application/json",
                },
                body: formData,
            })
            .then(function (res) {
                if (!res.ok) {
                    return res.json().then(function (data) {
                        throw new Error(data.message || "Bulk action failed");
                    });
                }
                return res.json();
            })
            .then(function () {
                window.location.reload();
            })
            .catch(function (err) {
                alert(err.message || "Bulk delete failed. Please try again.");
            });
        });
    }

    // header checkbox
    const selectAll = document.querySelector("thead th input[type='checkbox']");

    // only first checkbox in each row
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


