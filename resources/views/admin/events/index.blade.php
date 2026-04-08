<x-app-layout>
<x-slot name="header"></x-slot>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=DM+Mono:wght@400;500&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --navy-950: #0a0f1e;
    --navy-900: #0f172a;
    --navy-800: #1e293b;
    --navy-700: #334155;
    --blue-600: #2563eb;
    --blue-500: #3b82f6;
    --blue-100: #dbeafe;
    --blue-50:  #eff6ff;
    --slate-50:  #f8fafc;
    --slate-100: #f1f5f9;
    --slate-200: #e2e8f0;
    --slate-400: #94a3b8;
    --slate-500: #64748b;
    --slate-700: #334155;
    --slate-900: #0f172a;
}

.adm-root { font-family: 'Plus Jakarta Sans', sans-serif; display: flex; min-height: 100vh; background: #f1f5f9; }

/* ══ SIDEBAR ══ */
.adm-sidebar {
    width: 260px; min-height: 100vh;
    background: var(--navy-900);
    position: fixed; top: 0; left: 0;
    display: flex; flex-direction: column;
    z-index: 40;
    border-right: 1px solid rgba(255,255,255,0.05);
}
.sb-brand { padding: 28px 24px 22px; border-bottom: 1px solid rgba(255,255,255,0.06); display: flex; align-items: center; gap: 12px; }
.sb-brand-icon { width: 40px; height: 40px; background: var(--blue-600); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(37,99,235,0.45); flex-shrink: 0; }
.sb-brand-title { font-size: 15px; font-weight: 800; color: white; line-height: 1.1; }
.sb-brand-sub   { font-size: 11px; color: rgba(255,255,255,0.35); font-weight: 500; }
.sb-nav { flex: 1; padding: 18px 14px; overflow-y: auto; }
.sb-section { font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.25); letter-spacing: 0.12em; text-transform: uppercase; padding: 10px 12px 6px; margin-top: 10px; }
.sb-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 12px; font-size: 13.5px; font-weight: 600; color: rgba(255,255,255,0.45); text-decoration: none; margin-bottom: 2px; transition: all 0.18s; }
.sb-item:hover { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.8); }
.sb-item.active { background: var(--blue-600); color: white; box-shadow: 0 4px 14px rgba(37,99,235,0.4); }
.sb-item svg { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.7; }
.sb-item.active svg { opacity: 1; }
.sb-item.danger { color: rgba(239,68,68,0.65); }
.sb-item.danger:hover { background: rgba(239,68,68,0.08); color: #ef4444; }
.sb-badge { margin-left: auto; background: #ef4444; color: white; font-size: 9px; font-weight: 800; padding: 2px 7px; border-radius: 20px; }
.sb-footer { padding: 14px; border-top: 1px solid rgba(255,255,255,0.06); }
.sb-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07); }
.sb-avatar { width: 34px; height: 34px; border-radius: 10px; background: var(--blue-600); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; color: white; flex-shrink: 0; }
.sb-uname { font-size: 12.5px; font-weight: 700; color: white; line-height: 1.2; }
.sb-urole { font-size: 10.5px; color: rgba(255,255,255,0.35); }

