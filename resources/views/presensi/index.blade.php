{{--
    File   : resources/views/siswa/presensi/index.blade.php
--}}
<x-app-layout>
<x-slot name="header"></x-slot>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.prs-root {
    font-family: 'Plus Jakarta Sans', sans-serif;
    display: flex;
    min-height: 100vh;
    background: #f1f5f9;
}

.prs-sidebar {
    width: 260px;
    min-height: 100vh;
    background: #0f172a;
    position: fixed; top: 0; left: 0;
    display: flex; flex-direction: column;
    z-index: 40;
    border-right: 1px solid rgba(255,255,255,0.05);
}

.sb-brand {
    padding: 28px 24px 22px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    display: flex; align-items: center; gap: 12px;
}
.sb-brand-icon {
    width: 40px; height: 40px;
    background: #2563eb; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 14px rgba(37,99,235,0.45);
    flex-shrink: 0;
}
.sb-brand-title { font-size: 15px; font-weight: 800; color: white; line-height: 1.1; }
.sb-brand-sub   { font-size: 11px; color: rgba(255,255,255,0.35); font-weight: 500; }

.sb-nav { flex: 1; padding: 18px 14px; overflow-y: auto; }

.sb-section {
    font-size: 10px; font-weight: 700;
    color: rgba(255,255,255,0.25);
    letter-spacing: 0.12em; text-transform: uppercase;
    padding: 10px 12px 6px; margin-top: 10px;
}

.sb-item {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 14px; border-radius: 12px;
    font-size: 13.5px; font-weight: 600;
    color: rgba(255,255,255,0.45);
    text-decoration: none; margin-bottom: 2px;
    transition: all 0.18s ease; position: relative;
}
.sb-item:hover { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.8); }
.sb-item.active {
    background: #2563eb; color: white;
    box-shadow: 0 4px 14px rgba(37,99,235,0.4);
}
.sb-item svg { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.7; }
.sb-item.active svg { opacity: 1; }
.sb-item.danger { color: rgba(239,68,68,0.65); }
.sb-item.danger:hover { background: rgba(239,68,68,0.08); color: #ef4444; }

.sb-footer {
    padding: 14px;
    border-top: 1px solid rgba(255,255,255,0.06);
}
.sb-user {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 12px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.07);
}
.sb-avatar {
    width: 34px; height: 34px; border-radius: 10px;
    background: #2563eb;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 800; color: white; flex-shrink: 0;
}
.sb-uname { font-size: 12.5px; font-weight: 700; color: white; line-height: 1.2; }
.sb-urole { font-size: 10.5px; color: rgba(255,255,255,0.35); }

.prs-main {
    margin-left: 260px;
    flex: 1;
    display: flex; flex-direction: column;
    min-height: 100vh;
    background: #f1f5f9;
}

