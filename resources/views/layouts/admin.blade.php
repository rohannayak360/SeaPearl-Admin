<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeaPearl Admin</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom Admin Styles -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>

    <!-- ============================================ -->
    <!-- TOP HEADER -->
    <!-- ============================================ -->
    <header class="top-header topbar">
        <div class="topbar-left">
            <h4 class="logo mb-0 text-white">{{ $vendorSetting->name ?? $authUser?->name ?? 'SeaPearl' }}</h4>
            <div id="sidebarToggle" class="header-toggle" role="button" aria-label="Toggle sidebar">
                <i class="bi bi-filter-right"></i>
            </div>
        </div>
        <div class="dropdown">
            <button class="topbar-right topbar-account dropdown-toggle"
                    type="button"
                    id="adminDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <span class="welcome-text">Welcome</span>
                <span class="admin-name">{{ ($vendorSetting->name ?? $authUser?->name ?? 'SeaPearl') }} Admin</span>
                <img src="{{ $vendorSetting?->logo ? asset('storage/' . $vendorSetting->logo) : 'avatar.png' }}" class="admin-avatar" id="admin-avatar" alt="Admin Avatar">
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="adminDropdown">
                <li class="px-3 py-2">
                    <div class="fw-semibold">{{ $vendorSetting->name ?? $authUser?->name ?? 'SeaPearl' }}</div>
                    <div class="small text-muted">{{ $vendorSetting->email ?? $authUser?->email ?? '' }}</div>
                    <div class="small text-muted">{{ $vendorSetting->phone ?? 'Phone not set' }}</div>
                    <div class="small text-muted">{{ $vendorSetting->address ?? 'Address not set' }}</div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="#">
                        <i class="bi bi-globe"></i> Visit Website
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.index') }}">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger d-flex align-items-center gap-2" href="#">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </header>


    <!-- ============================================ -->
    <!-- MAIN WRAPPER (SIDEBAR + CONTENT) -->
    <!-- ============================================ -->
    <div class="wrapper">

        <!-- ======================================== -->
        <!-- SIDEBAR NAVIGATION -->
        <!-- ======================================== -->
        <aside class="sidebar">
            <ul class="nav flex-column">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="{{ route('dashboard') }}">
                            <div class="sidebar-icon-box icon-dashboard">
                                <i class="bi bi-box"></i>
                        </div>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- ================================ -->
                <!-- ROOMS MANAGEMENT -->
                <!-- ================================ -->
                @php
                    $roomsOpen = request()->routeIs('room.*');
                @endphp

                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $roomsOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#roomsMenu"
                    role="button"
                    aria-expanded="{{ $roomsOpen ? 'true' : 'false' }}"
                    aria-controls="roomsMenu">
                        
                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-orange">
                                <i class="bi bi-house"></i>
                            </div>
                            <span>Rooms</span>
                        </div>
                        
                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $roomsOpen ? 'show' : '' }}" id="roomsMenu" >
