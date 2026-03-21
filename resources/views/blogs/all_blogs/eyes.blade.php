<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post['title'] }} | SeaPearl</title>
    <style>
        :root {
            --sp-bg: #ffffff;
            --sp-surface: #fcfbf8;
            --sp-text: #222222;
            --sp-muted: #6e7681;
            --sp-border: #e8e1d8;
            --sp-accent: #b88a4c;
            --sp-accent-dark: #8f6735;
            --sp-serif: "Cormorant Garamond", Georgia, serif;
            --sp-sans: "Jost", "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--sp-bg);
            color: var(--sp-text);
            font-family: var(--sp-sans);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .sp-shell {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(184, 138, 76, 0.08), transparent 24%),
                linear-gradient(180deg, #ffffff 0%, #fffdfa 100%);
        }

        .sp-topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(232, 225, 216, 0.8);
            box-shadow: 0 12px 30px rgba(17, 24, 39, 0.04);
        }

        .sp-topbar-inner {
            max-width: 1760px;
            margin: 0 auto;
            padding: 22px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .sp-logo {
            font-family: var(--sp-serif);
            font-size: 40px;
            line-height: 1;
            letter-spacing: -0.03em;
        }

        .sp-nav {
            display: flex;
            align-items: center;
            gap: 38px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .sp-nav a {
            position: relative;
            padding-bottom: 4px;
        }

        .sp-nav a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 1px;
            transform: scaleX(0);
            transform-origin: left;
            background: var(--sp-accent);
            transition: transform 0.24s ease;
        }

        .sp-nav a:hover::after {
            transform: scaleX(1);
        }

        .sp-toolbar {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .sp-toolbar-bubble {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid rgba(34, 34, 34, 0.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #222;
            background: #fff;
        }

        .sp-lang {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 22px;
        }

        .sp-reservation-btn {
            min-width: 178px;
            padding: 16px 28px;
            border-radius: 999px;
            border: 1px solid #222;
            background: #fff;
            font-size: 17px;
            font-weight: 600;
            text-align: center;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .sp-reservation-btn:hover {
            background: #222;
            color: #fff;
        }

        .sp-hero {
            position: relative;
            min-height: 620px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            overflow: hidden;
        }

        .sp-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(0, 0, 0, 0.08), rgba(0, 0, 0, 0.24)),
                url('{{ $post['hero_image'] }}') center/cover no-repeat;
            transform: scale(1.02);
        }

        .sp-hero-inner {
            position: relative;
            z-index: 1;
            width: min(1200px, calc(100% - 64px));
            padding: 120px 24px 180px;
            text-align: center;
        }

        .sp-hero-title {
            margin: 0;
            color: #fff;
            font-family: var(--sp-serif);
            font-size: clamp(54px, 6vw, 96px);
            line-height: 0.94;
            font-weight: 500;
            letter-spacing: -0.04em;
            text-wrap: balance;
        }

        .sp-main {
            max-width: 1700px;
            margin: 0 auto;
            padding: 72px 40px 120px;
        }

        .sp-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(320px, 0.72fr);
            gap: 74px;
            align-items: start;
        }

        .sp-article {
            min-width: 0;
        }

        .sp-feature-image {
            width: 100%;
            aspect-ratio: 1.28 / 1;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 40px 70px rgba(12, 20, 28, 0.08);
            margin-bottom: 38px;
        }

        .sp-intro {
            margin: 0 0 34px;
            font-size: 24px;
            line-height: 1.9;
            color: var(--sp-muted);
        }

        .sp-intro::first-letter {
            float: left;
            padding-right: 10px;
            margin-top: 10px;
            font-family: var(--sp-serif);
            font-size: 92px;
            line-height: 0.8;
            color: #181818;
        }

        .sp-article h2 {
            margin: 0 0 18px;
            font-family: var(--sp-serif);
            font-size: clamp(42px, 4vw, 68px);
            line-height: 1;
            font-weight: 500;
            letter-spacing: -0.035em;
        }

        .sp-article p {
            margin: 0 0 30px;
            font-size: 21px;
            line-height: 1.8;
            color: var(--sp-muted);
        }

        .sp-sidebar {
            position: sticky;
            top: 118px;
            display: flex;
            flex-direction: column;
            gap: 44px;
        }

        .sp-sidebar-search {
            position: relative;
        }

        .sp-sidebar-search input {
            width: 100%;
            height: 66px;
            padding: 0 24px 0 64px;
            border-radius: 999px;
            border: 1px solid #d8d7d2;
            background: #fff;
            color: var(--sp-text);
            font-family: var(--sp-sans);
            font-size: 18px;
            outline: none;
        }

        .sp-sidebar-search svg {
            position: absolute;
            left: 24px;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            color: #7f7f79;
        }

        .sp-sidebar-card {
            padding-bottom: 32px;
            border-bottom: 1px solid var(--sp-border);
        }

        .sp-sidebar-card h3 {
            margin: 0 0 24px;
            font-family: var(--sp-serif);
            font-size: 44px;
            line-height: 1;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .sp-sidebar-list {
            display: grid;
            gap: 18px;
            color: #77818d;
            font-size: 20px;
            line-height: 1.45;
        }

        .sp-sidebar-list a:hover {
            color: var(--sp-accent-dark);
        }

        .sp-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .sp-tag {
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid var(--sp-border);
            color: #6f7a86;
            font-size: 16px;
        }

        .sp-meta-lines {
            display: grid;
            gap: 18px;
        }

        .sp-meta-item {
            display: grid;
            gap: 6px;
        }

        .sp-meta-date {
            font-size: 18px;
            color: #8a9198;
        }

        .sp-author-block {
            margin-top: 64px;
            padding: 58px 0 64px;
            border-top: 1px solid var(--sp-border);
            border-bottom: 1px solid var(--sp-border);
            text-align: center;
        }

        .sp-author-photo {
            width: 154px;
            height: 154px;
            margin: 0 auto 24px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 24px 50px rgba(17, 24, 39, 0.12);
        }

        .sp-author-eyebrow {
            margin: 0 0 6px;
            font-size: 20px;
            color: #7b7b77;
        }

        .sp-author-name {
            margin: 0;
            font-family: var(--sp-serif);
            font-size: clamp(44px, 4vw, 62px);
            line-height: 1;
            font-weight: 500;
            letter-spacing: -0.03em;
        }

        .sp-comments {
            padding-top: 28px;
        }

        .sp-comments h2 {
            margin: 0 0 14px;
            font-family: var(--sp-serif);
            font-size: clamp(56px, 5vw, 84px);
            line-height: 0.95;
            font-weight: 500;
            letter-spacing: -0.05em;
        }

        .sp-comments-intro {
            margin: 0 0 34px;
            color: #7a8086;
            font-size: 20px;
        }

        .sp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px 28px;
        }

        .sp-form-field label {
            display: block;
            margin-bottom: 12px;
            font-size: 17px;
            color: #69717a;
        }

        .sp-form-field input,
        .sp-form-field textarea {
            width: 100%;
            border-radius: 999px;
            border: 1px solid #d8d7d2;
            background: #fff;
            padding: 18px 24px;
            font-family: var(--sp-sans);
            font-size: 18px;
            color: var(--sp-text);
            outline: none;
        }

        .sp-form-field textarea {
            min-height: 290px;
            border-radius: 28px;
            resize: vertical;
            padding-top: 22px;
        }

        .sp-form-field.sp-form-field-full {
            grid-column: 1 / -1;
        }

        .sp-comment-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 34px;
            padding: 18px 30px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--sp-accent) 0%, #c39a5c 100%);
            color: #fff;
            font-family: var(--sp-sans);
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 18px 34px rgba(184, 138, 76, 0.22);
        }

        .sp-comment-btn svg {
            width: 18px;
            height: 18px;
        }

        @media (max-width: 1280px) {
            .sp-topbar-inner,
            .sp-main {
                padding-left: 24px;
                padding-right: 24px;
            }

            .sp-content-grid {
                gap: 40px;
            }
        }

        @media (max-width: 1100px) {
            .sp-topbar-inner {
                flex-wrap: wrap;
                justify-content: center;
            }

            .sp-nav {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 20px 28px;
            }

            .sp-content-grid {
                grid-template-columns: 1fr;
            }

            .sp-sidebar {
                position: static;
                top: auto;
            }
        }

        @media (max-width: 760px) {
            .sp-topbar-inner {
                padding: 18px 16px;
            }

            .sp-logo {
                font-size: 32px;
            }

            .sp-toolbar {
                gap: 12px;
            }

            .sp-toolbar-bubble {
                width: 42px;
                height: 42px;
            }

            .sp-reservation-btn {
                min-width: 150px;
                padding: 13px 18px;
                font-size: 16px;
            }

            .sp-hero {
                min-height: 460px;
            }

            .sp-hero-inner {
                width: calc(100% - 24px);
                padding: 90px 12px 110px;
            }

            .sp-main {
                padding: 40px 16px 80px;
            }

            .sp-intro,
            .sp-article p {
                font-size: 18px;
            }

            .sp-sidebar-card h3 {
                font-size: 34px;
            }

            .sp-form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sp-shell">
        <header class="sp-topbar">
            <div class="sp-topbar-inner">
                <a href="{{ route('blogs.index') }}" class="sp-logo">SeaPearl</a>

                <nav class="sp-nav" aria-label="Primary">
                    <a href="#">Home</a>
                    <a href="#">About Us</a>
                    <a href="#">Rooms</a>
                    <a href="#">Services</a>
                    <a href="#">Pages</a>
                    <a href="#">Blogs</a>
                    <a href="#">Contact</a>
                </nav>

                <div class="sp-toolbar">
                    <div class="sp-lang" aria-hidden="true">
                        <span class="sp-toolbar-bubble">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="22" height="22">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M3 12h18"></path>
                                <path d="M12 3a14 14 0 0 1 0 18"></path>
                                <path d="M12 3a14 14 0 0 0 0 18"></path>
                            </svg>
                        </span>
                    </div>
                    <span class="sp-toolbar-bubble" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="22" height="22">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="8" r="4"></circle>
                        </svg>
                    </span>
                    <a href="#" class="sp-reservation-btn">Reservation</a>
                </div>
            </div>
        </header>

        <section class="sp-hero">
            <div class="sp-hero-inner">
                <h1 class="sp-hero-title">{{ $post['title'] }}</h1>
            </div>
        </section>

        <main class="sp-main">
            <div class="sp-content-grid">
                <article class="sp-article">
                    <img class="sp-feature-image" src="{{ $post['feature_image'] }}" alt="{{ $post['title'] }}">

                    <p class="sp-intro">{{ $post['intro'] }}</p>

                    <h2>{{ $post['body_heading'] }}</h2>

                    @foreach($post['body_paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach

                    <div class="sp-author-block">
                        <img class="sp-author-photo" src="{{ $post['author_image'] }}" alt="{{ $post['author'] }}">
                        <p class="sp-author-eyebrow">{{ $post['author_role'] }}</p>
                        <h2 class="sp-author-name">{{ $post['author'] }}</h2>
                    </div>

                    <section class="sp-comments">
                        <h2>Leave A Reply</h2>
                        <p class="sp-comments-intro">Your email address will not be published. Required fields are marked *</p>

                        <form>
                            <div class="sp-form-grid">
                                <div class="sp-form-field">
                                    <label for="full_name">Full Name*</label>
                                    <input id="full_name" type="text">
                                </div>

                                <div class="sp-form-field">
                                    <label for="email">Email*</label>
                                    <input id="email" type="email">
                                </div>

                                <div class="sp-form-field sp-form-field-full">
                                    <label for="website">Website</label>
                                    <input id="website" type="text">
                                </div>

                                <div class="sp-form-field sp-form-field-full">
                                    <label for="comment">Write Your Comment*</label>
                                    <textarea id="comment"></textarea>
                                </div>
                            </div>

                            <button type="button" class="sp-comment-btn">
                                <span>Post Comment</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 17 17 7"></path>
                                    <path d="M8 7h9v9"></path>
                                </svg>
                            </button>
                        </form>
                    </section>
                </article>

                <aside class="sp-sidebar">
                    <div class="sp-sidebar-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-3.5-3.5"></path>
                        </svg>
                        <input type="search" placeholder="Search...">
                    </div>

                    <section class="sp-sidebar-card">
                        <h3>Categories</h3>
                        <div class="sp-sidebar-list">
                            @foreach($categories as $category)
                                <a href="#">{{ $category['name'] }} ({{ $category['count'] }})</a>
                            @endforeach
                        </div>
                    </section>

                    <section class="sp-sidebar-card">
                        <h3>Latest Posts</h3>
                        <div class="sp-sidebar-list sp-meta-lines">
                            @foreach($latestPosts as $latestPost)
                                <a class="sp-meta-item" href="{{ route('blogs.show', $latestPost['id']) }}">
                                    <span>{{ $latestPost['title'] }}</span>
                                    <span class="sp-meta-date">{{ $latestPost['published_at'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>

                    <section class="sp-sidebar-card" style="border-bottom: 0; padding-bottom: 0;">
                        <h3>Popular tags</h3>
                        <div class="sp-tags">
                            @foreach($tags as $tag)
                                <span class="sp-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </section>
                </aside>
            </div>
        </main>
    </div>
</body>
</html>
