@extends('layouts.admin')

@section('title', 'Point of Sale')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
@php
    $categories = collect([
        (object) ['id' => 1, 'name' => 'Beverages'],
        (object) ['id' => 2, 'name' => 'Main Course'],
        (object) ['id' => 3, 'name' => 'Desserts'],
    ]);
    $menuItems = collect([
        (object) ['id' => 1, 'name' => 'Cappuccino', 'description' => 'Freshly brewed coffee with milk foam', 'price' => 4.50, 'category_id' => 1, 'image' => null],
        (object) ['id' => 2, 'name' => 'Iced Latte', 'description' => 'Cold espresso with milk', 'price' => 5.00, 'category_id' => 1, 'image' => null],
        (object) ['id' => 3, 'name' => 'Grilled Salmon', 'description' => 'Served with seasonal vegetables', 'price' => 14.00, 'category_id' => 2, 'image' => null],
        (object) ['id' => 4, 'name' => 'Cheesecake', 'description' => 'Classic baked cheesecake slice', 'price' => 6.00, 'category_id' => 3, 'image' => null],
    ]);
@endphp
@include('restaurant.partials.top-nav')

<div class="pos-wrapper">
    <!-- Header -->
    <div class="pos-header">
        <div class="pos-header-left">
            <h1 class="pos-title">Point of Sale</h1>
            <p class="pos-subtitle">Create orders for tables and rooms</p>
        </div>
        <div class="pos-header-right sp-summary">
            <div class="sp-badge">
                <i class="bi bi-bag"></i>
                <span id="header-item-count">0 items</span>
            </div>
            <div class="sp-badge">
                <i class="bi bi-currency-euro"></i>
                <span id="header-total">€0.00</span>
            </div>
        </div>
    </div>

    <div class="pos-body"> 
        <!-- Left: Menu Section -->
        <div class="pos-menu-section">
            <!-- Menu Filter Box -->
            <div class="pos-menu-card">
                <div class="pos-menu-card-header">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4-2A1 1 0 018 17v-3.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    <h2 class="pos-menu-title">Menu</h2>
                </div>

                <!-- Search -->
                <div class="pos-search-wrap">
                    <svg class="pos-search-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="menu-search" class="pos-search-input" placeholder="Search menu items...">
                </div>

                <!-- Categories -->
                <div class="pos-categories">
                    <button class="pos-cat-btn active" data-category="all">All Items</button>
                    @foreach($categories as $category)
                    <button class="pos-cat-btn" data-category="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>
            </div>

            <!-- Menu Items Grid -->
            <div class="pos-items-grid" id="menu-items-grid">
                @foreach($menuItems as $item)
                <div class="pos-item-card" 
                     data-id="{{ $item->id }}" 
                     data-name="{{ $item->name }}" 
                     data-price="{{ $item->price }}" 
                     data-category="{{ $item->category_id }}"
                     data-image="{{ $item->image ? asset('storage/' . $item->image) : '' }}">
                    @if($item->image)
                    <div class="pos-item-img-wrap">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="pos-item-img">
                    </div>
                    @else
                    <div class="pos-item-no-img">
                        <i class="bi bi-image"></i>
                    </div>
                    @endif
                    <div class="pos-item-body">
                        <h3 class="pos-item-name">{{ $item->name }}</h3>
                        @if($item->description)
                        <p class="pos-item-desc">{{ $item->description }}</p>
                        @endif
                        <div class="pos-item-footer">
                            <span class="pos-item-price">€{{ number_format($item->price, 2) }}</span>
                            <button class="pos-add-btn" onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, this.closest('.pos-item-card').dataset.image)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Add
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Cart + Order Details -->
        <div class="pos-sidebar">
            <!-- Cart -->
            <div class="pos-cart-card" id="cart-section">
                <!-- Empty State -->
                <div class="pos-cart-empty" id="cart-empty">
                    <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <p class="pos-cart-empty-title">Your cart is empty</p>
                    <p class="pos-cart-empty-sub">Add items from the menu to get started</p>
                </div>

                <!-- Cart with items -->
                <div class="pos-cart-filled" id="cart-filled" style="display:none;">
                    <div class="pos-cart-header">
                        <div class="pos-cart-title-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <h3 class="pos-cart-title">Cart Items (<span id="cart-count">0</span>)</h3>
                        </div>
                        <button class="pos-clear-btn" onclick="clearCart()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Clear All
                        </button>
                    </div>

                    <div id="cart-items-list"></div>

                    <div class="pos-cart-total-row">
                        <span class="pos-cart-total-label">Total Amount:</span>
                        <span class="pos-cart-total-value" id="cart-total">€0.00</span>
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="pos-order-card">
                <div class="pos-order-header">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <h3 class="pos-order-title">Order Details</h3>
                </div>

                <form id="pos-order-form" action="#" method="POST">
                    <input type="hidden" name="cart_items" id="cart-items-input">

                    <div class="pos-field-group">
                        <label class="pos-field-label">Order Type</label>
                        <div class="pos-order-type-btns">
                            <button type="button" class="pos-type-btn" id="btn-table" onclick="setOrderType('table')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Table
                            </button>
                            <button type="button" class="pos-type-btn active" id="btn-room" onclick="setOrderType('room')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Room
                            </button>
                        </div>
                        <input type="hidden" name="order_type" id="order-type-input" value="room">
                    </div>

                    <div class="pos-field-group" id="room-number-group">
                        <label class="pos-field-label">Room Number</label>
                        <input type="number" name="room_number" id="room-number" class="pos-input" value="1" min="1">
                    </div>

                    <div class="pos-field-group" id="table-number-group" style="display:none;">
                        <label class="pos-field-label">Table Number</label>
                        <input type="number" name="table_number" id="table-number" class="pos-input" value="1" min="1">
                    </div>

                    <div class="pos-field-group">
                        <label class="pos-field-label">Customer Name (Optional)</label>
                        <input type="text" name="customer_name" class="pos-input" placeholder="Enter customer name">
                    </div>

                    <div class="pos-field-group">
                        <label class="pos-field-label">Order Notes (Optional)</label>
                        <textarea name="order_notes" class="pos-textarea" placeholder="Special instructions for the entire order..."></textarea>
                    </div>

                    <button type="submit" class="pos-place-order-btn" id="place-order-btn" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span id="place-order-label">Place Order – €0.00</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let cart = {};

