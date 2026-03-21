@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>Email Templates</h1>
        <div class="settings-divider"></div>
    </div>

    <form method="POST">
    @csrf

    <div class="settings-card">
        <div class="settings-card-title">EMAIL TEMPLATES</div>

        @php
        $templates = [
            'Account Verification',
            'Reset Password',
            'Booking Confirmation',
            'Booking Cancelled',
            'Booking Completed'
        ];
        @endphp

        @foreach($templates as $template)

        <div class="settings-template-row">

            <div>
                <div class="fw-semibold mb-2">{{ $template }}</div>
                <div class="settings-shortcodes">
                    Shortcodes<br>
                    <span>{{ '{customer_name}' }}</span>
                    <span>{{ '{customer_phone}' }}</span>
                    <span>{{ '{customer_email}' }}</span>
                    <span>{{ '{booking_id}' }}</span>
                    <span>{{ '{check_in_date}' }}</span>
                    <span>{{ '{check_out_date}' }}</span>
                    <span>{{ '{room_title}' }}</span>
                </div>
            </div>

            <div>
                <input class="settings-input mb-3" type="text" placeholder="Email Subject">
                <textarea class="settings-textarea" placeholder="Email body"></textarea>
            </div>

        </div>

        @endforeach

        <div class="settings-actions start">
            <button class="settings-btn settings-btn-success">Save All Templates</button>
        </div>

    </div>
    </form>
</div>

@endsection
