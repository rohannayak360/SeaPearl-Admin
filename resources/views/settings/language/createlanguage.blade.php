@extends('layouts.admin')

@section('content')

<style>
    .settings-select-wrap {
        position: relative;
    }

    .settings-select-wrap .settings-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 42px;
    }

    .settings-select-wrap .settings-select-icon {
        position: absolute;
        top: 50%;
        right: 16px;
        transform: translateY(-50%);
        color: #6b7280;
        font-size: 12px;
        pointer-events: none;
    }
</style>

<div class="settings-page">
<div class="settings-header">
    <h2>Create Language</h2>
    <div class="settings-divider"></div>
</div>

<div class="settings-card" style="max-width:900px; width:100;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="settings-card-title mb-0 pb-0 border-0">LANGUAGE DETAILS</div>
        </div>

        <form method="POST" action="#">
            @csrf

            <div class="mb-4">
                <label class="settings-label">Language Name</label>

                <input type="text"
                       name="name"
                       class="settings-input"
                       placeholder="Enter Language Name">
            </div>

            <div class="mb-4">
                <label class="settings-label">
                    Language Code
                </label>

                <input type="text"
                       name="code"
                       class="settings-input"
                       placeholder="Example: en, bn, ar">
            </div>

            <div class="mb-4">
                <label class="settings-label">Direction</label>

                <div class="settings-select-wrap">
                    <select name="direction" class="settings-select">
                        <option value="">Select direction</option>
                        <option value="ltr">Left To Right (LTR)</option>
                        <option value="rtl">Right To Left (RTL)</option>
                    </select>
                    <i class="bi bi-chevron-down settings-select-icon"></i>
                </div>
            </div>

            <div class="settings-switch-row mb-4">
                <label class="settings-label mb-0">Is Default:</label>

                <label class="settings-switch">
                    <input type="checkbox" name="default" value="1">
                    <span class="settings-slider"></span>
                </label>
            </div>

            <div class="settings-actions start">
                <button class="settings-btn settings-btn-success">Submit</button>
            </div>

        </form>
</div>

</div>

@endsection
