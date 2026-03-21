    @extends('layouts.admin')

    @section('content')
    <style>
        .form-control,
        .form-select{
            height:36px;
            font-size:14px;
            padding:4px 10px;
        }

        .form-select{
            padding-right:36px;
            background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.8' d='m4 6 4 4 4-4'/%3e%3c/svg%3e");
            background-repeat:no-repeat;
            background-position:right 12px center;
            background-size:14px;
            appearance:none;
            -webkit-appearance:none;
            -moz-appearance:none;
        }
    </style>

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-bold">Create Extra service</h2>
        </div>

        <div class="card border-0 shadow-sm" style="max-width:900px; width:100%;">
            <div class="card-body">

                {{-- HEADER --}}
                <div class="mb-4">
                    <h6 class="fw-semibold mb-0">EXTRA SERVICE DETAILS</h6>
                </div>

                <form method="POST" action="#">
                    @csrf

                    {{-- SERVICE NAME --}}
                    <div class="mb-4">
                        <label class="form-label fw-medium">Service Name</label>

                        <input type="text"
                            name="service_name"
                            class="form-control form-control-lg"
                            placeholder="Enter Service Name">
                    </div>

                    <div class="row">

                        {{-- AMOUNT --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Service Amount</label>
                            <input type="number"
                                name="amount"
                                class="form-control"
                                placeholder="Enter Service Amount">
                        </div>

                        {{-- CHARGE TYPE --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Charge Type</label>

                            <select name="charge_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="fixed">Fixed</option>
                                <option value="per_person">Per Person</option>
                                <option value="per_night">Per Night</option>
                            </select>
                        </div>

                    </div>

                    {{-- STATUS --}}
                    <div class="mb-4">
                        <label class="form-label fw-medium">Status</label>

                        <select name="status" class="form-select" style="width:300px;">
                            <option value="">Select Status</option>
                            <option value="1">Enable</option>
                            <option value="0">Disable</option>
                        </select>
                    </div>

                    <button class="btn btn-success px-4 py-2">
                        Submit
                    </button>

                </form>

            </div>
        </div>

    </div>

    @endsection
