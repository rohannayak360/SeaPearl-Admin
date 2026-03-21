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
        <h2>File System Credentials</h2>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card mb-4" style="max-width:900px; width:100;">
        <div class="settings-card-title">FILE SYSTEM DRIVER</div>

            <label class="settings-label">Select File System Driver</label>
            <div class="settings-select-wrap mb-3">
                <select class="settings-select">
                    <option>Local</option>
                    <option>S3</option>
                </select>
                <i class="bi bi-chevron-down settings-select-icon"></i>
            </div>

            <h6 class="settings-label mt-4">Aws S3 File System Credentials:</h6>

            <input type="text" class="settings-input mb-3" placeholder="AWS_ACCESS_KEY_ID">
            <input type="text" class="settings-input mb-3" placeholder="AWS_SECRET_ACCESS_KEY">

            <input type="text" class="settings-input mb-3" value="AWS_DEFAULT_REGION
us-east-1">

            <input type="text" class="settings-input" placeholder="AWS_BUCKET">

            <div class="settings-actions">
                <button class="settings-btn settings-btn-primary">Save</button>
            </div>
    </div>

    <div class="settings-card" style="max-width:900px; width:100;">
        <div class="settings-card-title">CACHE & SESSION DRIVER</div>
            <label class="settings-label">CACHE_DRIVER</label>
            <div class="settings-select-wrap mb-3">
                <select class="settings-select">
                    <option>File</option>
                    <option>Redis</option>
                </select>
                <i class="bi bi-chevron-down settings-select-icon"></i>
            </div>

            <label class="settings-label mt-3">SESSION_DRIVER</label>
            <div class="settings-select-wrap mb-3">
                <select class="settings-select">
                    <option>File</option>
                    <option>Redis</option>
                </select>
                <i class="bi bi-chevron-down settings-select-icon"></i>
            </div>


            <h6 class="settings-label mt-4">
                Redis Configuration: (If you use redis as any of the drivers)
            </h6>

            <input type="text" class="settings-input mb-3" value="REDIS_HOST
127.0.0.1">

            <input type="text" class="settings-input mb-3" placeholder="REDIS_PASSWORD">

            <input type="text" class="settings-input" value="REDIS_PORT
6379">

            <div class="settings-actions">
                <button class="settings-btn settings-btn-primary">Save</button>
            </div>
    </div>

</div>

@endsection
