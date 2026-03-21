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
        <h2 class="fw-bold">Create Bed Type</h2>
    </div>

    <div class="card border-0 shadow-sm"  style="max-width:700px; width:100%;">
        <div class="card-body">

            <!-- HEADER -->
            <div class="mb-4">
                <h6 class="fw-semibold mb-0">BED TYPE DETAILS</h6>
            </div>

            <!-- FORM -->
            <form method="POST" action="#">
                @csrf

                <!-- BED TYPE TITLE -->
                <div class="mb-4">
                    <label class="form-label fw-medium">Bed Type</label>
                    <input type="text" name="bedtype" class="form-control"
                        placeholder="Enter Bed Type">
                </div>

                <!-- SUBMIT -->
                <button class="btn btn-success btn-sm px-3">
                    Submit
                </button>

            </form>

        </div>
    </div>

</div>

@endsection
