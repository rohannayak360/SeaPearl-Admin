@extends('layouts.admin')
@section('content')

<!-- ===== NAVBAR ===== -->
@include('restaurant.partials.top-nav')

<!-- ===== PAGE CONTENT ===== -->
<div class="wl-page">

    <div class="wl-page-header">
        <div>
            <h1 class="wl-page-title">Waitlist Management</h1>
            <p class="wl-page-subtitle">Manage customer waitlist and table assignments</p>
        </div>
        <!-- Trigger button opens modal -->
        <button onclick="document.getElementById('waitlistModal').style.display='flex'" class="btn-add-waitlist">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Add to Waitlist
        </button>
    </div>

    <!-- Stat Cards -->
    <div class="wl-stats-grid">
        <div class="wl-stat-card">
            <div>
                <div class="wl-stat-label">Waiting</div>
                <div class="wl-stat-value yellow">0</div>
            </div>
            <div class="wl-stat-icon yellow">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
        </div>
        <div class="wl-stat-card">
            <div>
                <div class="wl-stat-label">Notified</div>
                <div class="wl-stat-value blue">0</div>
            </div>
            <div class="wl-stat-icon blue">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
            </div>
        </div>
        <div class="wl-stat-card">
            <div>
                <div class="wl-stat-label">Total Today</div>
                <div class="wl-stat-value dark">5</div>
            </div>
            <div class="wl-stat-icon green">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="wl-filter-card">
        <div class="wl-search-wrap">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" class="wl-search-input" placeholder="Search waitlist...">
        </div>
        <div class="wl-status-select-wrap">
            <select class="wl-status-select">
                <option value="waiting">Waiting</option>
                <option value="notified">Notified</option>
                <option value="seated">Seated</option>
                <option value="cancelled">Cancelled</option>
                <option value="all">All</option>
            </select>
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="6 9 12 15 18 9"/>
            </svg>
        </div>
        <button class="btn-refresh" onclick="location.reload()">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="23 4 23 10 17 10"/>
                <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
            </svg>
            Refresh
        </button>
    </div>

    <!-- Waitlist Table -->
    <div class="wl-table-card">
        <div class="wl-table-card-header">
            <div class="wl-table-card-title">Waitlist</div>
        </div>
        <table class="wl-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Party Size</th>
                    <th>Contact</th>
                    <th>Wait Time</th>
                    <th>Status</th>
                    <th>Table</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse ($waitlist as $entry)
                <tr>
                    <td><div style="font-weight:600; color:#0f172a;">{{ $entry->customer_name }}</div></td>
                    <td>{{ $entry->party_size }}</td>
                    <td>{{ $entry->contact }}</td>
                    <td>{{ $entry->wait_time }}</td>
                    <td><span class="badge badge-{{ strtolower($entry->status) }}">{{ $entry->status }}</span></td>
                    <td>{{ $entry->table_number ?? '—' }}</td>
                    <td>
                        <button class="action-btn" title="Edit">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        <button class="action-btn danger" title="Delete">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                <path d="M10 11v6"/><path d="M14 11v6"/>
                                <path d="M9 6V4h6v2"/>
                            </svg>
                        </button>
                    </td>
                </tr>
                @empty --}}
                <tr>
                    <td colspan="7">
                        <div class="wl-empty">
                            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            No waitlist entries found
                        </div>
                    </td>
                </tr>
                {{-- @endforelse --}}
            </tbody>
        </table>
    </div>

</div>

