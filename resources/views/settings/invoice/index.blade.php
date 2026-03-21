@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h2>Invoice Settings</h2>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card" style="max-width:900px; width:100;">
        <div class="settings-card-title">INVOICE DETAILS</div>
            <div class="settings-alert">
                Please upload a PNG image for the invoice logo. Thank you!
            </div>

            <label class="settings-label">Invoice Logo</label>

            <label for="invoiceLogo" class="settings-upload">
                <span>
                    @if(isset($invoice_logo))
                        {{ $invoice_logo }}
                    @else
                        click here to select a file
                    @endif
                </span>
            </label>

            <input type="file"
                   id="invoiceLogo"
                   name="invoice_logo"
                   accept="image/png"
                   class="d-none">

            <div class="row mt-4">

                <div class="col-md-6">
                    <label class="settings-label">Footer Address</label>
                    <input type="text"
                           class="settings-input"
                           placeholder="123 Hotel Lane, City, Country">
                </div>

                <div class="col-md-6">
                    <label class="settings-label">Footer Contact</label>
                    <input type="text"
                           class="settings-input"
                           placeholder="(123) 456-7890 | email@example.com">
                </div>

            </div>

            <div class="settings-actions start">
                <button class="settings-btn settings-btn-success">
                    Update
                </button>
            </div>
    </div>
</div>

@endsection
