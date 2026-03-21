@extends('layouts.admin')

@section('content')
<style>
    .form-control,
    .form-select{
        height:36px;
        font-size:14px;
        padding:4px 10px;
    }
</style>

<h3 class="fw-bold mb-4">Create Tag</h3>

<div class="card shadow-sm border-0" style="max-width: 900px; width:100%;">
    <div class="card-body">

        <div class="mb-4">
            <label class="form-label">Tag Name</label>
            <input type="text"
                   class="form-control"
                   placeholder="Enter Tag Name">
        </div>

        <button class="btn btn-success px-3 py-1">
            Submit
        </button>

    </div>
</div>

@endsection