.prs-topbar {
    background: white;
    border-bottom: 1px solid #e2e8f0;
    padding: 0 36px; height: 64px;
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 30;
}
.topbar-left h1 { font-size: 16px; font-weight: 800; color: #0f172a; }
.topbar-left p  { font-size: 12px; color: #94a3b8; font-weight: 500; margin-top: 1px; }
.topbar-right   { display: flex; align-items: center; gap: 10px; }

.topbar-notif {
    width: 38px; height: 38px; border-radius: 10px;
    border: 1px solid #e2e8f0; background: white;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; position: relative; transition: background 0.15s;
}
.topbar-notif:hover { background: #f8fafc; }
.topbar-notif .dot {
    width: 8px; height: 8px; background: #ef4444;
    border-radius: 50%; border: 2px solid white;
    position: absolute; top: 6px; right: 6px;
}
.qr-btn {
    display: flex; align-items: center; gap: 8px;
    padding: 9px 18px; border-radius: 10px;
    background: #2563eb; color: white;
    font-size: 13px; font-weight: 700;
    border: none; cursor: pointer;
    transition: all 0.18s;
    box-shadow: 0 3px 10px rgba(37,99,235,0.3);
}
.qr-btn:hover { background: #1d4ed8; transform: translateY(-1px); }
.qr-btn svg { width: 16px; height: 16px; }

.prs-content { padding: 32px 36px; }

.breadcrumb-row {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; color: #94a3b8; margin-bottom: 24px;
}
.breadcrumb-row a { color: #2563eb; text-decoration: none; font-weight: 600; }
.breadcrumb-row a:hover { text-decoration: underline; }
.breadcrumb-row span { color: #cbd5e1; }
.breadcrumb-row strong { color: #0f172a; font-weight: 700; }

.stat-grid {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 16px; margin-bottom: 28px;
}
.stat-card {
    background: white; border-radius: 18px;
    border: 1px solid #e8edf8;
    padding: 22px 24px; position: relative; overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 1px 12px rgba(15,23,42,0.04);
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(15,23,42,0.09); }
.stat-card-bar {
    position: absolute; top: 0; left: 0; right: 0; height: 4px;
    border-radius: 18px 18px 0 0;
}
.stat-icon-wrap {
    width: 42px; height: 42px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 14px;
}
.stat-icon-wrap svg { width: 20px; height: 20px; }
.stat-label { font-size: 11.5px; font-weight: 700; color: #94a3b8; margin-bottom: 6px; letter-spacing: 0.02em; }
.stat-value { font-size: 32px; font-weight: 900; color: #0f172a; letter-spacing: -1px; line-height: 1; }
.stat-sub   { font-size: 12px; font-weight: 600; margin-top: 6px; }
.sub-green  { color: #16a34a; }
.sub-blue   { color: #2563eb; }
.sub-amber  { color: #d97706; }
.sub-red    { color: #dc2626; }
.sub-muted  { color: #94a3b8; }

.progress-card {
    background: white; border-radius: 20px;
    border: 1px solid #e8edf8;
    padding: 24px 28px; margin-bottom: 24px;
    box-shadow: 0 1px 12px rgba(15,23,42,0.04);
    display: flex; align-items: center; gap: 32px;
}
.progress-left { flex: 1; }
.progress-title { font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
.progress-sub   { font-size: 12px; color: #94a3b8; margin-bottom: 16px; }
.progress-track { height: 10px; background: #f1f5f9; border-radius: 20px; overflow: hidden; }
.progress-fill  {
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(90deg, #3b82f6, #2563eb);
    transition: width 0.8s ease;
}
.progress-labels {
    display: flex; justify-content: space-between;
    margin-top: 8px;
    font-size: 11px; font-weight: 600;
}
.progress-right {
    text-align: center; flex-shrink: 0;
}
.progress-pct { font-size: 42px; font-weight: 900; color: #2563eb; letter-spacing: -2px; line-height: 1; }
.progress-pct-label { font-size: 12px; color: #94a3b8; font-weight: 600; margin-top: 4px; }

.section-card {
    background: white; border-radius: 20px;
    border: 1px solid #e8edf8; overflow: hidden;
    box-shadow: 0 1px 12px rgba(15,23,42,0.04);
}
.section-head {
    padding: 20px 24px; border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
}
.section-head h3 {
    font-size: 15px; font-weight: 800; color: #0f172a;
    display: flex; align-items: center; gap: 10px;
}
.section-icon {
    width: 32px; height: 32px; background: #eff6ff;
    border-radius: 9px; display: flex; align-items: center; justify-content: center;
}
.section-icon svg { width: 16px; height: 16px; color: #2563eb; }

.filter-row {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}
.search-wrap {
    position: relative; flex: 1; min-width: 180px;
}
.search-wrap svg {
    position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
    width: 15px; height: 15px; color: #94a3b8;
}
.search-input {
    width: 100%; padding: 8px 14px 8px 36px;
    border: 1px solid #e2e8f0; border-radius: 10px;
    font-size: 13px; font-family: inherit; color: #0f172a;
    background: #f8fafc; transition: border-color 0.15s;
}
.search-input:focus { outline: none; border-color: #93c5fd; background: white; box-shadow: 0 0 0 3px rgba(147,197,253,0.25); }
.search-input::placeholder { color: #cbd5e1; }

.filter-select {
    padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 10px;
    font-size: 13px; font-family: inherit; font-weight: 600; color: #0f172a;
    background: #f8fafc; cursor: pointer;
}
.filter-select:focus { outline: none; border-color: #93c5fd; }

.tab-pills { display: flex; gap: 4px; }
.tab-pill {
    padding: 7px 16px; border-radius: 10px; border: 1px solid #e2e8f0;
    font-size: 12px; font-weight: 700; color: #64748b;
    background: white; cursor: pointer; transition: all 0.15s;
    text-decoration: none;
}
.tab-pill:hover { background: #f1f5f9; }
.tab-pill.active { background: #2563eb; color: white; border-color: #2563eb; }
.tab-count {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 18px; height: 18px; padding: 0 5px;
    border-radius: 10px; font-size: 10px; font-weight: 800;
    background: rgba(255,255,255,0.25); margin-left: 5px;
}
.tab-pill:not(.active) .tab-count {
    background: #f1f5f9; color: #64748b;
}

.prs-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.prs-table th {
    padding: 12px 22px; text-align: left;
    font-size: 10.5px; font-weight: 700; color: #94a3b8;
    letter-spacing: 0.07em; text-transform: uppercase;
    background: #f8fafc; border-bottom: 1px solid #f1f5f9;
    white-space: nowrap;
}
.prs-table td {
    padding: 16px 22px; border-bottom: 1px solid #f8faff;
    vertical-align: middle;
}
.prs-table tr:last-child td { border-bottom: none; }
.prs-table tr:hover td { background: #fafbff; }

.ev-title { font-size: 13.5px; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
.ev-meta  { font-size: 11.5px; color: #94a3b8; }

.date-badge {
    display: flex; align-items: center; gap: 12px;
}
.date-box {
    text-align: center; min-width: 44px;
    background: #eff6ff; border-radius: 12px;
    padding: 6px 10px; border: 1px solid #dbeafe;
    flex-shrink: 0;
}
.date-box .month { font-size: 9px; font-weight: 800; color: #3b82f6; text-transform: uppercase; letter-spacing: 0.08em; }
.date-box .day   { font-size: 18px; font-weight: 900; color: #1d4ed8; line-height: 1.1; }
.date-box .year  { font-size: 9px; color: #93c5fd; font-weight: 600; }
.date-time { font-size: 12px; color: #475569; font-weight: 600; line-height: 1.6; }

.room-chip {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 600; color: #475569;
    background: #f8fafc; border: 1px solid #e2e8f0;
    padding: 5px 12px; border-radius: 8px;
}
.room-chip svg { width: 12px; height: 12px; color: #94a3b8; }

.badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 700; padding: 5px 12px;
    border-radius: 20px; border: 1px solid; white-space: nowrap;
}
.badge-dot { width: 6px; height: 6px; border-radius: 50%; }
.badge-hadir   { background: #dcfce7; color: #15803d; border-color: #bbf7d0; }
.badge-hadir   .badge-dot { background: #22c55e; }
.badge-alpha   { background: #fee2e2; color: #b91c1c; border-color: #fecaca; }
.badge-alpha   .badge-dot { background: #ef4444; }
.badge-izin    { background: #fef3c7; color: #92400e; border-color: #fde68a; }
.badge-izin    .badge-dot { background: #f59e0b; }
.badge-sakit   { background: #dbeafe; color: #1d4ed8; border-color: #bfdbfe; }
.badge-sakit   .badge-dot { background: #3b82f6; }
.badge-pending { background: #f1f5f9; color: #64748b; border-color: #e2e8f0; }
.badge-pending .badge-dot { background: #94a3b8; }

.poin-plus { font-size: 15px; font-weight: 800; color: #2563eb; }
.poin-zero { font-size: 15px; font-weight: 700; color: #94a3b8; }

.empty-state { text-align: center; padding: 60px 24px; }
.empty-state svg { width: 48px; height: 48px; color: #cbd5e1; margin: 0 auto 16px; display: block; }
.empty-state p    { font-size: 15px; font-weight: 700; color: #64748b; margin-bottom: 6px; }
.empty-state span { font-size: 13px; color: #94a3b8; }

.modal-overlay {
    position: fixed; inset: 0; z-index: 60;
    display: none; align-items: center; justify-content: center; padding: 20px;
    background: rgba(15,23,42,0.55);
    backdrop-filter: blur(4px);
}
.modal-overlay.show { display: flex; }
.modal-box {
    background: white; border-radius: 24px;
    width: 100%; max-width: 400px; overflow: hidden;
    box-shadow: 0 30px 80px rgba(15,23,42,0.25);
    animation: popIn .28s cubic-bezier(0.34,1.56,0.64,1) both;
}
@keyframes popIn {
    from { opacity: 0; transform: scale(0.92) translateY(14px); }
    to   { opacity: 1; transform: scale(1)    translateY(0); }
}
.modal-head {
    padding: 22px 24px 18px;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid #f1f5f9;
}
.modal-head h3 { font-size: 17px; font-weight: 800; color: #0f172a; }
.modal-close {
    width: 32px; height: 32px; border-radius: 9px;
    background: #f1f5f9; border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: #64748b; transition: background 0.15s;
}
.modal-close:hover { background: #e2e8f0; }
.modal-body { padding: 24px; text-align: center; }
.qr-placeholder {
    width: 200px; height: 200px; margin: 0 auto 20px;
    background: #f8fafc; border: 2px dashed #e2e8f0;
    border-radius: 16px; display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 12px;
}
.qr-placeholder svg { width: 56px; height: 56px; color: #2563eb; }
.qr-placeholder p { font-size: 13px; color: #94a3b8; font-weight: 600; }
.qr-hint { font-size: 12.5px; color: #64748b; line-height: 1.6; }
.modal-foot { padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; gap: 10px; }
.modal-btn {
    flex: 1; padding: 11px; border-radius: 12px;
    font-size: 13px; font-weight: 800; border: none; cursor: pointer;
    transition: all 0.18s;
}
.mbtn-primary { background: #2563eb; color: white; box-shadow: 0 3px 10px rgba(37,99,235,0.3); }
.mbtn-primary:hover { background: #1d4ed8; }
.mbtn-outline { background: #f1f5f9; color: #475569; }
.mbtn-outline:hover { background: #e2e8f0; }

@keyframes slideUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim-1 { animation: slideUp 0.38s ease 0.00s both; }
.anim-2 { animation: slideUp 0.38s ease 0.07s both; }
.anim-3 { animation: slideUp 0.38s ease 0.14s both; }
.anim-4 { animation: slideUp 0.38s ease 0.21s both; }
.anim-5 { animation: slideUp 0.38s ease 0.28s both; }

@media (max-width: 1100px) {
    .stat-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 900px) {
    .prs-sidebar { display: none; }
    .prs-main    { margin-left: 0; }
    .prs-content { padding: 20px 16px; }
    .prs-topbar  { padding: 0 16px; }
    .progress-card { flex-direction: column; gap: 16px; }
}
@media (max-width: 600px) {
    .stat-grid { grid-template-columns: 1fr; }
    .tab-pills { flex-wrap: wrap; }
}
</style>

<div class="prs-root">

{{-- ═══════════ SIDEBAR ═══════════ --}}
<aside class="prs-sidebar">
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
        <div class="sb-section">Menu Utama</div>

        <a href="{{ route('siswa.dashboard') }}" class="sb-item {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('calendar.index') }}" class="sb-item {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Kalender Kegiatan
        </a>

        <a href="{{ route('events.create') }}" class="sb-item {{ request()->routeIs('events.create') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Ajukan Event
        </a>

        <a href="{{ route('events.index') }}" class="sb-item {{ request()->routeIs('events.index') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Riwayat Pengajuan
        </a>

        <a href="{{ route('presensi.index') }}" class="sb-item {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Presensi
        </a>

        <div class="sb-section">Saya</div>

        <a href="#" class="sb-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            Reminder Saya
        </a>

        <a href="{{ route('profile.edit') }}" class="sb-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Profil Saya
        </a>

        <div class="sb-section">Sistem</div>

        <a href="{{ route('logout') }}" class="sb-item danger"
           onclick="event.preventDefault(); document.getElementById('prs-logout').submit();">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Keluar
        </a>
        <form id="prs-logout" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>
    </nav>

    <div class="sb-footer">
        <div class="sb-user">
            <div class="sb-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <div>
                <div class="sb-uname">{{ Auth::user()->name }}</div>
                <div class="sb-urole">Siswa Aktif</div>
            </div>
        </div>
    </div>
</aside>

{{-- ═══════════ MAIN ═══════════ --}}
<main class="prs-main">

    {{-- Topbar --}}
    <div class="prs-topbar">
        <div class="topbar-left">
            <h1>Presensi Kegiatan</h1>
            <p>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</p>
        </div>
        <div class="topbar-right">
            <div class="topbar-notif">
                <svg width="17" height="17" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="dot"></span>
            </div>
            <button class="qr-btn" onclick="openQrModal()">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
                Scan QR Code
            </button>
        </div>
    </div>

    {{-- Content --}}
    <div class="prs-content">

        {{-- Breadcrumb --}}
        <div class="breadcrumb-row anim-1">
            <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
            <span>›</span>
            <strong>Presensi</strong>
        </div>

        {{-- Stat Cards --}}
        <div class="stat-grid anim-2">

            <div class="stat-card">
                <div class="stat-card-bar" style="background: linear-gradient(90deg,#2563eb,#1d4ed8);"></div>
                <div class="stat-icon-wrap" style="background:#eff6ff;">
                    <svg fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <div class="stat-label">Total Poin</div>
                <div class="stat-value">{{ $totalPoin ?? 0 }}</div>
                <div class="stat-sub sub-blue">+{{ $pointsThisMonth ?? 0 }} bulan ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-bar" style="background: linear-gradient(90deg,#16a34a,#15803d);"></div>
                <div class="stat-icon-wrap" style="background:#f0fdf4;">
                    <svg fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Total Hadir</div>
                <div class="stat-value">{{ $totalHadir ?? 0 }}</div>
                <div class="stat-sub sub-green">kegiatan dihadiri</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-bar" style="background: linear-gradient(90deg,#f59e0b,#d97706);"></div>
                <div class="stat-icon-wrap" style="background:#fffbeb;">
                    <svg fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Izin / Sakit</div>
                <div class="stat-value">{{ $totalIzin ?? 0 }}</div>
                <div class="stat-sub sub-amber">kali absen</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-bar" style="background: linear-gradient(90deg,#ef4444,#dc2626);"></div>
                <div class="stat-icon-wrap" style="background:#fef2f2;">
                    <svg fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Tidak Hadir</div>
                <div class="stat-value">{{ $totalAlpha ?? 0 }}</div>
                <div class="stat-sub sub-red">tanpa keterangan</div>
            </div>

        </div>

        {{-- Progress Kehadiran --}}
        @php
            $totalKegiatan = ($totalHadir ?? 0) + ($totalIzin ?? 0) + ($totalAlpha ?? 0);
            $pct           = $totalKegiatan > 0 ? round((($totalHadir ?? 0) / $totalKegiatan) * 100) : 0;
        @endphp
        <div class="progress-card anim-3">
            <div class="progress-left">
                <div class="progress-title">Tingkat Kehadiran Semester Ini</div>
                <div class="progress-sub">{{ $totalHadir ?? 0 }} hadir dari {{ $totalKegiatan }} kegiatan &bull; Semester Genap 2025/2026</div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: {{ $pct }}%;"></div>
                </div>
                <div class="progress-labels">
                    <span style="color:#94a3b8;">0%</span>
                    <span style="color:#2563eb; font-weight:700;">{{ $pct }}% kehadiran</span>
                    <span style="color:#94a3b8;">100%</span>
                </div>
            </div>
            <div class="progress-right">
                <div class="progress-pct">{{ $pct }}%</div>
                <div class="progress-pct-label">Tingkat Kehadiran</div>
            </div>
        </div>

        {{-- Tabel Log Presensi --}}
        @php $logsTotal = isset($logs) && method_exists($logs, 'total') ? $logs->total() : (isset($logs) ? $logs->count() : 0); @endphp
        <div class="section-card anim-4">
            <div class="section-head">
                <h3>
                    <div class="section-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    Log Kehadiran
                </h3>

                {{-- Tab Filter Status --}}
                <div class="tab-pills">
                    <a href="{{ request()->fullUrlWithQuery(['status' => '']) }}"
                       class="tab-pill {{ !request('status') ? 'active' : '' }}">
                        Semua
                        <span class="tab-count">{{ $logsTotal }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'hadir']) }}"
                       class="tab-pill {{ request('status') === 'hadir' ? 'active' : '' }}">
                        Hadir
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'izin']) }}"
                       class="tab-pill {{ request('status') === 'izin' ? 'active' : '' }}">
                        Izin
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'alpha']) }}"
                       class="tab-pill {{ request('status') === 'alpha' ? 'active' : '' }}">
                        Alpha
                    </a>
                </div>
            </div>

            {{-- Search & Filter --}}
            <div style="padding: 16px 22px; border-bottom: 1px solid #f1f5f9; background: #fafbff;">
                <form method="GET" action="{{ route('presensi.index') }}">
                    <div class="filter-row">
                        <div class="search-wrap">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input class="search-input" type="text" name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari nama kegiatan...">
                        </div>
                        <select name="bulan" class="filter-select">
                            <option value="">Semua Bulan</option>
                            @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                            </option>
                            @endforeach
                        </select>
                        <select name="status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="izin"  {{ request('status') === 'izin'  ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ request('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="alpha" {{ request('status') === 'alpha' ? 'selected' : '' }}>Alpha</option>
                        </select>
                        <button type="submit" style="padding:8px 18px; background:#2563eb; color:white; border:none; border-radius:10px; font-size:13px; font-weight:700; cursor:pointer; transition:background 0.15s;">
                            Cari
                        </button>
                        @if(request()->hasAny(['search','bulan','status']))
                        <a href="{{ route('presensi.index') }}" style="padding:8px 14px; background:#f1f5f9; color:#64748b; border-radius:10px; font-size:13px; font-weight:700; text-decoration:none;">
                            Reset
                        </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Table --}}
            <div style="overflow-x: auto;">
                <table class="prs-table">
                    <thead>
                        <tr>
                            <th>Nama Kegiatan</th>
                            <th>Waktu</th>
                            <th>Ruangan</th>
                            <th>Status</th>
                            <th>Poin</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(isset($logs) ? $logs : [] as $log)
                        @php
                            $event    = $log->event;
                            $bulan    = $event->start_datetime->isoFormat('MMM');
                            $tgl      = $event->start_datetime->format('j');
                            $tahun    = $event->start_datetime->format('Y');
                            $jamMulai = $event->start_datetime->format('H:i');
                            $jamSel   = $event->end_datetime ? $event->end_datetime->format('H:i') : '-';

                            $badgeCls = match($log->status) {
                                'hadir' => 'badge-hadir',
                                'izin'  => 'badge-izin',
                                'sakit' => 'badge-sakit',
                                'alpha' => 'badge-alpha',
                                default => 'badge-pending',
                            };
                            $badgeTxt = match($log->status) {
                                'hadir' => 'Hadir',
                                'izin'  => 'Izin',
                                'sakit' => 'Sakit',
                                'alpha' => 'Alpha',
                                default => 'Pending',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="ev-title">{{ $event->title }}</div>
                                <div class="ev-meta">
                                    {{ $event->category?->name ?? '-' }}
                                    @if($event->target_audience)
                                        &bull; {{ $event->target_audience }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="date-badge">
                                    <div class="date-box">
                                        <div class="month">{{ $bulan }}</div>
                                        <div class="day">{{ $tgl }}</div>
                                        <div class="year">{{ $tahun }}</div>
                                    </div>
                                    <div class="date-time">
                                        {{ $jamMulai }} –<br>{{ $jamSel }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="room-chip">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $event->room?->name ?? 'Belum ditentukan' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $badgeCls }}">
                                    <span class="badge-dot"></span>
                                    {{ strtoupper($badgeTxt) }}
                                </span>
                            </td>
                            <td>
                                @if($log->status === 'hadir')
                                    <span class="poin-plus">+{{ $log->poin ?? 10 }}</span>
                                @else
                                    <span class="poin-zero">–</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-size:12px; color:#94a3b8;">
                                    {{ $log->keterangan ?? '–' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p>Belum ada data presensi</p>
                                    <span>Data presensimu akan muncul di sini setelah mengikuti kegiatan</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(isset($logs) && method_exists($logs, 'hasPages') && $logs->hasPages())
            <div style="padding: 16px 22px; border-top: 1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:12px; color:#94a3b8;">
                    Menampilkan {{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }} data
                </span>
                <div>{{ $logs->withQueryString()->links() }}</div>
            </div>
            @endif
        </div>

        {{-- Footer --}}
        <div class="anim-5" style="margin-top: 28px; border-top: 1px solid #e2e8f0; padding-top: 20px;
                    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <p style="font-size: 10px; color: #94a3b8; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin: 0;">
                SMKN 1 Purwokerto &bull; Student Hub v2.0
            </p>
            <div style="display: flex; gap: 20px;">
                <span style="font-size: 11px; color: #94a3b8;">(0281) 123456</span>
                <span style="font-size: 11px; color: #94a3b8;">support@smkn1pwt.sch.id</span>
            </div>
        </div>

    </div>{{-- /prs-content --}}
</main>
</div>{{-- /prs-root --}}

{{-- ═══════════ QR MODAL ═══════════ --}}
<div id="qrModal" class="modal-overlay" onclick="if(event.target===this) closeQrModal()">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Scan QR Presensi</h3>
            <button class="modal-close" onclick="closeQrModal()">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="qr-placeholder">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
                <p>Arahkan kamera ke QR Code</p>
            </div>
            <p class="qr-hint">
                Panitia akan menampilkan QR Code di lokasi kegiatan.
                Scan QR tersebut untuk mencatat kehadiranmu secara otomatis.
            </p>
        </div>
        <div class="modal-foot">
            <button class="modal-btn mbtn-primary" onclick="startScan()">
                Mulai Scan
            </button>
            <button class="modal-btn mbtn-outline" onclick="closeQrModal()">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
function openQrModal()  {
    document.getElementById('qrModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeQrModal() {
    document.getElementById('qrModal').classList.remove('show');
    document.body.style.overflow = '';
}
function startScan() {
    alert('Fitur scan QR akan segera tersedia.');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeQrModal(); });
</script>

</x-app-layout>