@extends('layouts.admin')

@section('title', 'Order Management')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
@php
    $fallbackOrders = [
        ['id' => 'ORD-20260212-0297', 'status' => 'delivered', 'table' => 'Table 1', 'datetime' => now()->subDays(13)->format('M d, Y \a\t H:i'), 'items' => 1, 'total' => 30.00, 'eta' => null, 'age' => '13 days ago'],
        ['id' => 'POS-1770893663371', 'status' => 'delivered', 'table' => 'Table 1', 'datetime' => now()->subDays(13)->subMinutes(12)->format('M d, Y \a\t H:i'), 'items' => 2, 'total' => 28.00, 'eta' => null, 'age' => '13 days ago'],
    ];

    $ordersCollection = collect($orders ?? $fallbackOrders);

    $totalOrders = $totalOrders ?? $ordersCollection->count();
    $completedOrders = $completedOrders ?? $ordersCollection->filter(function ($order) {
        $status = strtolower((string) data_get($order, 'status', ''));
        return in_array($status, ['completed', 'delivered'], true);
    })->count();
    $urgentOrders = $urgentOrders ?? $ordersCollection->filter(function ($order) {
        return strtolower((string) data_get($order, 'status', '')) === 'urgent';
    })->count();
    $totalRevenue = $totalRevenue ?? $ordersCollection->sum(function ($order) {
        return (float) data_get($order, 'total', data_get($order, 'amount', 0));
    });
    $avgOrderValue = $avgOrderValue ?? ($totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0);
@endphp

