@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h2>Taxes</h2>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card" style="max-width:900px; width:100;">
        <div class="settings-card-title">TAX SETTINGS</div>

        <div class="settings-form-grid">
            <div class="settings-field">
                <label class="settings-label">Tax Name</label>
                <input type="text" class="settings-input" placeholder="VAT">
            </div>

            <div class="settings-field">
                <label class="settings-label">Tax Rate (%)</label>
                <input type="text" class="settings-input" placeholder="15">
            </div>
        </div>

        <div class="settings-switch-row">
            <span>Active</span>
            <label class="settings-switch">
                <input type="checkbox" checked>
                <span class="settings-slider"></span>
            </label>
        </div>

        <div class="settings-actions start">
            <button class="settings-btn settings-btn-success">Save</button>
        </div>
    </div>
</div>

@endsection
