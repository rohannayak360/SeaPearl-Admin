@extends('layouts.admin')
@section('content')

<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

<!-- ============================================================
     NAVBAR
============================================================ -->
@include('restaurant.partials.top-nav')

<!-- TOAST -->
<div id="toastPopup" class="toast-popup">
    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toastMsg">Done!</span>
</div>


<!-- ============================================================
     PAGE
============================================================ -->
<div class="mm-page">
    <h1 class="fw-bold mb-1" style="font-size:1.75rem;letter-spacing:-.4px;color:#0f172a">Menu Management</h1>
    <p class="text-secondary mb-4" style="font-size:14px">Manage your restaurant's menu categories and items</p>

    <!-- Tab Switcher -->
    <div class="tab-switcher">
        <button class="tab-btn active" onclick="switchTab('categories', this)">Categories</button>
        <button class="tab-btn" onclick="switchTab('menu-items', this)">Menu Items</button>
    </div>


    <!-- ==================== CATEGORIES TAB ==================== -->
    <div id="tab-categories" class="tab-panel active">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <div>
                <h2 class="section-title">Categories</h2>
                <p class="section-sub">Manage menu categories</p>
            </div>
            <button class="btn-add-green" onclick="openModal('addCategoryModal')">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Category
            </button>
        </div>

        <div class="row g-4" id="catGrid">

            <!-- Snack -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Snack" data-desc="Snak" data-status="inactive" data-img="https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg" alt="Snack" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Snack</span>
                            <span class="cat-status-badge badge-inactive">Inactive</span>
                        </div>
                        <p class="cat-card-desc">Snak</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> Activate
                            </button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                            </button>
                            <button class="btn-action delete" onclick="deleteCard(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mango Juice -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Mango Juice" data-desc="Mango Juice" data-status="active" data-img="https://theallnaturalvegan.com/wp-content/uploads/2022/07/mango-juice-recipe.jpg">
                    <img class="cat-card-img" src="https://theallnaturalvegan.com/wp-content/uploads/2022/07/mango-juice-recipe.jpg" alt="Mango Juice" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Mango Juice</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Mango Juice</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate
                            </button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                            </button>
                            <button class="btn-action delete" onclick="deleteCard(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category demo -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Category demo" data-desc="Demo category" data-status="active" data-img="">
                    <div class="cat-img-placeholder"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Category demo</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Demo category</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate
                            </button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                            </button>
                            <button class="btn-action delete" onclick="deleteCard(this)">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Breakfast -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Breakfast" data-desc="Start your day with our delicious breakfast options" data-status="active" data-img="https://images.pexels.com/photos/1414234/pexels-photo-1414234.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/1414234/pexels-photo-1414234.jpeg" alt="Breakfast" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Breakfast</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Start your day with our delicious breakfast options</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate</button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Omelet -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Omelet" data-desc="Fresh omelets made to order" data-status="active" data-img="https://images.pexels.com/photos/5591669/pexels-photo-5591669.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/5591669/pexels-photo-5591669.jpeg" alt="Omelet" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Omelet</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Fresh omelets made to order</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate</button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Soups -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Soups" data-desc="Warm and comforting soups" data-status="active" data-img="https://images.pexels.com/photos/1603901/pexels-photo-1603901.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/1603901/pexels-photo-1603901.jpeg" alt="Soups" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Soups</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Warm and comforting soups</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate</button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fish -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Fish" data-desc="Fresh seafood dishes" data-status="active" data-img="https://images.pexels.com/photos/262959/pexels-photo-262959.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/262959/pexels-photo-262959.jpeg" alt="Fish" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Fish</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Fresh seafood dishes</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate</button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desserts -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Desserts" data-desc="Sweet treats to end your meal" data-status="active" data-img="https://images.pexels.com/photos/1126359/pexels-photo-1126359.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/1126359/pexels-photo-1126359.jpeg" alt="Desserts" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Desserts</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Sweet treats to end your meal</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate</button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Soft Beverages -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Soft Beverages" data-desc="Refreshing non-alcoholic drinks" data-status="active" data-img="https://images.pexels.com/photos/2531187/pexels-photo-2531187.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/2531187/pexels-photo-2531187.jpeg" alt="Soft Beverages" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Soft Beverages</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Refreshing non-alcoholic drinks</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate</button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Juice -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cat-card" data-name="Juice" data-desc="Fresh Juice" data-status="active" data-img="https://images.pexels.com/photos/338713/pexels-photo-338713.jpeg">
                    <img class="cat-card-img" src="https://images.pexels.com/photos/338713/pexels-photo-338713.jpeg" alt="Juice" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="cat-img-placeholder" style="display:none"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="cat-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cat-card-name">Juice</span>
                            <span class="cat-status-badge badge-active">Active</span>
                        </div>
                        <p class="cat-card-desc">Fresh Juice</p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleCatStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Deactivate</button>
                            <button class="btn-action" onclick="openEditCategoryModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /row -->
    </div><!-- /tab-categories -->


    <!-- ==================== MENU ITEMS TAB ==================== -->
    <div id="tab-menu-items" class="tab-panel">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <div>
                <h2 class="section-title">Menu Items</h2>
                <p class="section-sub">Manage individual menu items</p>
            </div>
            <button class="btn-add-green" onclick="openModal('addItemModal')">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Item
            </button>
        </div>

        <div class="row g-4" id="itemGrid">

            <!-- Helper macro for item cards — repeated below -->
            <!-- Veg (unavailable, no image) -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Veg" data-desc="Test" data-status="unavailable" data-price="5.00" data-category="Main Dishes" data-img="">
                    <div class="item-img-placeholder">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="item-name">Veg</span>
                                <span class="item-cat-tag">Main Dishes</span>
                            </div>
                            <span class="item-status-badge badge-unavailable">Unavailable</span>
                        </div>
                        <p class="item-desc">Test</p>
                        <p class="item-price">€5.00</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> Enable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Apple Juice -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Apple Juice" data-desc="Fresh apple juice" data-status="available" data-price="4.50" data-category="Soft Beverages" data-img="https://images.pexels.com/photos/1630588/pexels-photo-1630588.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/1630588/pexels-photo-1630588.jpeg" alt="Apple Juice" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Apple Juice</span><span class="item-cat-tag">Soft Beverages</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Fresh apple juice</p>
                        <p class="item-price">€4.50</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Spaghetti Bolognese -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Spaghetti Bolognese" data-desc="Classic Italian pasta with meat sauce" data-status="available" data-price="12.00" data-category="Pasta" data-img="https://images.pexels.com/photos/1437267/pexels-photo-1437267.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/1437267/pexels-photo-1437267.jpeg" alt="Spaghetti Bolognese" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Spaghetti Bolognese</span><span class="item-cat-tag">Pasta</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Classic Italian pasta with meat sauce</p>
                        <p class="item-price">€12.00</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bruschetta -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Bruschetta" data-desc="Toasted bread with tomato, basil, and olive oil" data-status="available" data-price="5.50" data-category="Appetizer" data-img="https://images.pexels.com/photos/1437587/pexels-photo-1437587.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/1437587/pexels-photo-1437587.jpeg" alt="Bruschetta" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Bruschetta</span><span class="item-cat-tag">Appetizer</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Toasted bread with tomato, basil, and olive oil</p>
                        <p class="item-price">€5.50</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grilled Salmon -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Grilled Salmon" data-desc="Fresh salmon fillet with lemon butter sauce" data-status="available" data-price="17.50" data-category="Fish" data-img="https://images.pexels.com/photos/3655916/pexels-photo-3655916.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/3655916/pexels-photo-3655916.jpeg" alt="Grilled Salmon" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Grilled Salmon</span><span class="item-cat-tag">Fish</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Fresh salmon fillet with lemon butter sauce</p>
                        <p class="item-price">€17.50</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grilled Steak -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Grilled Steak" data-desc="Juicy grilled beef steak served with mashed potatoes" data-status="available" data-price="18.00" data-category="Main Dishes" data-img="https://images.pexels.com/photos/1639562/pexels-photo-1639562.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/1639562/pexels-photo-1639562.jpeg" alt="Grilled Steak" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Grilled Steak</span><span class="item-cat-tag">Main Dishes</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Juicy grilled beef steak served with mashed potatoes</p>
                        <p class="item-price">€18.00</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chicken Wings -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Chicken Wings" data-desc="Spicy buffalo chicken wings" data-status="available" data-price="9.00" data-category="Hot Appetizers" data-img="https://images.pexels.com/photos/2338407/pexels-photo-2338407.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/2338407/pexels-photo-2338407.jpeg" alt="Chicken Wings" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Chicken Wings</span><span class="item-cat-tag">Hot Appetizers</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Spicy buffalo chicken wings</p>
                        <p class="item-price">€9.00</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penne Arrabbiata -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Penne Arrabbiata" data-desc="Pasta with spicy tomato sauce" data-status="available" data-price="11.00" data-category="Pasta" data-img="https://images.pexels.com/photos/1438672/pexels-photo-1438672.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/1438672/pexels-photo-1438672.jpeg" alt="Penne Arrabbiata" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Penne Arrabbiata</span><span class="item-cat-tag">Pasta</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Pasta with spicy tomato sauce</p>
                        <p class="item-price">€11.00</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ice Cream Sundae -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Ice Cream Sundae" data-desc="Vanilla ice cream topped with chocolate sauce and nuts" data-status="available" data-price="5.50" data-category="Desserts" data-img="https://images.pexels.com/photos/1352278/pexels-photo-1352278.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/1352278/pexels-photo-1352278.jpeg" alt="Ice Cream Sundae" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Ice Cream Sundae</span><span class="item-cat-tag">Desserts</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Vanilla ice cream topped with chocolate sauce and nuts</p>
                        <p class="item-price">€5.50</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orange Juice -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Orange Juice" data-desc="Freshly squeezed orange juice" data-status="available" data-price="4.00" data-category="Soft Beverages" data-img="https://images.pexels.com/photos/158053/fresh-orange-juice-squeezed-158053.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/158053/fresh-orange-juice-squeezed-158053.jpeg" alt="Orange Juice" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Orange Juice</span><span class="item-cat-tag">Soft Beverages</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Freshly squeezed orange juice</p>
                        <p class="item-price">€4.00</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Beer -->
            <div class="col-12 col-md-6">
                <div class="item-card" data-name="Beer" data-desc="Chilled draft beer" data-status="available" data-price="5.00" data-category="Juice" data-img="https://images.pexels.com/photos/1267360/pexels-photo-1267360.jpeg">
                    <img class="item-card-img" src="https://images.pexels.com/photos/1267360/pexels-photo-1267360.jpeg" alt="Beer" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="item-img-placeholder" style="display:none">No image available</div>
                    <div class="item-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap"><span class="item-name">Beer</span><span class="item-cat-tag">Juice</span></div>
                            <span class="item-status-badge badge-available">Available</span>
                        </div>
                        <p class="item-desc">Chilled draft beer</p>
                        <p class="item-price">€5.00</p>
                        <div class="item-divider"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn-action" onclick="toggleItemStatus(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Disable</button>
                            <button class="btn-action" onclick="openEditItemModal(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit</button>
                            <button class="btn-action delete" onclick="deleteCard(this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete</button>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /row -->
    </div><!-- /tab-menu-items -->

</div><!-- /mm-page -->


<!-- ==================== EDIT CATEGORY MODAL (BS5) ==================== -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:18px;border:none">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title-custom mb-1">Edit Category</h5>
                    <p class="modal-subtitle-custom mb-0">Update the category information.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="mb-3">
                    <label class="form-label form-label-custom">Category Name</label>
                    <input type="text" id="editCatName" class="form-control" placeholder="Category name">
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Description</label>
                    <textarea id="editCatDesc" class="form-control" rows="3" placeholder="Description"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Category Image (Optional)</label>
                    <div id="editCatImgPreviewWrap" class="img-preview-wrap" style="display:none">
                        <img id="editCatImgPreview" class="img-preview" src="" alt="preview">
                        <button class="img-remove-btn" onclick="removeCatImage()">&times;</button>
                    </div>
                    <div class="img-upload-zone" onclick="document.getElementById('editCatImgFile').click()">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <p>Click to change image</p>
                    </div>
                    <input type="file" id="editCatImgFile" accept="image/*" style="display:none" onchange="previewCatImage(this)">
                    <span class="img-url-label">Or enter image URL manually:</span>
                    <input type="text" id="editCatImgUrl" class="form-control" placeholder="https://..." oninput="previewCatUrl(this.value)">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-submit-green px-4 py-2" onclick="saveCategory()">Update Category</button>
            </div>
        </div>
    </div>
</div>


<!-- ==================== ADD CATEGORY MODAL (BS5) ==================== -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:18px;border:none">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title-custom mb-1">Add Category</h5>
                    <p class="modal-subtitle-custom mb-0">Create a new menu category.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="mb-3">
                    <label class="form-label form-label-custom">Category Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" placeholder="Category name">
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Description</label>
                    <textarea class="form-control" rows="3" placeholder="Description"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Category Image (Optional)</label>
                    <div class="img-upload-zone">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <p>Click to upload image</p>
                    </div>
                    <span class="img-url-label">Or enter image URL manually:</span>
                    <input type="text" class="form-control" placeholder="https://...">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-submit-green px-4 py-2" data-bs-dismiss="modal" onclick="showToastMsg('Category added!')">Add Category</button>
            </div>
        </div>
    </div>
</div>


<!-- ==================== EDIT ITEM MODAL (BS5) ==================== -->
<div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:18px;border:none">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title-custom mb-1">Edit Item</h5>
                    <p class="modal-subtitle-custom mb-0">Update the menu item information.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="mb-3">
                    <label class="form-label form-label-custom">Item Name <span class="text-danger">*</span></label>
                    <input type="text" id="editItemName" class="form-control" placeholder="Item name">
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Description</label>
                    <textarea id="editItemDesc" class="form-control" rows="3" placeholder="Description"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Price (€) <span class="text-danger">*</span></label>
                    <input type="number" id="editItemPrice" class="form-control" placeholder="0.00" step="0.01">
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Category <span class="text-danger">*</span></label>
                    <select id="editItemCat" class="form-select">
                        <option>Main Dishes</option><option>Pasta</option><option>Appetizer</option>
                        <option>Hot Appetizers</option><option>Fish</option><option>Desserts</option>
                        <option>Soft Beverages</option><option>Juice</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Item Image (Optional)</label>
                    <div id="editItemImgPreviewWrap" class="img-preview-wrap" style="display:none">
                        <img id="editItemImgPreview" class="img-preview" src="" alt="preview">
                        <button class="img-remove-btn" onclick="removeItemImage()">&times;</button>
                    </div>
                    <div class="img-upload-zone" onclick="document.getElementById('editItemImgFile').click()">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <p>Click to change image</p>
                    </div>
                    <input type="file" id="editItemImgFile" accept="image/*" style="display:none" onchange="previewItemImage(this)">
                    <span class="img-url-label">Or enter image URL manually:</span>
                    <input type="text" id="editItemImgUrl" class="form-control" placeholder="https://..." oninput="previewItemUrl(this.value)">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-submit-green px-4 py-2" onclick="saveItem()">Update Item</button>
            </div>
        </div>
    </div>
</div>


<!-- ==================== ADD ITEM MODAL (BS5) ==================== -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:18px;border:none">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title-custom mb-1">Add Menu Item</h5>
                    <p class="modal-subtitle-custom mb-0">Create a new menu item.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="mb-3">
                    <label class="form-label form-label-custom">Item Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" placeholder="Item name">
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Description</label>
                    <textarea class="form-control" rows="3" placeholder="Description"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Price (€) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" placeholder="0.00" step="0.01">
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Category <span class="text-danger">*</span></label>
                    <select class="form-select">
                        <option value="">Select category</option>
                        <option>Main Dishes</option><option>Pasta</option><option>Appetizer</option>
                        <option>Hot Appetizers</option><option>Fish</option><option>Desserts</option>
                        <option>Soft Beverages</option><option>Juice</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-custom">Item Image (Optional)</label>
                    <div class="img-upload-zone">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <p>Click to upload image</p>
                    </div>
                    <span class="img-url-label">Or enter image URL manually:</span>
                    <input type="text" class="form-control" placeholder="https://...">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-submit-green px-4 py-2" data-bs-dismiss="modal" onclick="showToastMsg('Item added!')">Add Item</button>
            </div>
        </div>
    </div>
</div>


<script>
var toastTimer = null;
var _editCatCard  = null;
var _editItemCard = null;

// ── Tab switching ──────────────────────────────────────────────
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-panel').forEach(function(p){ p.classList.remove('active'); });
    document.querySelectorAll('.tab-btn').forEach(function(b){ b.classList.remove('active'); });
    document.getElementById('tab-' + tab).classList.add('active');
    btn.classList.add('active');
}

