@extends('layouts.admin')

@section('content')
<style>
    .form-control,
    .form-select{
        height:46px;
        font-size:14px;
        padding:4px 10px;
    }
</style>

<h3 class="fw-bold mb-4">Edit Blog Category</h3>

<div class="card shadow-sm border-0" style="max-width:900px; width:100;">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="text-uppercase text-muted mb-0">
                Blog Category Details
            </h6>
        </div>

        <div class="mb-4">
            <label class="form-label">
                Category Name
            </label>
            <input type="text"
                   class="form-control"
                   placeholder="Enter Category Name">
        </div>

        <div class="d-flex align-items-center mb-4">
            <label class="me-3 mb-0">Is Active:</label>

            <div class="form-check form-switch m-0">
                <input class="form-check-input custom-switch"
                       type="checkbox"
                       checked>
            </div>
        </div>

        <button class="btn btn-success px-3 py-1">
            Submit
        </button>

    </div>
</div>

@endsection
