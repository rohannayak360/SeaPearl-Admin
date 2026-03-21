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
                <span class="ref-step-dot"><i class="bi bi-door-open"></i></span>
                <span>Room & Dates</span>
            </div>
            <span class="ref-step-line"></span>
            <div class="ref-step">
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
                    <div class="ref-card-title"><i class="bi bi-door-open"></i> SELECT ROOM</div>
                    <div class="ref-card-body">
                        <input class="ref-search" type="text" placeholder="Search rooms by name...">

                        @php
                            $rooms = [
                                ['name'=>'Deluxe Rooms','price'=>250,'type'=>'Single • Double Bed','adults'=>4,'children'=>2,'available'=>2],
                                ['name'=>'Sunrise Villa','price'=>400,'type'=>'Double • Triple Bed','adults'=>6,'children'=>3,'available'=>4],
                                ['name'=>'Sea View','price'=>300,'type'=>'Single • Triple Bed','adults'=>6,'children'=>3,'available'=>3],
                                ['name'=>'Superior Room','price'=>650,'type'=>'Double • Triple Bed','adults'=>10,'children'=>5,'available'=>7],
                                ['name'=>'Accessible Room','price'=>550,'type'=>'Double • Triple Bed','adults'=>7,'children'=>2,'available'=>5],
                                ['name'=>'Signature Room','price'=>1050,'type'=>'Double • Triple Bed','adults'=>10,'children'=>5,'available'=>5],
                                ['name'=>'Corporate Center','price'=>1500,'type'=>'Single • Free Wi-Fi','adults'=>300,'children'=>0,'available'=>1],
                                ['name'=>'Party Center','price'=>1000,'type'=>'Double • Free Wi-Fi','adults'=>200,'children'=>0,'available'=>1],
                                ['name'=>'Luxury Villa','price'=>350,'type'=>'Double • Triple Bed','adults'=>4,'children'=>2,'available'=>3],
                                ['name'=>'Eco-Friendly','price'=>250,'type'=>'Single • Single Bed','adults'=>3,'children'=>1,'available'=>2],
                            ];
                        @endphp

                        <div class="row g-3" id="roomGrid">
                            @foreach($rooms as $room)
                                <div class="col-md-6">
                                    <button type="button" class="ref-room" data-room-name="{{ $room['name'] }}" data-price="{{ $room['price'] }}">
                                        <div class="ref-room-top">
                                            <h4>{{ $room['name'] }}</h4>
                                            <div class="ref-price">$ {{ number_format($room['price'],2) }}<span>per night</span></div>
                                        </div>
                                        <div class="ref-type">{{ $room['type'] }}</div>
                                        <div class="ref-meta">
                                            <span><i class="bi bi-person-fill"></i> {{ $room['adults'] }} Adults</span>
                                            <span><i class="bi bi-emoji-smile-fill"></i> {{ $room['children'] }} Children</span>
                                            <span><i class="bi bi-signpost-2-fill"></i> {{ $room['available'] }} Available</span>
                                        </div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="ref-card mb-4">
                    <div class="ref-card-title"><i class="bi bi-calendar-event"></i> DATES & OCCUPANCY</div>
                    <div class="ref-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Check-in Date *</label>
                                <input id="checkInDate" type="text" class="form-control" placeholder="dd-mm-yy" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Check-out Date *</label>
                                <input id="checkOutDate" type="text" class="form-control" placeholder="dd-mm-yy" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Number of Rooms *</label>
                                <input id="roomCount" type="number" class="form-control" min="1" value="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Adults *</label>
                                <input type="number" class="form-control" min="1" value="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Children</label>
                                <input type="number" class="form-control" min="0" value="0">
                            </div>
                        </div>
                    </div>
                </section>

                <section class="ref-card">
                    <div class="ref-card-title">EXTRA SERVICES FOR <span id="serviceRoomName">SELECTED ROOM</span> (OPTIONAL)</div>
                    <div class="ref-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ref-service"><input class="ref-service-input" type="checkbox" data-name="Room Clean" data-price="20"><span>Room Clean<small>Per Night</small></span><strong>$ 20.00</strong></label>
                            </div>
                            <div class="col-md-6">
                                <label class="ref-service"><input class="ref-service-input" type="checkbox" data-name="Wellness & Spa" data-price="10"><span>Wellness & Spa<small>Per Person</small></span><strong>$ 10.00</strong></label>
                            </div>
                            <div class="col-md-6">
                                <label class="ref-service"><input class="ref-service-input" type="checkbox" data-name="Massage" data-price="15"><span>Massage<small>Per Person</small></span><strong>$ 15.00</strong></label>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-4 booking-main-right">
                <aside class="ref-card ref-summary">
                    <div class="ref-card-title">BOOKING SUMMARY</div>
                    <div class="ref-card-body">
                        <h3 id="sumRoom">Select a room</h3>
                        <p id="sumNights">5 night(s) × 1 room(s)</p>
                        <p id="sumDates">Select check-in and check-out</p>
                        <hr>
                        <div class="sum-row"><span>Room Cost:</span><strong id="sumRoomCost">$ 0.00</strong></div>
                        <div class="sum-row"><span>Tax & Fees:</span><strong id="sumTaxFees">$ 0.00</strong></div>
                        <div class="sum-tax-lines">
                            <div><span>(10%)</span><strong id="sumTax10">$ 0.00</strong></div>
                            <div><span>(5%)</span><strong id="sumTax5">$ 0.00</strong></div>
                        </div>
                        <hr>
                        <div class="sum-total"><span>Total Amount:</span><strong id="sumTotal">$ 0.00</strong></div>
                        <a id="continueBtn" href="{{ route('booking.create.guest') }}" class="ref-continue disabled-link d-none">Continue to Guest Details</a>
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
    const roomButtons = document.querySelectorAll('.ref-room');
    const extras = document.querySelectorAll('.ref-service-input');
    const roomCountInput = document.getElementById('roomCount');
    const checkInDate = document.getElementById('checkInDate');
    const checkOutDate = document.getElementById('checkOutDate');
    const continueBtn = document.getElementById('continueBtn');

    const sumRoom = document.getElementById('sumRoom');
    const sumNights = document.getElementById('sumNights');
    const sumDates = document.getElementById('sumDates');
    const sumRoomCost = document.getElementById('sumRoomCost');
    const sumTaxFees = document.getElementById('sumTaxFees');
    const sumTax10 = document.getElementById('sumTax10');
    const sumTax5 = document.getElementById('sumTax5');
    const sumTotal = document.getElementById('sumTotal');
    const serviceRoomName = document.getElementById('serviceRoomName');

    let selectedRoom = null;
    let nights = 5;

    function money(v) { return '$ ' + Number(v).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}); }

    function formatDateText(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        return d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function recalcNights() {
        if (checkInDate.value && checkOutDate.value) {
            const start = new Date(checkInDate.value + 'T00:00:00');
            const end = new Date(checkOutDate.value + 'T00:00:00');
            const diff = Math.ceil((end - start) / 86400000);
            nights = diff > 0 ? diff : 1;
        } else {
            nights = 5;
        }
    }

    function updateSummary() {
        recalcNights();
        const roomCount = Math.max(1, Number(roomCountInput.value || 1));
        const roomPrice = selectedRoom ? Number(selectedRoom.price) : 0;
        let extraTotal = 0;

        extras.forEach(function (e) {
            if (e.checked) extraTotal += Number(e.getAttribute('data-price'));
        });

        const roomCost = roomPrice * nights * roomCount;
        const subtotal = roomCost + extraTotal;
        const tax10 = subtotal * 0.10;
        const tax5 = subtotal * 0.05;
        const total = subtotal + tax10 + tax5;

        sumRoom.textContent = selectedRoom ? selectedRoom.name : 'Select a room';
        serviceRoomName.textContent = selectedRoom ? selectedRoom.name.toUpperCase() : 'SELECTED ROOM';
        sumNights.textContent = nights + ' night(s) × ' + roomCount + ' room(s)';

        if (checkInDate.value && checkOutDate.value) {
            sumDates.textContent = formatDateText(checkInDate.value) + ' - ' + formatDateText(checkOutDate.value);
        } else {
            sumDates.textContent = 'Select check-in and check-out';
        }

        sumRoomCost.textContent = money(roomCost);
        sumTaxFees.textContent = money(tax10 + tax5);
        sumTax10.textContent = money(tax10);
        sumTax5.textContent = money(tax5);
        sumTotal.textContent = money(total);

        const hasDates = Boolean(checkInDate.value && checkOutDate.value);
        const isReady = Boolean(selectedRoom && hasDates);

        if (isReady) {
            continueBtn.classList.remove('d-none');
            continueBtn.classList.remove('disabled-link');
        } else {
            continueBtn.classList.add('d-none');
            continueBtn.classList.add('disabled-link');
        }
    }

    roomButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            roomButtons.forEach(function (b) { b.classList.remove('selected'); });
            btn.classList.add('selected');
            selectedRoom = { name: btn.getAttribute('data-room-name'), price: btn.getAttribute('data-price') };
            updateSummary();
        });
    });

    [roomCountInput, checkInDate, checkOutDate].forEach(function (el) {
        el.addEventListener('input', updateSummary);
        el.addEventListener('change', updateSummary);
    });

    extras.forEach(function (e) { e.addEventListener('change', updateSummary); });

    continueBtn.addEventListener('click', function (e) {
        if (continueBtn.classList.contains('disabled-link')) e.preventDefault();
    });

    updateSummary();
});
</script>
@endsection