// ── Toast ──────────────────────────────────────────────────────
function showToastMsg(msg) {
    var t = document.getElementById('toastPopup');
    document.getElementById('toastMsg').textContent = msg;
    t.style.opacity = '0'; t.style.transform = 'translateY(-10px)';
    t.style.display = 'flex';
    setTimeout(function(){ t.style.opacity='1'; t.style.transform='translateY(0)'; }, 10);
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function(){
        t.style.opacity='0'; t.style.transform='translateY(-10px)';
        setTimeout(function(){ t.style.display='none'; }, 300);
    }, 3000);
}

// ── Delete card ────────────────────────────────────────────────
function deleteCard(btn) {
    var card = btn.closest('.cat-card, .item-card');
    var col  = card.closest('[class*="col-"]');
    var name = card.dataset.name;
    if (!confirm('Delete "' + name + '"?')) return;
    var target = col || card;
    target.style.transition = 'opacity .25s, transform .25s';
    target.style.opacity = '0'; target.style.transform = 'scale(0.95)';
    setTimeout(function(){ target.remove(); showToastMsg('"' + name + '" deleted'); }, 250);
}

// ── Category: toggle status ────────────────────────────────────
function toggleCatStatus(btn) {
    var card    = btn.closest('.cat-card');
    var badge   = card.querySelector('.cat-status-badge');
    var isActive = card.dataset.status === 'active';
    var svgOff  = '<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    var svgOn   = '<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    if (isActive) {
        card.dataset.status = 'inactive';
        badge.className = 'cat-status-badge badge-inactive'; badge.textContent = 'Inactive';
        btn.innerHTML = svgOn + ' Activate';
        showToastMsg('Category deactivated');
    } else {
        card.dataset.status = 'active';
        badge.className = 'cat-status-badge badge-active'; badge.textContent = 'Active';
        btn.innerHTML = svgOff + ' Deactivate';
        showToastMsg('Category activated');
    }
}

