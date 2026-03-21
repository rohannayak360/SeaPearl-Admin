@extends('layouts.admin')

@section('content')

<style>
    .select-with-arrow {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16' fill='none'%3E%3Cpath d='M4 6L8 10L12 6' stroke='%23626B7A' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 16px;
        padding-right: 2.8rem;
    }
    .form-control{
        padding:4px 10px;
        font-size:14px;
        height:34px;
    }
</style>

<div class="container-fluid">

    <!-- PAGE TITLE -->
    <div class="mb-4">
        <h2 class="fw-bold">Create Coupon</h2>
    </div>

    <div class="card border-0 shadow-sm " style="max-width:900px; width:100%;">
        <div class="card-body">

            <!-- HEADER -->
            <div class="mb-4 border-bottom pb-3">
                <h6 class="fw-semibold mb-0">COUPON DETAILS</h6>
            </div>

            <form>

                <div class="row g-4">

                    <!-- Coupon Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Coupon Name</label>
                        <input type="text" class="form-control"
                            placeholder="Enter Coupon Name">
                    </div>

                    <!-- Coupon Code -->
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Coupon Code</label>
                        <input type="text" class="form-control"
                            placeholder="Enter Coupon Code">
                    </div>

                    <!-- Discount Type -->
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Coupon Discount Type</label>
                        <select class="form-select form-select-lg select-with-arrow">
                            <option selected disabled>Select Discount Type</option>
                            <option>Percentage</option>
                            <option>Fixed Amount</option>
                        </select>
                    </div>

                    <!-- Discount Value -->
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Coupon Discount Value</label>
                        <input type="number" class="form-control"
                            placeholder="Enter Coupon Discount Value">
                    </div>

                    <!-- Start Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Coupon Start Date</label>
                        <input type="date" class="form-control">
                    </div>

                    <!-- End Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Coupon End Date</label>
                        <input type="date" class="form-control">
                    </div>

                    <!-- Rooms -->
                    <div class="col-12">
                        <label class="form-label fw-medium">Rooms</label>
                        <select class="form-select form-select-lg select-with-arrow">
                            <option selected disabled>Select...</option>
                            <option>Superior Room</option>
                            <option>Deluxe Room</option>
                            <option>Sea View</option>
                            <option>Villa</option>
                        </select>
                    </div>

                </div>

                <!-- SUBMIT -->
                <div class="mt-4">
                    <button class="btn btn-success px-4 py-2">
                        Submit
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
