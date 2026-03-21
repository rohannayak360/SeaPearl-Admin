@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>Payment Gateway Configure</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-grid">

        <div class="settings-card">
            <div class="settings-card-title">SSLCOMMERZ CREDENTIAL</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-switch-row">
                <span>Is Sandbox</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-field"><label class="settings-label">Sslcz Store Id</label><input class="settings-input" type="text"></div>
            <div class="settings-field"><label class="settings-label">Sslcz store password</label><input class="settings-input" type="text"></div>

            <div class="settings-actions"><button class="settings-btn settings-btn-primary">Save</button></div>
        </div>

        <div class="settings-card">
            <div class="settings-card-title">PAYPAL CREDENTIAL</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-switch-row">
                <span>Is Sandbox</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-field"><label class="settings-label">Paypal Client Id</label><input class="settings-input" type="text"></div>
            <div class="settings-field"><label class="settings-label">Paypal Client Secret</label><input class="settings-input" type="text"></div>

            <div class="settings-actions"><button class="settings-btn settings-btn-primary">Save</button></div>
        </div>

        <div class="settings-card">
            <div class="settings-card-title">FLUTTERWAVE</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-field"><label class="settings-label">Secret Key</label><input class="settings-input" type="text"></div>

            <div class="settings-actions"><button class="settings-btn settings-btn-primary">Save</button></div>
        </div>

        <div class="settings-card">
            <div class="settings-card-title">STRIPE CREDENTIAL</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-field"><label class="settings-label">Stripe Key</label><input class="settings-input" type="text"></div>
            <div class="settings-field"><label class="settings-label">Stripe Secret</label><input class="settings-input" type="text"></div>

            <div class="settings-actions"><button class="settings-btn settings-btn-primary">Save</button></div>
        </div>

        <div class="settings-card">
            <div class="settings-card-title">RAZORPAY</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-field"><label class="settings-label">Key id</label><input class="settings-input" type="text"></div>
            <div class="settings-field"><label class="settings-label">Key secret</label><input class="settings-input" type="text"></div>

            <div class="settings-actions"><button class="settings-btn settings-btn-primary">Save</button></div>
        </div>

        <div class="settings-card">
            <div class="settings-card-title">PAYTR</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch"><input type="checkbox"><span class="settings-slider"></span></label>
            </div>

            <div class="settings-switch-row">
                <span>Is Sandbox</span>
                <label class="settings-switch"><input type="checkbox"><span class="settings-slider"></span></label>
            </div>

            <div class="settings-field"><label class="settings-label">Store Id *</label><input class="settings-input" type="text"></div>
            <div class="settings-field"><label class="settings-label">Merchant secret *</label><input class="settings-input" type="text"></div>
            <div class="settings-field"><label class="settings-label">Merchant salt *</label><input class="settings-input" type="text"></div>

            <div class="settings-actions"><button class="settings-btn settings-btn-primary">Save</button></div>
        </div>

        <div class="settings-card">
            <div class="settings-card-title">OFFLINE PAYMENT</div>

            <div class="settings-switch-row">
                <span>Active</span>
                <label class="settings-switch"><input type="checkbox" checked><span class="settings-slider"></span></label>
            </div>

            <div class="settings-actions"><button class="settings-btn settings-btn-primary">Save</button></div>
        </div>

    </div>
</div>

@endsection
