@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>SMTP Settings</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card" style="max-width:760px;">
        <div class="settings-card-title">SMTP DETAILS</div>

            <form method="POST" action="#">
                @csrf

                <div class="settings-field">
                    <label class="settings-label">MAIL HOST</label>
                    <input class="settings-input" type="text" value="sandbox.smtp.mailtrap.io">
                </div>

                <div class="settings-field">
                    <label class="settings-label">MAIL PORT</label>
                    <input class="settings-input" type="text" value="587">
                </div>

                <div class="settings-field">
                    <label class="settings-label">MAIL USERNAME</label>
                    <input class="settings-input" type="text" value="cb9730264988b7">
                </div>

                <div class="settings-field">
                    <label class="settings-label">MAIL PASSWORD</label>
                    <input class="settings-input" type="text" value="236914cb09770c">
                </div>

                <div class="settings-field">
                    <label class="settings-label">MAIL ENCRYPTION</label>
                    <input class="settings-input" type="text" value="tls">
                </div>

                <div class="settings-field">
                    <label class="settings-label">MAIL FROM ADDRESS</label>
                    <input class="settings-input" type="text" value="mahadicreation@gmail.com">
                </div>

                <div class="settings-actions start">
                    <button class="settings-btn settings-btn-success">Update</button>
                </div>

            </form>
    </div>
</div>

@endsection
