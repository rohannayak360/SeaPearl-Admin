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

        <!-- PAGE TITLE -->
        <div class="mb-4">
            <h2 class="fw-bold">Create Amenity</h2>
        </div>

        <div class="card border-0 shadow-sm" style="max-width:900px; width:100%;">
            <div class="card-body">

                <!-- HEADER -->
                <div class="mb-4">
                    <h6 class="fw-semibold mb-0">AMENITY DETAILS</h6>
                </div>

                <!-- FORM -->
                <form>

                    <!-- ICON -->
                    <div class="mb-4">
                        <label class="form-label fw-medium">Icon</label>

                        <div class="border rounded d-flex align-items-center justify-content-center"
                            style="width:90px;height:90px;cursor:pointer;background:#fafafa;">
                            <i class="bi bi-plus-lg text-muted"></i>
                        </div>
                    </div>

                    <!-- TITLE -->
                    <div class="mb-4">
                        <label class="form-label fw-medium">Amenity Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter Amenity Title">

                    </div>

                    <!-- SERIAL -->
                    <div class="mb-4">
                        <label class="form-label fw-medium">Amenity Serial Number</label>
                        <input type="number" class="form-control"
                            placeholder="Enter Serial Number">
                    </div>

                    <!-- SUBMIT -->
                    <button class="btn btn-success px-4 py-2">
                        Submit
                    </button>

                </form>

            </div>
        </div>

    </div>

    @endsection
