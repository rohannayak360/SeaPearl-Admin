@extends('layouts.admin')
@section('content')

<!-- ============================================================
     NAVBAR FIXED
============================================================ -->
@include('restaurant.partials.top-nav')

<!-- TOAST -->
<div id="toastPopup" class="toast-popup">
    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toastMsg">Status updated!</span>
</div>


<!-- PAGE -->
<div class="tm-page">

    <!-- Header -->
    <div class="tm-header">
        <div>
            <h1 class="tm-title">Table Management</h1>
            <p class="tm-subtitle">Manage restaurant tables, track availability, and monitor status</p>
        </div>
        <button class="btn-add-table" onclick="document.getElementById('addTableModal').style.display='flex'">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Table
        </button>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="stat-card">
            <div>
                <div class="stat-label">Available</div>
                <div class="stat-value green" id="stat-available">2</div>
            </div>
            <svg class="stat-icon green" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/></svg>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Occupied</div>
                <div class="stat-value red" id="stat-occupied">4</div>
            </div>
            <svg class="stat-icon red" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Reserved</div>
                <div class="stat-value blue" id="stat-reserved">1</div>
            </div>
            <svg class="stat-icon blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Cleaning</div>
                <div class="stat-value yellow" id="stat-cleaning">0</div>
            </div>
            <svg class="stat-icon yellow" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="7" x2="12" y2="13"/> <circle cx="12" cy="17" r="1.2" fill="currentColor" stroke="none"/></svg>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Out of Service</div>
                <div class="stat-value gray" id="stat-oos">1</div>
            </div>
            <svg class="stat-icon gray" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="filter-search-wrap">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="tableSearch" class="filter-search-input" placeholder="Search tables..." oninput="filterTables()">
        </div>
        <div class="filter-divider"></div>
        <div class="filter-group">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            <select id="statusFilter" class="filter-select" onchange="filterTables()">
                <option value="">All Statuses</option>
                <option value="available">Available</option>
                <option value="occupied">Occupied</option>
                <option value="reserved">Reserved</option>
                <option value="cleaning">Cleaning</option>
                <option value="out_of_service">Out of Service</option>
            </select>
        </div>
        <div class="filter-divider"></div>
        <div class="filter-group">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <select id="areaFilter" class="filter-select" onchange="filterTables()">
                <option value="">All Areas</option>
                <option value="Main Dining">Main Dining</option>
                <option value="outdoors">outdoors</option>
                <option value="Patio">Patio</option>
                <option value="Private Room">Private Room</option>
            </select>
        </div>
        <div class="filter-divider"></div>
        <button class="btn-refresh" onclick="filterTables()">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
            Refresh
        </button>
    </div>

    <!-- Table Cards -->
    <div id="tableGrid" class="table-grid">

        <!-- Table 1 -->
        <div class="table-card" data-name="Table 1" data-area="Main Dining" data-status="occupied">
            <div class="tc-header">
                <span class="tc-name">Table 1</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status occupied">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                occupied
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 2 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Main Dining</div>
            <p class="tc-occupied-time">Occupied: 10:43:18 PM</p>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs active" onclick="changeStatus(this,'occupied')">occupied</button>
                <button class="btn-qs" onclick="changeStatus(this,'reserved')">reserved</button>
            </div>
        </div>

        <!-- Table 10 -->
        <div class="table-card" data-name="Table 10" data-area="outdoors" data-status="available">
            <div class="tc-header">
                <span class="tc-name">Table 10</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status available">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/></svg>
                available
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 4 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>outdoors</div>
            <p class="tc-occupied-time">balcony</p>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs active" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs" onclick="changeStatus(this,'occupied')">occupied</button>
                <button class="btn-qs" onclick="changeStatus(this,'reserved')">reserved</button>
            </div>
        </div>

        <!-- Table 2 -->
        <div class="table-card" data-name="Table 2" data-area="Main Dining" data-status="out_of_service">
            <div class="tc-header">
                <span class="tc-name">Table 2</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status out_of_service">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                out_of_service
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 4 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Main Dining</div>
            <p class="tc-occupied-time">Occupied: 2:22:04 AM</p>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs" onclick="changeStatus(this,'occupied')">occupied</button>
            </div>
        </div>

        <!-- Table 3 -->
        <div class="table-card" data-name="Table 3" data-area="Main Dining" data-status="occupied">
            <div class="tc-header">
                <span class="tc-name">Table 3</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status occupied">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                occupied
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 4 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Main Dining</div>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs active" onclick="changeStatus(this,'occupied')">occupied</button>
                <button class="btn-qs" onclick="changeStatus(this,'reserved')">reserved</button>
                <button class="btn-qs" onclick="changeStatus(this,'cleaning')">cleaning</button>
                <button class="btn-qs" onclick="changeStatus(this,'out_of_service')">out_of_service</button>
            </div>
        </div>

        <!-- Table 4 -->
        <div class="table-card" data-name="Table 4" data-area="Main Dining" data-status="occupied">
            <div class="tc-header">
                <span class="tc-name">Table 4</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status occupied">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                occupied
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 6 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Main Dining</div>
            <p class="tc-occupied-time">Occupied: 3:52:11 AM</p>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs active" onclick="changeStatus(this,'occupied')">occupied</button>
                <button class="btn-qs" onclick="changeStatus(this,'reserved')">reserved</button>
                <button class="btn-qs" onclick="changeStatus(this,'cleaning')">cleaning</button>
                <button class="btn-qs" onclick="changeStatus(this,'out_of_service')">out_of_service</button>
            </div>
        </div>

        <!-- Table 6 -->
        <div class="table-card" data-name="Table 6" data-area="Patio" data-status="available">
            <div class="tc-header">
                <span class="tc-name">Table 6</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status available">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/></svg>
                available
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 4 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Patio</div>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs active" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs" onclick="changeStatus(this,'occupied')">occupied</button>
                <button class="btn-qs" onclick="changeStatus(this,'reserved')">reserved</button>
                <button class="btn-qs" onclick="changeStatus(this,'cleaning')">cleaning</button>
                <button class="btn-qs" onclick="changeStatus(this,'out_of_service')">out_of_service</button>
            </div>
        </div>

        <!-- Table 7 -->
        <div class="table-card" data-name="Table 7" data-area="Private Room" data-status="occupied">
            <div class="tc-header">
                <span class="tc-name">Table 7</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status occupied">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                occupied
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 8 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Private Room</div>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs active" onclick="changeStatus(this,'occupied')">occupied</button>
                <button class="btn-qs" onclick="changeStatus(this,'reserved')">reserved</button>
                <button class="btn-qs" onclick="changeStatus(this,'cleaning')">cleaning</button>
                <button class="btn-qs" onclick="changeStatus(this,'out_of_service')">out_of_service</button>
            </div>
        </div>

        <!-- Table 8 -->
        <div class="table-card" data-name="Table 8" data-area="Private Room" data-status="reserved">
            <div class="tc-header">
                <span class="tc-name">Table 8</span>
                <div class="tc-actions">
                    <button title="Edit"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                    <button title="Delete" onclick="deleteTable(this)"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
                </div>
            </div>
            <span class="tc-status reserved">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                reserved
            </span>
            <div class="tc-divider"></div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Capacity: 10 guests</div>
            <div class="tc-info-row"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Private Room</div>
            <div class="tc-divider"></div>
            <div class="tc-qs-label">Quick Status:</div>
            <div class="tc-qs-btns">
                <button class="btn-qs" onclick="changeStatus(this,'available')">available</button>
                <button class="btn-qs" onclick="changeStatus(this,'occupied')">occupied</button>
                <button class="btn-qs active" onclick="changeStatus(this,'reserved')">reserved</button>
                <button class="btn-qs" onclick="changeStatus(this,'cleaning')">cleaning</button>
                <button class="btn-qs" onclick="changeStatus(this,'out_of_service')">out_of_service</button>
            </div>
        </div>

    </div>

    <div id="noResults" style="display:none; text-align:center; padding:60px 24px; color:#94a3b8; font-size:15px;">
        <svg style="width:48px;height:48px;color:#cbd5e1;margin:0 auto 14px auto;display:block;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        No tables found
    </div>

