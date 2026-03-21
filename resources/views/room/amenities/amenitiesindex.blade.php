@extends('layouts.admin')

@section('content')
<style>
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
    .table th,
    .table td{
        border-right: 1px solid #edf0f2;
    }

    .table thead th{
        border-bottom: 2px solid #e9ecef;
    }
    /*----------------------------------END OF COLUMN BORDER STYLE----------------------------*/

    /* keep table stable */
    .table{
        table-layout: fixed;
    }

    /* vertical alignment */
    .table td,
    .table th{
        vertical-align: middle;
    }

    /* checkbox center */
    .table td:first-child,
    .table th:first-child{
        width:56px;
        text-align:center;
    }

    /* title column alignment */
    .table td:nth-child(2),
    .table th:nth-child(2){
        padding-left:22px;
    }

    /* serial number column */
    .table td:nth-child(3),
    .table th:nth-child(3){
        width:190px;
        text-align:left;
    }

    /* action column */
    .table td:last-child,
    .table th:last-child{
        width:170px;
        text-align:left;
        white-space:nowrap;
        padding-left:24px;
    }

    .action-btns{
        display:flex;
        align-items:center;
        justify-content:flex-start;
        gap:14px;
    }

    .amenity-select{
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

    .amenity-select.lang-select{
        min-width: 140px;
        width: 140px !important;
        flex: 0 0 140px;
        color: #1f2937;
    }

    /* amenity icon + text alignment */
    .amenity-title{
        display:flex;
        align-items:center;a
        gap:12px;
    }

    .amenity-title i{
        font-size:18px;
        width:26px;
        text-align:center;
        color:#2f2f2f;
    }

    .amenity-title span{
        white-space:nowrap;
    }

    /* make icons bold */
    .amenity-title i{
        font-size:18px;
        width:26px;
        text-align:center;
        color:#2f2f2f;

        /* bold effect */
        text-shadow:
            0.4px 0 currentColor,
            -0.4px 0 currentColor,
            0 0.4px currentColor,
            0 -0.4px currentColor;
        }
    /* icon box adjust */
    .panel-title .icon-box{
        width:36px;
        height:36px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:8px;
    }
</style>

<h2 class="fw-bold mb-4">All Amenities</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">

        <!-- HEADER -->
        <div class="panel-title d-flex align-items-center gap-3 px-4 py-3">
            <div class="icon-box bg-primary">
                <i class="bi bi-grid"></i>
            </div>
            <h6 class="mb-0 fw-semibold">AMENITIES</h6>
        </div>

        <!-- ACTION BAR -->
        <div class="d-flex flex-wrap align-items-center gap-3 px-4 py-3 border-bottom">

            <select class="form-select amenity-select">
                <option>Bulk Action</option>
                <option>Delete</option>
            </select>

            <button class="btn btn-success">Apply</button>

            <select class="form-select amenity-select lang-select">
                <option>English</option>
            </select>

            <button class="btn btn-success">Change language</button>

            <div class="ms-auto d-flex gap-2">
                <input type="text" class="form-control" placeholder="Search..." style="width:200px;">
    
                <a href="{{ route('room.amenities.create') }}" class="btn btn-success d-inline-flex align-items-center justify-content-center gap-1">
                    <i class="bi bi-plus-lg me-1"></i> Create New
                </a>
            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Title</th>
                        <th>Serial Number</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @php
                $amenities = [
                    ['id'=>1,'title'=>'King size bed'],
                    ['id'=>2,'title'=>'Breakfast'],
                    ['id'=>3,'title'=>'24/7 Room service'],
                    ['id'=>4,'title'=>'Bathtub'],
                    ['id'=>5,'title'=>'Wi Fi'],
                    ['id'=>6,'title'=>'Television'],
                    ['id'=>7,'title'=>'Coffee and tea'],
                    ['id'=>8,'title'=>'Telephone Service'],
                    ['id'=>9,'title'=>'Air Condition'],
                    ['id'=>10,'title'=>'Personal Locker'],
                    ['id'=>11,'title'=>'Minibar'],
                    ['id'=>12,'title'=>'Desk']
                ];
                @endphp

                @php
                $amenityIcons = [
                    'King size bed'      => 'bi-house-door',
                    'Breakfast'          => 'bi-cup-hot',
                    '24/7 Room service'  => 'bi-bell',
                    'Bathtub'            => 'bi-badge-wc',
                    'Wi Fi'              => 'bi-wifi',
                    'Television'         => 'bi-tv',
                    'Coffee and tea'     => 'bi-cup',
                    'Telephone Service'  => 'bi-telephone',
                    'Air Condition'      => 'bi-snow',
                    'Personal Locker'    => 'bi-lock',
                    'Minibar'            => 'bi-cup-straw',
                    'Desk'               => 'bi-laptop'
                ];
                @endphp

                @foreach($amenities as $index => $amenity)
                <tr>
                    <td><input type="checkbox"></td>

                    {{-- <td>
                        <i class="bi bi-check2-square me-2"></i>
                        {{ $amenity['title'] }}
                    </td> --}}
                    <td>
                        <div class="amenity-title">
                            <i class="bi {{ $amenityIcons[$amenity['title']] ?? 'bi-dot' }}"></i>
                            <span>{{ $amenity['title'] }}</span>
                        </div>
                    </td>

                    <td>{{ $index+1 }}</td>

                    <td>
                        <div class="action-btns">
                            <a href="{{ route('room.amenities.edit', $amenity['id']) }}"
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
                    <li class="page-item disabled"><a class="page-link">« Previous</a></li>
                    <li class="page-item active"><a class="page-link">1</a></li>
                    <li class="page-item"><a class="page-link">Next »</a></li>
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


