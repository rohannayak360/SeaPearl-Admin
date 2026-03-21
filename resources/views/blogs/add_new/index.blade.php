@extends('layouts.admin')

@section('content')
<style>
body {
        background-color: #f1f3f5;
    }

    .page-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #111;
        margin-bottom: 24px;
        font-family: 'Inter', sans-serif;
    }

    /* Cards */
    .section-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .section-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #555;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .section-card-body {
        padding: 20px;
    }

    /* Language Tabs */
    .lang-tabs {
        display: flex;
        border: 1px solid #d0d5dd;
        border-radius: 8px;
        overflow: hidden;
    }

    .lang-tab {
        padding: 7px 22px;
        font-size: 0.875rem;
        color: #555;
        cursor: pointer;
        background: #fff;
        border: none;
        border-right: 1px solid #d0d5dd;
        transition: background 0.15s, color 0.15s;
    }

    .lang-tab:last-child {
        border-right: none;
    }

    .lang-tab.active {
        background: #1a73e8;
        font-weight: 600;
        color: #fff;
    }

    .lang-tab:hover:not(.active) {
        background: #f0f4ff;
        color: #1a73e8;
    }

    /* Lang pane */
    .lang-pane { display: none; }
    .lang-pane.active { display: block; }

    /* Form inputs */
    .form-input {
        width: 100%;
        padding: 14px 16px;
        background: #f1f3f5;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #333;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .form-input:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
        background: #fff;
    }

    .form-input::placeholder {
        color: #999;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }

    /* Rich Text Editor */
    .editor-wrapper {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
    }

    .editor-toolbar {
        display: flex;
        align-items: center;
        gap: 2px;
        padding: 8px 10px;
        border-bottom: 1px solid #e0e0e0;
        background: #fff;
        flex-wrap: wrap;
    }

    .toolbar-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        border-radius: 5px;
        cursor: pointer;
        font-size: 0.85rem;
        color: #444;
        transition: background 0.12s;
    }

    .toolbar-btn:hover {
        background: #f1f3f5;
    }

    .toolbar-select {
        padding: 5px 28px 5px 10px;
        border: 1px solid #d0d5dd;
        border-radius: 6px;
        font-size: 0.82rem;
        color: #333;
        background: #fff;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 8px center;
        cursor: pointer;
    }

    .toolbar-divider {
        width: 1px;
        height: 22px;
        background: #e0e0e0;
        margin: 0 4px;
    }

    .editor-body {
        min-height: 300px;
        padding: 16px;
        background: #fff;
        font-size: 0.875rem;
        color: #333;
        outline: none;
    }

    /* Right sidebar cards */
    .sidebar-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        margin-bottom: 16px;
        overflow: hidden;
    }

    .sidebar-card-header {
        padding: 14px 18px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #555;
    }

    .sidebar-card-body {
        padding: 18px;
    }

    /* Category select */
    .category-select {
        width: 100%;
        padding: 12px 36px 12px 14px;
        background: #f1f3f5;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #555;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        cursor: pointer;
        outline: none;
    }

    .category-select:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
    }

    /* Tags */
    .tags-input-row {
        display: flex;
        gap: 0;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .tags-input {
        flex: 1;
        padding: 12px 14px;
        background: #f1f3f5;
        border: none;
        font-size: 0.875rem;
        color: #333;
        outline: none;
    }

    .tags-add-btn {
        padding: 10px 20px;
        background: #fff;
        border: none;
        border-left: 1px solid #e5e7eb;
        font-size: 0.875rem;
        font-weight: 700;
        color: #333;
        cursor: pointer;
    }

    .tags-add-btn:hover {
        background: #a7b0b9;
    }

    .tags-hint {
        font-size: 0.8rem;
        color: #888;
        margin-top: 8px;
    }

    /* Featured Image */
    .image-upload-box {
        border: 2px dashed #ccc;
        border-radius: 8px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        color: #888;
        font-size: 0.875rem;
        transition: border-color 0.15s;
    }

    .image-upload-box:hover {
        border-color: #1a73e8;
        color: #1a73e8;
    }

    /* Publish buttons */
    .btn-unpublish {
        background-color: #dc3545;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px 26px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-unpublish:hover { background-color: #b02a37; }

    .btn-publish {
        background-color: #22c55e;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px 26px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-publish:hover { background-color: #16a34a; }

    /* SEO section */
    .seo-input {
        width: 100%;
        padding: 14px 16px;
        background: #f1f3f5;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #333;
        outline: none;
    }

    .seo-input:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
        background: #fff;
    }

    .seo-input::placeholder { color: #999; }
</style>

<div class="container-fluid py-4 px-4">

    <h2 class="page-title">Create Blogs</h2>

    <div class="row g-4 align-items-start">

        {{-- LEFT COLUMN --}}
        <div class="col-lg-8">

            {{-- Blog Details Card --}}
            <div class="section-card">
                <div class="section-card-header">
                    <span>Blog Details</span>
                    <div class="lang-tabs">
                        <button class="lang-tab active" type="button" data-lang="en">English</button>
                        <button class="lang-tab" type="button" data-lang="bn">Bangla</button>
                        <button class="lang-tab" type="button" data-lang="ar">Arabic</button>
                    </div>
                </div>
                <div class="section-card-body">

                    {{-- {-- en Pane --} --}}
                    <div class="lang-pane active" id="pane-en">
                        <div class="mb-4">
                            <input type="text" class="form-input" name="title[en]" placeholder="Title *">
                        </div>
                        <div>
                            <label class="form-label">Content *</label>
                            <div class="editor-wrapper">
                                <div class="editor-toolbar">
                                    <button class="toolbar-btn" title="Undo"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    <button class="toolbar-btn" title="Redo"><i class="bi bi-arrow-clockwise"></i></button>
                                    <div class="toolbar-divider"></div>
                                    <select class="toolbar-select">
                                        <option>Paragraph</option>
                                        <option>Heading 1</option>
                                        <option>Heading 2</option>
                                        <option>Heading 3</option>
                                    </select>
                                    <div class="toolbar-divider"></div>
                                    <button class="toolbar-btn" title="Bold"><strong>B</strong></button>
                                    <button class="toolbar-btn" title="Italic"><em>I</em></button>
                                    <button class="toolbar-btn" title="Link"><i class="bi bi-link-45deg"></i></button>
                                    <button class="toolbar-btn" title="Image"><i class="bi bi-image"></i></button>
                                    <button class="toolbar-btn" title="Table"><i class="bi bi-table"></i></button>
                                    <button class="toolbar-btn" title="Quote"><i class="bi bi-chat-quote"></i></button>
                                    <button class="toolbar-btn" title="Embed"><i class="bi bi-play-btn"></i></button>
                                    <div class="toolbar-divider"></div>
                                    <button class="toolbar-btn" title="Bullet List"><i class="bi bi-list-ul"></i></button>
                                    <button class="toolbar-btn" title="Ordered List"><i class="bi bi-list-ol"></i></button>
                                    <button class="toolbar-btn" title="Outdent"><i class="bi bi-text-indent-right"></i></button>
                                    <button class="toolbar-btn" title="Indent"><i class="bi bi-text-indent-left"></i></button>
                                </div>
                                <div class="editor-body" contenteditable="true" id="content-en"></div>
                            </div>
                        </div>
                    </div>

                    {{-- {-- bn Pane --} --}}
                    <div class="lang-pane" id="pane-bn">
                        <div class="mb-4">
                            <input type="text" class="form-input" name="title[bn]" placeholder="Title *">
                        </div>
                        <div>
                            <label class="form-label">Content *</label>
                            <div class="editor-wrapper">
                                <div class="editor-toolbar">
                                    <button class="toolbar-btn" title="Undo"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    <button class="toolbar-btn" title="Redo"><i class="bi bi-arrow-clockwise"></i></button>
                                    <div class="toolbar-divider"></div>
                                    <select class="toolbar-select">
                                        <option>Paragraph</option>
                                        <option>Heading 1</option>
                                        <option>Heading 2</option>
                                        <option>Heading 3</option>
                                    </select>
                                    <div class="toolbar-divider"></div>
                                    <button class="toolbar-btn" title="Bold"><strong>B</strong></button>
                                    <button class="toolbar-btn" title="Italic"><em>I</em></button>
                                    <button class="toolbar-btn" title="Link"><i class="bi bi-link-45deg"></i></button>
                                    <button class="toolbar-btn" title="Image"><i class="bi bi-image"></i></button>
                                    <button class="toolbar-btn" title="Table"><i class="bi bi-table"></i></button>
                                    <button class="toolbar-btn" title="Quote"><i class="bi bi-chat-quote"></i></button>
                                    <button class="toolbar-btn" title="Embed"><i class="bi bi-play-btn"></i></button>
                                    <div class="toolbar-divider"></div>
                                    <button class="toolbar-btn" title="Bullet List"><i class="bi bi-list-ul"></i></button>
                                    <button class="toolbar-btn" title="Ordered List"><i class="bi bi-list-ol"></i></button>
                                    <button class="toolbar-btn" title="Outdent"><i class="bi bi-text-indent-right"></i></button>
                                    <button class="toolbar-btn" title="Indent"><i class="bi bi-text-indent-left"></i></button>
                                </div>
                                <div class="editor-body" contenteditable="true" id="content-bn"></div>
                            </div>
                        </div>
                    </div>

                    {{-- {-- ar Pane --} --}}
                    <div class="lang-pane" id="pane-ar">
                        <div class="mb-4">
                            <input type="text" class="form-input" name="title[ar]" placeholder="Title *">
                        </div>
                        <div>
                            <label class="form-label">Content *</label>
                            <div class="editor-wrapper">
                                <div class="editor-toolbar">
                                    <button class="toolbar-btn" title="Undo"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    <button class="toolbar-btn" title="Redo"><i class="bi bi-arrow-clockwise"></i></button>
                                    <div class="toolbar-divider"></div>
                                    <select class="toolbar-select">
                                        <option>Paragraph</option>
                                        <option>Heading 1</option>
                                        <option>Heading 2</option>
                                        <option>Heading 3</option>
                                    </select>
                                    <div class="toolbar-divider"></div>
                                    <button class="toolbar-btn" title="Bold"><strong>B</strong></button>
                                    <button class="toolbar-btn" title="Italic"><em>I</em></button>
                                    <button class="toolbar-btn" title="Link"><i class="bi bi-link-45deg"></i></button>
                                    <button class="toolbar-btn" title="Image"><i class="bi bi-image"></i></button>
                                    <button class="toolbar-btn" title="Table"><i class="bi bi-table"></i></button>
                                    <button class="toolbar-btn" title="Quote"><i class="bi bi-chat-quote"></i></button>
                                    <button class="toolbar-btn" title="Embed"><i class="bi bi-play-btn"></i></button>
                                    <div class="toolbar-divider"></div>
                                    <button class="toolbar-btn" title="Bullet List"><i class="bi bi-list-ul"></i></button>
                                    <button class="toolbar-btn" title="Ordered List"><i class="bi bi-list-ol"></i></button>
                                    <button class="toolbar-btn" title="Outdent"><i class="bi bi-text-indent-right"></i></button>
                                    <button class="toolbar-btn" title="Indent"><i class="bi bi-text-indent-left"></i></button>
                                </div>
                                <div class="editor-body" contenteditable="true" id="content-ar"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- SEO Details Card --}}
            <div class="section-card">
                <div class="section-card-header">
                    <span>SEO Details</span>
                </div>
                <div class="section-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="seo-input" placeholder="Meta Title">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="seo-input" placeholder="Meta Tag">
                        </div>
                        <div class="col-12">
                            <input type="text" class="seo-input" placeholder="Meta Description">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-4">

            {{-- Category --}}
            <div class="sidebar-card">
                <div class="sidebar-card-header">Category</div>
                <div class="sidebar-card-body">
                    <label class="form-label">Category *</label>
                    <select class="category-select">
                        <option value="" disabled selected>Select Category</option>
                        <option>Luxury Hotel</option>
                        <option>Restaurant</option>
                        <option>Tour Agency</option>
                    </select>
                </div>
            </div>

            {{-- Tags --}}
            <div class="sidebar-card">
                <div class="sidebar-card-header">Tags</div>
                <div class="sidebar-card-body">
                    <div class="tags-input-row">
                        <input type="text" class="tags-input" placeholder="Tags">
                        <button class="tags-add-btn" type="button">Add</button>
                    </div>
                    <p class="tags-hint">Separate tags with commas</p>
                </div>
            </div>

            {{-- Featured Image --}}
            <div class="sidebar-card">
                <div class="sidebar-card-header">Featured Image</div>
                <div class="sidebar-card-body">
                    <div class="image-upload-box" onclick="document.getElementById('featuredImageInput').click()">
                        click here to select a file
                        <input type="file" id="featuredImageInput" accept="image/*" style="display:none;">
                    </div>
                </div>
            </div>

            {{-- Publish Buttons --}}
            <div class="d-flex justify-content-end gap-3 mt-2">
                <button class="btn-unpublish" type="button">UnPublish</button>
                <button class="btn-publish" type="button">Publish</button>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.lang-tab');
    const panes = document.querySelectorAll('.lang-pane');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            panes.forEach(p => p.classList.remove('active'));

            tab.classList.add('active');
            const lang = tab.getAttribute('data-lang');
            document.getElementById('pane-' + lang).classList.add('active');
        });
    });
});
</script>

@endsection

