@extends('layouts.admin')

@section('content')
<div class="booking-ref-page">
    <div class="booking-ref-wrap">
        <div class="booking-ref-head">
            <h1>New Booking</h1>
            <p>Create a new booking for guests</p>
            <a href="{{ route('booking.all') }}" class="booking-ref-back"><i class="bi bi-arrow-left"></i> Back to Bookings</a>
        </div>

        <div class="booking-ref-steps">
            <div class="ref-step active">
                <span class="ref-step-dot"><i class="bi bi-check-circle"></i></span>
                <span>Room & Dates</span>
            </div>
            <span class="ref-step-line active"></span>
            <div class="ref-step active">
                <span class="ref-step-dot"><i class="bi bi-check-circle"></i></span>
                <span>Guest Details</span>
            </div>
            <span class="ref-step-line active"></span>
            <div class="ref-step active">
                <span class="ref-step-dot"><i class="bi bi-credit-card"></i></span>
                <span>Payment & Confirm</span>
            </div>
        </div>

        <div class="row g-4 booking-main-grid">
            <div class="col-lg-8 booking-main-left">
                <section class="ref-card mb-4">
                    <div class="ref-card-title"><i class="bi bi-credit-card"></i> PAYMENT DETAILS</div>
                    <div class="ref-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Payment Method *</label>
                                <select class="form-select">
                                    <option selected>Cash</option>
                                    <option>Card</option>
                                    <option>Bank Transfer</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Status *</label>
                                <select class="form-select">
                                    <option selected>Paid</option>
                                    <option>Unpaid</option>
                                    <option>Partial</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Booking Status *</label>
                                <select class="form-select">
                                    <option selected>Confirmed</option>
                                    <option>Pending</option>
                                    <option>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Coupon Code (Optional)</label>
                                <input type="text" class="form-control" placeholder="Enter coupon code">
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-4 booking-main-right">
                <aside class="ref-card ref-summary">
                    <div class="ref-card-title">BOOKING SUMMARY</div>
                    <div class="ref-card-body">
                        <h3>Sunrise Villa</h3>
                        <p>11 night(s) x 1 room(s)</p>
                        <p>Feb 27 - Mar 10, 2026</p>
                        <hr>
                        <div class="sum-row"><span>Room Cost:</span><strong>$ 4,400.00</strong></div>
                        <div class="sum-row"><span>Extra Services:</span><strong>$ 20.00</strong></div>
                        <div class="sum-row"><span>Tax & Fees:</span><strong>$ 660.00</strong></div>
                        <div class="sum-tax-lines">
                            <div><span>(10%)</span><strong>$ 440.00</strong></div>
                            <div><span>(5%)</span><strong>$ 220.00</strong></div>
                        </div>
                        <hr>
                        <div class="sum-total"><span>Total Amount:</span><strong>$ 5,080.00</strong></div>
                        <a href="{{ route('booking.create.guest') }}" class="ref-continue ref-continue-muted">Previous Step</a>
                        <a href="#" class="ref-continue ref-continue-success"><i class="bi bi-credit-card-2-front"></i> Confirm Booking</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
@endsection
