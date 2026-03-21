@extends('layouts.admin')

@section('content')
<div class="booking-ref-page">
    <div class="booking-ref-wrap">
        <div class="booking-ref-head">
            <h1>New Booking</h1>
            <p>Create a new booking for guests</p>
            <a href="{{ route('booking.create') }}" class="booking-ref-back"><i class="bi bi-arrow-left"></i> Back to Bookings</a>
        </div>

        <div class="booking-ref-steps">
            <div class="ref-step active">
                <span class="ref-step-dot"><i class="bi bi-check-circle"></i></span>
                <span>Room & Dates</span>
            </div>
            <span class="ref-step-line active"></span>
            <div class="ref-step active">
                <span class="ref-step-dot"><i class="bi bi-people"></i></span>
                <span>Guest Details</span>
            </div>
            <span class="ref-step-line"></span>
            <div class="ref-step">
                <span class="ref-step-dot"><i class="bi bi-credit-card"></i></span>
                <span>Payment & Confirm</span>
            </div>
        </div>

        <div class="row g-4 booking-main-grid">
            <div class="col-lg-8 booking-main-left">
                <section class="ref-card mb-4">
                    <div class="ref-card-title"><i class="bi bi-people"></i> GUEST INFORMATION</div>
                    <div class="ref-card-body">
                        <div class="guest-select-box mb-3">
                            <h5>Select Registered User (Optional)</h5>
                            <select id="registeredUserSelect" class="form-select">
                                <option value="" selected>Enter details manually or select a user</option>
                                <option value="john_doe">John Doe</option>
                                <option value="emma_smith">Emma Smith</option>
                            </select>
                            <p>Selecting a user will auto-fill the guest information below</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input id="guestName" type="text" class="form-control" placeholder="Enter guest name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address *</label>
                                <input id="guestEmail" type="email" class="form-control" placeholder="guest@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number *</label>
                                <input id="guestPhone" type="text" class="form-control" placeholder="+1 234 567 8900">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input id="guestCountry" type="text" class="form-control" placeholder="Country">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea id="guestAddress" class="form-control" rows="4" placeholder="Enter complete address"></textarea>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-4 booking-main-right">
                <aside class="ref-card ref-summary">
                    <div class="ref-card-title">BOOKING SUMMARY</div>
                    <div class="ref-card-body">
                        <h3>Eco-Friendly</h3>
                        <p>7 night(s) × 1 room(s)</p>
                        <p>Feb 27 - Mar 6, 2026</p>
                        <hr>
                        <div class="sum-row"><span>Room Cost:</span><strong>$ 1,750.00</strong></div>
                        <div class="sum-row"><span>Tax & Fees:</span><strong>$ 262.50</strong></div>
                        <div class="sum-tax-lines">
                            <div><span>(10%)</span><strong>$ 175.00</strong></div>
                            <div><span>(5%)</span><strong>$ 87.50</strong></div>
                        </div>
                        <hr>
                        <div class="sum-total"><span>Total Amount:</span><strong>$ 2,012.50</strong></div>

                        <a href="{{ route('booking.create') }}" class="ref-continue ref-continue-muted">Previous Step</a>
                        <a id="continuePaymentBtn" href="{{ route('booking.create.payment') }}" class="ref-continue disabled-link">Continue to Payment</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const userSelect = document.getElementById('registeredUserSelect');
    const nameField = document.getElementById('guestName');
    const emailField = document.getElementById('guestEmail');
    const phoneField = document.getElementById('guestPhone');
    const countryField = document.getElementById('guestCountry');
    const addressField = document.getElementById('guestAddress');
    const nextBtn = document.getElementById('continuePaymentBtn');

    const users = {
        john_doe: {
            name: 'John Doe',
            email: 'john.doe@example.com',
            phone: '+1 415 555 0110',
            country: 'United States',
            address: '221 Market Street, San Francisco, CA'
        },
        emma_smith: {
            name: 'Emma Smith',
            email: 'emma.smith@example.com',
            phone: '+1 212 555 0199',
            country: 'United States',
            address: '45 Madison Ave, New York, NY'
        }
    };

    function fillUser(userKey) {
        if (!userKey || !users[userKey]) {
            return;
        }
        const user = users[userKey];
        nameField.value = user.name;
        emailField.value = user.email;
        phoneField.value = user.phone;
        countryField.value = user.country;
        addressField.value = user.address;
    }

    function checkReady() {
        const ok = nameField.value.trim() && emailField.value.trim() && phoneField.value.trim();
        if (ok) {
            nextBtn.classList.remove('disabled-link');
        } else {
            nextBtn.classList.add('disabled-link');
        }
    }

    [nameField, emailField, phoneField].forEach(function (el) {
        el.addEventListener('input', checkReady);
    });

    userSelect.addEventListener('change', function () {
        fillUser(userSelect.value);
        checkReady();
    });

    nextBtn.addEventListener('click', function (e) {
        if (nextBtn.classList.contains('disabled-link')) {
            e.preventDefault();
        }
    });

    checkReady();
});
</script>
@endsection
