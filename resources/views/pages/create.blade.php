@extends('layouts.admin')

@section('content')

<div class="d-flex">

    <!-- LEFT CUSTOMIZER PANEL -->
    <div style="width:350px; background:#f8f9fa; border-right:1px solid #ddd; padding:20px; min-height:100vh;">

        <!-- TOP BAR -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <!-- Left -->
            <div class="d-flex align-items-center gap-3">

                <!-- Close -->
                <button type="button" 
                        class="btn btn-link text-dark p-0" 
                        onclick="window.location.href='{{ route('pages.index') }}'">
                    <i class="bi bi-x-lg fs-5"></i>
                </button>


                <!-- Language Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown">
                        <i class="bi bi-globe me-1"></i> English
                    </button>

                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#">English</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">Bangla</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">Arabic</a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Publish -->
            <button class="btn btn-success btn-sm px-3">
                Publish
            </button>

        </div>

        <hr>


        <h6 class="fw-bold">Customizing</h6>
        <p class="text-muted small mb-3">PageDetails</p>

        <!-- Switches -->
        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox">
            <label class="form-check-label">Show Breadcrumb</label>
        </div>

        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox">
            <label class="form-check-label">Is Dark</label>
        </div>

        <!-- Title -->
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control">
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" rows="6"></textarea>
        </div>

        <hr>

        <h6 class="fw-bold">SEO Details</h6>

        <div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Meta Tags</label>
            <input type="text" class="form-control">
            <small class="text-muted">Separate with comma</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Meta Description</label>
            <textarea class="form-control" rows="3"></textarea>
        </div>

    </div>

    <!-- RIGHT EMPTY PREVIEW AREA -->
    <div class="flex-fill" style="background:#ffffff;">
        <!-- This area intentionally blank (page builder preview area) -->
    </div>

</div>

@endsection
