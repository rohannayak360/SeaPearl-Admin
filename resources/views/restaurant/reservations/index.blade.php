@extends('layouts.admin')

@section('title', 'Reservations')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
@php
    $reservationsCollection = collect([
        (object) ['id' => 1, 'title' => 'Mr', 'first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john@example.com', 'phone' => '+351 912 345 678', 'date' => now()->addDay()->toDateString(), 'time' => '19:30', 'guests' => 2, 'area' => 'Dining Room', 'comments' => 'Window seat if possible', 'status' => 'pending', 'created_at' => now()->subHours(5)],
        (object) ['id' => 2, 'title' => 'Ms', 'first_name' => 'Emma', 'last_name' => 'Stone', 'email' => 'emma@example.com', 'phone' => '+351 910 111 222', 'date' => now()->toDateString(), 'time' => '20:00', 'guests' => 4, 'area' => 'Terrace', 'comments' => null, 'status' => 'confirmed', 'created_at' => now()->subHours(2)],
        (object) ['id' => 3, 'title' => 'Mx', 'first_name' => 'Alex', 'last_name' => 'Ray', 'email' => 'alex@example.com', 'phone' => '+351 915 111 999', 'date' => now()->addDays(2)->toDateString(), 'time' => '18:15', 'guests' => 3, 'area' => 'Private Room', 'comments' => 'Birthday setup', 'status' => 'cancelled', 'created_at' => now()->subDay()],
    ]);
    $activeStatus = request('status', 'all');
    $filteredReservations = $activeStatus === 'all'
        ? $reservationsCollection
        : $reservationsCollection->where('status', $activeStatus);
    $total = $reservationsCollection->count();
    $pending = $reservationsCollection->where('status', 'pending')->count();
    $confirmed = $reservationsCollection->where('status', 'confirmed')->count();
    $cancelled = $reservationsCollection->where('status', 'cancelled')->count();
    $statusLabelMap = [
        'all' => 'All Reservations',
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'cancelled' => 'Cancelled',
    ];
    $statusLabel = $statusLabelMap[$activeStatus] ?? 'All Reservations';
@endphp

@include('restaurant.partials.top-nav')

