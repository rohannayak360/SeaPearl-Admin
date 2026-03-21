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
        <h1>Currency Settings</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card" style="max-width:900px;">
        <div class="settings-card-title">CURRENCY DETAILS</div>

        <form>
            <div class="settings-form-grid">

                <div class="settings-field">
                    <label class="settings-label">Currency Name</label>
                    <input class="settings-input" type="text" value="Indian Rupee">
                </div>

                <div class="settings-field">
                    <label class="settings-label">Currency Code</label>
                    <input class="settings-input" type="text" value="INR">
                </div>

                <div class="settings-field">
                    <label class="settings-label">Currency Symbol</label>
                    <input class="settings-input" type="text" value="&#8377;">
                </div>

                <div class="settings-field">
                    <label class="settings-label">Currency Position</label>
                    <div class="settings-select-wrap">
                        <select class="settings-select">
                            <option>Left With Space</option>
                        </select>
                        <i class="bi bi-chevron-down settings-select-icon"></i>
                    </div>
                </div>

                <div class="settings-field">
                    <label class="settings-label">Decimal Separator</label>
                    <div class="settings-select-wrap">
                        <select class="settings-select">
                            <option>1,23,456.70</option>
                        </select>
                        <i class="bi bi-chevron-down settings-select-icon"></i>
                    </div>
                </div>

                <div class="settings-field">
                    <label class="settings-label">No of decimals</label>
                    <div class="settings-select-wrap">
                        <select class="settings-select">
                            <option>123.45</option>
                        </select>
                        <i class="bi bi-chevron-down settings-select-icon"></i>
                    </div>
                </div>

            </div>

            <div class="settings-actions start">
                <button class="settings-btn settings-btn-success">Update</button>
            </div>

        </form>
    </div>
</div>

@endsection
