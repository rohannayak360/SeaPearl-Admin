@extends('layouts.admin')
@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h2>Social Media Login Configure</h2>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card mb-4" style="max-width:900px; width:100;">
        <div class="settings-card-title">GOOGLE LOGIN CREDENTIAL</div>

            <div class="settings-switch-row mb-4">
                <label class="settings-label mb-0">Active</label>
                <label class="settings-switch">
                    <input type="checkbox" checked>
                    <span class="settings-slider"></span>
                </label>
            </div>

            <div class="settings-field">
                <label class="settings-label">Client ID *</label>
                <input type="text" class="settings-input" placeholder="Enter Client ID">
            </div>

            <div class="settings-field">
                <label class="settings-label">Client Secret *</label>
                <input type="text" class="settings-input" placeholder="Enter Client Secret">
            </div>

            <div class="settings-field">
                <label class="settings-label">Google Callback URL:</label>
                <div class="text-danger">
                    https://seapearl-laravel.laralink.com/auth/google/callback
                </div>
            </div>

            <div class="settings-actions">
                <button class="settings-btn settings-btn-primary">Save</button>
            </div>
    </div>

    <div class="settings-card" style="max-width:900px; width:100;">
        <div class="settings-card-title">FACEBOOK LOGIN CREDENTIAL</div>

            <div class="settings-switch-row mb-4">
                <label class="settings-label mb-0">Active</label>
                <label class="settings-switch">
                    <input type="checkbox" checked>
                    <span class="settings-slider"></span>
                </label>
            </div>

            <div class="settings-field">
                <label class="settings-label">App ID *</label>
                <input type="text" class="settings-input" placeholder="Enter App ID">
            </div>

            <div class="settings-field">
                <label class="settings-label">App Secret *</label>
                <input type="text" class="settings-input" placeholder="Enter App Secret">
            </div>

            <div class="settings-field">
                <label class="settings-label">Facebook Callback URL:</label>
                <div class="text-danger">
                    https://seapearl-laravel.laralink.com/auth/facebook/callback
                </div>
            </div>

            <div class="settings-actions">
                <button class="settings-btn settings-btn-primary">Save</button>
            </div>
    </div>
</div>

@endsection
