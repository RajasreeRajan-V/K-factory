<style>
    /* ══════════════════════════════════════
       SIDEBAR
    ══════════════════════════════════════ */
    #app-sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w, 240px);
        background: #1e2a3a;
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
        border-bottom: 1px solid rgba(255,255,255,.06);
        flex-shrink: 0;
    }

    .sidebar-brand-icon {
        width: 32px; height: 32px;
        border-radius: 8px;
        background: #4a90d9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
    }

    .sidebar-brand-name {
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
    }

    .sidebar-nav { padding: 16px 12px; flex: 1; }

    .sidebar-section-label {
        font-size: 0.6875rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #6b7f93;
        padding: 0 10px;
        margin: 12px 0 6px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px 12px;
        border-radius: 6px;
        color: #b8c4d0;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: background .15s, color .15s;
        margin-bottom: 2px;
    }

    .sidebar-link i {
        font-size: 1.05rem;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
        opacity: .75;
    }

    .sidebar-link:hover { background: #29394f; color: #fff; }
    .sidebar-link:hover i { opacity: 1; }

    .sidebar-link.active { background: #2d4057; color: #fff; font-weight: 600; }
    .sidebar-link.active i { opacity: 1; }

    .sidebar-divider {
        height: 1px;
        background: rgba(255,255,255,.07);
        margin: 10px 0;
    }

    /* ══════════════════════════════════════
       TOP BAR
    ══════════════════════════════════════ */
    #app-topbar {
        position: fixed;
        top: 0;
        left: var(--sidebar-w, 240px);
        right: 0;
        height: var(--topbar-h, 60px);
        background: #ffffff;
        border-bottom: 1px solid #e5eaf0;
        z-index: 90;
        display: flex;
        align-items: center;
        padding: 0 24px;
        gap: 12px;
        box-shadow: 0 1px 4px rgba(0,0,0,.07);
    }

    .topbar-search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f4f7fa;
        border: 1px solid #e5eaf0;
        border-radius: 6px;
        padding: 7px 14px;
        width: 280px;
    }

    .topbar-search i { color: #6b7f93; font-size: 0.9rem; }

    .topbar-search input {
        border: none; background: none; outline: none;
        font-size: 0.875rem; color: #1e2a3a;
        font-family: 'Inter', sans-serif; width: 100%;
    }
    .topbar-search input::placeholder { color: #6b7f93; }

    .topbar-right {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .topbar-icon-btn {
        width: 36px; height: 36px;
        border-radius: 6px;
        border: 1px solid #e5eaf0;
        background: none;
        color: #6b7f93;
        font-size: 1.05rem;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none;
        transition: background .15s, color .15s;
        position: relative;
    }
    .topbar-icon-btn:hover { background: #f4f7fa; color: #1e2a3a; }

    .topbar-notif-dot {
        position: absolute;
        top: 5px; right: 6px;
        width: 8px; height: 8px;
        background: #e74c3c;
        border-radius: 50%;
        border: 2px solid #fff;
    }

    .topbar-divider {
        width: 1px; height: 24px;
        background: #e5eaf0;
        margin: 0 4px;
    }

    .topbar-user {
        display: flex; align-items: center; gap: 9px;
        padding: 0 6px; cursor: pointer;
    }

    .topbar-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: #4a90d9;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 700; color: #fff;
        border: 2px solid #e5eaf0;
        flex-shrink: 0; text-transform: uppercase;
    }

    .topbar-username {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1e2a3a;
    }

    .topbar-logout {
        display: flex; align-items: center; gap: 6px;
        background: none;
        border: 1px solid #e5eaf0;
        color: #6b7f93;
        font-family: 'Inter', sans-serif;
        font-size: 0.8125rem; font-weight: 500;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
        transition: background .15s, color .15s, border-color .15s;
    }
    .topbar-logout:hover { background: #fef2f2; border-color: #fca5a5; color: #dc2626; }

    .topbar-toggle {
        display: none;
        width: 36px; height: 36px;
        background: none; border: none;
        color: #6b7f93; font-size: 1.2rem;
        cursor: pointer; border-radius: 6px;
        align-items: center; justify-content: center;
    }

    /* ══════════════════════════════════════
       SIDEBAR OVERLAY (mobile)
    ══════════════════════════════════════ */
    #sidebar-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,.4);
        z-index: 95;
    }
    #sidebar-overlay.open { display: block; }

    /* ══════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════ */
    @media (max-width: 768px) {
        #app-sidebar { transform: translateX(-100%); }
        #app-sidebar.open { transform: translateX(0); box-shadow: 0 4px 16px rgba(0,0,0,.15); }
        #app-topbar { left: 0; }
        .topbar-toggle { display: flex; }
        .topbar-search { width: 160px; }
        .topbar-username { display: none; }
    }
</style>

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

        {{-- Add more links here --}}

    </nav>

</aside>

{{-- Mobile overlay --}}
<div id="sidebar-overlay"></div>

{{-- ── Top Bar ── --}}
<div id="app-topbar">

    <button class="topbar-toggle" id="sidebar-toggle" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <div class="topbar-search">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search">
    </div>

    <div class="topbar-right">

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