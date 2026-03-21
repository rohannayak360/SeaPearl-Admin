@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>SMS Gateway Configure</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-grid">

        <div class="settings-card">
            <div class="settings-card-title">VATANSMS CREDENTIAL</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch">
                    <input type="checkbox">
                    <span class="settings-slider"></span>
                </label>
            </div>

            <input class="settings-input mb-3" type="text" placeholder="Vatansms Api ID">
            <input class="settings-input mb-3" type="text" placeholder="Vatansms Api Key">
            <input class="settings-input mb-3" type="text" placeholder="Vatansms Sender">

            <select class="settings-select">
                <option>Select Vatansms Message Type</option>
            </select>

            <div class="settings-actions">
                <button class="settings-btn settings-btn-primary">Save</button>
            </div>
        </div>

        <div class="settings-card">
            <div class="settings-card-title">TWILIO CREDENTIAL</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch">
                    <input type="checkbox">
                    <span class="settings-slider"></span>
                </label>
            </div>

            <input class="settings-input mb-3" type="text" placeholder="Twilio Account SID">
            <input class="settings-input mb-3" type="text" placeholder="Twilio Auth Token">
            <input class="settings-input mb-3" type="text" placeholder="Twilio Number">

            <div class="settings-actions">
                <button class="settings-btn settings-btn-primary">Save</button>
            </div>
        </div>

    </div>
</div>

@endsection
