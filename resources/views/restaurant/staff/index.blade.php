@extends('layouts.admin')
@section('content')

<!-- ============================================================
     NAVBAR
============================================================ -->
@include('restaurant.partials.top-nav')

<!-- ============================================================
     TOAST POPUP
============================================================ -->
<div id="toastPopup" class="toast-popup">
    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toastMsg">Staff member activated successfully!</span>
</div>


<!-- ============================================================
     PAGE
============================================================ -->
<div class="staff-page">

    <!-- Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Staff Management</h1>
            <p class="page-subtitle">Manage staff accounts, roles, and permissions</p>
        </div>
        <button class="btn-add-staff" onclick="document.getElementById('addStaffModal').style.display='flex'">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Staff Member
        </button>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <div class="filter-card-header">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            <span class="filter-card-title">Filters &amp; Search</span>
        </div>
        <div class="filter-row">
            <div class="filter-search-wrap">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="staffSearch" class="filter-search-input" placeholder="Search by name, email, or phone..." oninput="filterStaff()">
            </div>
            <div class="filter-role-wrap">
                <select id="roleFilter" class="filter-role-select" onchange="filterStaff()">
                    <option value="">All Roles</option>
                    <option>Admin</option>
                    <option>Waiter</option>
                    <option>Kitchen</option>
                    <option>Room Service</option>
                </select>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
        </div>
    </div>

    <!-- Staff Grid -->
    <div id="staffGrid" class="staff-grid">

        <!-- CARD: inactive Room Service — walter walter -->
        <div class="staff-card"
             data-name="walter walter"
             data-email="walter@walter.com"
             data-role="Room Service"
             data-phone=""
             data-active="0">
            <div class="card-top">
                <div class="card-user">
                    <div class="card-avatar">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <div class="card-name">walter walter</div>
                        <div class="card-email">walter@walter.com</div>
                    </div>
                </div>
                <div class="card-badges">
                    <span class="badge badge-room-service">Room Service</span>
                    <span class="badge badge-setup">Setup Required</span>
                </div>
            </div>
            <div class="card-info-row">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Joined Feb 12, 2026
            </div>
            <div class="card-permissions-label">Permissions:</div>
            <div class="card-permissions">
                <span class="perm-tag">pos</span>
                <span class="perm-tag">orders</span>
            </div>
            <div class="card-footer">
                <div class="card-footer-btns">
                    <button class="btn-edit" onclick="openEditModal(this)">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
                    </button>
                    <button class="btn-activate" onclick="toggleStaff(this,'activate')">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Activate
                    </button>
                </div>
                <span class="status-badge" style="background:#94a3b8;">Inactive</span>
            </div>
        </div>

        <!-- CARD: inactive Waiter — dadad adfaw -->
        <div class="staff-card"
             data-name="dadad adfaw"
             data-email="darufuku1@mailinator.com"
             data-role="Waiter"
             data-phone="+1 (555) 123-4567"
             data-active="0">
            <div class="card-top">
                <div class="card-user">
                    <div class="card-avatar">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <div class="card-name">dadad adfaw</div>
                        <div class="card-email">darufuku1@mailinator.com</div>
                    </div>
                </div>
                <span class="badge badge-waiter">Waiter</span>
            </div>
            <div class="card-info-row">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Joined Dec 18, 2025
            </div>
            <div class="card-permissions-label">Permissions:</div>
            <div class="card-permissions">
                <span class="perm-tag">pos</span>
                <span class="perm-tag">orders</span>
            </div>
            <div class="card-footer">
                <div class="card-footer-btns">
                    <button class="btn-edit" onclick="openEditModal(this)">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
                    </button>
                    <button class="btn-activate" onclick="toggleStaff(this,'activate')">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Activate
                    </button>
                </div>
                <span class="status-badge" style="background:#94a3b8;">Inactive</span>
            </div>
        </div>

        <!-- CARD: active Kitchen — Jon Snow -->
        <div class="staff-card"
             data-name="Jon Snow"
             data-email="rz.tutul@gmail.com"
             data-role="Kitchen"
             data-phone="032342432423"
             data-active="1">
            <div class="card-top">
                <div class="card-user">
                    <div class="card-avatar">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <div class="card-name">Jon Snow</div>
                        <div class="card-email">rz.tutul@gmail.com</div>
                    </div>
                </div>
                <span class="badge badge-kitchen">Kitchen</span>
            </div>
            <div class="card-info-row">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.77a16 16 0 0 0 6.29 6.29l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.93 16.92z"/></svg>
                032342432423
            </div>
            <div class="card-info-row">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Joined Sep 12, 2025
            </div>
            <div class="card-permissions-label">Permissions:</div>
            <div class="card-permissions">
                <span class="perm-tag">orders</span>
                <span class="perm-tag">menu</span>
            </div>
            <div class="card-footer">
                <div class="card-footer-btns">
                    <button class="btn-edit" onclick="openEditModal(this)">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
                    </button>
                    <button class="btn-deactivate" onclick="toggleStaff(this,'deactivate')">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Deactivate
                    </button>
                </div>
                <span class="status-badge">Active</span>
            </div>
        </div>

        <!-- CARD: active Waiter — Lisa Aram -->
        <div class="staff-card"
             data-name="Lisa Aram"
             data-email="darufuku@mailinator.com"
             data-role="Waiter"
             data-phone="+1 (267) 879-4811"
             data-active="1">
            <div class="card-top">
                <div class="card-user">
                    <div class="card-avatar">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <div class="card-name">Lisa Aram</div>
                        <div class="card-email">darufuku@mailinator.com</div>
                    </div>
                </div>
                <span class="badge badge-waiter">Waiter</span>
            </div>
            <div class="card-info-row">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.77a16 16 0 0 0 6.29 6.29l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.93 16.92z"/></svg>
                +1 (267) 879-4811
            </div>
            <div class="card-info-row">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Joined Sep 12, 2025
            </div>
            <div class="card-permissions-label">Permissions:</div>
            <div class="card-permissions">
                <span class="perm-tag">pos</span>
                <span class="perm-tag">orders</span>
            </div>
            <div class="card-footer">
                <div class="card-footer-btns">
                    <button class="btn-edit" onclick="openEditModal(this)">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
                    </button>
                    <button class="btn-deactivate" onclick="toggleStaff(this,'deactivate')">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Deactivate
                    </button>
                </div>
                <span class="status-badge">Active</span>
            </div>
        </div>

        <!-- CARD: active Admin -->
        <div class="staff-card"
             data-name="Admin User"
             data-email="admin@restaurant.com"
             data-role="Admin"
             data-phone=""
             data-active="1">
            <div class="card-top">
                <div class="card-user">
                    <div class="card-avatar">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <div class="card-name">Admin User</div>
                        <div class="card-email">admin@restaurant.com</div>
                    </div>
                </div>
                <span class="badge badge-admin">Admin</span>
            </div>
            <div class="card-info-row">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Joined Sep 12, 2025
            </div>
            <div class="card-permissions-label">Permissions:</div>
            <div class="card-permissions">
                <span class="perm-tag">dashboard</span>
                <span class="perm-tag">pos</span>
                <span class="perm-tag">orders</span>
                <span class="perm-tag">menu</span>
                <span class="perm-tag">analytics</span>
                <span class="perm-tag">staff</span>
                <span class="perm-tag">settings</span>
                <span class="perm-tag">qr generator</span>
            </div>
            <div class="card-footer">
                <div class="card-footer-btns">
                    <button class="btn-edit" onclick="openEditModal(this)">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
                    </button>
                    <button class="btn-deactivate" onclick="toggleStaff(this,'deactivate')">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Deactivate
                    </button>
                </div>
                <span class="status-badge">Active</span>
            </div>
        </div>

    </div>

    <div id="noResults" class="no-results">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        No staff members found
    </div>

