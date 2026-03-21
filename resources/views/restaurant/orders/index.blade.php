@extends('layouts.admin')

@section('title', 'Order Management')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
@php
    $ordersCollection = collect([
        (object) ['id' => 1, 'order_number' => 'ORD-20260305-1001', 'status' => 'delivered', 'table_number' => 4, 'created_at' => now()->subHours(4), 'items_count' => 3, 'total_amount' => 48.50],
        (object) ['id' => 2, 'order_number' => 'ORD-20260305-1002', 'status' => 'preparing', 'table_number' => 2, 'created_at' => now()->subHours(2), 'items_count' => 2, 'total_amount' => 26.00],
        (object) ['id' => 3, 'order_number' => 'ORD-20260305-1003', 'status' => 'pending', 'table_number' => 7, 'created_at' => now()->subMinutes(40), 'items_count' => 4, 'total_amount' => 62.00],
    ]);
    $totalOrders = $ordersCollection->count();
    $completedOrders = $ordersCollection->whereIn('status', ['completed', 'delivered'])->count();
    $urgentOrders = $ordersCollection->where('status', 'pending')->count();
    $totalRevenue = $ordersCollection->sum('total_amount');
    $avgOrderValue = $totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0;
    $orderDetailsMap = $ordersCollection->mapWithKeys(fn($order) => [
        $order->id => [
            'order_number' => $order->order_number,
            'status' => ucfirst($order->status),
            'items' => [
                ['name' => 'Sample Item 1', 'price' => '12.00', 'quantity' => 1, 'total' => '12.00'],
                ['name' => 'Sample Item 2', 'price' => '18.00', 'quantity' => 2, 'total' => '36.00'],
            ],
            'total' => number_format((float) $order->total_amount, 2),
        ],
    ])->toArray();
@endphp

@include('restaurant.partials.top-nav')

<div class="orders-page">
    <div class="orders-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="orders-title mb-1">Order Management</h1>
            <p class="orders-subtitle mb-0">Track and manage customer orders</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button onclick="window.location.reload()" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
            </button>
            <a href="#" class="btn btn-outline-secondary">
                <i class="bi bi-download me-1"></i> Export
            </a>
        </div>
    </div>

    <div class="orders-stats-grid">
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-blue"><i class="bi bi-people"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Total Orders</p>
                <h3 class="orders-stat-value">{{ number_format((int) $totalOrders) }}</h3>
            </div>
        </div>
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-green"><i class="bi bi-check-circle"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Completed</p>
                <h3 class="orders-stat-value">{{ number_format((int) $completedOrders) }}</h3>
            </div>
        </div>
        <div class="orders-stat-card">
            <div class="orders-stat-icon orders-icon-amber"><i class="bi bi-exclamation-circle"></i></div>
            <div class="orders-stat-content">
                <p class="orders-stat-label">Urgent</p>
                <h3 class="orders-stat-value">{{ number_format((int) $urgentOrders) }}</h3>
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
        <form method="GET" action="#" class="orders-filters-grid">
            <div class="orders-filter-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control orders-input" placeholder="Search by order number, table, or room..." value="{{ request('search') }}">
            </div>

            <div class="orders-filter-group">
                <label class="orders-filter-label">Start Date</label>
                <input type="date" name="start_date" class="form-control orders-input" value="{{ request('start_date') }}">
            </div>

            <div class="orders-filter-group">
                <label class="orders-filter-label">End Date</label>
                <input type="date" name="end_date" class="form-control orders-input" value="{{ request('end_date') }}">
            </div>

            <div class="orders-filter-group">
                <label class="orders-filter-label">Status</label>
                <select name="status" class="form-select order-filter-status">
                    <option value="">All Orders</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="preparing" @selected(request('status') === 'preparing')>Preparing</option>
                    <option value="delivered" @selected(request('status') === 'delivered')>Delivered</option>
                </select>
            </div>
        </form>
    </div>

    <div class="orders-list">
        @forelse($ordersCollection as $order)
            @php
                $orderId = (int) data_get($order, 'id', 0);
                $orderNumber = data_get($order, 'order_number', 'ORD-' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT));
                $status = strtolower((string) data_get($order, 'status', 'pending'));
                $statusLabel = ucfirst(str_replace('_', ' ', $status));
                $statusClass = match ($status) {
                    'completed', 'delivered' => 'orders-status-success',
                    'urgent' => 'orders-status-urgent',
                    'cancelled' => 'orders-status-danger',
                    default => 'orders-status-pending',
                };

                $tableLabel = data_get($order, 'table_number') ? 'Table ' . data_get($order, 'table_number') : 'Table -';
                $createdAt = data_get($order, 'created_at');
                $dateTime = $createdAt ? \Illuminate\Support\Carbon::parse($createdAt)->format('M d, Y \a\t H:i') : '-';
                $itemCount = (int) data_get($order, 'items_count', 0);
                $total = (float) data_get($order, 'total_amount', 0);
                $age = $createdAt ? \Illuminate\Support\Carbon::parse($createdAt)->diffForHumans() : '-';
            @endphp

            <div class="orders-order-card">
                <div class="orders-order-left">
                    <div class="orders-order-top">
                        <h3 class="orders-order-id"><i class="bi bi-check-circle"></i>#{{ $orderNumber }}</h3>
                        <span class="orders-status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        <span class="orders-table-badge"><i class="bi bi-geo-alt"></i>{{ $tableLabel }}</span>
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
                        <input type="number" min="1" class="form-control orders-eta-input" placeholder="ETA (min)">
                        <button type="button" class="btn orders-save-btn">Save</button>
                    </div>
                    <div class="orders-actions-row orders-actions-row-full">
                        <select class="form-select orders-status-select">
                            <option value="pending" @selected($status === 'pending')>Pending</option>
                            <option value="preparing" @selected($status === 'preparing')>Preparing</option>
                            <option value="delivered" @selected(in_array($status, ['completed', 'delivered'], true))>Delivered</option>
                        </select>
                    </div>
                    <div class="orders-actions-row orders-actions-row-full">
                        <button type="button" class="btn btn-outline-secondary" onclick="openOrderModal({{ $orderId }})">
                            <i class="bi bi-eye me-1"></i> View Details
                        </button>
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

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="orderModalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="orderModalBody"></div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
function openOrderModal(orderId) {
    if (!orderId) return;

    const orderDetails = @json($orderDetailsMap);
    const data = orderDetails[orderId];
    if (!data) return;

    document.getElementById('orderModalTitle').innerText = 'Order #' + data.order_number;

    let itemsHtml = '';
    (data.items || []).forEach(item => {
        itemsHtml += `
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <strong>${item.name}</strong><br>
                    &euro;${item.price} x ${item.quantity}
                </div>
                <div>&euro;${item.total}</div>
            </div>
        `;
    });

    document.getElementById('orderModalBody').innerHTML = `
        <p><strong>Status:</strong> ${data.status}</p>
        <hr>
        ${itemsHtml || '<p class="text-muted mb-0">No items found.</p>'}
        <hr>
        <h5 class="text-success">Total: &euro;${data.total}</h5>
    `;

    new bootstrap.Modal(document.getElementById('orderModal')).show();
}
</script>
@endsection
