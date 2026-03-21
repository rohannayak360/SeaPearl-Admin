<nav class="restaurant-top-nav nav-bar top-navbar">
    <div class="restaurant-nav-search nav-search-wrap nav-search">
        <svg class="restaurant-search-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" class="restaurant-nav-search-input nav-search-input" placeholder="Search orders, items...">
    </div>

    <div class="restaurant-nav-right nav-right">
        <div class="restaurant-bell-wrap bell-wrapper nav-bell-wrapper">
            <button type="button" class="restaurant-nav-icon nav-bell" aria-label="Notifications">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <span class="restaurant-bell-badge bell-badge nav-bell-badge">9</span>
            </button>
            <div class="restaurant-notification-dropdown notification-popup notif-dropdown nav-notif-popup">
                <div class="notif-header">
                    <span class="notif-header-title">Notifications</span>
                    <button class="notif-mark-read" type="button">Mark all read</button>
                </div>
                <div class="notif-list">
                    <div class="notif-item notif-item-row">
                        <svg class="notif-icon notif-icon-sm" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <div class="notif-content">
                            <div class="notif-title">Order #ORD-20260212-0297 - Delivered</div>
                            <div class="notif-desc">Order is now delivered</div>
                            <div class="notif-time">12 days ago</div>
                        </div>
                        <div class="notif-dot notif-dot-sm"></div>
                    </div>
                    <div class="notif-item notif-item-row">
                        <svg class="notif-icon notif-icon-sm" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <div class="notif-content">
                            <div class="notif-title">Order #ORD-20260212-0280 - New</div>
                            <div class="notif-desc">Order has been placed</div>
                            <div class="notif-time">12 days ago</div>
                        </div>
                        <div class="notif-dot notif-dot-sm"></div>
                    </div>
                </div>
                <div class="notif-footer">
                    <a href="#">View All Notifications</a>
                </div>
            </div>
        </div>

        <a href="{{ route('restaurant.orders') }}" class="restaurant-orders-btn nav-orders nav-orders-btn btn-orders">Orders</a>

        <a href="{{ route('restaurant.settings') }}" class="restaurant-settings-btn nav-settings nav-icon-btn" aria-label="Settings">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="3"></circle>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
            </svg>
        </a>
    </div>
</nav>