</div>


<!-- ============================================================
     ADD STAFF MODAL
============================================================ -->
<div id="addStaffModal" class="modal-overlay">
    <div class="modal-box">
        <button class="modal-close" onclick="document.getElementById('addStaffModal').style.display='none'">&times;</button>

        <h2 class="modal-title">Add Staff Member</h2>
        <p class="modal-subtitle">Create a new staff account</p>

        <!-- Email -->
        <div class="form-group">
            <label class="form-label">Email Address <span>*</span></label>
            <input type="email" class="form-input" placeholder="staff@restaurant.com">
        </div>

        <!-- Full Name -->
        <div class="form-group">
            <label class="form-label">Full Name <span>*</span></label>
            <input type="text" class="form-input" placeholder="John Doe">
        </div>

        <!-- Role -->
        <div class="form-group">
            <label class="form-label">Role <span>*</span></label>
            <div class="form-select-wrap">
                <select class="form-select">
                    <option value="">Select role</option>
                    <option>Admin</option>
                    <option>Waiter</option>
                    <option>Kitchen</option>
                    <option>Room Service</option>
                </select>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel" class="form-input" placeholder="+1 (555) 123-4567">
        </div>

        <!-- Note -->
        <div class="staff-note-box">
            <strong>Note:</strong>
            Staff members will need to sign up at the login page using their
            email address to complete their account setup.
        </div>

        <!-- Active Account Checkbox -->
        <label class="active-account-wrap" style="margin-top:18px;">
            <input type="checkbox" name="is_active" value="1" checked>
            <span class="active-account-label">Active account</span>
        </label>

        <!-- Footer -->
        <div class="modal-footer">
            <button class="btn-cancel" onclick="document.getElementById('addStaffModal').style.display='none'">Cancel</button>
            <button class="btn-submit">Add Staff Member</button>
        </div>
    </div>
