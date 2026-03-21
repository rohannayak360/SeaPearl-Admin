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

    .extras-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .extras-title{
        padding: 16px 24px;
    }

    .extras-actions{
        padding: 18px 24px;
    }
    /*--------------------------------------TITLE STYLE---------------------------------------*/
    .table thead{
        background: #f4f6f9 ;
    }

    .table thead th{
        background: #F3F4F6;
        font-size: 14px;
        letter-spacing: 0.3px;
        vertical-align: middle;
    }
    /*--------------------------------------END OF TITLE STYLE---------------------------------------*/

    /*---------------------------------COLUMN BORDER STYLE-----------------------------------*/
    .table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .table th,
    .table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 20px;
    }

    .table thead th{
        border-top: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
    }

    .table th:first-child,
    .table td:first-child{
        width: 56px;
        text-align: center;
    }

    .table th:last-child,
    .table td:last-child{
        border-right: none;
        width: 160px;
        text-align: left;
        padding-left: 20px;
        white-space: nowrap;
    }

    .action-btns{
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
    }

    .extras-select{
        min-width: 170px;
        width: 170px !important;
        flex: 0 0 170px;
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

    .extras-select.lang-select{
        min-width: 140px;
        width: 140px !important;
        flex: 0 0 140px;
        color: #1f2937;
    }
    /*----------------------------------END OF COLUMN BORDER STYLE----------------------------*/
</style>

<div class="container-fluid">

    <!-- PAGE TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">All Extra Services</h2>
    </div>

    <div class="card extras-card">
        <div class="card-body p-0">

            <!-- HEADER -->
            <div class="panel-title extras-title d-flex align-items-center gap-3">
                <div class="icon-box bg-primary">
                    <i class="bi bi-gear"></i>
                </div>
                <h6 class="mb-0 fw-semibold">EXTRA SERVICES</h6>
            </div>

            <!-- ACTION BAR -->
            <div class="extras-actions d-flex flex-wrap align-items-center gap-3 border-bottom">

                <select class="form-select extras-select">
                    <option>Bulk Action</option>
                    <option>Delete</option>
                </select>

                <button class="btn btn-success">Apply</button>

                <select class="form-select extras-select lang-select">
                    <option>English</option>
                </select>

                <button class="btn btn-success">Change language</button>

                <div class="ms-auto d-flex gap-2">
                    <input type="text" class="form-control" placeholder="Search..." style="width: 220px;" />

                    <a href="{{ route('room.extraservices.create') }}" class="btn btn-success d-inline-flex align-items-center justify-content-center gap-1">
                        <i class="bi bi-plus-lg me-1"></i> Create New
                    </a>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="40"><input type="checkbox"></th>
                            <th>Service Name</th>
                            <th>Service Amount</th>
                            <th>Service Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                        $services = [
                            ['name'=>'Wellness & Spa','price'=>'10.00','status'=>1],
                            ['name'=>'Room Clean','price'=>'20.00','status'=>1],
                            ['name'=>'Massage','price'=>'15.00','status'=>1],
                        ];
                        @endphp

                        @foreach($services as $service)
                        <tr>
                            <td><input type="checkbox"></td>

                            <td>{{ $service['name'] }}</td>

                            <td>${{ $service['price'] }}</td>

                            <td>
                                @if($service['status'])
                                    <span class="badge bg-success-subtle text-success px-3 py-1">
                                        ENABLE
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger px-3 py-1">
                                        DISABLE
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('room.extraservices.edit',$loop->index+1) }}"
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


