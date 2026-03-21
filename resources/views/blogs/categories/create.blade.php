@extends('layouts.admin')

@section('content')
<style>
    .blog-category-card {
        border: 1px solid #d7d9dd;
        border-radius: 14px;
        overflow: hidden;
    }

    .blog-category-header {
        padding: 12px 26px;
        border-bottom: 1px solid #d7d9dd;
    }

    .blog-category-title {
        color: #374151;
        font-size: 28px;
        font-weight: 700;
    }

    .section-label {
        font-size: 18px;
        color: #1f2937;
        font-weight: 500;
    }

    .form-label-custom {
        font-size: 18px;
        color: #374151;
    }

    .form-input-custom {
        height: 50px;
        border-radius: 12px;
        border: 1px solid #efefef;
        background: #f1f2f4;
        color: #111827;
        font-size: 16px;
        padding: 10px 16px;
    }

    .form-input-custom::placeholder {
        color: #6b7280;
    }

    .switch-label {
        font-size: 16px;
        color: #1f2937;
    }

    .custom-switch {
        width: 40px;
        height: 22px;
        border-radius: 50px;
        border: 0;
        background-color: #9ca3af;
        cursor: pointer;
    }

    .custom-switch:checked {
        background-color: #22c55e;
    }

    .custom-switch:focus {
        box-shadow: none;
    }

    .submit-btn {
        border-radius: 12px;
        padding: 10px 24px;
        font-size: 16px;
        font-weight: 700;
    }

    @media (max-width: 991.98px) {
        .blog-category-title {
            font-size: 20px;
        }

        .section-label {
            font-size: 18px;
        }

        .form-label-custom {
            font-size: 16px;
        }

        .form-input-custom {
            height: 48px;
            font-size: 16px;
            padding: 10px 14px;
        }

        .switch-label {
            font-size: 16px;
        }

        .submit-btn {
            font-size: 16px;
            padding: 10px 18px;
        }
    }
    .form-control,
    .form-select{
        height:36px;
        font-size:14px;
        padding:4px 10px;
    }
</style>

<h3 class="blog-category-title mb-4">Create Blog Category</h3>

<div class="card blog-category-card shadow-sm" style="max-width:900px; width:100%;">
    <div class="blog-category-header d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <h5 class="section-label mb-0">BLOG CATEGORY DETAILS</h5>
    </div>

    <div class="card-body p-4 p-lg-5">
        <div class="mb-4">
            <label class="form-label form-label-custom">Category Title</label>
            <input type="text"
                   name="category_title"
                   class="form-control form-input-custom"
                   placeholder="Enter Category Title">
        </div>

        <div class="d-flex align-items-center mb-4">
            <label class="me-3 mb-0 switch-label">Is Active:</label>

            <div class="form-check form-switch m-0 p-0">
                <input class="form-check-input custom-switch m-0" type="checkbox" checked>
            </div>
        </div>

        <button class="btn btn-success btn-sm">Submit</button>
    </div>
</div>

@endsection
