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

    .coupon-card{
        border: 1px solid #d8dde3;
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .coupon-title{
        padding: 16px 24px;
    }

    .coupon-actions{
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

    .table th:last-child,
    .table td:last-child{
        border-right: none;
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
        width: 140px;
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

    .coupon-select{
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

    .coupon-select.lang-select{
        min-width: 140px;
        width: 140px !important;
        flex: 0 0 140px;
        color: #1f2937;
    }

    .change-lang-btn{
        height: 44px;
        min-width: 190px;
        padding: 0 24px;
        border: 1px solid #22c55e;
        border-radius: 8px;
        background: #22c55e;
        color: #ffffff;
        font-size: 16px;
        font-weight: 500;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }

    .change-lang-btn:hover{
        background: #16a34a;
        border-color: #16a34a;
        color: #ffffff;
    }
    /*----------------------------------END OF COLUMN BORDER STYLE----------------------------*/
</style>

<div class="container-fluid">

    <!-- PAGE TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">All Coupons</h2>
    </div>

    <div class="card coupon-card">
        <div class="card-body p-0">

            <!-- HEADER -->
            <div class="panel-title coupon-title d-flex align-items-center gap-3">
                <div class="icon-box bg-primary">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
                <h6 class="mb-0 fw-semibold">COUPONS</h6>
            </div>

            <!-- ACTION BAR -->
            <div class="coupon-actions d-flex flex-wrap align-items-center gap-3 border-bottom">

                <select class="form-select coupon-select">
                    <option>Bulk Action</option>
                    <option>Delete</option>
                </select>

                <button class="btn btn-success">Apply</button>

                <select class="form-select coupon-select lang-select">
                    <option>English</option>
                    <option>Bangla</option>
                    <option>Arabic</option>
                </select>
                
                <button class="btn change-lang-btn">Change language</button>
                
                <div class="ms-auto d-flex gap-2">
                    <input type="text" class="form-control" placeholder="Search..." style="width: 220px;" />

                    <a href="{{ route('room.coupons.create') }}" class="btn btn-success d-inline-flex align-items-center justify-content-center gap-1">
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
                            <th>Name</th>
                            <th>Code</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                        $coupons = [
                            ['name'=>'Winter Offer','code'=>'winter20','status'=>'expired'],
                            ['name'=>'30% Discount','code'=>'OFFER30','status'=>'expired'],
                        ];
                        @endphp

                        @foreach($coupons as $coupon)
                        <tr>
                            <td><input type="checkbox"></td>

                            <td>{{ $coupon['name'] }}</td>

                            <td>{{ $coupon['code'] }}</td>

                            <td>
                                @if($coupon['status']=='expired')
                                    <span class="badge bg-danger-subtle text-danger px-3 py-1">
                                        EXPIRED
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success px-3 py-1">
                                        ACTIVE
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('room.coupons.edit',$loop->index+1) }}"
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