// ── Category: open edit modal ──────────────────────────────────
function openEditCategoryModal(btn) {
    _editCatCard = btn.closest('.cat-card');
    document.getElementById('editCatName').value = _editCatCard.dataset.name || '';
    document.getElementById('editCatDesc').value = _editCatCard.dataset.desc || '';
    var imgUrl = _editCatCard.dataset.img || '';
    document.getElementById('editCatImgUrl').value = imgUrl;
    var wrap = document.getElementById('editCatImgPreviewWrap');
    var prev = document.getElementById('editCatImgPreview');
    if (imgUrl) { prev.src = imgUrl; wrap.style.display = 'block'; } else { wrap.style.display = 'none'; }
    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}

function openModal(id) { new bootstrap.Modal(document.getElementById(id)).show(); }

function previewCatImage(input) {
    if (input.files && input.files[0]) {
        var r = new FileReader();
        r.onload = function(e) { document.getElementById('editCatImgPreview').src = e.target.result; document.getElementById('editCatImgPreviewWrap').style.display = 'block'; };
        r.readAsDataURL(input.files[0]);
    }
}
function previewCatUrl(url) {
    var wrap = document.getElementById('editCatImgPreviewWrap');
    if (url) { document.getElementById('editCatImgPreview').src = url; wrap.style.display = 'block'; } else { wrap.style.display = 'none'; }
}
function removeCatImage() { document.getElementById('editCatImgPreviewWrap').style.display='none'; document.getElementById('editCatImgUrl').value=''; document.getElementById('editCatImgFile').value=''; }