<ul class="submenu">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.all') ? 'active' : '' }}"
                                href="{{ route('room.all') }}">
                                    All Rooms
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.create') ? 'active' : '' }}"
                                href="{{ route('room.create') }}">
                                    Create Room
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.amenities') ? 'active' : '' }}"
                                href="{{ route('room.amenities') }}">
                                    Amenities
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.bedtypes') ? 'active' : '' }}"
                                href="{{ route('room.bedtypes') }}">
                                    Bed Types
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.coupons') ? 'active' : '' }}"
                                href="{{ route('room.coupons') }}">
                                    Coupons
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.categories') ? 'active' : '' }}"
                                href="{{ route('room.categories') }}">
                                    Room Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.extraservices') ? 'active' : '' }}"
                                href="{{ route('room.extraservices') }}">
                                    Extra Services
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- ================================ -->
                <!-- PRICING MANAGEMENT -->
                <!-- ================================ -->
                @php
                    $pricingOpen = request()->routeIs('pricing.*');
                @endphp

                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $pricingOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#pricingMenu"
                    role="button"
                    aria-expanded="{{ $pricingOpen ? 'true' : 'false' }}"
                    aria-controls="pricingMenu">
                        
                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-blue">
                                <i class="bi bi-calendar"></i>
                            </div>
                            <span>Pricing</span>
                        </div>
                        
                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $pricingOpen ? 'show' : '' }}" id="pricingMenu">
                        <ul class="submenu">
                            <li class="nav-item">
                                <a href="{{ route('pricing.rules.index') }}"
                                class="nav-link {{ request()->routeIs('pricing.rules.*') ? 'active' : '' }}">
                                    Pricing Rules
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pricing.overrides.index') }}"
                                class="nav-link {{ request()->routeIs('pricing.overrides.*') ? 'active' : '' }}">
                                    Pricing Overrides
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- ================================ -->
                <!-- BOOKINGS MANAGEMENT -->
                <!-- ================================ -->
                @php
                    $bookingOpen = request()->routeIs('booking.*');
                @endphp

                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $bookingOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#bookingMenu"
                    role="button"
                    aria-expanded="{{ $bookingOpen ? 'true' : 'false' }}"
                    aria-controls="bookingMenu">
                        
                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-blue">
                                <i class="bi bi-building"></i>
                            </div>
                            <span>Bookings</span>
                        </div>
                        
                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $bookingOpen ? 'show' : '' }}" id="bookingMenu">
                        <ul class="submenu">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booking.all') ? 'active' : '' }}"
                                href="{{ route('booking.all') }}">
                                    All Bookings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booking.create') ? 'active' : '' }}"
                                href="{{ route('booking.create') }}">
                                    Create Booking
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booking.paidbooking') ? 'active' : '' }}"
                                href="{{ route('booking.paidbooking') }}">
                                    Paid Bookings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booking.cancelledbooking') ? 'active' : '' }}"
                                href="{{ route('booking.cancelledbooking') }}">
                                    Canceled Bookings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booking.awaitingdetails') ? 'active' : '' }}"
                                href="{{ route('booking.awaitingdetails') }}">
                                    Awaiting Payment
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- ================= RESTAURANT MENU ================= --}}
                @php
                    $restaurantOpen = request()->routeIs('restaurant.*');
                @endphp

                <li class="nav-item">

                    <a class="nav-link d-flex justify-content-between align-items-center {{ $restaurantOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#restaurantMenu"
                    role="button"
                    aria-expanded="{{ $restaurantOpen ? 'true' : 'false' }}"
                    aria-controls="restaurantMenu">

                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-blue">
                                <i class="bi bi-shop"></i>
                            </div>
                            <span>Restaurant</span>
                        </div>

                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $restaurantOpen ? 'show' : '' }}" id="restaurantMenu">
                        <ul class="submenu">

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.dashboard') ? 'active' : '' }}"
                                href="{{ route('restaurant.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.pos.*') ? 'active' : '' }}"
                                href="{{ route('restaurant.pos.index') }}">
                                    POS
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.orders') ? 'active' : '' }}"
                                href="{{ route('restaurant.orders') }}">
                                    Orders
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.menu') ? 'active' : '' }}"
                                href="{{ route('restaurant.menu') }}">
                                    Menu
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.inventory') ? 'active' : '' }}"
                                href="{{ route('restaurant.inventory') }}">
                                    Inventory
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.reservations') ? 'active' : '' }}"
                                href="{{ route('restaurant.reservations') }}">
                                    Reservations
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.table') ? 'active' : '' }}"
                                href="{{ route('restaurant.table') }}">
                                    Tables
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.waitlist') ? 'active' : '' }}"
                                href="{{ route('restaurant.waitlist') }}">
                                    Waitlist
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.staff') ? 'active' : '' }}"
                                href="{{ route('restaurant.staff') }}">
                                    Staff Management
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.analytics') ? 'active' : '' }}"
                                href="{{ route('restaurant.analytics') }}">
                                    Analytics
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.qr') ? 'active' : '' }}"
                                href="{{ route('restaurant.qr') }}">
                                    QR Generator
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('restaurant.settings') ? 'active' : '' }}"
                                href="{{ route('restaurant.settings') }}">
                                    Settings
                                </a>
                            </li>

                        </ul>
                    </div>

                </li>

                <!-- ================================ -->
                <!-- BLOGS MANAGEMENT -->
                <!-- ================================ -->
                @php
                    $blogsOpen = request()->routeIs('blogs.*');
                @endphp

                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $blogsOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#blogsMenu"
                    role="button"
                    aria-expanded="{{ $blogsOpen ? 'true' : 'false' }}"
                    aria-controls="blogsMenu">
                        
                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-red">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <span>Blogs</span>
                        </div>
                        
                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $blogsOpen ? 'show' : '' }}" id="blogsMenu">
                        <ul class="submenu">
                            <li class="nav-item">
                                <a href="{{ route('blogs.index') }}"
                                class="nav-link {{ request()->routeIs('blogs.index') ? 'active' : '' }}">
                                    All Blogs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('blogs.create') }}"
                                class="nav-link {{ request()->routeIs('blogs.create') ? 'active' : '' }}">
                                    Add New
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('blogs.categories.index') }}"
                                class="nav-link {{ request()->routeIs('blogs.categories.*') ? 'active' : '' }}">
                                    Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('blogs.tags.index') }}"
                                class="nav-link {{ request()->routeIs('blogs.tags.*') ? 'active' : '' }}">
                                    Tags
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

        
                <!-- Comments -->
                <li class="nav-item">
                    <a href="{{ route('comments.index') }}"
                    class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('comments.*') ? 'active' : '' }}">
                        <div class="sidebar-icon-box icon-violet">
                            <i class="bi bi-chat"></i>
                        </div>
                        <span>Comments</span>
                    </a>
                </li>

                <!-- Newsletter -->
                <li class="nav-item">
                    <a href="{{ route('newsletter.index') }}"
                    class="nav-link {{ request()->routeIs('newsletter.*') ? 'active' : '' }}">
                        <div class="sidebar-icon-box icon-gray">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <span>Newslatter</span>
                    </a>
                </li>

                <!-- Support Tickets -->
                <li class="nav-item">
                    <a href="{{ route('support.index') }}"
                    class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('support.*') ? 'active' : '' }}">
                        <div class="sidebar-icon-box icon-pink">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <span>Support Ticket</span>
                    </a>
                </li>

                <!-- ================================ -->
                <!-- PAGES MANAGEMENT -->
                <!-- ================================ -->
                @php
                    $pagesOpen = request()->routeIs('pages.*');
                @endphp

                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $pagesOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#pagesMenu"
                    role="button"
                    aria-expanded="{{ $pagesOpen ? 'true' : 'false' }}"
                    aria-controls="pagesMenu">
                        
                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-indigo">
                                <i class="bi bi-archive"></i>
                            </div>
                            <span>Pages</span>
                        </div>
                        
                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $pagesOpen ? 'show' : '' }}" id="pagesMenu">
                        <ul class="submenu">
                            <li class="nav-item">
                                <a href="{{ route('pages.index') }}"
                                class="nav-link {{ request()->routeIs('pages.index') ? 'active' : '' }}">
                                    All Pages
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pages.create') }}"
                                class="nav-link {{ request()->routeIs('pages.create') ? 'active' : '' }}">
                                    Add New
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Media -->
                <li class="nav-item">
                    <a href="{{ route('media.index') }}"
                    class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('media.*') ? 'active' : '' }}">
                        <div class="sidebar-icon-box icon-green">
                            <i class="bi bi-camera"></i>
                        </div>
                        <span>Media</span>
                    </a>
                </li>

                <!-- Contacts -->
                <li class="nav-item">
                    <a href="{{ route('contacts.index') }}"
                    class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
                        <div class="sidebar-icon-box icon-violet">
                            <i class="bi bi-send"></i>
                        </div>
                        <span>Contacts</span>
                    </a>
                </li>

                <!-- ================================ -->
                <!-- USERS & ROLES MANAGEMENT -->
                <!-- ================================ -->
                @php
                    $usersOpen = request()->routeIs('users.*') || request()->routeIs('roles.*');
                @endphp

                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $usersOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#usersMenu"
                    role="button"
                    aria-expanded="{{ $usersOpen ? 'true' : 'false' }}"
                    aria-controls="usersMenu">
                        
                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-sky">
                                <i class="bi bi-people"></i>
                            </div>
                            <span>Users</span>
                        </div>
                        
                        <i class="bi bi-chevron-right"></i>
                    </a>

                    <div class="collapse {{ $usersOpen ? 'show' : '' }}" id="usersMenu">
                        <ul class="submenu">
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}"
                                class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">
                                    All Users
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('users.create') }}"
                                class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}">
                                    Add User
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('roles.index') }}"
                                class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                    Role & Permissions
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Appearance -->
                @php
                    $appearanceOpen = request()->routeIs('appearance.*');
                @endphp

                <li class="nav-item">

                    <a class="nav-link d-flex justify-content-between align-items-center {{ $appearanceOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#appearanceMenu"
                    role="button"
                    aria-expanded="{{ $appearanceOpen ? 'true' : 'false' }}">

                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-emerald">
                                <i class="bi bi-palette"></i>
                            </div>
                            <span>Appearance</span>
                        </div>

                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $appearanceOpen ? 'show' : '' }}" id="appearanceMenu">
                        <ul class="submenu">

                            <li class="nav-item">
                                <a href="{{ route('appearance.menus') }}"
                                class="nav-link {{ request()->routeIs('appearance.menus') ? 'active' : '' }}">
                                    Menus
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('appearance.customize') }}"
                                class="nav-link {{ request()->routeIs('appearance.customize') ? 'active' : '' }}">
                                    Customize
                                </a>
                            </li>

                        </ul>
                    </div>

                </li>

                <!-- Settings -->
                @php
                    $settingsOpen = request()->routeIs('settings.*');
                @endphp

                <li class="nav-item">

                    <a class="nav-link d-flex justify-content-between align-items-center {{ $settingsOpen ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#settingsMenu"
                    role="button"
                    aria-expanded="{{ $settingsOpen ? 'true' : 'false' }}"
                    aria-controls="settingMenu">

                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-icon-box icon-amber">
                                <i class="bi bi-gear"></i>
                            </div>
                            <span>Settings</span>
                        </div>

                        <i class="bi bi-chevron-right small"></i>
                    </a>

                    <div class="collapse {{ $settingsOpen ? 'show' : '' }}" id="settingsMenu">
                        <ul class="submenu">

                            <li><a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.index') ? 'active' : '' }}">Hotel Settings</a></li>
                            <li><a href="{{ route('settings.email') }}" class="nav-link {{ request()->routeIs('settings.email') ? 'active' : '' }}">Email Settings</a></li>
                            <li><a href="{{ route('settings.payment') }}" class="nav-link {{ request()->routeIs('settings.payment') ? 'active' : '' }}">Payment Gateways</a></li>
                            <li><a href="{{ route('settings.currency') }}" class="nav-link {{ request()->routeIs('settings.currency') ? 'active' : '' }}">Currency Settings</a></li>
                            <li><a href="{{ route('settings.page') }}" class="nav-link {{ request()->routeIs('settings.page') ? 'active' : '' }}">Page Settings</a></li>
                            <li><a href="{{ route('settings.authentication') }}" class="nav-link {{ request()->routeIs('settings.authentication') ? 'active' : '' }}">Authentication Settings</a></li>
                            <li><a href="{{ route('settings.sms') }}" class="nav-link {{ request()->routeIs('settings.sms') ? 'active' : '' }}">SMS Gateway</a></li>
                            <li><a href="{{ route('settings.email_template') }}" class="nav-link {{ request()->routeIs('settings.email_template') ? 'active' : '' }}">Email Template</a></li>
                            <li><a href="{{ route('settings.sms_template') }}" class="nav-link {{ request()->routeIs('settings.sms_template') ? 'active' : '' }}">SMS Template</a></li>
                            <li><a href="{{ route('settings.language') }}" class="nav-link {{ request()->routeIs('settings.language') ? 'active' : '' }}">Language</a></li>
                            <li><a href="{{ route('settings.translation') }}" class="nav-link {{ request()->routeIs('settings.translation') ? 'active' : '' }}">Translation</a></li>
                            <li><a href="{{ route('settings.taxes') }}" class="nav-link {{ request()->routeIs('settings.taxes') ? 'active' : '' }}">Taxes</a></li>
                            <li><a href="{{ route('settings.filesystem') }}" class="nav-link {{ request()->routeIs('settings.filesystem') ? 'active' : '' }}">File System & Cache</a></li>
                            <li><a href="{{ route('settings.social_login') }}" class="nav-link {{ request()->routeIs('settings.social_login') ? 'active' : '' }}">Social Media Login</a></li>
                            <li><a href="{{ route('settings.invoice') }}" class="nav-link {{ request()->routeIs('settings.invoice') ? 'active' : '' }}x     ">Invoice Setting</a></li>

                        </ul>
                    </div>

                </li>
                <!-- Profile -->
                <li class="nav-item">
                    <a href="{{ route('profile.index') }}" class="nav-link d-flex align-items-center gap-2">
                        <div class="sidebar-icon-box icon-slate">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <span>Profile Setting</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- ======================================== -->
        <!-- MAIN CONTENT AREA -->
        <!-- ======================================== -->
        <main class="content {{ request()->routeIs('settings.*') || request()->routeIs('restaurant.*') ? 'p-0' : 'p-4' }}">
            @yield('content')
        </main>
    </div>

    <!-- ============================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================ -->
    
    <!-- Bootstrap JS Bundle (Required for collapse functionality) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        document.getElementById('sidebarToggle')
            .addEventListener('click', function () {
                document.querySelector('.sidebar')
                    .classList.toggle('collapsed');
            });
    </script>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Page Specific Scripts -->
    @yield('scripts')
</body>
</html>