<div class="reservations-page">
    <div class="reservations-top">
        <div>
            <h1 class="reservations-title res-page-title">Reservations</h1>
            <p class="reservations-subtitle res-page-subtitle">Manage table reservations and bookings</p>
        </div>

        <div class="reservations-actions top-actions">
            <button type="button" class="reservations-icon-search" aria-label="Search">
                <i class="bi bi-search"></i>
            </button>

            <div class="dropdown">
                <button class="btn reservations-filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span>{{ $statusLabel }}</span>
                </button>
                <ul class="dropdown-menu reservations-filter-menu">
                    <li>
                        <a class="dropdown-item {{ $activeStatus === 'all' ? 'active' : '' }}" href="/restaurant/reservations?status=all">
                            All Reservations
                            @if($activeStatus === 'all')<i class="bi bi-check2 ms-auto"></i>@endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ $activeStatus === 'pending' ? 'active' : '' }}" href="/restaurant/reservations?status=pending">
                            Pending
                            @if($activeStatus === 'pending')<i class="bi bi-check2 ms-auto"></i>@endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ $activeStatus === 'confirmed' ? 'active' : '' }}" href="/restaurant/reservations?status=confirmed">
                            Confirmed
                            @if($activeStatus === 'confirmed')<i class="bi bi-check2 ms-auto"></i>@endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ $activeStatus === 'cancelled' ? 'active' : '' }}" href="/restaurant/reservations?status=cancelled">
                            Cancelled
                            @if($activeStatus === 'cancelled')<i class="bi bi-check2 ms-auto"></i>@endif
                        </a>
                    </li>
                </ul>
            </div>

            <a href="#" class="btn reservations-outline-btn">
                <i class="bi bi-download"></i> Export
            </a>

            <button onclick="window.location.reload()" class="btn reservations-outline-btn">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>

            <button class="btn reservations-add-btn" data-bs-toggle="modal" data-bs-target="#addReservationModal">
                <i class="bi bi-plus-lg"></i> Add Reservation
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2 mt-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-2 mt-3">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 mt-3">{{ $errors->first() }}</div>
    @endif

    <div class="reservations-stats">
        <article class="reservation-stat stat-card stat-blue">
            <h4>Total Reservations</h4>
            <p>{{ number_format((int) ($total ?? 0)) }}</p>
            <i class="bi bi-calendar2-week"></i>
        </article>
        <article class="reservation-stat stat-card stat-amber">
            <h4>Pending</h4>
            <p>{{ number_format((int) ($pending ?? 0)) }}</p>
            <i class="bi bi-exclamation-circle"></i>
        </article>
        <article class="reservation-stat stat-card stat-green">
            <h4>Confirmed</h4>
            <p>{{ number_format((int) ($confirmed ?? 0)) }}</p>
            <i class="bi bi-check-circle"></i>
        </article>
        <article class="reservation-stat stat-card stat-red">
            <h4>Cancelled</h4>
            <p>{{ number_format((int) ($cancelled ?? 0)) }}</p>
            <i class="bi bi-x-circle"></i>
        </article>
    </div>

    <div class="reservations-grid">
        @forelse($filteredReservations as $reservation)
            @php
                $fullName = trim(implode(' ', array_filter([data_get($reservation, 'title'), data_get($reservation, 'first_name'), data_get($reservation, 'last_name')])));
                $createdAt = data_get($reservation, 'created_at');
                $createdLabel = $createdAt ? \Illuminate\Support\Carbon::parse($createdAt)->format('M d, Y \a\t g:i A') : '-';
                $resDate = data_get($reservation, 'date');
                $carbonDate = $resDate ? \Illuminate\Support\Carbon::parse($resDate) : null;
                $dayLabel = $carbonDate ? ($carbonDate->isToday() ? 'Today' : ($carbonDate->isTomorrow() ? 'Tomorrow' : $carbonDate->format('l'))) : '-';
                $timeLabel = data_get($reservation, 'time') ? \Illuminate\Support\Carbon::parse(data_get($reservation, 'time'))->format('H:i') : '-';
            @endphp
            <article class="reservation-card res-card">
                <div class="reservation-card-top">
                    <h3>{{ $fullName }}</h3>
                    @if($reservation->status == 'confirmed')
                        <span class="reservation-status-pill confirmed"><i class="bi bi-check-circle"></i> Confirmed</span>
                    @endif
                    @if($reservation->status == 'pending')
                        <span class="reservation-status-pill pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                    @endif
                    @if($reservation->status == 'cancelled')
                        <span class="reservation-status-pill cancelled"><i class="bi bi-x-circle"></i> Cancelled</span>
                    @endif
                </div>

                <p class="reservation-created">Created {{ $createdLabel }}</p>

                <div class="reservation-meta">
                    <div><i class="bi bi-calendar2-event"></i> <strong>{{ $dayLabel }}</strong></div>
                    <div><i class="bi bi-clock"></i> {{ $timeLabel }}</div>
                    <div><i class="bi bi-people"></i> {{ data_get($reservation, 'guests') }} guests</div>
                    <div><i class="bi bi-geo-alt"></i> {{ data_get($reservation, 'area', 'Dining Room') }}</div>
                </div>

                <div class="reservation-contact">
                    <div><i class="bi bi-telephone"></i> {{ data_get($reservation, 'phone') }}</div>
                    <div><i class="bi bi-envelope"></i> {{ data_get($reservation, 'email') }}</div>
                </div>

                @if(data_get($reservation, 'comments'))
                    <p class="reservation-note"><i class="bi bi-chat-left"></i> {{ data_get($reservation, 'comments') }}</p>
                @endif

                <div class="reservation-footer-actions">
                    <form method="POST" action="#" class="w-100" onsubmit="event.preventDefault(); alert('Demo mode: reservation not updated.');">
                        <button type="submit" class="btn reservation-confirm-btn w-100" {{ $reservation->status === 'confirmed' ? 'disabled' : '' }}>
                            <i class="bi bi-check-lg"></i> Confirm
                        </button>
                    </form>

                    <form method="POST" action="#" class="w-100" onsubmit="event.preventDefault(); alert('Demo mode: reservation not updated.');">
                        <button type="submit" class="btn reservation-cancel-btn w-100" {{ $reservation->status === 'cancelled' ? 'disabled' : '' }}>
                            <i class="bi bi-x-lg"></i> Cancel
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="reservations-empty empty-state">
                <i class="bi bi-calendar-x"></i>
                <p>No reservations found</p>
            </div>
        @endforelse
    </div>
</div>

<div class="modal fade reservation-modal" id="addReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Reservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Demo mode: reservation not saved.');">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <div class="reservation-title-options">
                                <label><input type="radio" name="title" value="Ms" checked><span>Ms.</span></label>
                                <label><input type="radio" name="title" value="Mr"><span>Mr.</span></label>
                                <label><input type="radio" name="title" value="Mx"><span>Mx.</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Guests *</label>
                            <input type="number" name="guests" min="1" class="form-control" value="2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control" placeholder="John" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" placeholder="Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control" placeholder="+351 912 345 678" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date *</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Time *</label>
                            <input type="time" name="time" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Area</label>
                            <select name="area" class="form-select">
                                <option value="Dining Room">Dining Room</option>
                                <option value="Terrace">Terrace</option>
                                <option value="Private Room">Private Room</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Comments</label>
                            <textarea name="comments" class="form-control" rows="2" placeholder="Any special requests or dietary restrictions..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn reservation-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn reservation-modal-submit"><i class="bi bi-plus-lg"></i> Create Reservation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