</div>


<!-- ============================================================
     EDIT STAFF MODAL
============================================================ -->
<div id="editStaffModal" class="modal-overlay">
    <div class="modal-box">
        <button class="modal-close" onclick="closeEditModal()">&times;</button>

        <h2 class="modal-title">Edit Staff Member</h2>

        <!-- Email (read-only) -->
        <div class="form-group" style="margin-top:20px;">
            <label class="form-label">Email Address</label>
            <input type="email" id="editEmail" class="form-input" disabled>
            <p class="form-input-hint">Email cannot be changed</p>
        </div>

        <!-- Full Name -->
        <div class="form-group">
            <label class="form-label">Full Name <span>*</span></label>
            <input type="text" id="editName" class="form-input" placeholder="John Doe">
        </div>

        <!-- Role -->
        <div class="form-group">
            <label class="form-label">Role <span>*</span></label>
            <div class="form-select-wrap">
                <select id="editRole" class="form-select">
                    <option value="">Select role</option>
                    <option value="Admin">Admin</option>
                    <option value="Waiter">Waiter</option>
                    <option value="Kitchen">Kitchen</option>
                    <option value="Room Service">Room Service</option>
                </select>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel" id="editPhone" class="form-input" placeholder="+1 (555) 123-4567">
        </div>

        <!-- Yellow Note -->
        <div class="edit-note-box">
            <strong>Note:</strong>
            Password changes need to be done by the staff member themselves through the login page.
        </div>

        <!-- Active Account Checkbox -->
        <label class="active-account-wrap">
            <input type="checkbox" id="editActive" name="is_active" value="1">
            <span class="active-account-label">Active account</span>
        </label>

        <!-- Footer -->
        <div class="edit-modal-footer">
            <button class="btn-submit-full" onclick="saveEditModal()">Update Staff Member</button>
            <button class="btn-cancel-outline" onclick="closeEditModal()">Cancel</button>
        </div>
    </div>
</div>


<script>
/* ============================================================
   TOAST
============================================================ */
var toastTimer = null;

function showToast(message) {
    var toast = document.getElementById('toastPopup');
    document.getElementById('toastMsg').textContent = message;
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(-10px)';
    toast.style.display = 'flex';
    setTimeout(function() {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    }, 10);
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        setTimeout(function() { toast.style.display = 'none'; }, 300);
    }, 3000);
}

/* ============================================================
   TOGGLE ACTIVATE / DEACTIVATE
============================================================ */
function toggleStaff(btn, action) {
    var card  = btn.closest('.staff-card');
    var badge = card.querySelector('.status-badge');
    var svgIcon = '<svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';

    if (action === 'activate') {
        badge.textContent = 'Active';
        badge.style.background = '#16a34a';
        card.dataset.active = '1';
        btn.className = 'btn-deactivate';
        btn.innerHTML = svgIcon + ' Deactivate';
        btn.setAttribute('onclick', "toggleStaff(this,'deactivate')");
        showToast('Staff member activated successfully!');
    } else {
        badge.textContent = 'Inactive';
        badge.style.background = '#94a3b8';
        card.dataset.active = '0';
        btn.className = 'btn-activate';
        btn.innerHTML = svgIcon + ' Activate';
        btn.setAttribute('onclick', "toggleStaff(this,'activate')");
        showToast('Staff member deactivated successfully!');
    }
}

/* ============================================================
   EDIT MODAL — open, save, close
============================================================ */
var currentEditCard = null;

