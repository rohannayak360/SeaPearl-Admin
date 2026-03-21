@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>Edit SMS Template</h1>
        <div class="settings-divider"></div>
    </div>

    <form method="POST">
        @csrf

        <div class="settings-card">
            <div class="settings-card-title">SMS TEMPLATE DETAILS</div>

            @php
            $templates = [
                ['Account Verification','Enter Verification Message'],
                ['Reset Password','Enter Reset Password Message'],
                ['Booking Confirmation','Enter Booking Confirmation Message'],
                ['Booking Cancelled','Enter Booking Cancelled Message'],
                ['Booking Completed','Enter Booking Completed Message'],
            ];
            @endphp

            @foreach($templates as $t)

            <div class="settings-template-row">

                <div>
                    <div class="fw-semibold mb-2">{{ $t[0] }}</div>
                    <div class="settings-shortcodes">
                        Shortcodes <br>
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
                    <div class="settings-label">{{ $t[1] }}</div>
                    <textarea class="settings-textarea" name="sms[]"></textarea>
                </div>

            </div>

            @endforeach

            <div class="settings-actions start">
                <button type="submit" class="settings-btn settings-btn-success">Save</button>
            </div>

        </div>
    </form>
</div>

@endsection
