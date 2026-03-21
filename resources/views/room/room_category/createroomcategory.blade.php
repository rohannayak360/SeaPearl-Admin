    @extends('layouts.admin')

    @section('content')
    <style>
        .form-control{
            padding:4px 10px;
            font-size:14px;
            height:34px;
        }
    </style>

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-bold">Create Room Category</h2>
        </div>

        <div class="card border-0 shadow-sm" style="max-width:900px; width:100%;">
            <div class="card-body">

                {{-- HEADER --}}
                <div class="mb-4">
                    <h6 class="fw-semibold mb-0">ROOM CATEGORY DETAILS</h6>
                </div>

                {{-- FORM --}}
                <form method="POST" action="#">
                    @csrf

                    {{-- CATEGORY NAME --}}
                    <div class="mb-4">
                        <label class="form-label fw-medium">
                            Category Name
                        </label>

                        <input type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter Category Name">
                    </div>

                    {{-- ACTIVE SWITCH --}}
                    <div class="mb-4 d-flex align-items-center gap-3">
                        <label class="fw-medium mb-0">Is Active:</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="isActiveSwitch" name="status" value="1" checked>
                            <label class="form-check-label" for="isActiveSwitch">Active</label>
                        </div>
                    </div>

                    {{-- SUBMIT --}}
                    <button class="btn btn-success px-4 py-2">
                        Submit
                    </button>

                </form>

            </div>
        </div>

    </div>

    @endsection