<!-- ===================================================== -->
<!-- =========== ADD TO WAITLIST MODAL =================== -->
<!-- ===================================================== -->
<div id="waitlistModal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:99999; align-items:center; justify-content:center;">

    <!-- Modal Box -->
    <div style="background:#ffffff; border-radius:18px; width:100%; max-width:500px; max-height:90vh; overflow-y:auto; padding:32px 28px 28px 28px; position:relative; box-shadow:0 20px 60px rgba(0,0,0,0.2); margin:16px;">

        <!-- Close Button -->
        <button onclick="closeWaitlistModal()"
            style="position:absolute; top:16px; right:18px; background:none; border:none; cursor:pointer; color:#9ca3af; font-size:22px; line-height:1; padding:4px 8px;"
            onmouseover="this.style.color='#374151'"
            onmouseout="this.style.color='#9ca3af'">
            &times;
        </button>

        <!-- Header -->
        <h2 style="font-size:20px; font-weight:800; color:#0f172a; margin:0 0 4px 0;">Add to Waitlist</h2>
        <p style="font-size:13.5px; color:#64748b; margin:0 0 26px 0;">Add a customer to the waitlist</p>

        <!-- Customer Name -->
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:14px; font-weight:700; color:#0f172a; margin-bottom:8px;">
                Customer Name <span style="color:#ef4444;">*</span>
            </label>
            <input type="text" id="wl_name" placeholder="John Doe"
                style="width:100%; height:44px; border:1.5px solid #6ee7b7; border-radius:10px; padding:0 14px; font-size:14px; color:#374151; background:#ffffff; outline:none; box-sizing:border-box;"
                onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(110,231,183,0.2)'"
                onblur="this.style.borderColor='#6ee7b7'; this.style.boxShadow='none'">
        </div>

        <!-- Phone -->
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:14px; font-weight:700; color:#0f172a; margin-bottom:8px;">
                Phone
            </label>
            <input type="text" id="wl_phone" placeholder="+1 (555) 123-4567"
                style="width:100%; height:44px; border:1.5px solid #6ee7b7; border-radius:10px; padding:0 14px; font-size:14px; color:#374151; background:#ffffff; outline:none; box-sizing:border-box;"
                onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(110,231,183,0.2)'"
                onblur="this.style.borderColor='#6ee7b7'; this.style.boxShadow='none'">
        </div>

        <!-- Email -->
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:14px; font-weight:700; color:#0f172a; margin-bottom:8px;">
                Email
            </label>
            <input type="text" id="wl_email" placeholder="customer@example.com"
                style="width:100%; height:44px; border:1.5px solid #6ee7b7; border-radius:10px; padding:0 14px; font-size:14px; color:#374151; background:#ffffff; outline:none; box-sizing:border-box;"
                onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(110,231,183,0.2)'"
                onblur="this.style.borderColor='#6ee7b7'; this.style.boxShadow='none'">
        </div>

        <!-- Party Size -->
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:14px; font-weight:700; color:#0f172a; margin-bottom:8px;">
                Party Size
            </label>
            <input type="number" id="wl_party" placeholder="2" min="1"
                style="width:100%; height:44px; border:1.5px solid #6ee7b7; border-radius:10px; padding:0 14px; font-size:14px; color:#374151; background:#ffffff; outline:none; box-sizing:border-box;"
                onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(110,231,183,0.2)'"
                onblur="this.style.borderColor='#6ee7b7'; this.style.boxShadow='none'">
        </div>

        <!-- Preferred Table -->
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:14px; font-weight:700; color:#0f172a; margin-bottom:8px;">Preferred Table (Optional)</label>
            <div style="position:relative;">
                <select id="wl_table"
                    style="width:100%; height:44px; border:none; border-bottom:1.5px solid #e2e8f0; padding:0 32px 0 4px; font-size:14px; color:#64748b; background:#ffffff; outline:none; appearance:none; box-sizing:border-box; cursor:pointer;"
                    onfocus="this.style.borderBottomColor='#10b981'"
                    onblur="this.style.borderBottomColor='#e2e8f0'">
                    <option value="">Select table</option>
                    <option value="1">Table 1(Capacity 2)</option>
                    <option value="2">Table 2(Capacity 4)</option>
                    <option value="3">Table 3(Capacity 6)</option>
                    <option value="4">Table 4(Capacity 8)</option>
                    <option value="5">Table 5(Capacity 10)</option>
                </select>
                <svg style="position:absolute; right:6px; top:50%; transform:translateY(-50%); pointer-events:none; color:#94a3b8; width:16px; height:16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>
        </div>

        <!-- Estimated Wait Time -->
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:14px; font-weight:700; color:#0f172a; margin-bottom:8px;">
                Estimated Wait Time (minutes)
            </label>
            <input type="number" id="wl_wait" placeholder="15" min="1"
                style="width:100%; height:44px; border:1.5px solid #6ee7b7; border-radius:10px; padding:0 14px; font-size:14px; color:#374151; background:#ffffff; outline:none; box-sizing:border-box;"
                onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(110,231,183,0.2)'"
                onblur="this.style.borderColor='#6ee7b7'; this.style.boxShadow='none'">
        </div>

        <!-- Notes -->
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:14px; font-weight:700; color:#0f172a; margin-bottom:8px;">
                Notes (Optional)
            </label>
            <input type="text" id="wl_notes" placeholder="Optional notes about the customer or their preferences"
                style="width:100%; height:44px; border:1.5px solid #6ee7b7; border-radius:10px; padding:0 14px; font-size:14px; color:#374151; background:#ffffff; outline:none; box-sizing:border-box;"
                onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(110,231,183,0.2)'"
                onblur="this.style.borderColor='#6ee7b7'; this.style.boxShadow='none'">
        </div>

        <!-- Action Buttons -->
        <div style="display:flex; justify-content:flex-end; gap:12px;">
            <button onclick="closeWaitlistModal()"
                style="padding:11px 28px; border-radius:10px; border:1.5px solid #e2e8f0; background:#ffffff; color:#374151; font-size:14px; font-weight:600; cursor:pointer;"
                onmouseover="this.style.background='#f8fafc'"
                onmouseout="this.style.background='#ffffff'">
                Cancel
            </button>
            <button onclick="submitWaitlist()"
                style="padding:11px 28px; border-radius:10px; border:none; background:#1a6b4a; color:#ffffff; font-size:14px; font-weight:700; cursor:pointer;"
                onmouseover="this.style.background='#155d3e'"
                onmouseout="this.style.background='#1a6b4a'">
                Add to Waitlist
            </button>
        </div>

    </div>
