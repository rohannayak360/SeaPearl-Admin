@extends('layouts.admin')

@section('content')
<style>
.card { max-width: 720px }
    .card-body { padding: 18px 22px }

    .section-title {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280
    }

    .form-label {
        font-size: 13px;
        margin-bottom: 6px
    }

    .form-control {
        background: #eef1f5;
        border: none;
        height: 38px;
        font-size: 14px
    }

    .form-control:focus {
        background: #eef1f5;
        box-shadow: none
    }

    .btn-submit {
        background: #22c55e;
        border: none;
        padding: 6px 20px;
        font-size: 14px
    }

    .btn-submit:hover { background: #16a34a }
</style>

<h2 class="fw-bold mb-4">Edit Room Category</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="section-title">CATEGORY DETAILS</div>
        </div>

        <form>

            <!-- NAME -->
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" id="nameInput" class="form-control">
            </div>

            <!-- STATUS -->
            <div class="mb-4">
                <label class="form-label">Status</label>
                <select class="form-control">
                    <option value="1" {{ $category['status'] ? 'selected' : '' }}>Enable</option>
                    <option value="0" {{ !$category['status'] ? 'selected' : '' }}>Disable</option>
                </select>
            </div>

            <button class="btn btn-submit text-white">Submit</button>

        </form>
    </div>
</div>

<script id="categoryDataJson" type="application/json">
@json($category)
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const categoryData = JSON.parse(document.getElementById('categoryDataJson').textContent);
    const input = document.getElementById('nameInput');

    input.value = typeof categoryData.name === 'object'
        ? (categoryData.name.en || Object.values(categoryData.name)[0] || '')
        : (categoryData.name || '');

});
</script>

@endsection


