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
        <h1>Page Settings</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card"  style="max-width:900px; width:100;">
        <div class="settings-card-title">PAGE DETAILS</div>

        <form method="POST" enctype="multipart/form-data">
            @csrf

            <div class="settings-field">
                <label class="settings-label">Select Default Home Page</label>
                <div class="settings-select-wrap">
                    <select class="settings-select">
                        <option>Home</option>
                    </select>
                    <i class="bi bi-chevron-down settings-select-icon"></i>
                </div>
            </div>

            <div class="settings-field">
                <label class="settings-label">Select Default Room Detail Page</label>
                <div class="settings-select-wrap">
                    <select class="settings-select">
                        <option>Room Details</option>
                    </select>
                    <i class="bi bi-chevron-down settings-select-icon"></i>
                </div>
            </div>

            <div class="settings-field">
                <label class="settings-label">Select Terms & Conditions Page</label>
                <div class="settings-select-wrap">
                    <select class="settings-select">
                        <option>Terms & Conditions</option>
                    </select>
                    <i class="bi bi-chevron-down settings-select-icon"></i>
                </div>
            </div>

            <div class="settings-field">
                <label class="settings-label">Breadcrumb Image</label>
                <label class="settings-upload">
                    <input type="file" name="breadcrumb_image">
                    <span>click here to select a file</span>
                </label>
            </div>

            <div class="settings-switch-row">
                <span>Show Breadcrumb:</span>
                <label class="settings-switch">
                    <input type="checkbox" checked>
                    <span class="settings-slider"></span>
                </label>
            </div>

            <div class="settings-field">
                <label class="settings-label">Authentication Background Image (972 x 1000 pixels)</label>
                <label class="settings-upload">
                    <input type="file" name="auth_bg">
                    <span>click here to select a file</span>
                </label>
            </div>

            <div class="settings-actions start">
                <button class="settings-btn settings-btn-success">Update</button>
            </div>

        </form>
    </div>
</div>

@endsection
