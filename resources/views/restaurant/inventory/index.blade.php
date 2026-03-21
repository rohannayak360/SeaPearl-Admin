@extends('layouts.admin')

@section('title', 'Inventory Management')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
@php
    $activeTab = $activeTab ?? 'overview';
    $categories = collect(['Dairy', 'Seafood', 'Vegetables', 'Spices']);
    $items = collect([
        (object) ['id' => 1, 'name' => 'Milk', 'category' => 'Dairy', 'unit' => 'l', 'current_stock' => 18, 'reorder_point' => 10, 'cost_per_unit' => 1.40],
        (object) ['id' => 2, 'name' => 'Salmon Fillet', 'category' => 'Seafood', 'unit' => 'kg', 'current_stock' => 4, 'reorder_point' => 5, 'cost_per_unit' => 14.00],
        (object) ['id' => 3, 'name' => 'Black Pepper', 'category' => 'Spices', 'unit' => 'kg', 'current_stock' => 2.5, 'reorder_point' => 1.5, 'cost_per_unit' => 9.50],
    ]);
    $inventoryItems = $items;
    $menuGroups = collect([
        'Beverages' => collect([(object) ['name' => 'Cappuccino', 'status' => 'Available']]),
        'Main Course' => collect([(object) ['name' => 'Grilled Salmon', 'status' => 'Low Stock']]),
    ]);
    $movements = collect([
        (object) ['item_name' => 'Milk', 'type' => 'purchase', 'quantity' => 5, 'cost_impact' => 7, 'created_at' => now()->subDay(), 'reason' => 'Supplier refill'],
        (object) ['item_name' => 'Salmon Fillet', 'type' => 'waste', 'quantity' => -1, 'cost_impact' => 14, 'created_at' => now()->subHours(8), 'reason' => 'Spoilage'],
    ]);
    $wasteRecords = collect([
        (object) ['item_name' => 'Salmon Fillet', 'quantity' => 1, 'reason' => 'Expired', 'loss_amount' => 14, 'created_at' => now()->subHours(8)],
    ]);
    $purchaseOrders = collect([
        (object) ['po_number' => 'PO-20260305-12', 'supplier' => 'SeaFood Hub', 'expected_date' => now()->addDays(2)->toDateString(), 'total' => 250.00],
    ]);
    $alerts = $items->filter(fn($item) => (float) $item->current_stock <= (float) $item->reorder_point)->values();
    $lowStockItems = $alerts;
    $recentMovements = $movements;
    $totalItems = $items->count();
    $activeItems = $items->count();
    $lowStockCount = $alerts->count();
    $totalInventoryValue = $items->sum(fn($item) => (float) $item->current_stock * (float) $item->cost_per_unit);
    $pendingPurchaseOrders = $purchaseOrders->count();
    $overviewMetrics = [
        'totalMenuItems' => $menuGroups->flatten(1)->count(),
        'availableItems' => $menuGroups->flatten(1)->where('status', 'Available')->count(),
        'categories' => $menuGroups->count(),
    ];
@endphp

@include('restaurant.partials.top-nav')