function openEditModal(btn) {
    var card = btn.closest('.staff-card');
    currentEditCard = card;

    // Populate fields from card data attributes
    document.getElementById('editEmail').value  = card.dataset.email  || '';
    document.getElementById('editName').value   = card.dataset.name   || '';
    document.getElementById('editPhone').value  = card.dataset.phone  || '';
    document.getElementById('editActive').checked = card.dataset.active === '1';

    // Set role dropdown
    var roleSelect = document.getElementById('editRole');
    var cardRole   = card.dataset.role || '';
    for (var i = 0; i < roleSelect.options.length; i++) {
        if (roleSelect.options[i].value === cardRole) {
            roleSelect.selectedIndex = i;
            break;
        }
    }

    document.getElementById('editStaffModal').style.display = 'flex';
}

function saveEditModal() {
    if (!currentEditCard) return;

    var newName   = document.getElementById('editName').value.trim();
    var newRole   = document.getElementById('editRole').value;
    var newPhone  = document.getElementById('editPhone').value.trim();
    var isActive  = document.getElementById('editActive').checked;

    if (!newName) { alert('Full name is required.'); return; }
    if (!newRole) { alert('Role is required.'); return; }

    // Update card data attributes
    currentEditCard.dataset.name   = newName;
    currentEditCard.dataset.role   = newRole;
    currentEditCard.dataset.phone  = newPhone;
    currentEditCard.dataset.active = isActive ? '1' : '0';

    // Update visible card content
    currentEditCard.querySelector('.card-name').textContent = newName;

    // Update role badge
    var roleBadgeMap = {
        'Admin':        'badge-admin',
        'Waiter':       'badge-waiter',
        'Kitchen':      'badge-kitchen',
        'Room Service': 'badge-room-service'
    };
    var existingBadge = currentEditCard.querySelector('.badge:not(.badge-setup)');
    if (existingBadge) {
        existingBadge.className = 'badge ' + (roleBadgeMap[newRole] || 'badge-waiter');
        existingBadge.textContent = newRole;
    }

    // Update status badge & activate/deactivate button
    var statusBadge = currentEditCard.querySelector('.status-badge');
    var toggleBtn   = currentEditCard.querySelector('.btn-activate, .btn-deactivate');
    var svgIcon = '<svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';

    if (isActive) {
        statusBadge.textContent = 'Active';
        statusBadge.style.background = '#16a34a';
        if (toggleBtn) {
            toggleBtn.className = 'btn-deactivate';
            toggleBtn.innerHTML = svgIcon + ' Deactivate';
            toggleBtn.setAttribute('onclick', "toggleStaff(this,'deactivate')");
        }
    } else {
        statusBadge.textContent = 'Inactive';
        statusBadge.style.background = '#94a3b8';
        if (toggleBtn) {
            toggleBtn.className = 'btn-activate';
            toggleBtn.innerHTML = svgIcon + ' Activate';
            toggleBtn.setAttribute('onclick', "toggleStaff(this,'activate')");
        }
    }

    closeEditModal();
    showToast('Staff member updated successfully!');
}

function closeEditModal() {
    document.getElementById('editStaffModal').style.display = 'none';
    currentEditCard = null;
}

/* ============================================================
   FILTER
============================================================ */
function filterStaff() {
    var search = document.getElementById('staffSearch').value.toLowerCase();
    var role   = document.getElementById('roleFilter').value.toLowerCase();
    var cards  = document.querySelectorAll('.staff-card');
    var visible = 0;
    cards.forEach(function(card) {
        var name  = (card.dataset.name  || '').toLowerCase();
        var email = (card.dataset.email || '').toLowerCase();
        var crole = (card.dataset.role  || '').toLowerCase();
        var matchSearch = !search || name.includes(search) || email.includes(search);
        var matchRole   = !role   || crole === role;
        if (matchSearch && matchRole) { card.style.display = 'block'; visible++; }
        else { card.style.display = 'none'; }
    });
    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}

/* ============================================================
   KEYBOARD & BACKDROP CLOSE
============================================================ */
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.getElementById('addStaffModal').style.display  = 'none';
        document.getElementById('editStaffModal').style.display = 'none';
        currentEditCard = null;
    }
});
document.getElementById('addStaffModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
document.getElementById('editStaffModal').addEventListener('click', function(e) {
    if (e.target === this) { this.style.display = 'none'; currentEditCard = null; }
});
</script>

@endsection
