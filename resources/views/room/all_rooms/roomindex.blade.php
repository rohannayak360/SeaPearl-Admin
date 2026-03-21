@extends('layouts.admin')

@section('content')
<style>
/* --------------------------------SEARCH BOX STYLE------------------------------- */
    .search-box{
    position: relative;
    width: 260px;
    }

.search-box input{
    width: 100%;
    padding: 8px 12px 8px 38px;
    border-radius: 10px;
    border: 1px solid #cfd4da;
    background: #f3f4f6;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

.search-box input:hover,
.search-box input:focus{
    border-color: #20c997;
    box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.18);
    }

.search-box i{
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    }
    /*---------------------------------END OF SEARCH BOX STYLE------------------------------- */

    /*---------------------------------COLUMN BORDER STYLE-----------------------------------*/
    .table th,
    .table td{
        border-right: 1px solid #edf0f2;
    }

    .table thead th{
        border-bottom: 2px solid #e9ecef;
    }
    /*----------------------------------END OF COLUMN BORDER STYLE----------------------------*/

    /*--------------------------------------TITLE STYLE---------------------------------------*/
    .table thead{
        background: #f4f6f9;
    }

    .table thead th{
        background: #F3F4F6;
        font-size: 14px;
        letter-spacing: 0.3px;
    }
    /*--------------------------------------END OF TITLE STYLE---------------------------------------*/
    /* icon box adjust */
    .panel-title .icon-box{
        width:36px;
        height:36px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:8px;
    }

    .room-select{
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
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%236b7280' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 12px 12px;
    }

    .room-select.lang-select{
        min-width: 140px;
        width: 140px !important;
        flex: 0 0 140px;
        color: #1f2937;
    }

    .action-btn{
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
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        color: #fff !important;
        background: #22c55e !important;
        border: 1px solid #22c55e !important;
    }
    .action-btn:hover{
        background: #16a34a !important;
        border: 1px solid #16a34a !important;
    }

    .change-btn{
        min-width: 190px;
    }

    .room-action-left{
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: nowrap;
    }

    .room-table{
        border-collapse: separate !important;
        border-spacing: 0;
        table-layout: fixed;
        width: 100%;
        margin-bottom: 0;
    }

    .room-table th,
    .room-table td{
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        border-left: none !important;
        padding: 16px 24px;
        vertical-align: middle;
    }

    .room-table thead th{
        border-top: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        background: #f3f4f6;
        white-space: nowrap;
    }

    .room-table th:first-child,
    .room-table td:first-child{
        width: 56px;
        text-align: center;
        padding: 14px 10px;
    }

    .room-table th:nth-child(2),
    .room-table td:nth-child(2){ width: 280px; }

    .room-table th:nth-child(3),
    .room-table td:nth-child(3){ width: 220px; }

    .room-table th:nth-child(4),
    .room-table td:nth-child(4){ width: 160px; }

    .room-table th:nth-child(5),
    .room-table td:nth-child(5){ width: 140px; }

    .room-table th:nth-child(6),
    .room-table td:nth-child(6){ width: 140px; }

    .room-table th:last-child,
    .room-table td:last-child{
        border-right: none;
        width: 150px;
        text-align: left !important;
        white-space: nowrap;
    }

    .room-actions{
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .room-action-btn{
        width: 38px;
        height: 38px;
        padding: 0;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
    }

    .room-action-btn.edit{
        background: #e7f1ff;
        color: #0d6efd;
    }

    .room-action-btn.delete{
        background: #ffeceb;
        color: #ef4444;
    }

    .switch{
        position: relative;
        display: inline-block;
        width: 44px;
        height: 28px;
        margin: 0;
    }

    .switch input{
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider{
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #9ca3af;
        border-radius: 34px;
        transition: 0.25s;
    }

    .slider:before{
        content: "";
        position: absolute;
        height: 24px;
        width: 24px;
        left: 2px;
        top: 2px;
        background-color: #f1f5f9;
        border-radius: 50%;
        transition: 0.25s;
    }

    .switch input:checked + .slider{
        background-color: #31c157;
    }

    .switch input:checked + .slider:before{
        transform: translateX(16px);
    }
</style>

<h2 class="fw-bold mb-4">All Rooms</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">

        <!-- HEADER -->
        <div class="panel-title d-flex align-items-center gap-3 px-4 py-3">
            <div class="icon-box bg-primary">
                <i class="bi bi-building"></i>
            </div>
            <h6 class="mb-0 fw-semibold">ROOMS</h6>
        </div>

        <!-- ACTION BAR -->
        <div class="d-flex flex-wrap align-items-center gap-3 px-4 py-3 border-bottom">

            <div class="room-action-left">
                <select class="form-select room-select">
                    <option>Bulk Action</option>
                    <option>Delete</option>
                </select>

                <button class="btn action-btn">Apply</button>

                <select class="form-select room-select lang-select">
                    <option>English</option>
                    <option>Bangla</option>
                    <option>Arabic</option>
                </select>

                <button class="btn action-btn change-btn">Change language</button>
            </div>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- Search Button -->
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="roomSearch" placeholder="Search rooms...">
                </div>

                <!-- Create Button -->
                <button type="button"
                    onclick="window.location='{{ route('room.create') }}'"
                    class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Create New
                </button>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table room-table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Featured</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                         $rooms = [
                        ['id'=>1,'title'=>'Superior Room','cat'=>'Double','price'=>'650','featured'=>true],
                        ['id'=>2,'title'=>'Accessible Room','cat'=>'Double','price'=>'550','featured'=>true],
                        ['id'=>3,'title'=>'Signature Room','cat'=>'Double','price'=>'1050','featured'=>true],
                        ['id'=>4,'title'=>'Sunrise Villa','cat'=>'Double','price'=>'400','featured'=>true],
                        ['id'=>5,'title'=>'Sea View','cat'=>'Single','price'=>'300','featured'=>true],
                        ['id'=>6,'title'=>'Luxury Villa','cat'=>'Double','price'=>'350','featured'=>true],
                        ['id'=>7,'title'=>'Deluxe Rooms','cat'=>'Single','price'=>'250','featured'=>true],
                        ['id'=>8,'title'=>'Eco-Friendly','cat'=>'Single','price'=>'250','featured'=>true],
                        ['id'=>9,'title'=>'Corporate Center','cat'=>'Single','price'=>'1500','featured'=>false],
                        ['id'=>10,'title'=>'Party Center','cat'=>'Double','price'=>'1200','featured'=>false],
                        ];
                    @endphp

                    @foreach($rooms as $room)
                    <tr>
                        <td><input type="checkbox"></td>

                        <td>
                            {{ $room['title'] }}
                            <a href="#" class="text-primary">(Slug)</a>
                        </td>

                        <td>{{ $room['cat'] }}</td>

                        <td>
                            <label class="switch">
                                <input type="checkbox" {{ $room['featured'] ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </td>

                        <td>${{ $room['price'] }}.00</td>

                        <td>
                            <span class="badge bg-success-subtle text-success px-3 py-1">
                                ACTIVE
                            </span>
                        </td>

                        <td>
                            <div class="room-actions">
                                <a href="{{ route('room.edit',$room['id']) }}"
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



