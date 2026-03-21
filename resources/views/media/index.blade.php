@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Media Uploader</h2>

<!-- Tabs -->
<ul class="nav nav-tabs" id="mediaTabs">
    <li class="nav-item">
        <button class="nav-link active"
                data-bs-toggle="tab"
                data-bs-target="#uploadTab">
            Uploaded File
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#libraryTab">
            Media Library
        </button>
    </li>
</ul>

<div class="tab-content mt-4">

    <!-- ========================= -->
    <!-- UPLOAD TAB -->
    <!-- ========================= -->
    <div class="tab-pane fade show active"
         id="uploadTab">

        <div class="border rounded p-5 text-center"
             style="border-style:dashed !important; background:#fafafa;">

            <h5>Drop files to upload</h5>
            <p class="text-muted">Or</p>

            <input type="file"
                   id="fileInput"
                   class="d-none"
                   multiple>

            <button type="button"
                    class="btn btn-primary"
                    onclick="document.getElementById('fileInput').click();">
                Select File
            </button>

            <p class="mt-3 text-muted">
                Maximum upload file size: 128 MB.
            </p>

        </div>

    </div>

    <!-- ========================= -->
    <!-- MEDIA LIBRARY TAB -->
    <!-- ========================= -->
    <div class="tab-pane fade"
         id="libraryTab">

        <!-- Filter + Search -->
        <div class="d-flex justify-content-between mb-3">

            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" style="width:120px;">
                    <option>All</option>
                </select>

                <select class="form-select form-select-sm" style="width:150px;">
                    <option>All Dates</option>
                </select>
            </div>

            <input type="text"
                   class="form-control form-control-sm"
                   placeholder="Search"
                   style="width:200px;">
        </div>

        <!-- Image Grid -->
        <div class="row g-3">

            @for ($i = 1; $i <= 12; $i++)
                <div class="col-md-2">
                    <div class="border rounded overflow-hidden">
                        <img src="https://picsum.photos/300?random={{ $i }}"
                             class="img-fluid">
                    </div>
                </div>
            @endfor

        </div>

        <div class="text-center mt-4">
            <button class="btn btn-primary">
                Load More
            </button>
        </div>

    </div>

</div>

@endsection
