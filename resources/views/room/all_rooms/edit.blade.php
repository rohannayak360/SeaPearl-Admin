@extends('layouts.admin')

@section('content')
<style>
.card{
    border-radius:12px;
    border:1px solid #e9ecef;
}

.section-title{
    font-weight:600;
    font-size:15px;
    padding:14px 20px;
    border-bottom:1px solid #eee;
    background:#fafafa;
}

.form-control,
.form-select{
    background:#f8f9fa;
    border:1px solid #e4e6ef;
    border-radius:8px;
}

.form-control:focus,
.form-select:focus{
    box-shadow:none;
    border-color:#86b7fe;
}

.toggle-switch{
    width:45px;
    height:24px;
}

.upload-box{
    border:2px dashed #d9d9d9;
    border-radius:10px;
    padding:40px;
    text-align:center;
    background:#fafafa;
    cursor:pointer;
}

.upload-box:hover{
    background:#f1f3f5;
}

.editor-box{
    border:1px solid #dee2e6;
    border-radius:8px;
    min-height:220px;
    padding:15px;
    background:white;
}
</style>

<div class="container-fluid">

<h2 class="fw-bold mb-4">Edit Room</h2>

<div class="row g-4">

    <!-- LEFT COLUMN -->
    <div class="col-lg-8">

        <div class="card">
            <div class="section-title">ROOM DETAILS</div>
            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Rent/Night (In INR)</label>
                        <input type="text" class="form-control" value="650.00">
                    </div>

                    <div class="col-md-6">
                        <label>Number of rooms</label>
                        <input type="text" class="form-control" value="7">
                    </div>

                    <div class="col-md-6">
                        <label>Room Length (Square Feet)</label>
                        <input type="text" class="form-control" value="8000">
                    </div>

                    <div class="col-md-6">
                        <label>Number of baths</label>
                        <input type="text" class="form-control" value="6">
                    </div>

                    <div class="col-md-4">
                        <label>Max Guests</label>
                        <input type="text" class="form-control" value="15">
                    </div>

                    <div class="col-md-4">
                        <label>Adult Guests</label>
                        <input type="text" class="form-control" value="10">
                    </div>

                    <div class="col-md-4">
                        <label>Child Guests</label>
                        <input type="text" class="form-control" value="5">
                    </div>

                    <div class="col-md-6">
                        <label>Category</label>
                        <select class="form-select">
                            <option>Double</option>
                            <option>Single</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Bed Type</label>
                        <select class="form-select">
                            <option>Triple Bed</option>
                            <option>King Size</option>
                        </select>
                    </div>

                </div>

            </div>
        </div>

        <!-- DESCRIPTION -->
        <div class="card mt-4">
            <div class="section-title">Description</div>
            <div class="card-body">

                <div class="editor-box">
                    <h4>About Accommodation</h4>
                    <p>
                        Relax in our cozy, compact room featuring a 140cm bed,
                        satellite TV, coffee and tea set, minibar, desk,
                        air conditioning, and complimentary Wi-Fi.
                    </p>
                </div>

            </div>
        </div>

    </div>

    <!-- RIGHT COLUMN -->
    <div class="col-lg-4">

        <!-- VAT & TAX -->
        <div class="card">
            <div class="section-title">VAT & TAXES</div>
            <div class="card-body">

                <label>Tax</label>
                <div class="d-flex gap-2 mb-3">
                    <input type="text" class="form-control" value="10">
                    <select class="form-select">
                        <option>Percentage</option>
                    </select>
                </div>

                <label>VAT</label>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control" value="5">
                    <select class="form-select">
                        <option>Percentage</option>
                    </select>
                </div>

            </div>
        </div>

        <!-- IMAGE UPLOAD -->
        <div class="card mt-4">
            <div class="section-title">ROOM IMAGES</div>
            <div class="card-body">

                <label>Upload featured image</label>
                <div class="upload-box mb-3">
                    click here to select a file
                </div>

                <label>Upload Slider images</label>
                <div class="upload-box">
                    click here to select files
                </div>

            </div>
        </div>

        <!-- STATUS TOGGLES -->
        <div class="card mt-4">
            <div class="section-title">SETTINGS</div>
            <div class="card-body">

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input toggle-switch" type="checkbox">
                    <label class="form-check-label">Is Event Space</label>
                </div>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input toggle-switch" type="checkbox" checked>
                    <label class="form-check-label">Is Featured In Home Page</label>
                </div>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input toggle-switch" type="checkbox" checked>
                    <label class="form-check-label">Is Active</label>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input toggle-switch" type="checkbox">
                    <label class="form-check-label">Enable Dynamic Pricing</label>
                </div>

            </div>
        </div>

        <button class="btn btn-success w-100 mt-4 py-2">
            Submit
        </button>

    </div>

</div>

</div>

@endsection