<div class="orders-page">
    <div class="orders-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="orders-title mb-1">Order Management</h1>
            <p class="orders-subtitle mb-0">Track and manage customer orders</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn orders-header-btn">
                <i class="bi bi-arrow-clockwise"></i>
                <span>Refresh</span>
            </button>
            <button type="button" class="btn orders-header-btn">
                <i class="bi bi-download"></i>
                <span>Export</span>
            </button>
        </div>
    </div>

    <div class="orders-stats-grid">
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-blue"><i class="bi bi-people"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Total Orders</p>
                <h3 class="orders-stat-value">{{ number_format($totalOrders) }}</h3>
            </div>
        </div>
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-green"><i class="bi bi-check-circle"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Completed</p>
                <h3 class="orders-stat-value">{{ number_format($completedOrders) }}</h3>
            </div>
        </div>
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-amber"><i class="bi bi-exclamation-circle"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Urgent</p>
                <h3 class="orders-stat-value">{{ number_format($urgentOrders) }}</h3>
            </div>
        </div>
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-purple"><i class="bi bi-clock"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Total Revenue</p>
                <h3 class="orders-stat-value">&euro;{{ number_format((float) $totalRevenue, 2) }}</h3>
            </div>
        </div>
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-indigo"><i class="bi bi-stopwatch"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Avg Order</p>
                <h3 class="orders-stat-value">&euro;{{ number_format((float) $avgOrderValue, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="orders-filters-card">
        <h2 class="orders-filters-title">
            <i class="bi bi-funnel"></i>
            <span>Filters & Search</span>
        </h2>
        <form method="GET" action="{{ route('restaurant.orders') }}" class="orders-filters-grid">
            <div class="orders-filter-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control orders-input" placeholder="Search by order number, table, or room..." value="{{ request('search') }}">
            </div>

            <div class="orders-filter-group">
                <label class="orders-filter-label">Start Date</label>
                <input type="date" name="start_date" class="form-control orders-input" value="{{ request('start_date') }}" placeholder="dd-mm-yyyy">
            </div>

            <div class="orders-filter-group">
                <label class="orders-filter-label">End Date</label>
                <input type="date" name="end_date" class="form-control orders-input" value="{{ request('end_date') }}" placeholder="dd-mm-yyyy">
            </div>

            <div class="orders-filter-group">
                <label class="orders-filter-label">Status</label>
                <select name="status" class="form-select orders-input">
                    <option value="">All Orders</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="preparing" @selected(request('status') === 'preparing')>Preparing</option>
                    <option value="urgent" @selected(request('status') === 'urgent')>Urgent</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="delivered" @selected(request('status') === 'delivered')>Delivered</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>
        </form>
    </div>

    <div class="orders-list">
        @forelse($ordersCollection as $order)
            @php
                $id = data_get($order, 'id') ?? data_get($order, 'order_id') ?? ('ORD-' . str_pad((string) $loop->iteration, 4, '0', STR_PAD_LEFT));
                $status = strtolower((string) data_get($order, 'status', 'pending'));
                $statusLabel = ucfirst(str_replace('_', ' ', $status));
                $statusClass = match ($status) {
                    'completed', 'delivered' => 'orders-status-success',
                    'urgent' => 'orders-status-urgent',
                    'cancelled' => 'orders-status-danger',
                    default => 'orders-status-pending',
                };

                $table = data_get($order, 'table');
                if (!$table && data_get($order, 'table_number')) {
                    $table = 'Table ' . data_get($order, 'table_number');
                }
                $table = $table ?: 'Table 1';

                $dateTime = data_get($order, 'datetime') ?? data_get($order, 'created_at');
                if ($dateTime && data_get($order, 'created_at')) {
                    $dateTime = \Illuminate\Support\Carbon::parse(data_get($order, 'created_at'))->format('M d, Y \a\t H:i');
                }

                $itemCount = (int) data_get($order, 'items', data_get($order, 'items_count', 0));
                $total = (float) data_get($order, 'total', data_get($order, 'amount', 0));
                $eta = data_get($order, 'eta', data_get($order, 'eta_minutes'));

                $age = data_get($order, 'age');
                if (!$age && data_get($order, 'created_at')) {
                    $age = \Illuminate\Support\Carbon::parse(data_get($order, 'created_at'))->diffForHumans();
                }
                $age = $age ?: 'just now';
            @endphp

            <div class="orders-order-card">
                <div class="orders-order-left">
                    <div class="orders-order-top">
                        <h3 class="orders-order-id"><i class="bi bi-check-circle"></i>#{{ $id }}</h3>
                        <span class="orders-status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        <span class="orders-table-badge"><i class="bi bi-geo-alt"></i>{{ $table }}</span>
                    </div>
                    <div class="orders-order-meta">
                        <span><i class="bi bi-clock"></i> {{ $dateTime }}</span>
                        <span>{{ $itemCount }} {{ $itemCount === 1 ? 'item' : 'items' }}</span>
                    </div>
                    <div class="orders-order-bottom">
                        <p class="orders-price">&euro;{{ number_format($total, 2) }}</p>
                        <span class="orders-age">{{ $age }}</span>
                    </div>
                </div>

                <div class="orders-order-center">ETA: Not set</div>

                <div class="orders-order-right">
                    <div class="orders-actions-row">
                        <input type="number" min="1" class="form-control orders-eta-input" value="{{ $eta }}" placeholder="ETA (min)">
                        <button type="button" class="btn orders-save-btn">Save</button>
                    </div>
                    <div class="orders-actions-row orders-actions-row-full">
                        <select class="form-select orders-status-select">
                            <option value="pending" @selected($status === 'pending')>Pending</option>
                            <option value="preparing" @selected($status === 'preparing')>Preparing</option>
                            <option value="urgent" @selected($status === 'urgent')>Urgent</option>
                            <option value="completed" @selected(in_array($status, ['completed', 'delivered'], true))>Delivered</option>
                            <option value="cancelled" @selected($status === 'cancelled')>Cancelled</option>
                        </select>
                    </div>
                    <div class="orders-actions-row orders-actions-row-full">
                        <button type="button" class="btn orders-outline-btn"><i class="bi bi-eye"></i>View Details</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="orders-empty-card">
                <i class="bi bi-inbox"></i>
                <p>No orders found for the selected filters.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
