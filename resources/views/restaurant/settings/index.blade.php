@extends('layouts.admin')
@section('content')
<style>
/* ============================================================
       NAVBAR
    ============================================================ */
    .nav-bar {
        width: 100%;
        background: #ffffff;
        border-bottom: 1px solid #e8eaed;
        padding: 0 24px;
        height: 62px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 999;
    }
    .nav-search-wrap {
        position: relative;
        width: 300px;
    }
    .nav-search-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        width: 16px;
        height: 16px;
    }
    .nav-search-input {
        width: 100%;
        height: 40px;
        border: 1.5px solid #d1d5db;
        border-radius: 999px;
        padding: 0 16px 0 38px;
        font-size: 13.5px;
        color: #374151;
        background: #ffffff;
        outline: none;
    }
    .nav-search-input:focus {
        border-color: #6ee7b7;
        box-shadow: 0 0 0 3px rgba(110,231,183,0.2);
    }
    .nav-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    /* Bell */
    .bell-wrapper { position: relative; }
    .nav-bell {
        position: relative;
        cursor: pointer;
        display: flex;
        align-items: center;
        color: #4b5563;
    }
    .nav-bell:hover { color: #2563eb; }
    .nav-bell svg { width: 22px; height: 22px; }
    .nav-bell-badge {
        position: absolute;
        top: -5px; right: -6px;
        background: #ef4444;
        color: #fff;
        font-size: 9.5px;
        font-weight: 700;
        border-radius: 50%;
        width: 17px; height: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Notification popup */
    .notification-popup {
        position: absolute;
        top: calc(100% + 14px);
        right: -10px;
        width: 340px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.13);
        border: 1px solid #e8eaed;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transform: translateY(6px);
        transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s;
        overflow: hidden;
    }
    .bell-wrapper:hover .notification-popup {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .notif-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 18px 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .notif-header-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .notif-mark-read { font-size: 13px; font-weight: 500; color: #3b82f6; cursor: pointer; border: none; background: none; padding: 0; }
    .notif-list { max-height: 300px; overflow-y: auto; }
    .notif-item {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 14px 18px; border-bottom: 1px solid #f8fafc;
        cursor: pointer; transition: background 0.12s;
    }
    .notif-item:last-child { border-bottom: none; }
    .notif-item:hover { background: #f8fafc; }
    .notif-icon { width: 22px; height: 22px; color: #93c5fd; margin-top: 2px; flex-shrink: 0; }
    .notif-content { flex: 1; min-width: 0; }
    .notif-title { font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
    .notif-desc { font-size: 12px; color: #64748b; margin-bottom: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .notif-time { font-size: 11.5px; color: #94a3b8; }
    .notif-dot { width: 8px; height: 8px; background: #3b82f6; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
    .notif-footer { padding: 12px 18px; border-top: 1px solid #f1f5f9; text-align: center; }
    .notif-footer a { font-size: 13.5px; font-weight: 600; color: #3b82f6; text-decoration: none; }

    /* Orders btn */
    .nav-orders-btn {
        font-size: 14px; font-weight: 700; color: #fff;
        background: #22c55e; text-decoration: none;
        padding: 8px 22px; border-radius: 8px;
        display: inline-block; transition: background 0.15s;
    }
    .nav-orders-btn:hover { background: #16a34a; color: #fff; }

    /* Admin user block */
    .nav-admin-block {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .nav-admin-icon {
        width: 34px; height: 34px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
    }
    .nav-admin-icon svg { width: 18px; height: 18px; }
    .nav-admin-text { display: flex; flex-direction: column; }
    .nav-admin-name { font-size: 13.5px; font-weight: 700; color: #0f172a; line-height: 1.2; }
    .nav-admin-role {
        font-size: 11.5px;
        font-weight: 700;
        color: #dc2626;
        background: #fee2e2;
        padding: 1px 8px;
        border-radius: 99px;
        display: inline-block;
        margin-top: 2px;
        line-height: 1.5;
    }

    /* Settings + Logout icons */
    .nav-icon-btn {
        cursor: pointer;
        color: #6b7280;
        display: flex;
        align-items: center;
        background: none;
        border: none;
        padding: 0;
    }
    .nav-icon-btn svg { width: 22px; height: 22px; }
    .nav-icon-btn:hover { color: #2563eb; }
    .nav-icon-btn.logout:hover { color: #dc2626; }

    /* ============================================================
       TOAST
    ============================================================ */
    .toast-popup {
        display: none;
        position: fixed;
        top: 24px; right: 24px;
        z-index: 999999;
        background: #1a1a2e;
        color: #fff;
        padding: 16px 22px;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.25);
        font-size: 14px; font-weight: 500;
        min-width: 280px;
        align-items: center;
        gap: 12px;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .toast-popup svg { width: 20px; height: 20px; flex-shrink: 0; color: #4ade80; }

    /* ============================================================
       PAGE
    ============================================================ */
    .settings-page {
        background: #f8f9fb;
        min-height: calc(100vh - 62px);
        padding: 40px 48px 60px;
    }
    .settings-page-title {
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 4px;
        letter-spacing: -0.5px;
    }
    .settings-page-subtitle {
        font-size: 14px;
        color: #64748b;
        margin: 0 0 32px;
    }

    /* ============================================================
       SETTINGS CARD
    ============================================================ */
    .settings-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e8edf2;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        padding: 32px 36px 36px;
        margin-bottom: 24px;
    }

    /* Card header */
    .card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
    }
    .card-heading svg {
        width: 22px; height: 22px;
        color: #0f172a;
        flex-shrink: 0;
    }
    .card-heading-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .card-heading-sub {
        font-size: 13.5px;
        color: #94a3b8;
        margin: 0 0 28px;
    }

    /* Two-column grid */
    .fields-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px 40px;
        margin-bottom: 28px;
    }
    .fields-grid.one-col {
        grid-template-columns: 1fr;
    }

    /* Field */
    .field-label {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .field-value {
        font-size: 14.5px;
        color: #64748b;
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        min-height: 44px;
        display: flex;
        align-items: center;
    }
    .field-input {
        width: 100%;
        font-size: 14.5px;
        color: #374151;
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        outline: none;
        box-sizing: border-box;
        height: 44px;
    }
    .field-input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(110,231,183,0.2);
    }

    /* Custom select */
    .field-select-wrap { position: relative; }
    .field-select {
        width: 100%;
        height: 44px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 0 36px 0 14px;
        font-size: 14px;
        color: #374151;
        background: #fff;
        outline: none;
        appearance: none;
        cursor: pointer;
        box-sizing: border-box;
    }
    .field-select:focus { border-color: #10b981; }
    .field-select-wrap svg {
        position: absolute;
        right: 12px; top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #94a3b8;
        width: 16px; height: 16px;
    }

    /* File input */
    .field-file-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 14px;
        background: #fff;
        height: 44px;
        box-sizing: border-box;
    }
    .field-file-wrap svg {
        width: 22px; height: 22px;
        color: #94a3b8;
        flex-shrink: 0;
    }
    .field-file-wrap input[type="file"] {
        font-size: 13.5px;
        color: #374151;
        border: none;
        outline: none;
        background: transparent;
        flex: 1;
        cursor: pointer;
    }

    /* ============================================================
       TOGGLE SWITCH
    ============================================================ */
    .toggle-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 18px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .toggle-row:last-of-type { border-bottom: none; padding-bottom: 0; }
    .toggle-row:first-of-type { padding-top: 0; }
    .toggle-info {}
    .toggle-title {
        font-size: 14.5px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 3px;
    }
    .toggle-desc {
        font-size: 13px;
        color: #94a3b8;
    }

    /* The switch itself */
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 28px;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .switch input { opacity: 0; width: 0; height: 0; }
    .switch-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background: #d1d5db;
        border-radius: 999px;
        transition: background 0.2s;
    }
    .switch-slider:before {
        content: '';
        position: absolute;
        height: 22px; width: 22px;
        left: 3px; bottom: 3px;
        background: #fff;
        border-radius: 50%;
        transition: transform 0.2s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
    }
    .switch input:checked + .switch-slider { background: #16a34a; }
    .switch input:checked + .switch-slider:before { transform: translateX(22px); }

    /* ============================================================
       SAVE BUTTON
    ============================================================ */
    .btn-save {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #16a34a;
        color: #fff;
        font-size: 14.5px;
        font-weight: 700;
        padding: 11px 26px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: background 0.15s;
        margin-top: 24px;
    }
    .btn-save:hover { background: #15803d; }
    .btn-save svg { width: 18px; height: 18px; }

    /* Max guests input */
    .max-guests-input {
        width: 100%;
        max-width: 200px;
        height: 44px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 14.5px;
        color: #374151;
        outline: none;
        box-sizing: border-box;
        background: #fff;
    }
    .max-guests-input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(110,231,183,0.2);
    }
</style>

<!-- ============================================================
     NAVBAR
============================================================ -->
<nav class="nav-bar">

    <!-- Left: Search -->
    <div class="nav-search-wrap">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" class="nav-search-input" placeholder="Search orders, items...">
    </div>

    <!-- Right -->
    <div class="nav-right">

        <!-- Bell -->
        <div class="bell-wrapper">
            <div class="nav-bell">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <span class="nav-bell-badge">9</span>
            </div>
            <div class="notification-popup">
                <div class="notif-header">
                    <span class="notif-header-title">Notifications</span>
                    <button class="notif-mark-read">Mark all read</button>
                </div>
                <div class="notif-list">
                    <div class="notif-item">
                        <svg class="notif-icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <div class="notif-content">
                            <div class="notif-title">Order #ORD-20260212-0297 - Delivered</div>
                            <div class="notif-desc">Order #ORD-20260212-0297 is now delivered</div>
                            <div class="notif-time">12 days ago</div>
                        </div>
                        <div class="notif-dot"></div>
                    </div>
                    <div class="notif-item">
                        <svg class="notif-icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <div class="notif-content">
                            <div class="notif-title">Order #ORD-20260212-0280 - New</div>
                            <div class="notif-desc">Order #ORD-20260212-0280 has been placed</div>
                            <div class="notif-time">12 days ago</div>
                        </div>
                        <div class="notif-dot"></div>
                    </div>
                </div>
                <div class="notif-footer"><a href="#">View All Notifications</a></div>
            </div>
        </div>

        <!-- Orders -->
        <a href="#" class="nav-orders-btn">Orders</a>

        {{-- <!-- Admin User -->
        <div class="nav-admin-block">
            <div class="nav-admin-icon">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="nav-admin-text">
                <span class="nav-admin-name">Admin User</span>
                <span class="nav-admin-role">Administrator</span>
            </div>
        </div> --}}

        <!-- Settings Icon -->
        <button class="nav-icon-btn">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
            </svg>
        </button>

        <!-- Logout Icon -->
        {{-- <button class="nav-icon-btn logout">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
        </button> --}}

    </div>
</nav>


<!-- ============================================================
     TOAST
============================================================ -->
<div id="toastPopup" class="toast-popup">
    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toastMsg">Settings saved successfully!</span>
</div>


<!-- ============================================================
     PAGE BODY
============================================================ -->
<div class="settings-page">

    <h1 class="settings-page-title">Settings</h1>
    <p class="settings-page-subtitle">System Settings</p>

    <!-- ── 1. PROFILE ──────────────────────────────────────── -->
    <div class="settings-card">
        <div class="card-heading">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
            <span class="card-heading-title">Profile</span>
        </div>
        <p class="card-heading-sub">Profile</p>

        <div class="fields-grid">
            <div>
                <div class="field-label">Email Address</div>
                <div class="field-value">admin@restaurant.com</div>
            </div>
            <div>
                <div class="field-label">Role</div>
                <div class="field-value">admin</div>
            </div>
        </div>

        <button class="btn-save" onclick="showToast('Profile saved!')">
            <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/>
                <polyline points="7 3 7 8 15 8"/>
            </svg>
            Save
        </button>
    </div>

    <!-- ── 2. NOTIFICATION SETTINGS ────────────────────────── -->
    <div class="settings-card">
        <div class="card-heading">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span class="card-heading-title">Notification Settings</span>
        </div>
        <p class="card-heading-sub">Configure how you receive notifications</p>

        <div class="toggle-row">
            <div class="toggle-info">
                <div class="toggle-title">Push Notifications</div>
                <div class="toggle-desc">Receive real-time notifications for new orders</div>
            </div>
            <label class="switch">
                <input type="checkbox" checked onchange="handleToggle(this,'Push Notifications')">
                <span class="switch-slider"></span>
            </label>
        </div>

        <div class="toggle-row">
            <div class="toggle-info">
                <div class="toggle-title">Email Alerts</div>
                <div class="toggle-desc">Get email notifications for important events</div>
            </div>
            <label class="switch">
                <input type="checkbox" onchange="handleToggle(this,'Email Alerts')">
                <span class="switch-slider"></span>
            </label>
        </div>

        <div class="toggle-row">
            <div class="toggle-info">
                <div class="toggle-title">Auto Refresh Dashboard</div>
                <div class="toggle-desc">Automatically refresh dashboard data</div>
            </div>
            <label class="switch">
                <input type="checkbox" checked onchange="handleToggle(this,'Auto Refresh Dashboard')">
                <span class="switch-slider"></span>
            </label>
        </div>
    </div>

    <!-- ── 3. SYSTEM SETTINGS ──────────────────────────────── -->
    <div class="settings-card">
        <div class="card-heading">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <ellipse cx="12" cy="5" rx="9" ry="3"/>
                <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/>
                <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>
            </svg>
            <span class="card-heading-title">System Settings</span>
        </div>
        <p class="card-heading-sub">System Settings</p>

        <div class="fields-grid">
            <div>
                <div class="field-label">Default Language</div>
                <div class="field-select-wrap">
                    <select class="field-select">
                        <option selected>English</option>
                        <option>Spanish</option>
                        <option>French</option>
                        <option>German</option>
                        <option>Arabic</option>
                        <option>Bengali</option>
                    </select>
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>
            <div>
                <div class="field-label">Currency Code</div>
                <div class="field-select-wrap">
                    <select class="field-select">
                        <option selected>USD - US Dollar ($)</option>
                        <option>EUR - Euro (€)</option>
                        <option>GBP - British Pound (£)</option>
                        <option>BDT - Bangladeshi Taka (৳)</option>
                        <option>INR - Indian Rupee (₹)</option>
                        <option>JPY - Japanese Yen (¥)</option>
                    </select>
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>
        </div>

        <div class="fields-grid one-col" style="margin-bottom:0;">
            <div>
                <div class="field-label">Currency Locale</div>
                <div class="field-select-wrap" style="max-width:320px;">
                    <select class="field-select">
                        <option selected>en-US - English (US)</option>
                        <option>en-GB - English (UK)</option>
                        <option>fr-FR - French (France)</option>
                        <option>de-DE - German (Germany)</option>
                        <option>bn-BD - Bengali (Bangladesh)</option>
                    </select>
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- ── 4. RESERVATIONS ─────────────────────────────────── -->
    <div class="settings-card">
        <div class="card-heading">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="2" y1="12" x2="22" y2="12"/>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
            </svg>
            <span class="card-heading-title">Reservations</span>
        </div>
        <p class="card-heading-sub">Configure reservation widget</p>

        <div class="toggle-row" style="margin-bottom:24px;">
            <div class="toggle-info">
                <div class="toggle-title">Enable reservations</div>
                <div class="toggle-desc">Show "Book a table" and allow requests</div>
            </div>
            <label class="switch">
                <input type="checkbox" checked onchange="handleToggle(this,'Reservations')">
                <span class="switch-slider"></span>
            </label>
        </div>

        <div style="margin-bottom:0;">
            <div class="field-label">Max guests</div>
            <input type="number" class="max-guests-input" value="10" min="1" max="500">
        </div>

        <button class="btn-save" onclick="showToast('Reservation settings saved!')">
            <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/>
                <polyline points="7 3 7 8 15 8"/>
            </svg>
            Save Settings
        </button>
    </div>

    <!-- ── 5. APPEARANCE ───────────────────────────────────── -->
    <div class="settings-card">
        <div class="card-heading">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="13.5" cy="6.5" r="0.5" fill="currentColor"/>
                <circle cx="17.5" cy="10.5" r="0.5" fill="currentColor"/>
                <circle cx="8.5" cy="7.5" r="0.5" fill="currentColor"/>
                <circle cx="6.5" cy="12.5" r="0.5" fill="currentColor"/>
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10c.28 0 .48-.22.48-.5 0-.24-.1-.47-.26-.65a1.6 1.6 0 0 1-.37-1.03c0-.9.73-1.62 1.63-1.62H15c2.76 0 5-2.24 5-5 0-4.42-3.58-8-8-8z"/>
            </svg>
            <span class="card-heading-title">Appearance</span>
        </div>
        <p class="card-heading-sub">Appearance</p>

        <div class="fields-grid">
            <div>
                <div class="field-label">Site Name</div>
                <input type="text" class="field-input" value="DineQscan">
            </div>
            <div>
                <div class="field-label">Logo</div>
                <div class="field-file-wrap">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                    </svg>
                    <input type="file" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    <!-- ── 6. CONTACT INFORMATION ──────────────────────────── -->
    <div class="settings-card">
        <div class="card-heading">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="2" y1="12" x2="22" y2="12"/>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
            </svg>
            <span class="card-heading-title">Contact Information</span>
        </div>
        <p class="card-heading-sub">Contact Information</p>

        <div class="fields-grid">
            <div>
                <div class="field-label">Phone</div>
                <input type="tel" class="field-input" value="01754713136">
            </div>
            <div>
                <div class="field-label">Email</div>
                <input type="email" class="field-input" value="rz.tutul@gmail.com">
            </div>
        </div>

        <div style="margin-bottom:0;">
            <div class="field-label">Address</div>
            <input type="text" class="field-input" value="Siraj Tower, Badda Link Road, Dhaka">
        </div>

        <button class="btn-save" onclick="showToast('Contact info saved!')">
            <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/>
                <polyline points="7 3 7 8 15 8"/>
            </svg>
            Save Settings
        </button>
    </div>

</div><!-- end .settings-page -->


<script>
/* Toast */
var toastTimer = null;
function showToast(msg) {
    var t = document.getElementById('toastPopup');
    document.getElementById('toastMsg').textContent = msg || 'Settings saved!';
    t.style.opacity = '0';
    t.style.transform = 'translateY(-10px)';
    t.style.display = 'flex';
    setTimeout(function(){ t.style.opacity='1'; t.style.transform='translateY(0)'; }, 10);
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function(){
        t.style.opacity='0'; t.style.transform='translateY(-10px)';
        setTimeout(function(){ t.style.display='none'; }, 300);
    }, 3000);
}

/* Toggle handler */
function handleToggle(cb, label) {
    showToast(label + (cb.checked ? ' enabled!' : ' disabled!'));
}
</script>

@endsection 