<div class="inventory-page">
    <div class="inventory-header">
        <div>
            <h1 class="inventory-title">Inventory Management</h1>
            <p class="inventory-subtitle">Set up inventory tracking for your menu items.</p>
        </div>
        <div class="inventory-top-badges">
            <span class="inventory-top-pill"><i class="bi bi-box-seam"></i>{{ number_format((int) ($activeItems ?? 0)) }} Active Items</span>
            <span class="inventory-top-pill"><i class="bi bi-currency-dollar"></i>${{ number_format((float) ($totalInventoryValue ?? 0), 2) }} Total Value</span>
        </div>
    </div>

    <div class="inventory-stat-grid">
        <article class="inventory-stat-card">
            <div class="inventory-stat-head">
                <span>Total Items</span>
                <i class="bi bi-box"></i>
            </div>
            <h3>{{ number_format((int) ($totalItems ?? 0)) }}</h3>
            <p>{{ number_format((int) ($activeItems ?? 0)) }} active items</p>
        </article>

        <article class="inventory-stat-card">
            <div class="inventory-stat-head">
                <span>Stock Alerts</span>
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h3>{{ number_format((int) ($lowStockCount ?? 0)) }}</h3>
            <p>{{ number_format((int) ($lowStockCount ?? 0)) }} out of stock</p>
        </article>

        <article class="inventory-stat-card">
            <div class="inventory-stat-head">
                <span>Inventory Value</span>
                <i class="bi bi-currency-dollar"></i>
            </div>
            <h3>${{ number_format((float) ($totalInventoryValue ?? 0), 2) }}</h3>
            <p>Current stock value</p>
        </article>

        <article class="inventory-stat-card">
            <div class="inventory-stat-head">
                <span>Pending Orders</span>
                <i class="bi bi-cart"></i>
            </div>
            <h3>{{ number_format((int) ($pendingPurchaseOrders ?? 0)) }}</h3>
            <p>Awaiting delivery</p>
        </article>
    </div>

    @if($activeTab === 'overview')
        <section class="inventory-ready-card">
            <div class="inventory-ready-icon"><i class="bi bi-box"></i></div>
            <div>
                <h4>Menu Integration Ready</h4>
                <p>Found {{ number_format((int) data_get($overviewMetrics ?? [], 'totalMenuItems', 0)) }} menu items across {{ number_format((int) data_get($overviewMetrics ?? [], 'categories', 0)) }} categories. Inventory tracking is active.</p>
            </div>
        </section>
    @endif

    <nav class="inventory-tabs">
        <a href="{{ route('admin.inventory.overview') }}" class="inventory-tab {{ request()->routeIs('admin.inventory.overview') ? 'active' : '' }}">Overview</a>
        <a href="{{ route('admin.inventory.menu') }}" class="inventory-tab {{ request()->routeIs('admin.inventory.menu') ? 'active' : '' }}">Menu Items</a>
        <a href="{{ route('admin.inventory.index') }}" class="inventory-tab {{ request()->routeIs('admin.inventory.index') || request()->routeIs('admin.inventory.ingredients') ? 'active' : '' }}">Ingredients</a>
        <a href="{{ route('admin.inventory.movements') }}" class="inventory-tab {{ request()->routeIs('admin.inventory.movements') ? 'active' : '' }}">Movements</a>
        <a href="{{ route('admin.inventory.orders') }}" class="inventory-tab {{ request()->routeIs('admin.inventory.orders') ? 'active' : '' }}">Orders</a>
        <a href="{{ route('admin.inventory.waste') }}" class="inventory-tab {{ request()->routeIs('admin.inventory.waste') ? 'active' : '' }}">Waste</a>
        <a href="{{ route('admin.inventory.alerts') }}" class="inventory-tab {{ request()->routeIs('admin.inventory.alerts') ? 'active' : '' }}">Alerts</a>
    </nav>

    @if($activeTab === 'overview')
        <div class="inventory-mini-grid">
            <article class="inventory-mini-card">
                <div class="inventory-mini-icon inv-mini-blue"><i class="bi bi-box"></i></div>
                <div>
                    <p>Total Menu Items</p>
                    <h4>{{ number_format((int) data_get($overviewMetrics ?? [], 'totalMenuItems', 0)) }}</h4>
                </div>
            </article>
            <article class="inventory-mini-card">
                <div class="inventory-mini-icon inv-mini-green"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <p>Available Items</p>
                    <h4>{{ number_format((int) data_get($overviewMetrics ?? [], 'availableItems', 0)) }}</h4>
                </div>
            </article>
            <article class="inventory-mini-card">
                <div class="inventory-mini-icon inv-mini-violet"><i class="bi bi-bag"></i></div>
                <div>
                    <p>Categories</p>
                    <h4>{{ number_format((int) data_get($overviewMetrics ?? [], 'categories', 0)) }}</h4>
                </div>
            </article>
        </div>

        <div class="inventory-overview-grid">
            <section class="inventory-block">
                <h3><i class="bi bi-graph-up-arrow"></i>Recent Stock Movements</h3>
                <div class="inventory-soft-list">
                    @forelse($recentMovements ?? collect() as $movement)
                        @php
                            $qty = (float) data_get($movement, 'quantity', 0);
                            $type = strtolower((string) data_get($movement, 'type', 'adjustment'));
                            $dateLabel = data_get($movement, 'created_at') ? \Illuminate\Support\Carbon::parse(data_get($movement, 'created_at'))->format('n/j/Y') : '-';
                        @endphp
                        <article class="inventory-soft-item">
                            <div>
                                <h4>{{ data_get($movement, 'item_name', 'Unknown Item') }}</h4>
                                <p>{{ $type }} &bull; {{ number_format(abs($qty), 2) }} units</p>
                            </div>
                            <div class="inventory-soft-right">
                                <strong class="{{ $qty >= 0 ? 'pos' : 'neg' }}">{{ $qty >= 0 ? '+' : '' }}{{ rtrim(rtrim(number_format($qty, 2), '0'), '.') }}</strong>
                                <span>{{ $dateLabel }}</span>
                            </div>
                        </article>
                    @empty
                        <p class="inventory-empty-small">No recent movements</p>
                    @endforelse
                </div>
            </section>

            <section class="inventory-block">
                <h3><i class="bi bi-exclamation-triangle"></i>Low Stock Items</h3>
                @if(($lowStockItems ?? collect())->isEmpty())
                    <div class="inventory-center-empty">No low stock items</div>
                @else
                    <div class="inventory-soft-list">
                        @foreach($lowStockItems as $item)
                            <article class="inventory-soft-item">
                                <div>
                                    <h4>{{ data_get($item, 'name') }}</h4>
                                    <p>{{ data_get($item, 'category') }} &bull; {{ data_get($item, 'unit') }}</p>
                                </div>
                                <div class="inventory-soft-right">
                                    <strong class="neg">{{ number_format((float) data_get($item, 'current_stock', 0), 2) }}</strong>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    @endif

    @if($activeTab === 'menu')
        <section class="inventory-block">
            <h3><i class="bi bi-box"></i>Menu Items &amp; Ingredients</h3>
            <div class="inventory-category-stack">
                @forelse($menuGroups as $category => $items)
                    <article class="inventory-category-card">
                        <h4><i class="bi bi-box"></i>{{ $category }}</h4>
                        @if($items->isNotEmpty())
                            <div class="inventory-menu-grid">
                                @foreach($items as $menuItem)
                                    <div class="inventory-menu-card">
                                        <div class="inventory-menu-top">
                                            <strong>{{ data_get($menuItem, 'name') }}</strong>
                                            <span class="inventory-availability {{ data_get($menuItem, 'status') === 'Low Stock' ? 'low' : 'ok' }}">
                                                {{ data_get($menuItem, 'status') === 'Low Stock' ? 'Low' : 'Available' }}
                                            </span>
                                        </div>
                                        <p class="inventory-menu-price">€{{ number_format(((($loop->index + 1) * 2.5) + 2), 0) }}</p>
                                        <p class="inventory-menu-desc">No ingredients mapped</p>
                                        <div class="inventory-menu-foot">
                                            <span>Ingredients:</span>
                                            <span>0 items</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="inventory-empty-small">No menu groups found</p>
                @endforelse
            </div>
        </section>
    @endif

    @if($activeTab === 'ingredients')
        @php $ingredientItems = $items->isNotEmpty() ? $items : $inventoryItems; @endphp
        <section class="inventory-block">
            <h3><i class="bi bi-funnel"></i>Inventory Items</h3>
            <div class="inventory-filter-row">
                <div class="inventory-search-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control" placeholder="Search items by name, SKU, or barcode...">
                </div>
                <button class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#addItemModal">
                    <i class="bi bi-plus me-1"></i> Add Item
                </button>
            </div>

            <div class="inventory-chip-row">
                <a href="{{ route('admin.inventory.index', ['category' => 'all']) }}"
                   class="category-btn {{ request('category') == 'all' || !request('category') ? 'active' : '' }}">
                    All
                </a>
                @foreach($categories as $cat)
                    @php $catName = data_get($cat, 'name', $cat); @endphp
                    <a href="{{ route('admin.inventory.index', ['category' => $catName]) }}"
                       class="category-btn {{ request('category') == $catName ? 'active' : '' }}">
                        {{ $catName }}
                    </a>
                @endforeach
            </div>
        </section>

        <div class="inventory-ingredient-grid">
            @forelse($ingredientItems as $item)
                @php
                    $low = (float) data_get($item, 'current_stock', 0) <= (float) data_get($item, 'reorder_point', 0);
                    $stock = (float) data_get($item, 'current_stock', 0);
                    $cost = (float) data_get($item, 'cost_per_unit', 0);
                    $value = $stock * $cost;
                @endphp
                <article class="inventory-ingredient-card">
                    <div class="inventory-ingredient-top">
                        <div>
                            <h4>{{ data_get($item, 'name') }}</h4>
                            <p>{{ data_get($item, 'category') }} &bull; {{ data_get($item, 'unit') }}</p>
                        </div>
                        <div class="inventory-card-actions">
                            <button class="inventory-icon-btn"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#stockModal{{ $item->id }}"
                                    aria-label="Record stock movement">
                                <i class="bi bi-arrow-up-right"></i>
                            </button>
                            <button class="inventory-icon-btn"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $item->id }}"
                                    aria-label="Delete ingredient">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="inventory-icon-btn"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}"
                                    aria-label="Edit ingredient">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                        </div>
                    </div>

                    <div class="inventory-metric-line"><span>Current Stock:</span><strong>{{ rtrim(rtrim(number_format($stock, 2), '0'), '.') }} {{ data_get($item, 'unit') }}</strong></div>
                    <div class="inventory-metric-line"><span>Reorder Point:</span><strong>{{ rtrim(rtrim(number_format((float) data_get($item, 'reorder_point', 0), 2), '0'), '.') }} {{ data_get($item, 'unit') }}</strong></div>
                    <div class="inventory-metric-line"><span>Cost per Unit:</span><strong>${{ number_format($cost, 2) }}</strong></div>

                    <div class="inventory-ingredient-footer">
                        <span class="inventory-availability {{ $low ? 'low' : 'ok' }}">{{ $low ? 'Low Stock' : 'In Stock' }}</span>
                        <strong>${{ number_format($value, 2) }}</strong>
                    </div>
                </article>
            @empty
                <section class="inventory-block"><p class="inventory-empty-small">No inventory items found.</p></section>
            @endforelse
        </div>

        @foreach($ingredientItems as $item)
            @php
                $stock = (float) data_get($item, 'current_stock', 0);
                $cost = (float) data_get($item, 'cost_per_unit', 0);
            @endphp
            <div class="modal fade inventory-action-modal" id="stockModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered custom-compact-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Record Stock Movement</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Demo mode: movement not saved.');">
                            <div class="modal-body">
                                <p class="inventory-modal-item">Item: <strong>{{ data_get($item, 'name') }}</strong></p>
                                <div class="mb-3">
                                    <label class="form-label">Movement Type</label>
                                    <select name="type" class="form-select" required>
                                        <option value="purchase">Purchase</option>
                                        <option value="waste">Waste</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" step="0.01" min="0.01" value="0" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Unit Cost</label>
                                    <input type="number" name="unit_cost" step="0.01" min="0" value="{{ number_format($cost, 2, '.', '') }}" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Reference Number</label>
                                    <input type="text" name="reference_number" class="form-control" placeholder="e.g. PO-2024-001">
                                </div>
                                <div>
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" rows="2" class="form-control" placeholder="Additional notes..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn inventory-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn inventory-btn-submit">
                                    <i class="bi bi-floppy"></i> Record Movement
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade inventory-action-modal" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered custom-compact-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Inventory Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Demo mode: item not updated.');">
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Item Name *</label>
                                        <input type="text" name="name" class="form-control" value="{{ data_get($item, 'name') }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">SKU</label>
                                        <input type="text" class="form-control" value="PEP-BL-{{ str_pad((string) $item->id, 3, '0', STR_PAD_LEFT) }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Category *</label>
                                        <select name="category" class="form-select" required>
                                            @foreach($categories as $cat)
                                                @php $catName = data_get($cat, 'name', $cat); @endphp
                                                <option value="{{ $catName }}" {{ data_get($item, 'category') == $catName ? 'selected' : '' }}>{{ $catName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Unit *</label>
                                        <select name="unit" class="form-select" required>
                                            @foreach(['kg', 'g', 'pcs', 'bottle'] as $unit)
                                                <option value="{{ $unit }}" {{ data_get($item, 'unit') == $unit ? 'selected' : '' }}>{{ strtoupper($unit) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Current Stock</label>
                                        <input type="number" name="current_stock" step="0.01" value="{{ number_format($stock, 2, '.', '') }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Reorder Point</label>
                                        <input type="number" name="reorder_point" step="0.01" value="{{ number_format((float) data_get($item, 'reorder_point', 0), 2, '.', '') }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Cost per Unit</label>
                                        <input type="number" name="cost_per_unit" step="0.01" value="{{ number_format($cost, 2, '.', '') }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Supplier</label>
                                        <input type="text" class="form-control" value="Spice World" readonly>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" rows="2" readonly>Ground {{ strtolower((string) data_get($item, 'name')) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Storage Location</label>
                                        <input type="text" class="form-control" value="Spice Rack" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Shelf Life (days)</label>
                                        <input type="number" class="form-control" value="365" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn inventory-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn inventory-btn-submit">
                                    <i class="bi bi-floppy"></i> Update Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade inventory-action-modal" id="deleteModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered custom-compact-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Delete Ingredient?</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Demo mode: item not deleted.');">
                            <div class="modal-body">
                                <p class="inventory-delete-copy">This action cannot be undone.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn inventory-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    @if($activeTab === 'movements')
        <section class="inventory-block">
            <h3><i class="bi bi-graph-up-arrow"></i>Stock Movements</h3>
            <div class="inventory-movement-listing">
                @forelse($movements as $movement)
                    @php
                        $qty = (float) data_get($movement, 'quantity', 0);
                        $type = strtolower((string) data_get($movement, 'type', 'adjustment'));
                        $dateLabel = data_get($movement, 'created_at') ? \Illuminate\Support\Carbon::parse(data_get($movement, 'created_at'))->format('n/j/Y') : '-';
                        $impact = (float) data_get($movement, 'cost_impact', 0);
                    @endphp
                    <article class="inventory-move-row">
                        <div>
                            <div class="inventory-move-title">
                                <strong>{{ data_get($movement, 'item_name', 'Unknown Item') }}</strong>
                                <span class="inventory-type-tag">{{ $type }}</span>
                            </div>
                            <p>{{ data_get($movement, 'reason') ? data_get($movement, 'reason') . ' •' : '' }}</p>
                        </div>
                        <div class="inventory-move-right">
                            <strong class="{{ $qty >= 0 ? 'pos' : 'neg' }}">{{ $qty >= 0 ? '+' : '' }}{{ rtrim(rtrim(number_format($qty, 2), '0'), '.') }}</strong>
                            <span>{{ $dateLabel }}</span>
                            <span class="inv-impact">${{ number_format(abs($impact), 2) }}</span>
                        </div>
                    </article>
                @empty
                    <p class="inventory-empty-small">No movement records.</p>
                @endforelse
            </div>
        </section>
    @endif

    @if($activeTab === 'orders')
        <section class="inventory-block">
            <h3><i class="bi bi-cart"></i>Purchase Orders</h3>
            @if($purchaseOrders->isNotEmpty())
                <div class="inventory-purchase-list">
                    @foreach($purchaseOrders as $po)
                        <article class="inventory-soft-item">
                            <div>
                                <h4>{{ data_get($po, 'po_number') }}</h4>
                                <p>{{ data_get($po, 'supplier') }} &bull; ETA {{ data_get($po, 'expected_date') }}</p>
                            </div>
                            <div class="inventory-soft-right">
                                <strong>${{ number_format((float) data_get($po, 'total', 0), 2) }}</strong>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if($activeTab === 'waste')
        <section class="inventory-block">
            <h3><i class="bi bi-trash"></i>Waste Records</h3>
            <div class="inventory-waste-list">
                @forelse($wasteRecords as $waste)
                    @php
                        $qty = (float) data_get($waste, 'quantity', 0);
                        $dateLabel = data_get($waste, 'created_at') ? \Illuminate\Support\Carbon::parse(data_get($waste, 'created_at'))->format('n/j/Y') : '-';
                        $reason = strtolower((string) data_get($waste, 'reason', 'waste'));
                    @endphp
                    <article class="inventory-waste-row">
                        <div>
                            <div class="inventory-move-title">
                                <strong>{{ data_get($waste, 'item_name', 'Unknown Item') }}</strong>
                                <span class="inventory-reason-tag">{{ $reason }}</span>
                            </div>
                            <p>{{ ucfirst((string) data_get($waste, 'reason', 'Waste')) }} &bull;</p>
                        </div>
                        <div class="inventory-move-right">
                            <strong class="neg">-{{ rtrim(rtrim(number_format($qty, 2), '0'), '.') }}</strong>
                            <span>{{ $dateLabel }}</span>
                            <span class="inv-loss">${{ number_format((float) data_get($waste, 'loss_amount', 0), 2) }} loss</span>
                        </div>
                    </article>
                @empty
                    <p class="inventory-empty-small">No waste records available.</p>
                @endforelse
            </div>
        </section>
    @endif

    @if($activeTab === 'alerts')
        <section class="inventory-block">
            <h3><i class="bi bi-exclamation-circle"></i>Stock Alerts</h3>
            @if($alerts->isEmpty())
                <div class="inventory-alert-empty-wrap">
                    <i class="bi bi-check2-circle"></i>
                    <h4>No active alerts</h4>
                    <p>All inventory items are properly stocked</p>
                </div>
            @else
                <div class="inventory-soft-list">
                    @foreach($alerts as $item)
                        <article class="inventory-soft-item">
                            <div>
                                <h4>{{ data_get($item, 'name') }}</h4>
                                <p>{{ data_get($item, 'category') }} &bull; {{ data_get($item, 'unit') }}</p>
                            </div>
                            <div class="inventory-soft-right">
                                <strong class="neg">{{ number_format((float) data_get($item, 'current_stock', 0), 2) }}</strong>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</div>

<div class="modal fade" id="addItemModal" tabindex="-1">
  <div class="modal-dialog modal-md modal-dialog-centered custom-compact-modal">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title">Add Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Demo mode: item not saved.');">
        <div class="modal-body">
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Item Name *</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">SKU</label>
              <input type="text" name="sku" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Category *</label>
              <select name="category" class="form-select" required>
                  @foreach($categories as $category)
                    @php $catName = data_get($category, 'name', $category); @endphp
                    <option value="{{ $catName }}">{{ $catName }}</option>
                  @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Unit *</label>
              <select name="unit" class="form-select" required>
                <option value="kg">kg</option>
                <option value="g">g</option>
                <option value="pcs">pcs</option>
                <option value="bottle">bottle</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Current Stock</label>
              <input type="number" name="current_stock" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Reorder Point</label>
              <input type="number" name="reorder_point" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Cost per Unit</label>
              <input type="number" step="0.01" name="cost_per_unit" class="form-control">
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Add Item</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