</div>

<script>
    function closeWaitlistModal() {
        document.getElementById('waitlistModal').style.display = 'none';
        // Clear all fields
        ['wl_name','wl_phone','wl_email','wl_party','wl_wait','wl_notes'].forEach(function(id) {
            document.getElementById(id).value = '';
        });
        document.getElementById('wl_table').selectedIndex = 0;
    }

    // Close on backdrop click
    document.getElementById('waitlistModal').addEventListener('click', function(e) {
        if (e.target === this) closeWaitlistModal();
    });

    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeWaitlistModal();
    });

    function submitWaitlist() {
        var name  = document.getElementById('wl_name').value.trim();
        var party = document.getElementById('wl_party').value.trim();

        // Reset borders
        document.getElementById('wl_name').style.borderColor = '#6ee7b7';
        document.getElementById('wl_party').style.borderColor = '#6ee7b7';

        if (!name) {
            showError("Customer name is required");
            document.getElementById('wl_name').style.borderColor = '#ef4444';
            document.getElementById('wl_name').focus();
            return;
        }
        if (!party) {
            showError("Party size is required");
            document.getElementById('wl_party').style.borderColor = '#ef4444';
            document.getElementById('wl_party').focus();
            return;
        }

        // TODO: Replace with your AJAX / form submission
        // Example:
        // fetch('/waitlist', { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}, body: formData })
        //   .then(res => res.json()).then(data => { ... });

        alert('Customer added to waitlist successfully!');
        closeWaitlistModal();

        // ---------------SHOW ERROR FUNCTION----------------
        function showError(message) {
            const errorDiv = document.createElement("div");
            errorDiv.innerText = message;
            errorDiv.style.position = "fixed";
            errorDiv.style.top = "20px";
            errorDiv.style.right = "20px";
            errorDiv.style.background = "#ef4444";
            errorDiv.style.color = "#fff";
            errorDiv.style.padding = "12px 18px";
            errorDiv.style.borderRadius = "8px";
            errorDiv.style.boxShadow = "0 10px 25px rgba(0,0,0,0.2)";
            errorDiv.style.zIndex = "999999";
            errorDiv.style.fontWeight = "600";

            document.body.appendChild(errorDiv);

            setTimeout(() => {
                errorDiv.remove();
            }, 1000);
        }
    }
</script>

@endsection
