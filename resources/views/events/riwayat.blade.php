<x-app-layout>
<x-slot name="header"></x-slot>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=DM+Mono:wght@400;500&display=swap');

    :root {
        --blue-50:  #eff6ff;
        --blue-100: #dbeafe;
        --blue-200: #bfdbfe;
        --blue-300: #93c5fd;
        --blue-400: #60a5fa;
        --blue-500: #3b82f6;
        --blue-600: #2563eb;
        --blue-700: #1d4ed8;
        --blue-800: #1e40af;
        --blue-900: #1e3a8a;
        --blue-950: #172554;
    }

    .dash-root * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .dash-root .mono { font-family: 'DM Mono', monospace; }

    /* ===== SIDEBAR ===== */
    .dash-sidebar {
        width: 260px; min-height: 100vh;
        background: var(--blue-950);
        position: fixed; top: 0; left: 0;
        display: flex; flex-direction: column;
        z-index: 40;
        border-right: 1px solid rgba(255,255,255,0.06);
    }
    .sidebar-logo { padding: 28px 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .sidebar-logo .logo-badge {
        width: 40px; height: 40px; background: var(--blue-500); border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 12px; box-shadow: 0 4px 14px rgba(59,130,246,0.45);
    }
    .sidebar-logo h1 { font-size: 15px; font-weight: 800; color: white; letter-spacing: -0.3px; margin: 0 0 2px; }
    .sidebar-logo p  { font-size: 11px; color: rgba(255,255,255,0.38); font-weight: 500; margin: 0; }
    .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
    .nav-section-label {
        font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.25);
        letter-spacing: 0.12em; text-transform: uppercase;
        padding: 8px 12px 6px; margin-top: 8px;
    }
    .nav-item {
        display: flex; align-items: center; gap: 12px;
        padding: 10px 14px; border-radius: 12px;
        font-size: 13.5px; font-weight: 600; color: rgba(255,255,255,0.5);
        cursor: pointer; transition: all 0.18s; text-decoration: none; margin-bottom: 2px;
    }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.85); }
    .nav-item.active { background: var(--blue-600); color: white; box-shadow: 0 4px 14px rgba(37,99,235,0.4); }
    .nav-item .nav-icon { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.8; }
    .nav-item.active .nav-icon { opacity: 1; }
    .sidebar-footer { padding: 16px 12px; border-top: 1px solid rgba(255,255,255,0.07); }
    .user-chip {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 12px; border-radius: 12px;
        background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);
    }
    .user-avatar {
        width: 34px; height: 34px; border-radius: 10px; background: var(--blue-600);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 800; color: white; flex-shrink: 0;
    }
    .user-chip .user-name { font-size: 12.5px; font-weight: 700; color: white; line-height: 1.2; margin: 0; }
    .user-chip .user-role { font-size: 10.5px; color: rgba(255,255,255,0.38); font-weight: 500; margin: 0; }

    /* ===== MAIN ===== */
    .dash-main {
        margin-left: 260px; min-height: 100vh;
        background: #f0f4ff;
        background-image:
            radial-gradient(circle at 10% 20%, rgba(219,234,254,0.6) 0%, transparent 40%),
            radial-gradient(circle at 90% 80%, rgba(191,219,254,0.35) 0%, transparent 40%);
    }

    /* ===== TOPBAR ===== */
    .topbar {
        background: white; border-bottom: 1px solid #e8edf8;
        padding: 0 36px; height: 64px;
        display: flex; align-items: center; justify-content: space-between;
        position: sticky; top: 0; z-index: 30;
    }
    .topbar-title    { font-size: 17px; font-weight: 800; color: var(--blue-950); letter-spacing: -0.3px; }
    .topbar-subtitle { font-size: 12px; color: #94a3b8; font-weight: 500; margin-top: 1px; }
    .topbar-actions  { display: flex; align-items: center; gap: 10px; }
    .topbar-btn {
        display: flex; align-items: center; gap: 7px; padding: 8px 16px;
        border-radius: 10px; font-size: 12.5px; font-weight: 700;
        border: none; cursor: pointer; transition: all 0.18s; text-decoration: none;
    }
    .btn-outline { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
    .btn-outline:hover { background: #e2e8f0; }
    .btn-primary { background: var(--blue-600); color: white; box-shadow: 0 3px 10px rgba(37,99,235,0.3); }
    .btn-primary:hover { background: var(--blue-700); transform: translateY(-1px); }

    /* ===== CONTENT ===== */
    .dash-content { padding: 32px 36px; }

    /* ===== BREADCRUMB ===== */
    .breadcrumb {
        display: flex; align-items: center; gap: 6px;
        font-size: 12px; font-weight: 600; color: #94a3b8; margin-bottom: 24px;
    }
    .breadcrumb a { color: var(--blue-500); text-decoration: none; transition: color 0.15s; }
    .breadcrumb a:hover { color: var(--blue-700); }
    .breadcrumb svg { width: 12px; height: 12px; }
    .breadcrumb .current { color: var(--blue-950); font-weight: 700; }

    /* ===== STAT MINI ===== */
    .stat-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 24px; }
    .stat-mini {
        background: white; border-radius: 16px; border: 1px solid #e8edf8;
        padding: 18px 20px; display: flex; align-items: center; gap: 14px;
        box-shadow: 0 2px 12px rgba(30,58,138,0.04);
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative; overflow: hidden;
    }
    .stat-mini:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(30,58,138,0.09); }
    .stat-mini-accent { position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 16px 16px 0 0; }
    .stat-mini-icon {
        width: 42px; height: 42px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .stat-mini-icon svg { width: 19px; height: 19px; }
    .stat-mini-val   { font-size: 26px; font-weight: 900; color: var(--blue-950); letter-spacing: -1px; line-height: 1; margin: 0 0 3px; }
    .stat-mini-label { font-size: 11px; font-weight: 700; color: #94a3b8; margin: 0; }

    /* ===== SECTION CARD ===== */
    .section-card {
        background: white; border-radius: 20px; border: 1px solid #e8edf8;
        box-shadow: 0 2px 20px rgba(30,58,138,0.05); overflow: hidden;
    }

    /* ===== FILTER BAR ===== */
    .filter-bar {
        padding: 16px 24px; border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
    }
    .filter-bar h3 {
        font-size: 15px; font-weight: 800; color: var(--blue-950);
        letter-spacing: -0.2px; display: flex; align-items: center; gap: 10px; margin: 0;
        flex-shrink: 0;
    }
    .filter-bar h3 .icon-wrap {
        width: 32px; height: 32px; background: var(--blue-50);
        border-radius: 9px; display: flex; align-items: center; justify-content: center;
    }
    .filter-bar h3 .icon-wrap svg { width: 16px; height: 16px; color: var(--blue-600); }

    .filter-spacer { flex: 1; }

    .search-box {
        display: flex; align-items: center; gap: 8px;
        background: #f8faff; border: 1.5px solid #e8edf8;
        border-radius: 10px; padding: 7px 12px; transition: all 0.18s;
    }
    .search-box:focus-within { border-color: var(--blue-400); background: white; box-shadow: 0 0 0 3px rgba(37,99,235,0.07); }
    .search-box svg  { width: 15px; height: 15px; color: #94a3b8; flex-shrink: 0; }
    .search-box input {
        border: none; outline: none; background: transparent;
        font-size: 13px; font-weight: 500; color: #334155; width: 200px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .search-box input::placeholder { color: #94a3b8; }

    .filter-select {
        background: #f8faff; border: 1.5px solid #e8edf8; border-radius: 10px;
        padding: 7px 32px 7px 12px; font-size: 12.5px; font-weight: 700; color: #475569;
        font-family: 'Plus Jakarta Sans', sans-serif; cursor: pointer; outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 10px center; background-size: 14px;
        transition: all 0.15s;
    }
    .filter-select:focus { border-color: var(--blue-400); background-color: white; }

    /* ===== TABLE ===== */
    .dash-table { width: 100%; border-collapse: collapse; }
    .dash-table thead tr { background: #f8faff; }
    .dash-table thead th {
        padding: 13px 20px; font-size: 10.5px; font-weight: 800;
        color: #94a3b8; letter-spacing: 0.1em; text-transform: uppercase;
        text-align: left; border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }
    .dash-table tbody tr { border-bottom: 1px solid #f8faff; transition: background 0.15s; }
    .dash-table tbody tr:hover { background: #f8faff; }
    .dash-table tbody tr:last-child { border-bottom: none; }
    .dash-table td { padding: 16px 20px; font-size: 13px; color: #334155; vertical-align: middle; }

    /* Event cell */
    .event-cell-title { font-size: 13.5px; font-weight: 800; color: var(--blue-800); margin: 0 0 3px; }
    .event-cell-meta  { font-size: 11.5px; color: #94a3b8; font-weight: 500; margin: 0; }

    /* Date cell */
    .date-cell { display: flex; align-items: center; gap: 10px; }
    .date-icon-box {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        flex-shrink: 0; background: var(--blue-50); border: 1px solid var(--blue-100);
    }
    .date-icon-box .d-month { font-size: 8px; font-weight: 800; color: var(--blue-400); text-transform: uppercase; }
    .date-icon-box .d-day   { font-size: 16px; font-weight: 900; color: var(--blue-700); line-height: 1; letter-spacing: -0.5px; }
    .date-cell-info .d-time { font-size: 12px; font-weight: 700; color: #334155; margin: 0 0 1px; font-family: 'DM Mono', monospace; }
    .date-cell-info .d-year { font-size: 11px; color: #94a3b8; font-weight: 500; margin: 0; }

    /* Room cell */
    .room-cell { display: flex; align-items: center; gap: 7px; }
    .room-cell svg { width: 14px; height: 14px; color: #94a3b8; flex-shrink: 0; }
    .room-cell span { font-size: 12.5px; font-weight: 700; color: #475569; }

    /* Status badges */
    .badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11.5px; font-weight: 800; padding: 5px 12px;
        border-radius: 20px; white-space: nowrap;
    }
    .badge-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

    .badge-pending  { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-pending .badge-dot  { background: #f59e0b; }
    .badge-approved { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .badge-approved .badge-dot { background: #22c55e; }
    .badge-selesai  { background: var(--blue-50); color: var(--blue-700); border: 1px solid var(--blue-200); }
    .badge-selesai .badge-dot  { background: var(--blue-500); }
    .badge-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .badge-rejected .badge-dot { background: #ef4444; }

    /* Action buttons */
    .action-btns { display: flex; gap: 6px; align-items: center; }
    .act-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        padding: 6px 12px; border-radius: 8px; font-size: 11.5px; font-weight: 700;
        border: none; cursor: pointer; transition: all 0.15s; text-decoration: none; white-space: nowrap;
    }
    .act-btn svg { width: 13px; height: 13px; }
    .act-btn-detail { background: var(--blue-50); color: var(--blue-700); border: 1px solid var(--blue-200); }
    .act-btn-detail:hover { background: var(--blue-100); }
    .act-btn-cancel { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .act-btn-cancel:hover { background: #fecaca; }
    .act-btn-icon {
        width: 30px; height: 30px; border-radius: 8px; display: flex;
        align-items: center; justify-content: center;
        background: #f1f5f9; border: 1px solid #e2e8f0; cursor: pointer; transition: all 0.15s;
    }
    .act-btn-icon svg { width: 14px; height: 14px; color: #64748b; }
    .act-btn-icon:hover { background: #e2e8f0; }

    /* ===== EMPTY STATE ===== */
    .empty-state { text-align: center; padding: 64px 24px; }
    .empty-icon {
        width: 72px; height: 72px; border-radius: 22px; background: var(--blue-50);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
    }
    .empty-icon svg { width: 34px; height: 34px; color: var(--blue-300); }
    .empty-state h4 { font-size: 16px; font-weight: 800; color: var(--blue-950); margin: 0 0 8px; }
    .empty-state p  { font-size: 13px; color: #94a3b8; font-weight: 500; margin: 0 0 20px; }

    /* ===== PAGINATION ===== */
    .pagination-bar {
        padding: 16px 24px; border-top: 1px solid #f1f5f9;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }
    .pag-info { font-size: 12px; font-weight: 600; color: #94a3b8; }
    .pag-info strong { color: var(--blue-700); }

    /* Override Laravel pagination */
    nav[role="navigation"] { display: flex; align-items: center; gap: 4px; }
    nav[role="navigation"] span,
    nav[role="navigation"] a {
        display: flex; align-items: center; justify-content: center;
        min-width: 34px; height: 34px; padding: 0 10px;
        border-radius: 9px; font-size: 12.5px; font-weight: 700;
        text-decoration: none; transition: all 0.15s; border: 1.5px solid transparent;
    }
    nav[role="navigation"] a:hover { background: var(--blue-50); border-color: var(--blue-200); color: var(--blue-700); }
    nav[role="navigation"] .bg-white { background: white !important; border-color: #e2e8f0 !important; color: #334155 !important; }
    nav[role="navigation"] [aria-current="page"] > span,
    nav[role="navigation"] .bg-blue-50 { background: var(--blue-600) !important; color: white !important; border-color: var(--blue-600) !important; box-shadow: 0 2px 8px rgba(37,99,235,0.3); }
    nav[role="navigation"] .text-gray-500 { color: #cbd5e1 !important; cursor: default; }

    /* ===== SUCCESS ALERT ===== */
    .success-alert {
        display: flex; align-items: center; gap: 12px;
        background: #f0fdf4; border: 1.5px solid #bbf7d0;
        border-radius: 14px; padding: 14px 18px; margin-bottom: 20px;
        animation: slideUp 0.35s ease;
    }
    .success-alert svg { width: 18px; height: 18px; color: #16a34a; flex-shrink: 0; }
    .success-alert span { font-size: 13px; font-weight: 700; color: #166534; }

    /* ===== FILTER TABS ===== */
    .status-tabs { display: flex; gap: 4px; padding: 0 24px; background: white; border-bottom: 1px solid #f1f5f9; overflow-x: auto; }
    .status-tab {
        display: flex; align-items: center; gap: 6px;
        padding: 12px 16px; font-size: 12.5px; font-weight: 700;
        color: #94a3b8; border-bottom: 2.5px solid transparent;
        cursor: pointer; transition: all 0.18s; text-decoration: none;
        white-space: nowrap; flex-shrink: 0;
    }
    .status-tab:hover { color: var(--blue-600); }
    .status-tab.active { color: var(--blue-700); border-bottom-color: var(--blue-600); }
    .status-tab .tab-count {
        font-size: 10.5px; font-weight: 800; padding: 2px 7px;
        border-radius: 20px; background: #f1f5f9; color: #64748b;
    }
    .status-tab.active .tab-count { background: var(--blue-600); color: white; }

    /* ===== ANIMATIONS ===== */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim-1 { animation: slideUp 0.4s ease 0.00s both; }
    .anim-2 { animation: slideUp 0.4s ease 0.08s both; }
    .anim-3 { animation: slideUp 0.4s ease 0.16s both; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1100px) { .stat-row { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 900px) {
        .dash-sidebar { display: none; }
        .dash-main { margin-left: 0; }
        .dash-content { padding: 20px 16px; }
        .topbar { padding: 0 16px; }
    }
    @media (max-width: 640px) {
        .stat-row { grid-template-columns: 1fr 1fr; }
        .search-box input { width: 140px; }
        .filter-bar { gap: 8px; }
    }
</style>

<div class="dash-root" style="display:flex; min-height:100vh;">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="dash-sidebar">
        <div class="sidebar-logo">
            <div class="logo-badge">
                <svg width="22" height="22" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h1>Student Hub</h1>
            <p>SMKN 1 Purwokerto</p>
        </div>

        <nav class="sidebar-nav">
    <div class="nav-section-label">Menu Utama</div>

    {{-- Dashboard Dinamis --}}
    @php
        $dashboardRoute = 'siswa.dashboard';
        if(auth()->user()->isAdmin()) { $dashboardRoute = 'admin.dashboard'; }
        elseif(auth()->user()->isGuru()) { $dashboardRoute = 'guru.dashboard'; }
    @endphp
    <a href="{{ route($dashboardRoute) }}" class="nav-item {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>

    {{-- Kalender Kegiatan --}}
    <a href="{{ route('calendar.index') }}" class="nav-item {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        Kalender Kegiatan
    </a>

    {{-- Ajukan Event --}}
    <a href="{{ route('events.create') }}" class="nav-item {{ request()->routeIs('events.create') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Ajukan Event
    </a>

    {{-- MENU BARU: Riwayat Pengajuan (Setelah Ajukan Event) --}}
    <a href="{{ route('events.riwayat') }}" class="nav-item {{ request()->routeIs('events.riwayat') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
        </svg>
        Riwayat Pengajuan
    </a>

    {{-- RSVP & Presensi --}}
    <a href="{{ route('presensi.index') }}" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Presensi
    </a>

    <div class="nav-section-label">Saya</div>

    <a href="#reminder" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        Reminder Saya
    </a>

    <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        Profil Saya
    </a>

    <div class="nav-section-label">Sistem</div>

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();"
       class="nav-item" style="color: rgba(239,68,68,0.7);">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Keluar
    </a>
    <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
</nav>

        <div class="sidebar-footer">
            <div class="user-chip">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}</div>
                <div>
                    <p class="user-name">{{ Auth::user()->name ?? 'Pengguna' }}</p>
                    <p class="user-role">{{ ucfirst(Auth::user()->role ?? 'Siswa') }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- ===== MAIN ===== --}}
    <main class="dash-main" style="flex:1;">

        {{-- Topbar --}}
        <div class="topbar">
            <div>
                <div class="topbar-title">Riwayat Pengajuan Event</div>
                <div class="topbar-subtitle">Semua pengajuan kegiatan yang pernah kamu ajukan</div>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('events.create') }}" class="topbar-btn btn-primary">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Ajukan Event Baru
                </a>
            </div>
        </div>

        {{-- Content --}}
        <div class="dash-content">

            {{-- Breadcrumb --}}
            <div class="breadcrumb anim-1">
                <a href="{{ url('/dashboard') }}">Dashboard</a>
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                <span class="current">Riwayat Pengajuan</span>
            </div>

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="success-alert anim-1">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Stat Mini Row --}}
            <div class="stat-row anim-2">
                <div class="stat-mini">
                    <div class="stat-mini-accent" style="background: linear-gradient(90deg, var(--blue-500), var(--blue-700));"></div>
                    <div class="stat-mini-icon" style="background: var(--blue-50);">
                        <svg fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div>
                        <div class="stat-mini-val">
                            @if(method_exists($events, 'total'))
                                {{ $events->total() }}
                            @else
                                {{ $events->count() }}
                            @endif
                        </div>
                        <div class="stat-mini-label">Total Pengajuan</div>
                    </div>
                </div>
                <div class="stat-mini">
                    <div class="stat-mini-accent" style="background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
                    <div class="stat-mini-icon" style="background: #fffbeb;">
                        <svg fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="stat-mini-val">{{ $stats['pending'] ?? 0 }}</div>
                        <div class="stat-mini-label">Menunggu Review</div>
                    </div>
                </div>
                <div class="stat-mini">
                    <div class="stat-mini-accent" style="background: linear-gradient(90deg, #16a34a, #15803d);"></div>
                    <div class="stat-mini-icon" style="background: #f0fdf4;">
                        <svg fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="stat-mini-val">{{ $stats['approved'] ?? 0 }}</div>
                        <div class="stat-mini-label">Disetujui</div>
                    </div>
                </div>
                <div class="stat-mini">
                    <div class="stat-mini-accent" style="background: linear-gradient(90deg, #ef4444, #dc2626);"></div>
                    <div class="stat-mini-icon" style="background: #fef2f2;">
                        <svg fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="stat-mini-val">{{ $stats['rejected'] ?? 0 }}</div>
                        <div class="stat-mini-label">Ditolak</div>
                    </div>
                </div>
            </div>

            {{-- Main Table Card --}}
            <div class="section-card anim-3">

                {{-- Status Tabs --}}
                <div class="status-tabs">
                    @php $currentStatus = request('status', 'all'); @endphp
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'all', 'page' => 1]) }}"
                       class="status-tab {{ $currentStatus === 'all' ? 'active' : '' }}">
                        Semua
                        <span class="tab-count">
                            @if(method_exists($events, 'total'))
                                {{ $events->total() }}
                            @else
                                {{ $events->count() }}
                            @endif
                        </span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'pending', 'page' => 1]) }}"
                       class="status-tab {{ $currentStatus === 'pending' ? 'active' : '' }}">
                        Menunggu
                        <span class="tab-count">{{ $stats['pending'] ?? 0 }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'approved', 'page' => 1]) }}"
                       class="status-tab {{ $currentStatus === 'approved' ? 'active' : '' }}">
                        Disetujui
                        <span class="tab-count">{{ $stats['approved'] ?? 0 }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'selesai', 'page' => 1]) }}"
                       class="status-tab {{ $currentStatus === 'selesai' ? 'active' : '' }}">
                        Selesai
                        <span class="tab-count">{{ $stats['selesai'] ?? 0 }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected', 'page' => 1]) }}"
                       class="status-tab {{ $currentStatus === 'rejected' ? 'active' : '' }}">
                        Ditolak
                        <span class="tab-count">{{ $stats['rejected'] ?? 0 }}</span>
                    </a>
                </div>

                {{-- Filter Bar --}}
                <div class="filter-bar">
                    <h3>
                        <span class="icon-wrap">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        </span>
                        Daftar Pengajuan
                    </h3>

                    <div class="filter-spacer"></div>

                    {{-- Search --}}
                    <form method="GET" action="{{ route('events.index') }}" style="display:flex; gap:8px; align-items:center;">
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                        <div class="search-box">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama event...">
                        </div>

                        {{-- Filter Bulan --}}
                        <select name="month" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua Bulan</option>
                            @foreach(range(1,12) as $m)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                            style="padding:7px 14px; border-radius:10px; background:var(--blue-600); color:white; border:none; font-size:12.5px; font-weight:700; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; transition:background 0.15s;"
                            onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                            Cari
                        </button>

                        @if(request('search') || request('month'))
                            <a href="{{ route('events.index', ['status' => $currentStatus]) }}"
                               style="padding:7px 12px; border-radius:10px; background:#f1f5f9; color:#64748b; font-size:12.5px; font-weight:700; text-decoration:none; border:1px solid #e2e8f0; transition:background 0.15s;">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                {{-- Table --}}
                <div style="overflow-x:auto;">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Nama Event</th>
                                <th>Waktu Pelaksanaan</th>
                                <th>Ruangan</th>
                                <th>Status</th>
                                <th>Catatan Admin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $event)
                            <tr>
                                {{-- Event Info --}}
                                <td style="max-width:220px;">
                                    <div class="event-cell-title">{{ $event->title }}</div>
                                    <div class="event-cell-meta">
                                        {{ $event->category->name ?? 'Tanpa Kategori' }}
                                        @if($event->target_audience)
                                            &bull; {{ Str::limit($event->target_audience, 30) }}
                                        @endif
                                    </div>
                                </td>

                                {{-- Tanggal --}}
                                <td>
                                    <div class="date-cell">
                                        <div class="date-icon-box">
                                            <span class="d-month">{{ \Carbon\Carbon::parse($event->start_datetime)->format('M') }}</span>
                                            <span class="d-day">{{ \Carbon\Carbon::parse($event->start_datetime)->format('j') }}</span>
                                        </div>
                                        <div class="date-cell-info">
                                            <div class="d-time">
                                                {{ \Carbon\Carbon::parse($event->start_datetime)->format('H:i') }}
                                                @if($event->end_datetime)
                                                    – {{ \Carbon\Carbon::parse($event->end_datetime)->format('H:i') }}
                                                @endif
                                            </div>
                                            <div class="d-year">{{ \Carbon\Carbon::parse($event->start_datetime)->format('Y') }}</div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Ruangan --}}
                                <td>
                                    <div class="room-cell">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span>{{ $event->room->name ?? 'Luar Ruangan' }}</span>
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($event->status === 'pending')
                                        <span class="badge badge-pending"><span class="badge-dot"></span>Menunggu</span>
                                    @elseif($event->status === 'approved')
                                        <span class="badge badge-approved"><span class="badge-dot"></span>Disetujui</span>
                                    @elseif($event->status === 'selesai')
                                        <span class="badge badge-selesai"><span class="badge-dot"></span>Selesai</span>
                                    @else
                                        <span class="badge badge-rejected"><span class="badge-dot"></span>Ditolak</span>
                                    @endif
                                </td>

                                {{-- Catatan Admin --}}
                                <td style="max-width:180px;">
                                    @if($event->admin_note)
                                        <span style="font-size:12px; color:#64748b; font-weight:500; line-height:1.5; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                            {{ $event->admin_note }}
                                        </span>
                                    @else
                                        <span style="font-size:11.5px; color:#cbd5e1; font-style:italic;">—</span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    <div class="action-btns">
                                        <button type="button" class="act-btn act-btn-detail" onclick="openDetailModal({
                                            id: '{{ $event->id }}',
                                            title: {{ json_encode($event->title) }},
                                            category: {{ json_encode($event->category->name ?? 'Tanpa Kategori') }},
                                            description: {{ json_encode($event->description ?? '-') }},
                                            target_audience: {{ json_encode($event->target_audience ?? '-') }},
                                            room: {{ json_encode($event->room->name ?? 'Luar Ruangan') }},
                                            start: '{{ \Carbon\Carbon::parse($event->start_datetime)->format('d M Y, H:i') }}',
                                            end: '{{ $event->end_datetime ? \Carbon\Carbon::parse($event->end_datetime)->format('d M Y, H:i') : '-' }}',
                                            status: '{{ $event->status }}',
                                            admin_note: {{ json_encode($event->admin_note ?? '') }},
                                            created_at: '{{ \Carbon\Carbon::parse($event->created_at)->format('d M Y, H:i') }}'
                                        })">
                                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Detail
                                        </button>
                                        @if($event->status === 'pending')
                                            <form action="{{ route('events.destroy', $event->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="act-btn act-btn-cancel">
                                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Batal
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        </div>
                                        <h4>Belum ada pengajuan</h4>
                                        <p>
                                            @if(request('search'))
                                                Tidak ada event dengan kata kunci "{{ request('search') }}"
                                            @elseif($currentStatus !== 'all')
                                                Tidak ada pengajuan dengan status ini
                                            @else
                                                Kamu belum pernah mengajukan event apapun
                                            @endif
                                        </p>
                                        <a href="{{ route('events.create') }}"
                                           style="display:inline-flex; align-items:center; gap:7px; padding:10px 20px; border-radius:12px; background:var(--blue-600); color:white; font-size:13px; font-weight:700; text-decoration:none; box-shadow:0 4px 14px rgba(37,99,235,0.3); transition:all 0.18s;"
                                           onmouseover="this.style.background='#1d4ed8';this.style.transform='translateY(-1px)'"
                                           onmouseout="this.style.background='#2563eb';this.style.transform='none'">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                            Ajukan Event Pertamamu
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if(method_exists($events, 'hasPages') && $events->hasPages())
                    <div class="pagination-bar">
                        <div class="pag-info">
                            Menampilkan <strong>{{ $events->firstItem() }}–{{ $events->lastItem() }}</strong>
                            dari <strong>{{ $events->total() }}</strong> pengajuan
                        </div>
                        {{ $events->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="pagination-bar">
                        <div class="pag-info">
                            Menampilkan <strong>{{ $events->count() }}</strong> pengajuan
                        </div>
                    </div>
                @endif

            </div>{{-- /section-card --}}

        </div>{{-- /dash-content --}}
    </main>
</div>

{{-- ===== MODAL DETAIL EVENT ===== --}}
<div id="detailModal" style="display:none; position:fixed; inset:0; z-index:1000; align-items:center; justify-content:center; padding:16px;">
    {{-- Backdrop --}}
    <div onclick="closeDetailModal()" style="position:absolute; inset:0; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);"></div>

    {{-- Modal Box --}}
    <div id="detailModalBox" style="
        position:relative; z-index:1; width:100%; max-width:560px; max-height:90vh; overflow-y:auto;
        background:white; border-radius:24px; box-shadow:0 25px 60px rgba(15,23,42,0.25);
        animation:modalIn 0.25s cubic-bezier(.34,1.56,.64,1) both;
    ">
        {{-- Modal Header --}}
        <div style="padding:24px 28px 20px; border-bottom:1px solid #f1f5f9; display:flex; align-items:flex-start; justify-content:space-between; gap:12px;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:42px; height:42px; border-radius:13px; background:var(--blue-50); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="20" height="20" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <div style="font-size:11px; font-weight:700; color:#94a3b8; letter-spacing:0.08em; text-transform:uppercase; margin-bottom:2px;">Detail Pengajuan</div>
                    <h2 id="modal-title" style="font-size:16px; font-weight:900; color:var(--blue-950); margin:0; letter-spacing:-0.3px;"></h2>
                </div>
            </div>
            <button onclick="closeDetailModal()" style="width:32px; height:32px; border-radius:9px; background:#f1f5f9; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:background 0.15s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                <svg width="15" height="15" fill="none" stroke="#64748b" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <div style="padding:24px 28px;">

            {{-- Status Badge --}}
            <div style="margin-bottom:20px;">
                <span id="modal-status-badge"></span>
            </div>

            {{-- Info Grid --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:20px;">
                <div style="background:#f8faff; border-radius:14px; padding:14px 16px; border:1px solid #e8edf8;">
                    <div style="font-size:10.5px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px;">Kategori</div>
                    <div id="modal-category" style="font-size:13.5px; font-weight:700; color:#334155;"></div>
                </div>
                <div style="background:#f8faff; border-radius:14px; padding:14px 16px; border:1px solid #e8edf8;">
                    <div style="font-size:10.5px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px;">Ruangan</div>
                    <div id="modal-room" style="font-size:13.5px; font-weight:700; color:#334155;"></div>
                </div>
                <div style="background:#f8faff; border-radius:14px; padding:14px 16px; border:1px solid #e8edf8;">
                    <div style="font-size:10.5px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px;">Mulai</div>
                    <div id="modal-start" style="font-size:13px; font-weight:700; color:#334155; font-family:'DM Mono',monospace;"></div>
                </div>
                <div style="background:#f8faff; border-radius:14px; padding:14px 16px; border:1px solid #e8edf8;">
                    <div style="font-size:10.5px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px;">Selesai</div>
                    <div id="modal-end" style="font-size:13px; font-weight:700; color:#334155; font-family:'DM Mono',monospace;"></div>
                </div>
            </div>

            {{-- Peserta --}}
            <div style="background:#f8faff; border-radius:14px; padding:14px 16px; border:1px solid #e8edf8; margin-bottom:14px;">
                <div style="font-size:10.5px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px;">Target Peserta</div>
                <div id="modal-audience" style="font-size:13.5px; font-weight:600; color:#334155;"></div>
            </div>

            {{-- Deskripsi --}}
            <div style="background:#f8faff; border-radius:14px; padding:14px 16px; border:1px solid #e8edf8; margin-bottom:14px;">
                <div style="font-size:10.5px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px;">Deskripsi Event</div>
                <div id="modal-description" style="font-size:13px; font-weight:500; color:#475569; line-height:1.65;"></div>
            </div>

            {{-- Catatan Admin --}}
            <div id="modal-note-wrap" style="background:#fffbeb; border-radius:14px; padding:14px 16px; border:1px solid #fde68a; margin-bottom:14px; display:none;">
                <div style="font-size:10.5px; font-weight:800; color:#92400e; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:5px; display:flex; align-items:center; gap:5px;">
                    <svg width="12" height="12" fill="none" stroke="#d97706" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Catatan Admin
                </div>
                <div id="modal-note" style="font-size:13px; font-weight:600; color:#92400e; line-height:1.6;"></div>
            </div>

            {{-- Tanggal Pengajuan --}}
            <div style="font-size:11.5px; color:#cbd5e1; font-weight:500; text-align:right;">
                Diajukan pada: <span id="modal-created" style="font-weight:700; color:#94a3b8;"></span>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div style="padding:16px 28px 24px; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end; gap:8px;">
            <a id="modal-full-link" href="#" style="display:inline-flex; align-items:center; gap:6px; padding:9px 18px; border-radius:10px; background:var(--blue-600); color:white; font-size:12.5px; font-weight:700; text-decoration:none; border:none; transition:background 0.15s; box-shadow:0 3px 10px rgba(37,99,235,0.25);" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Buka Halaman Penuh
            </a>
            <button onclick="closeDetailModal()" style="display:inline-flex; align-items:center; padding:9px 18px; border-radius:10px; background:#f1f5f9; color:#475569; font-size:12.5px; font-weight:700; border:1px solid #e2e8f0; cursor:pointer; transition:background 0.15s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
@keyframes modalIn {
    from { opacity:0; transform:scale(0.92) translateY(16px); }
    to   { opacity:1; transform:scale(1) translateY(0); }
}
</style>

<script>
function openDetailModal(data) {
    document.getElementById('modal-title').textContent       = data.title;
    document.getElementById('modal-category').textContent    = data.category;
    document.getElementById('modal-room').textContent        = data.room;
    document.getElementById('modal-start').textContent       = data.start;
    document.getElementById('modal-end').textContent         = data.end;
    document.getElementById('modal-audience').textContent    = data.target_audience || '-';
    document.getElementById('modal-description').textContent = data.description || '-';
    document.getElementById('modal-created').textContent     = data.created_at;

    // Status badge
    const statusMap = {
        pending:  { label:'Menunggu Review', cls:'badge-pending' },
        approved: { label:'Disetujui',       cls:'badge-approved' },
        selesai:  { label:'Selesai',         cls:'badge-selesai' },
        rejected: { label:'Ditolak',         cls:'badge-rejected' },
    };
    const s = statusMap[data.status] || { label: data.status, cls: 'badge-pending' };
    document.getElementById('modal-status-badge').innerHTML =
        `<span class="badge ${s.cls}"><span class="badge-dot"></span>${s.label}</span>`;

    // Catatan admin
    const noteWrap = document.getElementById('modal-note-wrap');
    if (data.admin_note && data.admin_note.trim() !== '') {
        document.getElementById('modal-note').textContent = data.admin_note;
        noteWrap.style.display = 'block';
    } else {
        noteWrap.style.display = 'none';
    }

    // Link halaman penuh
    document.getElementById('modal-full-link').href = '/events/' + data.id;

    // Tampilkan modal
    const modal = document.getElementById('detailModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeDetailModal() {
    document.getElementById('detailModal').style.display = 'none';
    document.body.style.overflow = '';
}

// Tutup dengan Esc
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDetailModal();
});
</script>

</x-app-layout>