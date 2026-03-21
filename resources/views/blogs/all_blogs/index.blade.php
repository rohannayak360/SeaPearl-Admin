@extends('layouts.admin')

@section('content')
<style>
.card-custom {
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        border: none;
        margin: 20px;
        background: #fff;
    }

    /* Card Header */
    .card-header-section {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 24px;
    }

    .card-header-icon {
        width: 42px;
        height: 42px;
        background-color: #1a73e8;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
    }

    .card-header-label {
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #444;
    }

    /* Filters Bar */
    .filters-bar {
        padding: 14px 24px 18px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        border-top: 1px solid #f0f0f0;
        border-bottom: 1px solid #f0f0f0;
    }

    .filter-select {
        appearance: none;
        -webkit-appearance: none;
        background-color: #fff;
        border: 1px solid #d0d5dd;
        border-radius: 8px;
        padding: 9px 36px 9px 16px;
        font-size: 0.875rem;
        color: #333;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        cursor: pointer;
        min-width: 150px;
    }

    .filter-select:focus {
        outline: none;
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
    }

    .btn-green {
        background-color: #22c55e;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 22px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-green:hover {
        background-color: #16a34a;
        color: #fff;
    }

    /* Search */
    .search-wrapper {
        position: relative;
        flex: 1;
        max-width: 340px;
        margin-left: auto;
    }

    .search-wrapper .search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        font-size: 0.85rem;
        pointer-events: none;
    }

    .search-wrapper input {
        width: 100%;
        padding: 9px 14px 9px 36px;
        border: 1px solid #d0d5dd;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #333;
    }

    .search-wrapper input:focus {
        outline: none;
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
    }

    .search-wrapper input::placeholder {
        color: #aaa;
    }

    /* Table */
    .table-section {
        padding: 0;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table thead tr {
        background-color: #f8f9fa;
    }

    .table thead th {
        font-weight: 700;
        font-size: 0.875rem;
        color: #333;
        padding: 14px 18px;
        border-top: 1px solid #e0e0e0;
        border-bottom: 1px solid #e0e0e0;
        border-right: 1px solid #e0e0e0;
        background: #f8f9fa;
        white-space: nowrap;
    }

    .table thead th:first-child {
        border-left: none;
    }

    .table tbody td {
        padding: 18px 18px;
        font-size: 0.875rem;
        color: #333;
        vertical-align: middle;
        border-bottom: 1px solid #e0e0e0;
        border-right: 1px solid #e0e0e0;
    }

    .table tbody td:first-child {
        border-left: none;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background-color: #f9fbff;
    }

    .slug-link {
        color: #1a73e8;
        font-size: 0.875rem;
        text-decoration: none;
        margin-left: 4px;
    }

    .slug-link:hover { text-decoration: underline; }

    /* Featured toggle */
    .featured-switch .form-check-input {
        width: 50px;
        height: 26px;
        cursor: pointer;
        border-radius: 999px;
    }

    .featured-switch .form-check-input:checked {
        background-color: #22c55e;
        border-color: #22c55e;
    }

    /* Status badge */
    .status-badge {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.04em;
    }

    .status-active {
        background-color: #dcfce7;
        color: #16a34a;
    }

    .status-inactive {
        background-color: #fee2e2;
        color: #dc2626;
    }

    /* Action buttons */
    .action-btn {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.9rem;
        border: none;
        text-decoration: none;
        transition: opacity 0.15s;
    }

    .action-btn:hover { opacity: 0.75; }

    .action-edit   { background: #e7f1ff; color: #0d6efd; }
    .action-view   { background: #f1f3f5; color: #6c757d; }
    .action-delete { background: #fde2e2; color: #dc3545; }

    /* Pagination */
    .pagination-section {
        padding: 18px 24px 24px 24px;
        border-top: 1px solid #f0f0f0;
    }

    .pagination {
        display: flex;
        gap: 6px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pagination .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 14px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #333;
        text-decoration: none;
        background: #fff;
    }

    .pagination .page-link:hover {
        background-color: #f0f4ff;
        color: #1a73e8;
        border-color: #c0d6f9;
    }

    .pagination .page-item.active .page-link {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: #fff;
    }
</style>

<div class="container-fluid py-4 px-3">

    <div class="card-custom">

        {{-- Card Header --}}
        <div class="card-header-section">
            <div class="card-header-icon">
                <i class="bi bi-building"></i>
            </div>
            <span class="card-header-label">Rooms</span>
        </div>

        {{-- Filters Bar --}}
        <div class="filters-bar">
            <select class="filter-select">
                <option>Bulk Action</option>
                <option>Delete Selected</option>
                <option>Activate Selected</option>
                <option>Deactivate Selected</option>
            </select>

            <button class="btn-green">Apply</button>

            <select class="filter-select">
                <option>English</option>
                <option>French</option>
                <option>Arabic</option>
            </select>

            <button class="btn-green">Change language</button>

            <div class="search-wrapper">
                <i class="bi bi-search search-icon"></i>
                <input type="text" placeholder="Search rooms...">
            </div>

            <button class="btn-green" onclick="window.location='{{ route('blogs.create') }}'">
                <i class="bi bi-plus-lg me-1"></i> Create New
            </button>
        </div>

        {{-- Table --}}
        <div class="table-section">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:50px;"><input type="checkbox" class="form-check-input"></th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Featured</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>Superior Room <a href="#" class="slug-link">(Slug)</a></td>
                        <td>Double</td>
                        <td>
                            <div class="form-check form-switch featured-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </td>
                        <td>$650.00</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('blogs.edit', 1) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('blogs.show', 1) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>Accessible Room <a href="#" class="slug-link">(Slug)</a></td>
                        <td>Double</td>
                        <td>
                            <div class="form-check form-switch featured-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </td>
                        <td>$550.00</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('blogs.edit', 2) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('blogs.show', 2) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>Signature Room <a href="#" class="slug-link">(Slug)</a></td>
                        <td>Double</td>
                        <td>
                            <div class="form-check form-switch featured-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </td>
                        <td>$1050.00</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('blogs.edit', 3) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('blogs.show', 3) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>Sunrise Villa <a href="#" class="slug-link">(Slug)</a></td>
                        <td>Double</td>
                        <td>
                            <div class="form-check form-switch featured-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </td>
                        <td>$400.00</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('blogs.edit', 4) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('blogs.show', 4) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>Sea View <a href="#" class="slug-link">(Slug)</a></td>
                        <td>Single</td>
                        <td>
                            <div class="form-check form-switch featured-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </td>
                        <td>$300.00</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('blogs.edit', 5) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('blogs.show', 5) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>Luxury Villa <a href="#" class="slug-link">(Slug)</a></td>
                        <td>Double</td>
                        <td>
                            <div class="form-check form-switch featured-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </td>
                        <td>$350.00</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('blogs.edit', 6) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('blogs.show', 6) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>Deluxe Room <a href="#" class="slug-link">(Slug)</a></td>
                        <td>Single</td>
                        <td>
                            <div class="form-check form-switch featured-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </td>
                        <td>$250.00</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('blogs.edit', 7) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('blogs.show', 7) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="pagination-section">
            <ul class="pagination">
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
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const selectAll = document.querySelector("thead th:first-child input[type='checkbox']");
    const rowCheckboxes = document.querySelectorAll("tbody td:first-child input[type='checkbox']");

    if (!selectAll) return;

    selectAll.addEventListener("change", function () {
        rowCheckboxes.forEach(function (checkbox) {
            checkbox.checked = selectAll.checked;
        });
    });

    rowCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener("change", function () {
            const allChecked = [...rowCheckboxes].every(function (cb) { return cb.checked; });
            selectAll.checked = allChecked;
        });
    });
});
</script>

@endsection