function saveCategory() {
    if (!_editCatCard) return;
    var name   = document.getElementById('editCatName').value.trim();
    var desc   = document.getElementById('editCatDesc').value.trim();
    var imgUrl = document.getElementById('editCatImgUrl').value.trim();
    if (name) {
        _editCatCard.dataset.name = name; _editCatCard.dataset.desc = desc; _editCatCard.dataset.img = imgUrl;
        _editCatCard.querySelector('.cat-card-name').textContent = name;
        _editCatCard.querySelector('.cat-card-desc').textContent = desc;
        var img = _editCatCard.querySelector('.cat-card-img');
        var ph  = _editCatCard.querySelector('.cat-img-placeholder');
        if (imgUrl && img) { img.src = imgUrl; img.style.display='block'; if(ph) ph.style.display='none'; }
    }
    bootstrap.Modal.getInstance(document.getElementById('editCategoryModal')).hide();
    showToastMsg('Category updated!');
}

// ── Item: toggle status ────────────────────────────────────────
function toggleItemStatus(btn) {
    var card = btn.closest('.item-card');
    var badge = card.querySelector('.item-status-badge');
    var isAvail = card.dataset.status === 'available';
    var svgDisable = '<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    var svgEnable  = '<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    if (isAvail) {
        card.dataset.status = 'unavailable';
        badge.className = 'item-status-badge badge-unavailable'; badge.textContent = 'Unavailable';
        btn.innerHTML = svgEnable + ' Enable';
        showToastMsg('Item disabled');
    } else {
        card.dataset.status = 'available';
        badge.className = 'item-status-badge badge-available'; badge.textContent = 'Available';
        btn.innerHTML = svgDisable + ' Disable';
        showToastMsg('Item enabled');
    }
}

