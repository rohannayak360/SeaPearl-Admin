@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>Edit Authentication Settings</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card" style="max-width:820px;">
        <div class="settings-card-title">AUTHENTICATION SETTINGS DETAILS</div>

        <form method="POST">
            @csrf

            <div class="settings-field">
                <label class="settings-label">Authentication Verification Method:</label>

                <label class="d-flex align-items-center gap-2 mb-2">
                    <input type="radio" name="verification" checked>
                    <span>Email</span>
                </label>

                <label class="d-flex align-items-center gap-2">
                    <input type="radio" name="verification">
                    <span>Phone Number</span>
                </label>
            </div>

            <div class="settings-switch-row mb-4">
                <span>Is Account Verification Required:</span>

                <label class="settings-switch">
                    <input type="checkbox">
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