</div>


<!-- ADD TABLE MODAL -->
<div id="addTableModal" class="modal-overlay">
    <div class="modal-box">
        <button class="modal-close" onclick="document.getElementById('addTableModal').style.display='none'">&times;</button>
        <h2 class="modal-title">Add Table</h2>
        <p class="modal-subtitle">Add a new table to your restaurant</p>
        <div class="form-group">
            <label class="form-label">Table Name <span>*</span></label>
            <input type="text" class="form-input" placeholder="e.g. Table 11">
        </div>
        <div class="form-group">
            <label class="form-label">Capacity <span>*</span></label>
            <input type="number" class="form-input" placeholder="Number of guests" min="1">
        </div>
        <div class="form-group">
            <label class="form-label">Area <span>*</span></label>
            <div class="form-select-wrap">
                <select class="form-select">
                    <option value="">Select area</option>
                    <option>Main Dining</option>
                    <option>outdoors</option>
                    <option>Patio</option>
                    <option>Private Room</option>
                </select>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Initial Status</label>
            <div class="form-select-wrap">
                <select class="form-select">
                    <option value="available">Available</option>
                    <option value="occupied">Occupied</option>
                    <option value="reserved">Reserved</option>
                    <option value="cleaning">Cleaning</option>
                    <option value="out_of_service">Out of Service</option>
                </select>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="document.getElementById('addTableModal').style.display='none'">Cancel</button>
            <button class="btn-submit">Add Table</button>
        </div>
    </div>