/* ══ MAIN ══ */
.adm-main { margin-left: 260px; flex: 1; min-height: 100vh; background: #f1f5f9; }

/* ══ TOPBAR ══ */
.adm-topbar {
    background: white; border-bottom: 1px solid var(--slate-200);
    padding: 0 36px; height: 64px;
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 30;
}
.topbar-left h1 { font-size: 16px; font-weight: 800; color: var(--navy-900); }
.topbar-left p  { font-size: 12px; color: var(--slate-400); font-weight: 500; margin-top: 1px; }
.topbar-right   { display: flex; align-items: center; gap: 10px; }
.topbar-notif { width: 38px; height: 38px; border-radius: 10px; border: 1px solid var(--slate-200); background: white; display: flex; align-items: center; justify-content: center; cursor: pointer; position: relative; transition: background 0.15s; }
.topbar-notif:hover { background: var(--slate-50); }
.topbar-notif .dot { width: 8px; height: 8px; background: #ef4444; border-radius: 50%; border: 2px solid white; position: absolute; top: 6px; right: 6px; }
.topbar-btn { display: flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 10px; background: var(--blue-600); color: white; font-size: 13px; font-weight: 700; border: none; cursor: pointer; transition: all 0.18s; box-shadow: 0 3px 10px rgba(37,99,235,0.3); text-decoration: none; }
.topbar-btn:hover { background: #1d4ed8; transform: translateY(-1px); }
.topbar-btn svg { width: 15px; height: 15px; }

/* ══ CONTENT ══ */
.adm-content { padding: 32px 36px; }

/* Breadcrumb */
.breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--slate-400); margin-bottom: 24px; }
.breadcrumb a { color: var(--blue-500); text-decoration: none; font-weight: 600; }
.breadcrumb a:hover { text-decoration: underline; }
.breadcrumb span { color: var(--slate-200); }
.breadcrumb strong { color: var(--navy-900); font-weight: 700; }

/* ══ STAT ROW ══ */
.stat-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
.stat-card {
    background: white; border-radius: 18px; border: 1px solid #e8edf8;
    padding: 22px 24px; position: relative; overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 1px 12px rgba(15,23,42,0.04);
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(15,23,42,0.09); }
.stat-bar { position: absolute; top: 0; left: 0; right: 0; height: 4px; border-radius: 18px 18px 0 0; }
.stat-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
.stat-icon svg { width: 20px; height: 20px; }
.stat-label { font-size: 11.5px; font-weight: 700; color: var(--slate-400); margin-bottom: 6px; }
.stat-value { font-size: 32px; font-weight: 900; color: var(--navy-900); letter-spacing: -1px; line-height: 1; }
.stat-sub   { font-size: 12px; font-weight: 600; margin-top: 6px; }

/* ══ SECTION CARD ══ */
.section-card { background: white; border-radius: 20px; border: 1px solid #e8edf8; overflow: hidden; box-shadow: 0 1px 12px rgba(15,23,42,0.04); }

/* Section head */
.section-head {
    padding: 20px 26px; border-bottom: 1px solid var(--slate-100);
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
}
.section-head-left { display: flex; align-items: center; gap: 12px; }
.section-head-icon { width: 36px; height: 36px; background: var(--blue-50); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
.section-head-icon svg { width: 18px; height: 18px; color: var(--blue-600); }
.section-head h3 { font-size: 15px; font-weight: 800; color: var(--navy-900); margin: 0; }
.section-head p  { font-size: 12px; color: var(--slate-400); margin: 2px 0 0; }

/* Filter bar */
.filter-bar { padding: 16px 26px; border-bottom: 1px solid var(--slate-100); background: #fafbff; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.search-wrap { position: relative; flex: 1; min-width: 200px; }
.search-wrap svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: var(--slate-400); }
.search-input { width: 100%; padding: 8px 14px 8px 36px; border: 1px solid var(--slate-200); border-radius: 10px; font-size: 13px; font-family: inherit; color: var(--navy-900); background: white; transition: border-color 0.15s; }
.search-input:focus { outline: none; border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(147,197,253,0.25); }
.search-input::placeholder { color: #cbd5e1; }
.filter-select { padding: 8px 14px; border: 1px solid var(--slate-200); border-radius: 10px; font-size: 13px; font-family: inherit; font-weight: 600; color: var(--navy-900); background: white; cursor: pointer; }
.filter-select:focus { outline: none; border-color: #93c5fd; }
.filter-btn { padding: 8px 18px; background: var(--blue-600); color: white; border: none; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit; transition: background 0.15s; }
.filter-btn:hover { background: #1d4ed8; }
.filter-reset { padding: 8px 14px; background: var(--slate-100); color: var(--slate-500); border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; border: 1px solid var(--slate-200); }

/* Tab pills */
.tab-row { display: flex; gap: 4px; }
.tab-pill { padding: 7px 16px; border-radius: 10px; border: 1px solid var(--slate-200); font-size: 12px; font-weight: 700; color: var(--slate-500); background: white; cursor: pointer; transition: all 0.15s; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
.tab-pill:hover { background: var(--slate-100); }
.tab-pill.active { background: var(--blue-600); color: white; border-color: var(--blue-600); }
.tab-count-pill { font-size: 10px; font-weight: 800; padding: 1px 6px; border-radius: 10px; background: rgba(255,255,255,0.22); }
.tab-pill:not(.active) .tab-count-pill { background: var(--slate-100); color: var(--slate-500); }

/* ══ TABLE ══ */
.adm-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.adm-table th {
    padding: 12px 22px; text-align: left;
    font-size: 10.5px; font-weight: 700; color: var(--slate-400);
    letter-spacing: 0.07em; text-transform: uppercase;
    background: #f8fafc; border-bottom: 1px solid var(--slate-100);
    white-space: nowrap;
}
.adm-table th.center { text-align: center; }
.adm-table th.right  { text-align: right; }
.adm-table td { padding: 16px 22px; border-bottom: 1px solid #f8faff; vertical-align: middle; }
.adm-table tr:last-child td { border-bottom: none; }
.adm-table tr:hover td { background: #fafbff; }

/* User cell */
.user-cell { display: flex; align-items: center; gap: 10px; }
.user-ava { width: 34px; height: 34px; border-radius: 10px; background: var(--blue-600); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: white; flex-shrink: 0; }
.user-name { font-size: 13px; font-weight: 700; color: var(--navy-900); line-height: 1.2; }
.user-role { font-size: 11px; color: var(--slate-400); font-weight: 500; }

/* Event cell */
.ev-title { font-size: 13.5px; font-weight: 800; color: #1d4ed8; margin-bottom: 3px; cursor: pointer; }
.ev-title:hover { text-decoration: underline; }
.ev-meta  { font-size: 11px; color: var(--slate-400); font-weight: 500; }
.ev-id    { font-family: 'DM Mono', monospace; font-size: 10px; color: #cbd5e1; margin-top: 2px; }

/* Room chip */
.room-chip { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; color: var(--slate-500); background: var(--slate-100); border: 1px solid var(--slate-200); padding: 4px 10px; border-radius: 8px; margin-bottom: 4px; }
.room-chip svg { width: 11px; height: 11px; color: var(--slate-400); }
.cat-chip  { display: inline-flex; align-items: center; font-size: 11px; font-weight: 700; color: var(--blue-600); }

/* Date cell */
.date-badge { display: flex; align-items: center; gap: 10px; }
.date-box { text-align: center; min-width: 44px; background: var(--blue-50); border-radius: 10px; padding: 6px 10px; border: 1px solid var(--blue-100); flex-shrink: 0; }
.date-box .dmonth { font-size: 9px; font-weight: 800; color: var(--blue-500); text-transform: uppercase; letter-spacing: 0.08em; }
.date-box .dday   { font-size: 18px; font-weight: 900; color: #1d4ed8; line-height: 1.1; }
.date-box .dyear  { font-size: 9px; color: #93c5fd; font-weight: 600; }
.date-time { font-size: 12px; color: var(--slate-500); font-weight: 600; line-height: 1.6; font-family: 'DM Mono', monospace; }

/* Status badges */
.badge { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 20px; border: 1px solid; white-space: nowrap; }
.badge-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
.badge-pending  { background: #fef3c7; color: #92400e; border-color: #fde68a; }
.badge-pending  .badge-dot { background: #f59e0b; }
.badge-approved { background: #dcfce7; color: #15803d; border-color: #bbf7d0; }
.badge-approved .badge-dot { background: #22c55e; }
.badge-rejected { background: #fee2e2; color: #b91c1c; border-color: #fecaca; }
.badge-rejected .badge-dot { background: #ef4444; }
.badge-selesai  { background: var(--blue-50); color: #1d4ed8; border-color: var(--blue-100); }
.badge-selesai  .badge-dot { background: var(--blue-500); }

/* Action buttons */
.action-btns { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }
.act-btn { display: inline-flex; align-items: center; gap: 5px; padding: 6px 13px; border-radius: 8px; font-size: 11.5px; font-weight: 700; border: none; cursor: pointer; transition: all 0.15s; text-decoration: none; white-space: nowrap; font-family: inherit; }
.act-btn svg { width: 12px; height: 12px; }
.act-approve { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
.act-approve:hover { background: #bbf7d0; }
.act-reject  { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
.act-reject:hover  { background: #fecaca; }
.act-detail  { background: var(--blue-50); color: var(--blue-600); border: 1px solid var(--blue-100); }
.act-detail:hover  { background: var(--blue-100); }
.act-done    { font-size: 11.5px; color: #cbd5e1; font-style: italic; }

/* Empty state */
.empty-state { text-align: center; padding: 60px 24px; }
.empty-state svg { width: 48px; height: 48px; color: #cbd5e1; margin: 0 auto 16px; display: block; }
.empty-state p    { font-size: 15px; font-weight: 700; color: var(--slate-500); margin-bottom: 6px; }
.empty-state span { font-size: 13px; color: var(--slate-400); }

/* Pagination bar */
.pag-bar { padding: 16px 26px; border-top: 1px solid var(--slate-100); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
.pag-info { font-size: 12px; font-weight: 600; color: var(--slate-400); }
.pag-info strong { color: var(--blue-600); }

/* Success alert */
.success-alert { display: flex; align-items: center; gap: 12px; background: #f0fdf4; border: 1.5px solid #bbf7d0; border-radius: 14px; padding: 14px 18px; margin-bottom: 20px; }
.success-alert svg { width: 18px; height: 18px; color: #16a34a; flex-shrink: 0; }
.success-alert span { font-size: 13px; font-weight: 700; color: #166534; }

/* ══ ANIMATIONS ══ */
@keyframes slideUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
.anim-1 { animation: slideUp 0.38s ease 0.00s both; }
.anim-2 { animation: slideUp 0.38s ease 0.07s both; }
.anim-3 { animation: slideUp 0.38s ease 0.14s both; }
.anim-4 { animation: slideUp 0.38s ease 0.21s both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 1100px) { .stat-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 900px) {
    .adm-sidebar { display: none; }
    .adm-main { margin-left: 0; }
    .adm-content { padding: 20px 16px; }
    .adm-topbar { padding: 0 16px; }
}
@media (max-width: 640px) { .stat-row { grid-template-columns: 1fr 1fr; } }
</style>

<div class="adm-root">

{{-- ══ SIDEBAR ══ --}}
<aside class="adm-sidebar">
    <div class="sb-brand">
        <div class="sb-brand-icon">
            <svg width="22" height="22" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <div>
            <div class="sb-brand-title">Student Hub</div>
            <div class="sb-brand-sub">SMKN 1 Purwokerto</div>
        </div>
    </div>

    <nav class="sb-nav">
        <div class="sb-section">Utama</div>

        <a href="{{ route('admin.dashboard') }}" class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>

        <a href="{{ route('admin.events.index') }}" class="sb-item active">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Pengajuan Event
            @php $pendingCount = \App\Models\Event::where('status','pending')->count(); @endphp
            @if($pendingCount > 0)
                <span class="sb-badge">{{ $pendingCount }}</span>
            @endif
        </a>

        <a href="{{ route('calendar.index') ?? '#' }}" class="sb-item {{ request()->routeIs('admin.events.calendar') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Jadwal Event
        </a>

        <div class="sb-section">Manajemen</div>

        <a href="{{ route('admin.rooms.index') ?? '#' }}" class="sb-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Kelola Ruangan
        </a>

        <a href="{{ route('admin.users.index') ?? '#' }}" class="sb-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Pengguna
        </a>

        <a href="{{ route('admin.categories.index') ?? '#' }}" class="sb-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            Kategori Event
        </a>

        <div class="sb-section">Sistem</div>

        <a href="#" class="sb-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Pengaturan
        </a>

        <a href="{{ route('logout') }}" class="sb-item danger"
           onclick="event.preventDefault(); document.getElementById('adm-logout').submit();">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Keluar
        </a>
        <form id="adm-logout" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>
    </nav>

    <div class="sb-footer">
        <div class="sb-user">
            <div class="sb-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <div>
                <div class="sb-uname">{{ Auth::user()->name }}</div>
                <div class="sb-urole">Admin Sistem</div>
            </div>
        </div>
    </div>
</aside>

{{-- ══ MAIN ══ --}}
<main class="adm-main">

    {{-- Topbar --}}
    <div class="adm-topbar">
        <div class="topbar-left">
            <h1>Manajemen Pengajuan Event</h1>
            <p>Review dan kelola semua pengajuan dari siswa</p>
        </div>
        <div class="topbar-right">
            <div class="topbar-notif">
                <svg width="17" height="17" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span class="dot"></span>
            </div>
            <a href="{{ route('events.create') }}" class="topbar-btn">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Event
            </a>
        </div>
    </div>

    {{-- Content --}}
    <div class="adm-content">

        {{-- Breadcrumb --}}
        <div class="breadcrumb anim-1">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <span>›</span>
            <strong>Pengajuan Event</strong>
        </div>

        {{-- Success Alert --}}
        @if(session('success'))
        <div class="success-alert anim-1">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Stat Row --}}
        @php
            $totalAll      = \App\Models\Event::count();
            $totalPending  = \App\Models\Event::where('status','pending')->count();
            $totalApproved = \App\Models\Event::where('status','approved')->count();
            $totalRejected = \App\Models\Event::where('status','rejected')->count();
        @endphp
        <div class="stat-row anim-2">
            <div class="stat-card">
                <div class="stat-bar" style="background:linear-gradient(90deg,#3b82f6,#2563eb);"></div>
                <div class="stat-icon" style="background:#eff6ff;">
                    <svg fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div class="stat-label">Total Pengajuan</div>
                <div class="stat-value">{{ $totalAll }}</div>
                <div class="stat-sub" style="color:#2563eb;">semua status</div>
            </div>
            <div class="stat-card">
                <div class="stat-bar" style="background:linear-gradient(90deg,#f59e0b,#d97706);"></div>
                <div class="stat-icon" style="background:#fffbeb;">
                    <svg fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="stat-label">Menunggu Review</div>
                <div class="stat-value">{{ $totalPending }}</div>
                <div class="stat-sub" style="color:#d97706;">perlu ditindaklanjuti</div>
            </div>
            <div class="stat-card">
                <div class="stat-bar" style="background:linear-gradient(90deg,#16a34a,#15803d);"></div>
                <div class="stat-icon" style="background:#f0fdf4;">
                    <svg fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="stat-label">Disetujui</div>
                <div class="stat-value">{{ $totalApproved }}</div>
                <div class="stat-sub" style="color:#16a34a;">event berlangsung</div>
            </div>
            <div class="stat-card">
                <div class="stat-bar" style="background:linear-gradient(90deg,#ef4444,#dc2626);"></div>
                <div class="stat-icon" style="background:#fef2f2;">
                    <svg fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="stat-label">Ditolak</div>
                <div class="stat-value">{{ $totalRejected }}</div>
                <div class="stat-sub" style="color:#dc2626;">tidak disetujui</div>
            </div>
        </div>

        {{-- Table Card --}}
        @php $currentStatus = request('status', ''); @endphp
        <div class="section-card anim-3">

            {{-- Head --}}
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div>
                        <h3>Daftar Pengajuan</h3>
                        <p>
                            @if(method_exists($events,'total'))
                                {{ $events->total() }} pengajuan ditemukan
                            @else
                                {{ $events->count() }} pengajuan ditemukan
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Tab pills --}}
                <div class="tab-row">
                    <a href="{{ request()->fullUrlWithQuery(['status'=>'','page'=>1]) }}"
                       class="tab-pill {{ $currentStatus==='' ? 'active' : '' }}">
                        Semua
                        <span class="tab-count-pill">{{ $totalAll }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status'=>'pending','page'=>1]) }}"
                       class="tab-pill {{ $currentStatus==='pending' ? 'active' : '' }}">
                        Pending
                        <span class="tab-count-pill">{{ $totalPending }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status'=>'approved','page'=>1]) }}"
                       class="tab-pill {{ $currentStatus==='approved' ? 'active' : '' }}">
                        Disetujui
                        <span class="tab-count-pill">{{ $totalApproved }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status'=>'rejected','page'=>1]) }}"
                       class="tab-pill {{ $currentStatus==='rejected' ? 'active' : '' }}">
                        Ditolak
                        <span class="tab-count-pill">{{ $totalRejected }}</span>
                    </a>
                </div>
            </div>

            {{-- Filter Bar --}}
            <div class="filter-bar">
                <form method="GET" action="{{ route('admin.events.index') }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; width:100%;">
                    <input type="hidden" name="status" value="{{ $currentStatus }}">
                    <div class="search-wrap">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input class="search-input" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama event atau pengaju...">
                    </div>
                    <select name="month" class="filter-select">
                        <option value="">Semua Bulan</option>
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ request('month')==$m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                            </option>
                        @endforeach
                    </select>
                    <select name="category" class="filter-select">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}" {{ request('category')==$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="filter-btn">Cari</button>
                    @if(request()->hasAny(['search','month','category']))
                        <a href="{{ route('admin.events.index', ['status'=>$currentStatus]) }}" class="filter-reset">Reset</a>
                    @endif
                </form>
            </div>

            {{-- Table --}}
            <div style="overflow-x:auto;">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Pengaju</th>
                            <th>Nama Event</th>
                            <th>Ruangan & Kategori</th>
                            <th>Waktu Pelaksanaan</th>
                            <th class="center">Status</th>
                            <th class="right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                        <tr>
                            {{-- Pengaju --}}
                            <td>
                                <div class="user-cell">
                                    <div class="user-ava">{{ strtoupper(substr($event->user->name ?? 'U', 0, 2)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $event->user->name ?? 'Pengguna' }}</div>
                                        <div class="user-role">{{ $event->user->role ?? 'Siswa' }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Nama Event --}}
                            <td>
                                <div class="ev-title">{{ $event->title }}</div>
                                <div class="ev-meta">{{ $event->category->name ?? 'Tanpa Kategori' }}</div>
                                <div class="ev-id">#{{ $event->id }}</div>
                            </td>

                            {{-- Ruangan & Kategori --}}
                            <td>
                                <div>
                                    <span class="room-chip">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        {{ $event->room->name ?? 'Luar Ruangan' }}
                                    </span>
                                </div>
                                @if($event->target_audience)
                                    <div class="cat-chip" style="margin-top:4px; font-size:11px; color:#64748b;">
                                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ Str::limit($event->target_audience, 25) }}
                                    </div>
                                @endif
                            </td>

                            {{-- Waktu --}}
                            <td>
                                <div class="date-badge">
                                    <div class="date-box">
                                        <div class="dmonth">{{ \Carbon\Carbon::parse($event->start_datetime)->format('M') }}</div>
                                        <div class="dday">{{ \Carbon\Carbon::parse($event->start_datetime)->format('j') }}</div>
                                        <div class="dyear">{{ \Carbon\Carbon::parse($event->start_datetime)->format('Y') }}</div>
                                    </div>
                                    <div class="date-time">
                                        {{ \Carbon\Carbon::parse($event->start_datetime)->format('H:i') }}
                                        @if($event->end_datetime) – {{ \Carbon\Carbon::parse($event->end_datetime)->format('H:i') }}@endif
                                    </div>
                                </div>
                            </td>

                            {{-- Status --}}
                            <td style="text-align:center;">
                                @if($event->status === 'pending')
                                    <span class="badge badge-pending"><span class="badge-dot"></span>Pending</span>
                                @elseif($event->status === 'approved')
                                    <span class="badge badge-approved"><span class="badge-dot"></span>Disetujui</span>
                                @elseif($event->status === 'selesai')
                                    <span class="badge badge-selesai"><span class="badge-dot"></span>Selesai</span>
                                @else
                                    <span class="badge badge-rejected"><span class="badge-dot"></span>Ditolak</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div class="action-btns">
                                    @if($event->status === 'pending')
                                        <form action="{{ route('admin.events.approve', $event->id) }}" method="POST"
                                              onsubmit="return confirm('Setujui event {{ addslashes($event->title) }}?')">
                                            @csrf
                                            <button type="submit" class="act-btn act-approve">
                                                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.events.reject', $event->id) }}" method="POST"
                                              onsubmit="return confirm('Tolak event {{ addslashes($event->title) }}?')">
                                            @csrf
                                            <button type="submit" class="act-btn act-reject">
                                                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="act-done">Selesai ditinjau</span>
                                    @endif
                                    <a href="{{ route('admin.events.show', $event->id) }}" class="act-btn act-detail">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <p>Belum ada pengajuan event</p>
                                    <span>
                                        @if(request('search'))
                                            Tidak ada hasil untuk "{{ request('search') }}"
                                        @else
                                            Belum ada pengajuan masuk saat ini
                                        @endif
                                    </span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(method_exists($events,'hasPages') && $events->hasPages())
            <div class="pag-bar">
                <div class="pag-info">
                    Menampilkan <strong>{{ $events->firstItem() }}–{{ $events->lastItem() }}</strong>
                    dari <strong>{{ $events->total() }}</strong> pengajuan
                </div>
                {{ $events->appends(request()->query())->links() }}
            </div>
            @else
            <div class="pag-bar">
                <div class="pag-info">
                    Menampilkan <strong>{{ $events->count() }}</strong> pengajuan
                </div>
            </div>
            @endif

        </div>{{-- /section-card --}}

        {{-- Footer --}}
        <div class="anim-4" style="margin-top:28px; border-top:1px solid #e2e8f0; padding-top:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <p style="font-size:10px; color:#94a3b8; font-weight:700; letter-spacing:0.15em; text-transform:uppercase; margin:0;">
                SMKN 1 Purwokerto &bull; Student Hub v2.0
            </p>
            <div style="display:flex; gap:20px;">
                <span style="font-size:11px; color:#94a3b8;">(0281) 123456</span>
                <span style="font-size:11px; color:#94a3b8;">admin@smkn1pwt.sch.id</span>
            </div>
        </div>

    </div>{{-- /adm-content --}}
</main>
</div>{{-- /adm-root --}}

</x-app-layout>