@extends('layouts.admin')

@section('content')
<style>
body { background-color: #f1f3f5; }

    .page-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #111;
        margin-bottom: 20px;
    }

    /* Top bar */
    .menu-topbar {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 16px 22px;
        margin-bottom: 28px;
    }

    .topbar-hint {
        font-size: 0.85rem;
        color: #555;
    }

    /* Two-col layout */
    .menus-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 900px) {
        .menus-layout { grid-template-columns: 1fr; }
    }

    /* Left panel */
    .add-items-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111;
        margin-bottom: 14px;
    }

    .accordion-item {
        border: 1px solid #e0e0e0 !important;
        border-radius: 0 !important;
        margin-bottom: -1px;
    }

    .accordion-item:first-child { border-radius: 8px 8px 0 0 !important; }
    .accordion-item:last-child  { border-radius: 0 0 8px 8px !important; margin-bottom: 0; }

    .accordion-button {
        font-size: 0.95rem;
        font-weight: 500;
        color: #222 !important;
        background: #fff !important;
        padding: 16px 18px;
        box-shadow: none !important;
    }

    .accordion-button:not(.collapsed) {
        color: #1a73e8 !important;
        background: #f8f9fa !important;
    }

    .accordion-body {
        padding: 12px 18px 0;
        background: #fafafa;
        border-top: 1px solid #f0f0f0;
    }

    .accordion-footer {
        padding: 10px 18px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
        border-top: 1px solid #f0f0f0;
    }

    .menu-item-check {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 0;
        font-size: 0.875rem;
        color: #333;
    }

    .menu-item-check .form-check-input {
        width: 16px;
        height: 16px;
        cursor: pointer;
        margin-top: 0;
    }

    .select-all-label {
        font-size: 0.8rem;
        color: #555;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-add-menu {
        background: #1a73e8;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 16px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }

    .btn-add-menu:hover { background: #1558b0; color: #fff; }

    /* Custom link */
    .custom-link-field label { font-size: 0.78rem; font-weight: 600; color: #555; }
    .custom-link-field .form-control { font-size: 0.85rem; border-color: #d0d5dd; }

    /* Right: Structure card */
    .structure-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
    }

    .structure-body { padding: 24px; }

    .menu-name-row {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .menu-name-label {
        font-size: 0.95rem;
        font-weight: 600;
        color: #333;
        white-space: nowrap;
    }

    .menu-name-input {
        flex: 1;
        max-width: 320px;
        padding: 10px 14px;
        border: 1px solid #d0d5dd;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #333;
        background: #f8f9fa;
    }

    .menu-name-input:focus {
        outline: none;
        border-color: #1a73e8;
        background: #fff;
        box-shadow: none;
    }

    .drag-hint { font-size: 0.85rem; color: #555; margin-bottom: 14px; }

    /* Menu items list */
    .menu-items-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }

    .menu-item-wrapper { display: flex; flex-direction: column; }

    .menu-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8f9fa;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 13px 16px;
        cursor: grab;
        transition: background 0.12s, box-shadow 0.12s;
        user-select: none;
    }

    .menu-item-row:active { cursor: grabbing; }

    .menu-item-row:hover {
        background: #f0f4ff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .menu-item-row.sub-item { margin-left: 40px; background: #fff; }

    .menu-item-row.expanded {
        border-radius: 6px 6px 0 0;
        border-bottom: none;
    }

    .menu-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.875rem;
        color: #333;
    }

    .drag-icon { color: #bbb; font-size: 0.9rem; }

    .menu-item-right {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        color: #555;
    }

    .item-type-badge { font-size: 0.8rem; color: #555; }

    .item-expand-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: #888;
        font-size: 0.8rem;
        padding: 2px 6px;
        line-height: 1;
        transition: transform 0.2s;
    }

    .item-expand-btn.open { transform: rotate(180deg); }

    /* Expand panel */
    .item-expand-panel {
        display: none;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 14px 16px 12px;
    }

    .item-expand-panel.sub-item { margin-left: 40px; }

    .expand-move-row {
        font-size: 0.82rem;
        color: #555;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .expand-field label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #555;
        display: block;
        margin-bottom: 4px;
    }

    .expand-field .form-control {
        font-size: 0.85rem;
        border-color: #d0d5dd;
        padding: 7px 10px;
    }

    .expand-field .form-control:focus {
        border-color: #1a73e8;
        box-shadow: none;
    }

    .expand-original {
        font-size: 0.8rem;
        color: #555;
        background: #f8f9fa;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 6px 10px;
        margin-bottom: 10px;
    }

    .expand-original a { color: #1a73e8; text-decoration: none; }

    .expand-actions { font-size: 0.82rem; color: #555; }
    .expand-remove  { color: #dc3545; text-decoration: none; font-weight: 500; }
    .expand-remove:hover { text-decoration: underline; color: #dc3545; }
    .expand-cancel  { color: #1a73e8; text-decoration: none; }
    .expand-cancel:hover { text-decoration: underline; color: #1a73e8; }

    /* Bulk checkbox */
    .bulk-item-checkbox { display: none !important; }
    .bulk-active .bulk-item-checkbox { display: inline-block !important; }

    /* Settings */
    .menu-settings-title {
        font-size: 1rem;
        font-weight: 700;
        color: #111;
        margin-top: 16px;
        margin-bottom: 4px;
    }

    .structure-footer {
        padding: 16px 24px;
        border-top: 1px solid #f0f0f0;
        background: #f8f9fa;
        display: flex;
        justify-content: flex-end;
    }

    .btn-save-menu {
        background: #1a73e8;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px 30px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }

    .btn-save-menu:hover { background: #1558b0; }

    .menu-select-wrap {
        position: relative;
        display: inline-block;
    }

    .menu-select-wrap .form-select {
        min-width: 170px;
        padding-right: 34px;
    }

    .menu-select-wrap .menu-select-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 0.78rem;
        pointer-events: none;
    }
</style>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<div class="container-fluid py-4 px-4">

    <h2 class="page-title">Menus</h2>

    {{-- Top Bar --}}
    <div class="menu-topbar">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="fw-semibold" style="font-size:.9rem;color:#333;white-space:nowrap;">Select a menu to edit:</span>
            <div class="menu-select-wrap">
                <select class="form-select" style="width:auto;font-size:.875rem;">
                    <option>Main Menu</option>
                    <option>Footer Menu</option>
                    <option>Mobile Menu</option>
                </select>
                <i class="bi bi-chevron-down menu-select-icon"></i>
            </div>
            <button class="btn btn-secondary btn-sm px-3">Select</button>
            <span class="topbar-hint">Do not forget to save your changes!</span>
        </div>
    </div>

    {{-- Two Column Layout --}}
    <div class="menus-layout">

        {{-- LEFT: Add Menu Items --}}
        <div>
            <div class="add-items-title">Add menu items</div>

            <div class="accordion" id="menuAccordion">

                {{-- Pages --}}
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsePages"
                                aria-expanded="false" aria-controls="collapsePages">
                            Pages
                        </button>
                    </h2>
                    <div id="collapsePages" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                        <div class="accordion-body">
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Home</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>About Us</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Contact</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Rooms Grid View</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Room List View</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>FAQ</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Our Team</span></div>
                        </div>
                        <div class="accordion-footer">
                            <label class="select-all-label">
                                <input class="form-check-input mt-0" type="checkbox"> Select All
                            </label>
                            <button class="btn-add-menu" type="button">Add to Menu</button>
                        </div>
                    </div>
                </div>

                {{-- Blogs --}}
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseBlogs"
                                aria-expanded="false" aria-controls="collapseBlogs">
                            Blogs
                        </button>
                    </h2>
                    <div id="collapseBlogs" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                        <div class="accordion-body">
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Spa Secrets</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Luxury Dining</span></div>
                            <div class="menu-item-check"><input class="form-check-input" type="checkbox"><span>Resort Guide</span></div>
                        </div>
                        <div class="accordion-footer">
                            <label class="select-all-label">
                                <input class="form-check-input mt-0" type="checkbox"> Select All
                            </label>
                            <button class="btn-add-menu" type="button">Add to Menu</button>
                        </div>
                    </div>
                </div>

                {{-- Custom Links --}}
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseCustom"
                                aria-expanded="false" aria-controls="collapseCustom">
                            Custom Links
                        </button>
                    </h2>
                    <div id="collapseCustom" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                        <div class="accordion-body pb-3">
                            <div class="custom-link-field mb-2">
                                <label class="form-label">URL</label>
                                <input type="text" class="form-control" placeholder="https://">
                            </div>
                            <div class="custom-link-field">
                                <label class="form-label">Link Text</label>
                                <input type="text" class="form-control" placeholder="Link text">
                            </div>
                        </div>
                        <div class="accordion-footer">
                            <span></span>
                            <button class="btn-add-menu" type="button">Add to Menu</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- RIGHT: Menu Structure --}}
        <div class="structure-card">
            <div class="structure-body">

                <div class="menu-name-row">
                    <span class="menu-name-label">Menu Name</span>
                    <input type="text" class="menu-name-input form-control" value="Main Menu">
                </div>

                <p class="drag-hint">Drag the items into the order you prefer. Click the arrow on the right of the item to reveal additional configuration options.</p>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <input type="checkbox" class="form-check-input mt-0" id="bulkTop">
                    <label class="form-check-label" for="bulkTop" style="font-size:.875rem;">Bulk Select</label>
                </div>

                {{-- ════════════════════ MENU ITEMS ════════════════════ --}}
                <div class="menu-items-list" id="menuItemsList">

                    {{-- Home --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Home</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Home">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Home</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Home V2 (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Home V2</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Home V2">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Home</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Home V3 (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Home V3</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Home V3">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Home</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Home V4 (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Home V4</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Home V4">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Home</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Home V5 (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Home V5</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Home V5">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Home</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- About Us --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>About Us</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="About Us">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">About Us</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Rooms (custom link parent) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Rooms</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Custom Link</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Rooms">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">#</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Rooms Grid View (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Rooms Grid View</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Rooms Grid View">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Rooms Grid View</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Room List View (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Room List View</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Room List View">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Room List View</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Room Details (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Room Details</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Room Details">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Room Details</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Spa & Wellness (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Spa &amp; Wellness</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Spa & Wellness">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Spa &amp; Wellness</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- FAQ (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>FAQ</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="FAQ">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">FAQ</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Our Team (sub) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row sub-item" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Our Team</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel sub-item">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Our Team">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Our Team</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Blogs (custom link parent) --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Blogs</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Custom Link</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Blogs">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">#</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                    {{-- Contact --}}
                    <div class="menu-item-wrapper">
                        <div class="menu-item-row" draggable="true">
                            <div class="menu-item-left">
                                <input type="checkbox" class="bulk-item-checkbox form-check-input mt-0">
                                <i class="bi bi-grip-vertical drag-icon"></i>
                                <span>Contact</span>
                            </div>
                            <div class="menu-item-right">
                                <span class="item-type-badge">Pages</span>
                                <button class="item-expand-btn" type="button"><i class="bi bi-chevron-down"></i></button>
                            </div>
                        </div>
                        <div class="item-expand-panel">
                            <div class="expand-move-row">Move:</div>
                            <div class="expand-field mb-2">
                                <label>Navigation Label</label>
                                <input type="text" class="form-control" value="Contact">
                            </div>
                            <div class="expand-original mb-2">Original: <a href="#">Contact</a></div>
                            <div class="expand-actions"><a href="#" class="expand-remove">Remove</a> | <a href="#" class="expand-cancel">Cancel</a></div>
                        </div>
                    </div>

                </div>{{-- end menu-items-list --}}

                {{-- Bottom Bulk Select --}}
                <div class="d-flex align-items-center gap-2 mb-2">
                    <input type="checkbox" class="form-check-input mt-0" id="bulkBottom">
                    <label class="form-check-label" for="bulkBottom" style="font-size:.875rem;">Bulk Select</label>
                </div>

                <div class="menu-settings-title">Menu Settings</div>

            </div>

            <div class="structure-footer">
                <button class="btn-save-menu" type="button">Save Menu</button>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Accordion select-all per section ──────────────────────────────────
    document.querySelectorAll('.accordion-footer').forEach(function (footer) {
        const selectAll = footer.querySelector('input[type="checkbox"]');
        if (!selectAll) return;
        selectAll.addEventListener('change', function () {
            const body = footer.previousElementSibling;
            body.querySelectorAll('.menu-item-check .form-check-input').forEach(cb => {
                cb.checked = selectAll.checked;
            });
        });
    });

    // ── Bulk select top / bottom ───────────────────────────────────────────
    const bulkTop    = document.getElementById('bulkTop');
    const bulkBottom = document.getElementById('bulkBottom');
    const list       = document.getElementById('menuItemsList');

    function setBulk(checked) {
        bulkTop.checked    = checked;
        bulkBottom.checked = checked;
        list.classList.toggle('bulk-active', checked);
        if (!checked) {
            list.querySelectorAll('.bulk-item-checkbox').forEach(cb => cb.checked = false);
        }
    }

    bulkTop.addEventListener('change',    () => setBulk(bulkTop.checked));
    bulkBottom.addEventListener('change', () => setBulk(bulkBottom.checked));

    // ── Item expand / collapse ─────────────────────────────────────────────
    list.addEventListener('click', function (e) {
        const btn = e.target.closest('.item-expand-btn');
        if (!btn) return;

        const wrapper = btn.closest('.menu-item-wrapper');
        const row     = wrapper.querySelector('.menu-item-row');
        const panel   = wrapper.querySelector('.item-expand-panel');
        const isOpen  = panel.style.display === 'block';

        // Close all panels first
        list.querySelectorAll('.item-expand-panel').forEach(p => {
            p.style.display = 'none';
            const w = p.closest('.menu-item-wrapper');
            const r = w.querySelector('.menu-item-row');
            const b = r.querySelector('.item-expand-btn');
            r.classList.remove('expanded');
            if (b) b.classList.remove('open');
        });

        // Toggle clicked one
        if (!isOpen) {
            panel.style.display = 'block';
            row.classList.add('expanded');
            btn.classList.add('open');
        }
    });

    // ── Cancel ────────────────────────────────────────────────────────────
    list.addEventListener('click', function (e) {
        const cancel = e.target.closest('.expand-cancel');
        if (!cancel) return;
        e.preventDefault();
        const wrapper = cancel.closest('.menu-item-wrapper');
        const row     = wrapper.querySelector('.menu-item-row');
        const panel   = wrapper.querySelector('.item-expand-panel');
        const btn     = row.querySelector('.item-expand-btn');
        panel.style.display = 'none';
        row.classList.remove('expanded');
        if (btn) btn.classList.remove('open');
    });

    // ── Remove ────────────────────────────────────────────────────────────
    list.addEventListener('click', function (e) {
        const remove = e.target.closest('.expand-remove');
        if (!remove) return;
        e.preventDefault();
        const wrapper = remove.closest('.menu-item-wrapper');
        if (wrapper) wrapper.remove();
    });

    // ── Drag & drop ───────────────────────────────────────────────────────
    let dragged = null;

    list.addEventListener('dragstart', function (e) {
        const row = e.target.closest('.menu-item-row');
        if (!row) return;
        dragged = row.closest('.menu-item-wrapper');
        setTimeout(() => { if (dragged) dragged.style.opacity = '0.4'; }, 0);
    });

    list.addEventListener('dragend', function () {
        if (dragged) dragged.style.opacity = '1';
        dragged = null;
        list.querySelectorAll('.menu-item-row').forEach(r => r.style.borderTop = '');
    });

    list.addEventListener('dragover', function (e) {
        e.preventDefault();
        const row = e.target.closest('.menu-item-row');
        if (row) row.style.borderTop = '2px solid #1a73e8';
    });

    list.addEventListener('dragleave', function (e) {
        const row = e.target.closest('.menu-item-row');
        if (row) row.style.borderTop = '';
    });

    list.addEventListener('drop', function (e) {
        e.preventDefault();
        const row = e.target.closest('.menu-item-row');
        if (!row) return;
        row.style.borderTop = '';
        const target = row.closest('.menu-item-wrapper');
        if (dragged && dragged !== target) {
            list.insertBefore(dragged, target);
        }
    });

});
</script>

@endsection






