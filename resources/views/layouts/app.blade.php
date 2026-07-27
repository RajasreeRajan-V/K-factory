<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'K-Factory') }}</title>

    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-w:            240px;
            --topbar-h:             60px;
            --sidebar-bg:           #1a0a12;
            --sidebar-hover:        rgba(198,176,105,.10);
            --sidebar-active:       rgba(150,0,75,.30);
            --sidebar-text:         #c4a8b4;
            --sidebar-text-active:  #ffffff;
            --sidebar-label:        #7a5c6e;
            --topbar-bg:            #ffffff;
            --topbar-border:        #e5eaf0;
            --body-bg:              #f4f7fa;
            --text-main:            #1e2a3a;
            --text-muted:           #6b7f93;
            --border:               #e5eaf0;
            --accent:               #c6b069;
            --crimson:              #96004B;
            --surface:              #ffffff;
            --radius-sm:            6px;
            --radius-md:            10px;
            --shadow-sm:            0 1px 4px rgba(0,0,0,.07);
            --shadow-md:            0 4px 16px rgba(0,0,0,.10);
        }

        html, body { height: 100%; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--body-bg);
            color: var(--text-main);
            line-height: 1.6;
            display: flex;
        }

        /* ─── SIDEBAR ─────────────────────────────── */
        #app-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
            transition: transform .22s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 18px 20px;
            text-decoration: none;
            border-bottom: 1px solid rgba(198,176,105,.12);
            flex-shrink: 0;
        }

        .sidebar-brand-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, #c6b069, #a8913a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            color: #1a0a12;
            flex-shrink: 0;
        }

        .sidebar-brand-name {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: #fff;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .sidebar-section-label {
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--sidebar-label);
            padding: 0 10px;
            margin: 12px 0 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background .15s, color .15s, border-color .15s;
            margin-bottom: 2px;
            border-left: 2px solid transparent;
        }

        .sidebar-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
            opacity: .75;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #c6b069;
        }
        .sidebar-link:hover i { opacity: 1; }

        .sidebar-link.active {
            background: var(--sidebar-active);
            color: var(--sidebar-text-active);
            font-weight: 600;
            border-left: 2px solid #c6b069;
        }
        .sidebar-link.active i { opacity: 1; }

        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,.07);
            margin: 10px 0;
        }

        /* ─── TOPBAR ──────────────────────────────── */
        #app-topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--topbar-border);
            z-index: 90;
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 12px;
            box-shadow: var(--shadow-sm);
        }

        .topbar-search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--body-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 7px 14px;
            width: 280px;
            flex-shrink: 0;
        }

        .topbar-search i {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .topbar-search input {
            border: none;
            background: none;
            outline: none;
            font-size: 0.875rem;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            width: 100%;
        }

        .topbar-search input::placeholder { color: var(--text-muted); }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: none;
            color: var(--text-muted);
            font-size: 1.05rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background .15s, color .15s;
            position: relative;
        }
        .topbar-icon-btn:hover { background: var(--body-bg); color: var(--text-main); }

        .topbar-notif-dot {
            position: absolute;
            top: 5px; right: 6px;
            width: 8px; height: 8px;
            background: var(--crimson);
            border-radius: 50%;
            border: 2px solid var(--topbar-bg);
        }

        .topbar-divider {
            width: 1px;
            height: 24px;
            background: var(--border);
            margin: 0 4px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0 6px;
            cursor: pointer;
        }

        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #96004B, #c6004b);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            border: 2px solid var(--border);
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .topbar-username {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-main);
        }

       .topbar-logout {
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(150,0,75,.06);
    border: 1px solid rgba(150,0,75,.35);
    color: var(--crimson);
    font-family: 'Inter', sans-serif;
    font-size: 0.8125rem;
    font-weight: 500;
    padding: 6px 14px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: background .15s, color .15s, border-color .15s;
}
.topbar-logout:hover {
    background: rgba(150,0,75,.14);
    border-color: rgba(150,0,75,.55);
    color: var(--crimson);
}

        /* Mobile toggle */
        .topbar-toggle {
            display: none;
            width: 36px; height: 36px;
            background: none; border: none;
            color: var(--text-muted);
            font-size: 1.2rem;
            cursor: pointer;
            border-radius: var(--radius-sm);
            align-items: center;
            justify-content: center;
        }

        /* ─── MAIN SHELL ──────────────────────────── */
        .app-shell {
            display: flex;
            flex: 1;
            min-height: 100vh;
        }

        .app-main {
            flex: 1;
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* ─── PAGE HEADER ─────────────────────────── */
        .page-header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 20px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .page-header p {
            font-size: 0.8125rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* ─── CONTENT ─────────────────────────────── */
        .app-content {
            flex: 1;
            padding: 28px;
        }

        /* ─── CARD ────────────────────────────────── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            padding: 24px;
        }
        .card + .card { margin-top: 20px; }

        /* ─── FOOTER ──────────────────────────────── */
        .app-footer {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .footer-brand {
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .footer-copy {
            font-size: 0.8125rem;
            color: var(--text-muted);
        }

        /* ─── SIDEBAR OVERLAY (mobile) ────────────── */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 95;
        }
        #sidebar-overlay.open { display: block; }

        /* ─── SCROLLBAR ───────────────────────────── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(198,176,105,.35); border-radius: 99px; }

        /* ─── RESPONSIVE ──────────────────────────── */
        @media (max-width: 768px) {
            #app-sidebar { transform: translateX(-100%); }
            #app-sidebar.open { transform: translateX(0); box-shadow: var(--shadow-md); }
            #app-topbar { left: 0; }
            .app-main { margin-left: 0; }
            .app-content { padding: 16px; }
            .page-header { padding: 14px 16px; }
            .app-footer { padding: 12px 16px; }
            .topbar-toggle { display: flex; }
            .topbar-search { width: 160px; }
            .topbar-username { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>

<div class="app-shell">

    {{-- ── Sidebar ── --}}
    <aside id="app-sidebar" aria-label="Sidebar navigation">

        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon">KF</div>
            <span class="sidebar-brand-name">K-Factory</span>
        </a>

        <nav class="sidebar-nav">

            <div class="sidebar-section-label">Main</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Overview
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Products
            </a>

            <div class="sidebar-divider"></div>
            <div class="sidebar-section-label">Account</div>

            {{-- Add more sidebar links here --}}

        </nav>

    </aside>

    {{-- Mobile overlay --}}
    <div id="sidebar-overlay"></div>

    {{-- ── Main area ── --}}
    <div class="app-main">

        {{-- Top bar --}}
        <div id="app-topbar">

            <button class="topbar-toggle" id="sidebar-toggle" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>

            {{-- Search --}}
            <div class="topbar-search">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search">
            </div>

            {{-- Right side --}}
            <div class="topbar-right">

                {{-- Notifications --}}
                <button class="topbar-icon-btn" title="Notifications">
                    <i class="bi bi-bell-fill"></i>
                    <span class="topbar-notif-dot"></span>
                </button>

                <div class="topbar-divider"></div>

                @auth
                    <div class="topbar-user">
                        <div class="topbar-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</div>
                        <span class="topbar-username">{{ Auth::user()->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" style="display:contents;">
                        @csrf
                        <button type="submit" class="topbar-logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>

        {{-- Per-page header --}}
        <header class="page-header">
            @yield('header')
        </header>

        {{-- Content --}}
        <main class="app-content">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="app-footer">
            <span class="footer-brand">{{ config('app.name', 'K-Factory') }}</span>
            <span class="footer-copy">&copy; {{ date('Y') }} &middot; All rights reserved</span>
        </footer>

    </div>
</div>

<script>
    const sidebar = document.getElementById('app-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const toggle  = document.getElementById('sidebar-toggle');

    function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('open'); document.body.style.overflow = 'hidden'; }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('open'); document.body.style.overflow = ''; }

    if (toggle) toggle.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
    if (overlay) overlay.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
</script>

</body>
</html>