@extends('layouts.admin')

@section('content')
<style>
    .form-control{
        padding:4px 10px;
        font-size:14px;
        height:34px;
    }

    .field-with-indicator {
        position: relative;
    }

    .field-with-indicator .form-control,
    .field-with-indicator .form-select {
        padding-right: 36px;
    }

    .field-with-indicator::after {
        content: "";
        position: absolute;
        top: 50%;
        right: 14px;
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-top: 6px solid #6c757d;
        transform: translateY(-30%);
        pointer-events: none;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Create Pricing Rule</h3>

    <a href="{{ route('pricing.rules.index') }}" class="btn btn-secondary">
        Back
    </a>
</div>

<div class="card shadow-sm border-0" style="max-width:900px; width:100%">
    <div class="card-body">

        <form id="demoForm">

            <!-- Rule Details -->
            <h5 class="mb-3">Rule Details</h5>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Rule Name</label>
                    <input type="text" class="form-control" placeholder="Enter rule name">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Priority (Higher runs first)</label>
                    <input type="number" class="form-control" placeholder="Enter priority">
                </div>

                <div class="col-md-12 mt-3">
                    <label class="form-label">Description (Optional)</label>
                    <textarea class="form-control" rows="3" placeholder="Enter description"></textarea>
                </div>
                
            </div>

            <!-- Configuration -->
            <h5 class="mb-3">Configuration</h5>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Rule Type</label>
                    <div class="field-with-indicator">
                        <select class="form-select">
                            <option>Seasonal</option>
                            <option>Occupancy</option>
                            <option>Advance Booking</option>
                            <option>Day of Week</option>
                            <option>Length of Stay</option>
                            <option>Special Event</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                <label class="form-label">
                    Priority 
                    <small class="text-muted">(Higher runs first)</small>
                </label>

                <input type="number" 
                    class="form-control" 
                    placeholder="Enter Priority">

            </div>
            </div>
            


            <!-- Condition Settings -->
            <h5 class="mb-3">Condition Settings</h5>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Start Date</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control">
                </div>

                <!-- Hidden Blocks -->
                <div class="condition-block d-none" id="occupancyBlock">
                    <label class="form-label">Minimum Occupancy</label>
                    <input type="number" class="form-control" placeholder="Enter occupancy">
                </div>

                <div class="condition-block d-none" id="advanceBlock">
                    <label class="form-label">Days Before Check-in</label>
                    <input type="number" class="form-control" placeholder="Enter days">
                </div>
            </div>

            <!-- Price Adjustment -->
            <h5 class="mb-3">Price Adjustment</h5>
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">Effect</label>
                    <div class="field-with-indicator">
                        <select class="form-select">
                            <option>Increase</option>
                            <option>Decrease</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Type</label>
                    <div class="field-with-indicator">
                        <select class="form-select">
                            <option>Fixed Amount</option>
                            <option>Percentage</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Value</label>
                    <div class="field-with-indicator">
                        <input type="text" class="form-control" placeholder="Enter value">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success">
                Create Rule
            </button>

        </form>

    </div>
</div>

@endsection

@section('scripts')
<script>
document.getElementById("demoForm").addEventListener("submit", function(e){
    e.preventDefault();
    alert("This action is disabled for demo mode.");
});
</script>
@endsection