function addToCart(id, name, price, image = '') {
    if (cart[id]) {
        cart[id].qty += 1;
        if (!cart[id].image && image) {
            cart[id].image = image;
        }
    } else {
        cart[id] = { id, name, price: parseFloat(price), qty: 1, note: '', image };
    }
    renderCart();
}

function removeFromCart(id) {
    delete cart[id];
    renderCart();
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) {
        delete cart[id];
    }
    renderCart();
}

function clearCart() {
    cart = {};
    renderCart();
}

function updateNote(id, val) {
    if (cart[id]) cart[id].note = val;
}

function renderCart() {
    const items = Object.values(cart);
    const count = items.reduce((s, i) => s + i.qty, 0);
    const total = items.reduce((s, i) => s + i.qty * i.price, 0);

    document.getElementById('header-item-count').textContent = count + ' item' + (count !== 1 ? 's' : '');
    document.getElementById('header-total').textContent = '€' + total.toFixed(2);
    document.getElementById('cart-count').textContent = count;
    document.getElementById('cart-total').textContent = '€' + total.toFixed(2);
    document.getElementById('place-order-label').textContent = 'Place Order – €' + total.toFixed(2);
    document.getElementById('cart-items-input').value = JSON.stringify(items);

    const placeBtn = document.getElementById('place-order-btn');
    placeBtn.disabled = items.length === 0;

    if (items.length === 0) {
        document.getElementById('cart-empty').style.display = '';
        document.getElementById('cart-filled').style.display = 'none';
    } else {
        document.getElementById('cart-empty').style.display = 'none';
        document.getElementById('cart-filled').style.display = '';
    }

    const list = document.getElementById('cart-items-list');
    list.innerHTML = items.map(item => `
        <div class="pos-cart-item">
            <div class="pos-cart-item-top">
                ${item.image
                    ? `<div class="pos-cart-thumb-wrap"><img src="${item.image}" alt="${item.name}" class="pos-cart-thumb"></div>`
                    : `<div class="pos-cart-thumb-wrap pos-cart-thumb-placeholder"><i class="bi bi-image"></i></div>`
                }
                <div class="pos-cart-item-info">
                    <span class="pos-cart-item-name">${item.name}</span>
                    <span class="pos-cart-item-price-each">€${item.price.toFixed(2)} each</span>
                </div>
            </div>
            <div class="pos-cart-item-controls">
                <button class="pos-qty-btn" onclick="changeQty(${item.id}, -1)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </button>
                <span class="pos-qty-num">${item.qty}</span>
                <button class="pos-qty-btn" onclick="changeQty(${item.id}, 1)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
                <button class="pos-remove-btn" onclick="removeFromCart(${item.id})">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
            <input type="text" class="pos-item-note-input" placeholder="Special instructions for this item..." 
                   value="${item.note}" onchange="updateNote(${item.id}, this.value)">
            <div class="pos-cart-item-subtotal">Subtotal: €${(item.qty * item.price).toFixed(2)}</div>
        </div>
    `).join('');
}

function setOrderType(type) {
    document.getElementById('order-type-input').value = type;
    document.getElementById('btn-table').classList.toggle('active', type === 'table');
    document.getElementById('btn-room').classList.toggle('active', type === 'room');
    document.getElementById('room-number-group').style.display = type === 'room' ? '' : 'none';
    document.getElementById('table-number-group').style.display = type === 'table' ? '' : 'none';
}

// Category filter
document.querySelectorAll('.pos-cat-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.pos-cat-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const cat = this.dataset.category;
        document.querySelectorAll('.pos-item-card').forEach(card => {
            if (cat === 'all' || card.dataset.category == cat) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// Search filter
document.getElementById('menu-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.pos-item-card').forEach(card => {
        const name = card.dataset.name.toLowerCase();
        card.style.display = name.includes(q) ? '' : 'none';
    });
});

document.getElementById('pos-order-form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Demo mode: order not saved.');
});

// Init
renderCart();
</script>
@endsection


