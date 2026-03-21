@extends('layouts.admin')

@section('content')
@php
    $categoryOptions = ['Luxury Hotel', 'Resort', 'Travel', 'Restaurant', 'Tour Agency'];
    $tagValues = array_values(array_filter(array_map('trim', explode(',', $blog['tags'] ?? ''))));

    $editorContent = [
        'en' => [
            'label' => 'English',
            'title' => $blog['title'] ?? 'Rejuvenation Secrets from Our Spa',
            'direction' => 'ltr',
            'content' => <<<'HTML'
<p>Wellness experiences become memorable when every detail supports calm, comfort, and a little extra care. A thoughtful spa journey often starts long before the first treatment, with atmosphere, fragrance, and quiet moments that help guests slow down.</p>
<h2>Exploring Spa Offerings</h2>
<p>Signature rituals, calming spaces, and restorative therapies can turn a simple visit into something that genuinely feels renewing. When treatments are paired with warm hospitality and peaceful surroundings, the full experience feels balanced from beginning to end.</p>
<p><em>Moments of rest matter. The best spa experiences are designed to make guests feel lighter, calmer, and ready to return to their day with a refreshed mindset.</em></p>
<h2>Why Guests Return</h2>
<p>From herbal therapies to quiet lounges and personalized care, the strongest impressions usually come from consistency. Guests remember how a space feels, how easy it is to settle in, and how naturally every service fits together.</p>
<ul>
    <li>Comfortable and calming treatment rooms</li>
    <li>Therapies tailored for relaxation and recovery</li>
    <li>Ambient design that supports a premium stay</li>
    <li>Wellness touches that feel personal and intentional</li>
</ul>
HTML
        ],
        'bn' => [
            'label' => 'Bangla',
            'title' => 'আমাদের স্পা থেকে পুনর্জীবনের গোপন রহস্য',
            'direction' => 'ltr',
            'content' => <<<'HTML'
<p>একটি সুন্দর স্পা অভিজ্ঞতা শুরু হয় শান্ত পরিবেশ, যত্নশীল সেবা এবং আরামদায়ক অনুভূতির মাধ্যমে। অতিথিরা যখন ধীরে ধীরে নিজেদের সময় নিতে পারেন, তখন সেই মুহূর্ত আরও বিশেষ হয়ে ওঠে।</p>
<h2>স্পা অভিজ্ঞতার সৌন্দর্য</h2>
<p>সঠিক থেরাপি, নরম আলো এবং প্রশান্ত পরিবেশ একসঙ্গে কাজ করে মন ও শরীরকে আরাম দেয়। একটি প্রিমিয়াম স্পা সেবা শুধু চিকিৎসা নয়, এটি সম্পূর্ণ একটি অনুভূতি।</p>
HTML
        ],
        'ar' => [
            'label' => 'Arabic',
            'title' => 'أسرار الانتعاش من السبا الخاص بنا',
            'direction' => 'rtl',
            'content' => <<<'HTML'
<p>تبدأ تجربة السبا المميزة من الأجواء الهادئة والتفاصيل المدروسة التي تمنح الضيف شعورا فوريا بالراحة. عندما يجتمع التصميم الهادئ مع العناية الشخصية تصبح الزيارة أكثر تميزا.</p>
<h2>تجربة استرخاء متكاملة</h2>
<p>العلاجات الهادئة والمساحات المريحة والاهتمام بالتفاصيل كلها عناصر تجعل التجربة متوازنة وممتعة من البداية حتى النهاية.</p>
HTML
        ],
    ];

    $metaTitle = $blog['title'] ?? 'Rejuvenation Secrets from Our Spa';
    $metaTags = $blog['tags'] ?? 'Spa, Wellness, Luxury Hotel';
    $metaDescription = $blog['title'] ?? 'Rejuvenation Secrets from Our Spa';
@endphp