</div>


<script>
var toastTimer = null;

function showToast(message) {
    var toast = document.getElementById('toastPopup');
    document.getElementById('toastMsg').textContent = message;
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(-10px)';
    toast.style.display = 'flex';
    setTimeout(function() { toast.style.opacity = '1'; toast.style.transform = 'translateY(0)'; }, 10);
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function() {
        toast.style.opacity = '0'; toast.style.transform = 'translateY(-10px)';
        setTimeout(function() { toast.style.display = 'none'; }, 300);
    }, 3000);
}

var statusConfig = {
    available:      { label: 'available',      cls: 'available',      svgPath: '<circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/>' },
    occupied:       { label: 'occupied',       cls: 'occupied',       svgPath: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>' },
    reserved:       { label: 'reserved',       cls: 'reserved',       svgPath: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>' },
    cleaning:       { label: 'cleaning',       cls: 'cleaning',       svgPath: '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>' },
    out_of_service: { label: 'out_of_service', cls: 'out_of_service', svgPath: '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>' }
};

function changeStatus(btn, newStatus) {
    var card  = btn.closest('.table-card');
    card.dataset.status = newStatus;
    var badge = card.querySelector('.tc-status');
    var cfg   = statusConfig[newStatus];
    badge.className = 'tc-status ' + cfg.cls;
    badge.innerHTML = '<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">' + cfg.svgPath + '</svg> ' + cfg.label;
    card.querySelectorAll('.btn-qs').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    updateStats();
    showToast('Table status updated to "' + newStatus + '"');
}

function updateStats() {
    var cards  = document.querySelectorAll('.table-card');
    var counts = { available: 0, occupied: 0, reserved: 0, cleaning: 0, out_of_service: 0 };
    cards.forEach(function(c) { var s = c.dataset.status; if (counts[s] !== undefined) counts[s]++; });
    document.getElementById('stat-available').textContent = counts.available;
    document.getElementById('stat-occupied').textContent  = counts.occupied;
    document.getElementById('stat-reserved').textContent  = counts.reserved;
    document.getElementById('stat-cleaning').textContent  = counts.cleaning;
    document.getElementById('stat-oos').textContent       = counts.out_of_service;
}

function filterTables() {
    var search  = document.getElementById('tableSearch').value.toLowerCase();
    var status  = document.getElementById('statusFilter').value;
    var area    = document.getElementById('areaFilter').value;
    var cards   = document.querySelectorAll('.table-card');
    var visible = 0;
    cards.forEach(function(card) {
        var matchSearch = !search || (card.dataset.name || '').toLowerCase().includes(search);
        var matchStatus = !status || card.dataset.status === status;
        var matchArea   = !area   || card.dataset.area   === area;
        if (matchSearch && matchStatus && matchArea) { card.style.display = 'block'; visible++; }
        else { card.style.display = 'none'; }
    });
    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}

function deleteTable(btn) {
    var card = btn.closest('.table-card');
    var name = card.dataset.name;
    if (confirm('Delete ' + name + '?')) {
        card.style.transition = 'opacity 0.25s, transform 0.25s';
        card.style.opacity = '0';
        card.style.transform = 'scale(0.95)';
        setTimeout(function() { card.remove(); updateStats(); showToast(name + ' has been deleted'); }, 250);
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') document.getElementById('addTableModal').style.display = 'none';
});
document.getElementById('addTableModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
