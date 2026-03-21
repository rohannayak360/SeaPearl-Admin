@extends('layouts.admin')

@section('content')

<h3 class="fw-bold mb-4">Edit Tag</h3>

<div class="card shadow-sm border-0" style="max-width:900px; width:100%;">
    <div class="card-body">

        <div class="mb-4">
            <label class="form-label">Tag Name</label>
            <input type="text"
                   class="form-control"
                   value="Spa">
        </div>

        <button class="btn btn-success px-4">
            Update
        </button>

    </div>
</div>

@endsection