<style>
    body {
        background: #f3f4f8;
    }

    .blog-edit-page {
        padding: 30px 10px 48px;
    }

    .blog-edit-title {
        margin: 0 0 14px;
        color: #121826;
        font-size: 2.25rem;
        font-weight: 700;
        letter-spacing: -0.03em;
    }

    .blog-edit-rule {
        margin: 0 0 26px;
        border: 0;
        border-top: 1px solid #dde2ea;
        opacity: 1;
    }

    .blog-card {
        background: #fff;
        border: 1px solid #dce2ea;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .blog-card + .blog-card,
    .blog-sidebar-card + .blog-sidebar-card {
        margin-top: 26px;
    }

    .blog-card-header,
    .blog-sidebar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 18px 24px 14px;
        border-bottom: 1px solid #e3e8ef;
    }

    .blog-card-heading,
    .blog-sidebar-heading {
        margin: 0;
        color: #324054;
        font-size: 0.95rem;
        font-weight: 500;
        letter-spacing: 0.01em;
        text-transform: uppercase;
    }

    .blog-card-body,
    .blog-sidebar-body {
        padding: 24px;
    }

    .lang-switcher {
        display: inline-flex;
        align-items: center;
        gap: 0;
        padding: 4px;
        border-radius: 12px;
        background: #ebeaf2;
    }

    .lang-switcher button {
        min-width: 138px;
        padding: 10px 16px;
        border: 0;
        border-right: 1px solid #cdd3df;
        background: transparent;
        color: #111827;
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .lang-switcher button:last-child {
        border-right: 0;
    }

    .lang-switcher button.active {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 6px 16px rgba(99, 102, 241, 0.08);
    }

    .blog-pane {
        display: none;
    }

    .blog-pane.active {
        display: block;
    }

    .field-shell {
        position: relative;
        margin-bottom: 26px;
    }

    .field-shell label {
        position: absolute;
        top: 11px;
        left: 18px;
        z-index: 1;
        margin: 0;
        color: #4d5565;
        font-size: 0.88rem;
        font-weight: 500;
    }

    .field-shell input,
    .field-shell textarea,
    .field-shell select {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f4f5f7;
        color: #233046;
        font-size: 1rem;
        outline: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .field-shell input,
    .field-shell select {
        height: 64px;
        padding: 30px 18px 12px;
    }

    .field-shell textarea {
        min-height: 108px;
        padding: 34px 18px 16px;
        resize: vertical;
    }

    .field-shell input:focus,
    .field-shell textarea:focus,
    .field-shell select:focus,
    .tag-entry input:focus {
        border-color: #99b1ff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        background: #fff;
    }

    .editor-label {
        display: block;
        margin: 0 0 12px;
        color: #324054;
        font-size: 0.94rem;
        font-weight: 500;
    }

    .editor-shell {
        border: 1px solid #d6dde7;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }

    .editor-toolbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px;
        padding: 10px 12px;
        border-bottom: 1px solid #dfe5ec;
        background: #fff;
    }

    .toolbar-divider {
        width: 1px;
        height: 24px;
        margin: 0 3px;
        background: #d7dde7;
    }

    .toolbar-button,
    .toolbar-select {
        border: 0;
        background: transparent;
        color: #374151;
        font-size: 1rem;
        border-radius: 8px;
    }

    .toolbar-button {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .toolbar-button:hover,
    .toolbar-select:hover {
        background: #f3f5f9;
    }

    .toolbar-select {
        min-width: 136px;
        padding: 8px 30px 8px 12px;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2.3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
    }

    .editor-body {
        min-height: 720px;
        padding: 18px 22px 24px;
        color: #344054;
        font-size: 0.98rem;
        line-height: 1.85;
        outline: none;
    }

    .editor-body h2 {
        margin: 30px 0 14px;
        color: #09121f;
        font-size: 2.2rem;
        line-height: 1.15;
        font-weight: 700;
        letter-spacing: -0.03em;
    }

    .editor-body p {
        margin: 0 0 22px;
    }

    .editor-body em {
        display: block;
        padding-left: 28px;
        border-left: 5px solid #d7dbe4;
        color: #0f172a;
        font-size: 1.05rem;
        font-weight: 600;
        line-height: 1.55;
    }

    .editor-body ul {
        padding-left: 22px;
    }

    .blog-sidebar-card {
        background: #fff;
        border: 1px solid #dce2ea;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .field-note {
        margin: 12px 0 0;
        color: #526074;
        font-size: 0.95rem;
    }

    .tag-entry {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 98px;
        gap: 12px;
        margin-bottom: 16px;
    }

    .tag-entry input {
        height: 54px;
        padding: 0 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f4f5f7;
        color: #233046;
        outline: none;
    }

    .tag-add-button {
        border: 0;
        border-radius: 12px;
        background: #f1f3f6;
        color: #253449;
        font-size: 1rem;
        font-weight: 700;
    }

    .tag-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .tag-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        background: #eef2f8;
        color: #324054;
        font-size: 0.92rem;
        font-weight: 500;
    }

    .tag-pill button {
        width: 18px;
        height: 18px;
        border: 0;
        border-radius: 50%;
        background: #d7dee9;
        color: #324054;
        font-size: 0.8rem;
        line-height: 1;
    }

    .featured-image-frame {
        position: relative;
        border: 2px dashed #d4d8df;
        border-radius: 18px;
        padding: 24px;
        background: #fff;
    }

    .featured-image-frame img {
        display: block;
        width: 100%;
        max-height: 260px;
        object-fit: cover;
        border-radius: 12px;
    }

    .featured-image-remove {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 50%;
        background: #ff2d20;
        color: #fff;
        box-shadow: 0 10px 24px rgba(255, 45, 32, 0.28);
    }

    .featured-image-actions {
        display: flex;
        gap: 12px;
        margin-top: 16px;
    }

    .outline-button {
        flex: 1;
        height: 48px;
        border: 1px solid #d4dce8;
        border-radius: 12px;
        background: #fff;
        color: #304055;
        font-weight: 600;
    }

    .action-row {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 26px;
    }

    .action-button {
        min-width: 126px;
        height: 52px;
        border: 0;
        border-radius: 12px;
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
    }

    .action-button.unpublish {
        background: #ff3b30;
    }

    .action-button.publish {
        background: #34c759;
    }

    @media (max-width: 1199.98px) {
        .lang-switcher button {
            min-width: 110px;
        }

        .editor-body {
            min-height: 560px;
        }
    }

    @media (max-width: 991.98px) {
        .blog-edit-page {
            padding-left: 0;
            padding-right: 0;
        }

        .editor-body {
            min-height: 440px;
        }
    }

    @media (max-width: 767.98px) {
        .blog-card-header,
        .blog-sidebar-header {
            flex-direction: column;
            align-items: stretch;
        }

        .lang-switcher {
            width: 100%;
        }

        .lang-switcher button {
            min-width: 0;
            flex: 1 1 0;
            font-size: 0.92rem;
            padding-left: 10px;
            padding-right: 10px;
        }

        .tag-entry {
            grid-template-columns: 1fr;
        }

        .featured-image-actions,
        .action-row {
            flex-direction: column;
        }

        .action-button,
        .outline-button {
            width: 100%;
        }

        .blog-edit-title {
            font-size: 1.9rem;
        }
    }
</style>

<div class="container-fluid blog-edit-page">
    <h1 class="blog-edit-title">Edit Blogs</h1>
    <hr class="blog-edit-rule">

    <div class="row g-4 align-items-start">
        <div class="col-xl-8">
            <div class="blog-card">
                <div class="blog-card-header">
                    <h2 class="blog-card-heading">Blog Details</h2>

                    <div class="lang-switcher" role="tablist" aria-label="Blog languages">
                        @foreach($editorContent as $locale => $content)
                            <button
                                type="button"
                                class="{{ $loop->first ? 'active' : '' }}"
                                data-lang-tab="{{ $locale }}"
                                role="tab"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            >
                                {{ $content['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="blog-card-body">
                    @foreach($editorContent as $locale => $content)
                        <div class="blog-pane {{ $loop->first ? 'active' : '' }}" data-lang-pane="{{ $locale }}">
                            <div class="field-shell">
                                <label for="title-{{ $locale }}">Title *</label>
                                <input
                                    id="title-{{ $locale }}"
                                    type="text"
                                    value="{{ $content['title'] }}"
                                >
                            </div>

                            <label class="editor-label" for="editor-{{ $locale }}">Content *</label>

                            <div class="editor-shell">
                                <div class="editor-toolbar">
                                    <button type="button" class="toolbar-button" data-command="undo" title="Undo"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    <button type="button" class="toolbar-button" data-command="redo" title="Redo"><i class="bi bi-arrow-clockwise"></i></button>
                                    <div class="toolbar-divider"></div>

                                    <select class="toolbar-select" data-format-target="editor-{{ $locale }}">
                                        <option value="P">Paragraph</option>
                                        <option value="H2">Heading 2</option>
                                        <option value="H3">Heading 3</option>
                                        <option value="BLOCKQUOTE">Quote</option>
                                    </select>

                                    <div class="toolbar-divider"></div>
                                    <button type="button" class="toolbar-button" data-command="bold" title="Bold"><strong>B</strong></button>
                                    <button type="button" class="toolbar-button" data-command="italic" title="Italic"><em>I</em></button>
                                    <button type="button" class="toolbar-button" data-command="createLink" title="Link"><i class="bi bi-link-45deg"></i></button>
                                    <button type="button" class="toolbar-button" data-command="insertImage" title="Image"><i class="bi bi-image"></i></button>
                                    <button type="button" class="toolbar-button" data-command="insertUnorderedList" title="Bullet List"><i class="bi bi-list-ul"></i></button>
                                    <button type="button" class="toolbar-button" data-command="insertOrderedList" title="Ordered List"><i class="bi bi-list-ol"></i></button>
                                    <button type="button" class="toolbar-button" data-command="outdent" title="Outdent"><i class="bi bi-text-indent-right"></i></button>
                                    <button type="button" class="toolbar-button" data-command="indent" title="Indent"><i class="bi bi-text-indent-left"></i></button>
                                </div>

                                <div
                                    id="editor-{{ $locale }}"
                                    class="editor-body"
                                    contenteditable="true"
                                    dir="{{ $content['direction'] }}"
                                >{!! $content['content'] !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="blog-card">
                <div class="blog-card-header">
                    <h2 class="blog-card-heading">SEO Details</h2>
                </div>

                <div class="blog-card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="field-shell mb-0">
                                <label for="meta-title">Meta Title</label>
                                <input id="meta-title" type="text" value="{{ $metaTitle }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="field-shell mb-0">
                                <label for="meta-tags">Meta Tags</label>
                                <input id="meta-tags" type="text" value="{{ $metaTags }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="field-shell mb-0">
                                <label for="meta-description">Meta Description</label>
                                <textarea id="meta-description">{{ $metaDescription }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="blog-sidebar-card">
                <div class="blog-sidebar-header">
                    <h2 class="blog-sidebar-heading">Category</h2>
                </div>

                <div class="blog-sidebar-body">
                    <div class="field-shell mb-0">
                        <label for="blog-category">Category *</label>
                        <select id="blog-category">
                            @foreach($categoryOptions as $option)
                                <option value="{{ $option }}" @selected(($blog['category'] ?? '') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="blog-sidebar-card">
                <div class="blog-sidebar-header">
                    <h2 class="blog-sidebar-heading">Tags</h2>
                </div>

                <div class="blog-sidebar-body">
                    <div class="tag-entry">
                        <input id="tag-input" type="text" placeholder="Tags">
                        <button type="button" class="tag-add-button" id="tag-add-button">Add</button>
                    </div>

                    <div class="tag-list" id="tag-list">
                        @foreach($tagValues as $tag)
                            <span class="tag-pill">
                                <span>{{ $tag }}</span>
                                <button type="button" class="remove-tag" aria-label="Remove {{ $tag }}">&times;</button>
                            </span>
                        @endforeach
                    </div>

                    <p class="field-note">Separate tags with commas</p>
                </div>
            </div>

            <div class="blog-sidebar-card">
                <div class="blog-sidebar-header">
                    <h2 class="blog-sidebar-heading">Featured Image</h2>
                </div>

                <div class="blog-sidebar-body">
                    <div class="featured-image-frame" id="featured-image-frame">
                        <button type="button" class="featured-image-remove" id="remove-featured-image" aria-label="Remove featured image">
                            <i class="bi bi-trash"></i>
                        </button>

                        <img
                            id="featured-image-preview"
                            src="{{ $blog['featured_image'] }}"
                            alt="{{ $blog['title'] }}"
                        >
                    </div>

                    <input type="file" id="featured-image-input" accept="image/*" class="d-none">

                    <div class="featured-image-actions">
                        <button type="button" class="outline-button" id="change-featured-image">Change Image</button>
                        <button type="button" class="outline-button" id="restore-featured-image">Restore</button>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <button type="button" class="action-button unpublish">UnPublish</button>
                <button type="button" class="action-button publish">Publish</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('[data-lang-tab]');
    const panes = document.querySelectorAll('[data-lang-pane]');
    let activeEditor = document.querySelector('.blog-pane.active .editor-body');

    function setActivePane(locale) {
        tabs.forEach(function (tab) {
            const isActive = tab.getAttribute('data-lang-tab') === locale;
            tab.classList.toggle('active', isActive);
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        panes.forEach(function (pane) {
            const isActive = pane.getAttribute('data-lang-pane') === locale;
            pane.classList.toggle('active', isActive);
            if (isActive) {
                activeEditor = pane.querySelector('.editor-body');
            }
        });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            setActivePane(tab.getAttribute('data-lang-tab'));
        });
    });

    document.querySelectorAll('.toolbar-button').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!activeEditor) {
                return;
            }

            activeEditor.focus();
            const command = button.getAttribute('data-command');

            if (command === 'createLink') {
                const url = window.prompt('Enter a link URL');
                if (url) {
                    document.execCommand(command, false, url);
                }
                return;
            }

            if (command === 'insertImage') {
                const url = window.prompt('Enter an image URL');
                if (url) {
                    document.execCommand(command, false, url);
                }
                return;
            }

            document.execCommand(command, false, null);
        });
    });

    document.querySelectorAll('.toolbar-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const target = document.getElementById(select.getAttribute('data-format-target'));
            if (!target) {
                return;
            }

            activeEditor = target;
            target.focus();
            document.execCommand('formatBlock', false, select.value);
        });
    });

    const tagInput = document.getElementById('tag-input');
    const tagList = document.getElementById('tag-list');
    const tagAddButton = document.getElementById('tag-add-button');

    function buildTagPill(value) {
        const pill = document.createElement('span');
        pill.className = 'tag-pill';

        const text = document.createElement('span');
        text.textContent = value;

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'remove-tag';
        button.setAttribute('aria-label', 'Remove ' + value);
        button.innerHTML = '&times;';

        pill.appendChild(text);
        pill.appendChild(button);

        return pill;
    }

    function addTagsFromInput() {
        const values = tagInput.value
            .split(',')
            .map(function (item) { return item.trim(); })
            .filter(Boolean);

        if (!values.length) {
            return;
        }

        values.forEach(function (value) {
            tagList.appendChild(buildTagPill(value));
        });

        tagInput.value = '';
    }

    tagAddButton.addEventListener('click', addTagsFromInput);
    tagInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            addTagsFromInput();
        }
    });

    tagList.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-tag')) {
            event.target.closest('.tag-pill').remove();
        }
    });

    const imageInput = document.getElementById('featured-image-input');
    const imagePreview = document.getElementById('featured-image-preview');
    const originalImage = imagePreview.getAttribute('src');
    const frame = document.getElementById('featured-image-frame');

    document.getElementById('change-featured-image').addEventListener('click', function () {
        imageInput.click();
    });

    document.getElementById('restore-featured-image').addEventListener('click', function () {
        imagePreview.setAttribute('src', originalImage);
        imagePreview.style.display = 'block';
        frame.style.borderStyle = 'dashed';
    });

    document.getElementById('remove-featured-image').addEventListener('click', function () {
        imagePreview.setAttribute('src', '');
        imagePreview.style.display = 'none';
        frame.style.borderStyle = 'solid';
    });

    imageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (!file) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (loadEvent) {
            imagePreview.setAttribute('src', loadEvent.target.result);
            imagePreview.style.display = 'block';
            frame.style.borderStyle = 'dashed';
        };
        reader.readAsDataURL(file);
    });
});
</script>

@endsection