// ── Item: open edit modal ──────────────────────────────────────
function openEditItemModal(btn) {
    _editItemCard = btn.closest('.item-card');
    document.getElementById('editItemName').value  = _editItemCard.dataset.name  || '';
    document.getElementById('editItemDesc').value  = _editItemCard.dataset.desc  || '';
    document.getElementById('editItemPrice').value = _editItemCard.dataset.price || '';
    var cat = _editItemCard.dataset.category || '';
    var sel = document.getElementById('editItemCat');
    for (var i=0;i<sel.options.length;i++) { if (sel.options[i].text===cat) { sel.selectedIndex=i; break; } }
    var imgUrl = _editItemCard.dataset.img || '';
    document.getElementById('editItemImgUrl').value = imgUrl;
    var wrap = document.getElementById('editItemImgPreviewWrap');
    if (imgUrl) { document.getElementById('editItemImgPreview').src=imgUrl; wrap.style.display='block'; } else { wrap.style.display='none'; }
    new bootstrap.Modal(document.getElementById('editItemModal')).show();
}

function previewItemImage(input) {
    if (input.files && input.files[0]) {
        var r = new FileReader();
        r.onload = function(e) { document.getElementById('editItemImgPreview').src=e.target.result; document.getElementById('editItemImgPreviewWrap').style.display='block'; };
        r.readAsDataURL(input.files[0]);
    }
}
function previewItemUrl(url) {
    var wrap = document.getElementById('editItemImgPreviewWrap');
    if (url) { document.getElementById('editItemImgPreview').src=url; wrap.style.display='block'; } else { wrap.style.display='none'; }
}
function removeItemImage() { document.getElementById('editItemImgPreviewWrap').style.display='none'; document.getElementById('editItemImgUrl').value=''; document.getElementById('editItemImgFile').value=''; }

function saveItem() {
    if (!_editItemCard) return;
    var name   = document.getElementById('editItemName').value.trim();
    var desc   = document.getElementById('editItemDesc').value.trim();
    var price  = document.getElementById('editItemPrice').value.trim();
    var sel    = document.getElementById('editItemCat');
    var cat    = sel.options[sel.selectedIndex].text;
    var imgUrl = document.getElementById('editItemImgUrl').value.trim();
    if (name) {
        _editItemCard.dataset.name = name; _editItemCard.dataset.desc = desc;
        _editItemCard.dataset.price = price; _editItemCard.dataset.category = cat; _editItemCard.dataset.img = imgUrl;
        _editItemCard.querySelector('.item-name').textContent = name;
        _editItemCard.querySelector('.item-cat-tag').textContent = cat;
        _editItemCard.querySelector('.item-desc').textContent = desc;
        _editItemCard.querySelector('.item-price').textContent = '€' + parseFloat(price||0).toFixed(2);
        var img = _editItemCard.querySelector('.item-card-img');
        if (imgUrl && img) { img.src=imgUrl; img.style.display='block'; }
    }
    bootstrap.Modal.getInstance(document.getElementById('editItemModal')).hide();
    showToastMsg('Item updated!');
}
</script>

@endsection
