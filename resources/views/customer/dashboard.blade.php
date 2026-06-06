@extends('layouts.app')

@section('title', 'Dashboard Customer')

@section('sidebar-nav')
    <a href="{{ route('customer.dashboard') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all
          {{ request()->routeIs('customer.dashboard') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-50 hover:text-primary-700' }}">
        <i class="fas fa-home w-5"></i> Beranda
    </a>
    <a href="{{ route('customer.order') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all
          {{ request()->routeIs('customer.order') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-50 hover:text-primary-700' }}">
        <i class="fas fa-plus-circle w-5"></i> Buat Pesanan
    </a>
    <a href="{{ route('customer.tracking') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all
          {{ request()->routeIs('customer.tracking') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-50 hover:text-primary-700' }}">
        <i class="fas fa-map-marker-alt w-5"></i> Lacak Pesanan
    </a>
    <a href="{{ route('customer.profile') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all
          {{ request()->routeIs('customer.profile*') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-50 hover:text-primary-700' }}">
        <i class="fas fa-user w-5"></i> Profil Saya
    </a>
@endsection

@section('bottom-nav')
    <a href="{{ route('customer.dashboard') }}"
        class="bnav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
        <i class="fas fa-home text-xl"></i><span>Beranda</span>
    </a>
    <a href="{{ route('customer.order') }}" class="bnav-item {{ request()->routeIs('customer.order') ? 'active' : '' }}">
        <i class="fas fa-plus-circle text-xl"></i><span>Pesan</span>
    </a>
    <a href="{{ route('customer.tracking') }}"
        class="bnav-item {{ request()->routeIs('customer.tracking') ? 'active' : '' }}">
        <i class="fas fa-map-marker-alt text-xl"></i><span>Tracking</span>
    </a>
    <a href="{{ route('customer.profile') }}"
        class="bnav-item {{ request()->routeIs('customer.profile*') ? 'active' : '' }}">
        <i class="fas fa-user text-xl"></i><span>Profil</span>
    </a>
@endsection

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════════
   TOKENS - Mobile default
═══════════════════════════════════════════════════════════════ */
:root {
    --green-600 : #16a34a;
    --green-700 : #15803d;
    --green-900 : #14532d;
    --green-100 : #dcfce7;
    --amber-500 : #f59e0b;
    --blue-500  : #3b82f6;
    --slate-800 : #1e293b;
    --slate-600 : #475569;
    --slate-400 : #94a3b8;
    --slate-100 : #f1f5f9;
    --white     : #ffffff;

    --radius-card : 16px;
    --radius-btn  : 12px;
    --radius-badge: 8px;

    --shadow-card : 0 1px 3px rgba(0,0,0,.08);
    --shadow-hover: 0 4px 12px rgba(0,0,0,.12);

    --gap-xs   : 8px;
    --gap-sm   : 12px;
    --gap-md   : 16px;
    --gap-lg   : 20px;
    --pad-page : 16px;
}

@media (min-width: 768px) {
    :root {
        --gap-xs   : 10px;
        --gap-sm   : 14px;
        --gap-md   : 20px;
        --gap-lg   : 24px;
        --pad-page : 20px;
        --radius-card: 18px;
    }
}

@media (min-width: 1024px) {
    :root {
        --gap-xs   : 12px;
        --gap-sm   : 16px;
        --gap-md   : 24px;
        --gap-lg   : 32px;
        --pad-page : 24px;
        --radius-card: 20px;
    }
}

/* ═══════════════════════════════════════════════════════════════
   BASE RESET
═══════════════════════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }

/* ═══════════════════════════════════════════════════════════════
   PAGE WRAPPER
═══════════════════════════════════════════════════════════════ */
.dash-wrap {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: var(--pad-page);
    padding-bottom: calc(var(--pad-page) + 80px);
    display: flex;
    flex-direction: column;
    gap: var(--gap-md);
}
@media (min-width: 768px) {
    .dash-wrap { padding-bottom: var(--pad-page); }
}

/* ═══════════════════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════════════════ */
.hero-wrap {
    background: linear-gradient(135deg, var(--green-600) 0%, var(--green-700) 55%, var(--green-900) 100%);
    border-radius: var(--radius-card);
    padding: 20px 16px;
    position: relative;
    overflow: hidden;
    color: #fff;
    min-height: 180px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
@media (min-width: 640px) {
    .hero-wrap { padding: 28px 20px; min-height: 200px; }
}
@media (min-width: 1024px) {
    .hero-wrap { padding: 40px 32px; min-height: 240px; }
}

.hero-wrap::before,
.hero-wrap::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.hero-wrap::before {
    width: 120px; height: 120px;
    top: -40px; right: -40px;
    background: rgba(255,255,255,.08);
}
@media (min-width: 640px) {
    .hero-wrap::before { width: 180px; height: 180px; top: -60px; right: -60px; }
}
@media (min-width: 1024px) {
    .hero-wrap::before {
        width: 260px; height: 260px;
        top: -80px; right: -80px;
        background: rgba(255,255,255,.07);
    }
}
.hero-wrap::after {
    width: 80px; height: 80px;
    bottom: -20px; left: -20px;
    background: rgba(255,255,255,.04);
}
@media (min-width: 640px) {
    .hero-wrap::after { width: 130px; height: 130px; bottom: -40px; left: -40px; }
}
@media (min-width: 1024px) {
    .hero-wrap::after { width: 200px; height: 200px; bottom: -60px; left: -60px; }
}

.hero-inner { position: relative; z-index: 1; }

.hero-greeting {
    font-size: 0.875rem;
    font-weight: 700;
    color: #bbf7d0;
    margin: 0 0 4px;
    letter-spacing: 0.3px;
}
@media (min-width: 768px)  { .hero-greeting { font-size: 0.95rem; } }
@media (min-width: 1024px) { .hero-greeting { font-size: 1rem; } }

.hero-headline {
    font-weight: 900;
    line-height: 1.2;
    margin: 0 0 16px;
    font-size: 1.5rem;
}
@media (min-width: 640px)  { .hero-headline { font-size: 1.875rem; margin-bottom: 20px; } }
@media (min-width: 1024px) { .hero-headline { font-size: 2.25rem; margin-bottom: 24px; } }

/* ═══════════════════════════════════════════════════════════════
   QUICK ACTIONS GRID
═══════════════════════════════════════════════════════════════ */
.qaction-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--gap-sm);
}
@media (min-width: 640px)  { .qaction-grid { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 1024px) { .qaction-grid { grid-template-columns: repeat(4, 1fr); } }

.qaction {
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.22);
    border-radius: 14px;
    padding: 12px 8px;
    text-align: center;
    text-decoration: none;
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 90px;
    transition: all 0.2s ease;
    -webkit-tap-highlight-color: transparent;
    cursor: pointer;
}
@media (min-width: 640px)  { .qaction { padding: 14px 10px; min-height: 100px; } }
@media (min-width: 1024px) { .qaction { padding: 16px 12px; min-height: 110px; } }
.qaction:active { transform: scale(0.95); }
@media (hover: hover) {
    .qaction:hover { background: rgba(255,255,255,.22); transform: translateY(-2px); }
}

.qaction-icon { font-size: 1.75rem; line-height: 1; }
@media (min-width: 768px)  { .qaction-icon { font-size: 2rem; } }
@media (min-width: 1024px) { .qaction-icon { font-size: 2.25rem; } }

.qaction-label { font-size: 0.75rem; font-weight: 800; line-height: 1.2; }
@media (min-width: 640px)  { .qaction-label { font-size: 0.8rem; } }
@media (min-width: 1024px) { .qaction-label { font-size: 0.9rem; } }

/* ═══════════════════════════════════════════════════════════════
   STATS GRID
═══════════════════════════════════════════════════════════════ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--gap-sm);
}

.stat-card {
    background: var(--white);
    border-radius: var(--radius-card);
    padding: 12px 8px;
    border: 1px solid var(--slate-100);
    box-shadow: var(--shadow-card);
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 100px;
    transition: all 0.2s ease;
}
@media (min-width: 400px)  { .stat-card { padding: 14px 10px; } }
@media (min-width: 640px)  { .stat-card { padding: 16px 14px; min-height: 120px; } }
@media (min-width: 1024px) { .stat-card { padding: 20px 16px; min-height: 140px; } }
@media (hover: hover) {
    .stat-card:hover { box-shadow: var(--shadow-hover); transform: translateY(-2px); }
}

.stat-num {
    font-weight: 900;
    line-height: 1;
    font-size: 1.1rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 100%;
}
@media (min-width: 400px)  { .stat-num { font-size: 1.3rem; } }
@media (min-width: 640px)  { .stat-num { font-size: 1.6rem; } }
@media (min-width: 1024px) { .stat-num { font-size: 2rem; } }

.stat-lbl {
    font-size: 0.6rem;
    font-weight: 700;
    color: var(--slate-400);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
@media (min-width: 400px)  { .stat-lbl { font-size: 0.65rem; } }
@media (min-width: 640px)  { .stat-lbl { font-size: 0.72rem; } }
@media (min-width: 1024px) { .stat-lbl { font-size: 0.8rem; } }

/* ═══════════════════════════════════════════════════════════════
   SECTION HEADER
═══════════════════════════════════════════════════════════════ */
.sec-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    flex-wrap: wrap;
    gap: 8px;
}
.sec-head h2 {
    font-size: 0.95rem;
    font-weight: 900;
    color: var(--slate-800);
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0;
}
@media (min-width: 640px)  { .sec-head h2 { font-size: 1.05rem; } }
@media (min-width: 1024px) { .sec-head h2 { font-size: 1.15rem; } }

.sec-head a {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--green-600);
    text-decoration: none;
    white-space: nowrap;
    padding: 8px 4px;
    min-height: 44px;
    display: flex;
    align-items: center;
    transition: all 0.2s ease;
}
@media (min-width: 640px)  { .sec-head a { font-size: 0.85rem; } }
@media (min-width: 1024px) { .sec-head a { font-size: 0.9rem; } }
@media (hover: hover) { .sec-head a:hover { color: var(--green-700); } }

/* ═══════════════════════════════════════════════════════════════
   ORDER CARDS GRID
═══════════════════════════════════════════════════════════════ */
.orders-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--gap-sm);
}
@media (min-width: 640px)  { .orders-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .orders-grid { grid-template-columns: repeat(3, 1fr); } }

.order-card {
    background: var(--white);
    border-radius: var(--radius-card);
    padding: 12px 14px;
    border: 1px solid var(--slate-100);
    box-shadow: var(--shadow-card);
    display: block;
    text-decoration: none;
    transition: all 0.2s ease;
    -webkit-tap-highlight-color: transparent;
    min-height: 70px;
}
@media (min-width: 640px)  { .order-card { padding: 14px 16px; min-height: 80px; } }
@media (min-width: 1024px) { .order-card { padding: 16px 18px; min-height: 90px; } }
@media (hover: hover) {
    .order-card:hover { box-shadow: var(--shadow-hover); transform: translateY(-2px); }
}
.order-card:active { transform: scale(0.98); }

/* ═══════════════════════════════════════════════════════════════
   HISTORY CARD INNER
═══════════════════════════════════════════════════════════════ */
.hcard-inner { display: flex; align-items: flex-start; gap: var(--gap-sm); }

.hcard-icon {
    flex-shrink: 0;
    width: 48px; height: 48px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 12px;
    font-size: 1.2rem;
}
@media (min-width: 640px)  { .hcard-icon { width: 56px; height: 56px; font-size: 1.3rem; } }
@media (min-width: 1024px) { .hcard-icon { width: 60px; height: 60px; font-size: 1.4rem; } }

.hcard-info { flex: 1; min-width: 0; }

.hcard-title {
    font-weight: 800;
    color: var(--slate-800);
    font-size: 0.85rem;
    line-height: 1.3;
    margin: 0 0 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
}
@media (min-width: 768px)  { .hcard-title { font-size: 0.9rem; } }
@media (min-width: 1024px) { .hcard-title { font-size: 0.95rem; } }

.hcard-route {
    font-size: 0.75rem;
    color: var(--slate-400);
    margin: 2px 0 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
}
@media (min-width: 768px)  { .hcard-route { font-size: 0.8rem; } }
@media (min-width: 1024px) { .hcard-route { font-size: 0.85rem; } }

.hcard-date { font-size: 0.7rem; color: var(--slate-400); margin: 0; }
@media (min-width: 768px)  { .hcard-date { font-size: 0.75rem; } }
@media (min-width: 1024px) { .hcard-date { font-size: 0.8rem; } }

.hcard-price {
    text-align: right;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
}
.hcard-price .amount {
    font-weight: 900;
    color: var(--green-600);
    font-size: 0.8rem;
    white-space: nowrap;
}
@media (min-width: 768px)  { .hcard-price .amount { font-size: 0.9rem; } }
@media (min-width: 1024px) { .hcard-price .amount { font-size: 0.95rem; } }

/* ═══════════════════════════════════════════════════════════════
   ACTIVE ORDER CARD
═══════════════════════════════════════════════════════════════ */
.acard-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
}
.acard-code { font-size: 0.7rem; color: var(--slate-400); font-weight: 700; margin: 0; }
@media (min-width: 768px)  { .acard-code { font-size: 0.75rem; } }
@media (min-width: 1024px) { .acard-code { font-size: 0.8rem; } }

.acard-label {
    font-weight: 900;
    color: var(--slate-800);
    font-size: 0.85rem;
    line-height: 1.3;
    margin: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
}
@media (min-width: 768px)  { .acard-label { font-size: 0.9rem; } }
@media (min-width: 1024px) { .acard-label { font-size: 0.95rem; } }

.acard-route {
    font-size: 0.75rem;
    color: var(--slate-400);
    margin: 6px 0 8px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
}
@media (min-width: 768px)  { .acard-route { font-size: 0.8rem; } }
@media (min-width: 1024px) { .acard-route { font-size: 0.85rem; } }

.acard-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
}
.acard-vehicle { font-size: 0.7rem; font-weight: 700; color: var(--slate-400); }
@media (min-width: 768px)  { .acard-vehicle { font-size: 0.75rem; } }
@media (min-width: 1024px) { .acard-vehicle { font-size: 0.8rem; } }

.acard-fare { font-weight: 900; color: var(--green-600); font-size: 0.8rem; white-space: nowrap; }
@media (min-width: 768px)  { .acard-fare { font-size: 0.85rem; } }
@media (min-width: 1024px) { .acard-fare { font-size: 0.9rem; } }

/* ═══════════════════════════════════════════════════════════════
   VOUCHER STRIP
═══════════════════════════════════════════════════════════════ */
.voucher-strip {
    display: flex;
    gap: var(--gap-sm);
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scroll-snap-type: x mandatory;
    padding-bottom: 8px;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
.voucher-strip::-webkit-scrollbar { display: none; }

.voucher-card {
    flex-shrink: 0;
    border-radius: 16px;
    padding: 14px 16px;
    color: #fff;
    position: relative;
    overflow: hidden;
    scroll-snap-align: start;
    width: 240px;
    min-height: 160px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
@media (min-width: 640px) {
    .voucher-card { width: 280px; padding: 16px 18px; min-height: 180px; }
}
@media (min-width: 1024px) {
    .voucher-card { width: calc(25% - 12px); min-width: 220px; }
}

.voucher-deco { position: absolute; border-radius: 50%; pointer-events: none; }

.voucher-service-badge {
    display: inline-block;
    font-size: 0.65rem;
    font-weight: 800;
    padding: 3px 10px;
    border-radius: 12px;
    background: rgba(255,255,255,.2);
    margin-bottom: 8px;
    letter-spacing: 0.04em;
}

.voucher-value { font-size: 1.1rem; font-weight: 900; margin-bottom: 6px; line-height: 1.2; }
@media (min-width: 640px)  { .voucher-value { font-size: 1.2rem; } }
@media (min-width: 1024px) { .voucher-value { font-size: 1.3rem; } }

.voucher-meta { font-size: 0.7rem; opacity: 0.85; margin-bottom: 10px; line-height: 1.4; }
@media (min-width: 640px)  { .voucher-meta { font-size: 0.75rem; } }
@media (min-width: 1024px) { .voucher-meta { font-size: 0.8rem; } }

.voucher-divider { border-top: 1.5px dashed rgba(255,255,255,.3); margin-bottom: 10px; }

.voucher-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
}

.voucher-copy-btn {
    font-size: 0.75rem;
    font-weight: 900;
    letter-spacing: 0.08em;
    padding: 6px 12px;
    border-radius: 10px;
    background: rgba(255,255,255,.22);
    border: none;
    color: #fff;
    cursor: pointer;
    transition: all 0.15s ease;
    min-height: 40px;
    -webkit-tap-highlight-color: transparent;
    flex: 1;
    min-width: 80px;
}
@media (min-width: 640px) { .voucher-copy-btn { font-size: 0.8rem; padding: 7px 14px; min-height: 42px; } }
.voucher-copy-btn:active { background: rgba(255,255,255,.42); }
@media (hover: hover) { .voucher-copy-btn:hover { background: rgba(255,255,255,.32); } }

.voucher-expire { font-size: 0.65rem; opacity: 0.75; text-align: right; line-height: 1.3; flex-shrink: 0; }
@media (min-width: 640px)  { .voucher-expire { font-size: 0.7rem; } }
@media (min-width: 1024px) { .voucher-expire { font-size: 0.75rem; } }

/* ═══════════════════════════════════════════════════════════════
   PROFILE SHORTCUT
═══════════════════════════════════════════════════════════════ */
.profile-shortcut {
    background: var(--white);
    border-radius: var(--radius-card);
    padding: 12px 14px;
    border: 1px solid var(--slate-100);
    box-shadow: var(--shadow-card);
    display: flex;
    align-items: center;
    gap: var(--gap-sm);
    text-decoration: none;
    transition: all 0.2s ease;
    -webkit-tap-highlight-color: transparent;
    min-height: 80px;
}
@media (min-width: 640px)  { .profile-shortcut { padding: 14px 16px; min-height: 90px; gap: var(--gap-md); } }
@media (min-width: 1024px) { .profile-shortcut { padding: 16px 20px; min-height: 100px; } }
@media (hover: hover) {
    .profile-shortcut:hover { box-shadow: var(--shadow-hover); transform: translateY(-2px); }
}
.profile-shortcut:active { transform: scale(0.98); }

.p-avatar {
    width: 50px; height: 50px;
    border-radius: 12px;
    background: var(--green-100);
    color: var(--green-600);
    display: flex; align-items: center; justify-content: center;
    font-weight: 900;
    font-size: 1.1rem;
    flex-shrink: 0;
}
@media (min-width: 640px)  { .p-avatar { width: 56px; height: 56px; border-radius: 14px; font-size: 1.2rem; } }
@media (min-width: 1024px) { .p-avatar { width: 60px; height: 60px; border-radius: 16px; font-size: 1.3rem; } }

.p-name {
    font-weight: 900;
    color: var(--slate-800);
    font-size: 0.85rem;
    margin: 0 0 3px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
@media (min-width: 640px)  { .p-name { font-size: 0.9rem; } }
@media (min-width: 1024px) { .p-name { font-size: 0.95rem; } }

.p-email {
    font-size: 0.75rem;
    color: var(--slate-400);
    margin: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
@media (min-width: 640px)  { .p-email { font-size: 0.8rem; } }
@media (min-width: 1024px) { .p-email { font-size: 0.85rem; } }

/* "Lihat Profil" — pure CSS, tanpa JS */
.p-cta {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--green-600);
    white-space: nowrap;
    display: none;
}
@media (min-width: 640px)  { .p-cta { display: inline; } }
@media (min-width: 1024px) { .p-cta { font-size: 0.85rem; } }

/* ═══════════════════════════════════════════════════════════════
   PULSE DOT
═══════════════════════════════════════════════════════════════ */
.pulse-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--amber-500);
    display: inline-block;
    animation: pulse-anim 1.6s ease-in-out infinite;
    flex-shrink: 0;
}
@keyframes pulse-anim {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.45; transform: scale(0.8); }
}

/* ═══════════════════════════════════════════════════════════════
   EMPTY STATE
═══════════════════════════════════════════════════════════════ */
.empty-state { text-align: center; padding: 24px 12px; }
@media (min-width: 640px)  { .empty-state { padding: 32px 16px; } }
@media (min-width: 1024px) { .empty-state { padding: 40px 20px; } }

.empty-state .empty-icon { font-size: 2.5rem; margin-bottom: 12px; }
@media (min-width: 640px)  { .empty-state .empty-icon { font-size: 3rem; } }
@media (min-width: 1024px) { .empty-state .empty-icon { font-size: 3.5rem; } }

.empty-state .empty-title { font-weight: 800; color: var(--slate-600); font-size: 0.9rem; margin: 0 0 4px; }
@media (min-width: 640px)  { .empty-state .empty-title { font-size: 1rem; } }
@media (min-width: 1024px) { .empty-state .empty-title { font-size: 1.1rem; } }

.empty-state .empty-sub { font-size: 0.8rem; color: var(--slate-400); margin: 0; }
@media (min-width: 640px)  { .empty-state .empty-sub { font-size: 0.85rem; } }
@media (min-width: 1024px) { .empty-state .empty-sub { font-size: 0.9rem; } }

.empty-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 14px;
    padding: 10px 20px;
    background: var(--green-600);
    color: #fff;
    font-weight: 800;
    border-radius: var(--radius-btn);
    font-size: 0.8rem;
    text-decoration: none;
    transition: all 0.15s ease;
    min-height: 44px;
    border: none;
    cursor: pointer;
}
@media (min-width: 640px)  { .empty-cta { padding: 11px 24px; font-size: 0.85rem; min-height: 46px; } }
@media (min-width: 1024px) { .empty-cta { padding: 12px 28px; font-size: 0.9rem; min-height: 48px; } }
@media (hover: hover) { .empty-cta:hover { background: var(--green-700); transform: translateY(-1px); } }
.empty-cta:active { transform: scale(0.97); }

/* ═══════════════════════════════════════════════════════════════
   HISTORY GRID
═══════════════════════════════════════════════════════════════ */
.history-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--gap-sm);
}
@media (min-width: 768px) { .history-grid { grid-template-columns: repeat(2, 1fr); } }
.history-grid .col-span-full { grid-column: 1 / -1; }

/* ═══════════════════════════════════════════════════════════════
   BADGES
═══════════════════════════════════════════════════════════════ */
.badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: var(--radius-badge);
    font-weight: 700;
    font-size: 0.65rem;
}
@media (min-width: 768px)  { .badge { font-size: 0.7rem; padding: 4px 10px; } }
@media (min-width: 1024px) { .badge { font-size: 0.75rem; } }

/* ═══════════════════════════════════════════════════════════════
   UTILITIES
═══════════════════════════════════════════════════════════════ */
.min-w-0   { min-width: 0; }
.flex-wrap { flex-wrap: wrap; }
</style>
@endpush

@section('content')

<div class="dash-wrap">

    {{-- ══════════════════════════════════════════════════════════
         HERO
    ══════════════════════════════════════════════════════════ --}}
    <div class="hero-wrap">
        <div class="hero-inner">

            <p class="hero-greeting">Halo, {{ explode(' ', $user->name)[0] }} 👋</p>
            <h1 class="hero-headline">Mau kirim apa<br>hari ini?</h1>

            <div class="qaction-grid">
                <a href="{{ route('customer.order') }}?type=kirim_barang" class="qaction">
                    <span class="qaction-icon">📦</span>
                    <span class="qaction-label">Kirim Barang</span>
                </a>
                <a href="{{ route('customer.order') }}?type=antar_orang" class="qaction">
                    <span class="qaction-icon">🛵</span>
                    <span class="qaction-label">Antar Orang</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         STATS
    ══════════════════════════════════════════════════════════ --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-num" style="color:var(--green-600)">{{ $totalOrders }}</div>
            <div class="stat-lbl">Total Order</div>
        </div>
        <div class="stat-card">
            <div class="stat-num" style="color:var(--amber-500)">{{ $activeOrders->count() }}</div>
            <div class="stat-lbl">Aktif</div>
        </div>
        <div class="stat-card">
            @php
                $spend = $totalSpend;
                if ($spend >= 1_000_000) {
                    $spendLabel = 'Rp '.number_format($spend/1_000_000, 1, ',', '.').' Jt';
                } else {
                    $spendLabel = 'Rp '.number_format($spend/1_000, 0, ',', '.').'K';
                }
            @endphp
            <div class="stat-num" style="color:var(--blue-500)">{{ $spendLabel }}</div>
            <div class="stat-lbl">Total Bayar</div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         ACTIVE ORDERS
    ══════════════════════════════════════════════════════════ --}}
    @if ($activeOrders->isNotEmpty())
    <div>
        <div class="sec-head">
            <h2><span class="pulse-dot"></span> Pesanan Aktif</h2>
            <a href="{{ route('customer.tracking') }}">Lihat Semua →</a>
        </div>

        <div class="orders-grid">
            @foreach ($activeOrders as $order)
            <a href="{{ route('customer.tracking') }}?order_id={{ $order->id }}" class="order-card">
                <div class="acard-header">
                    <div class="min-w-0">
                        <p class="acard-code">{{ $order->order_code }}</p>
                        <p class="acard-label">{{ $order->service_label }}</p>
                    </div>
                    <span class="badge badge-{{ $order->status }} flex-shrink-0" style="font-size:.7rem">
                        {{ $order->status_badge['label'] }}
                    </span>
                </div>

                <p class="acard-route">
                    📍 {{ $order->pickup_address }} → {{ $order->destination_address }}
                </p>

                <div class="acard-footer">
                    <span class="acard-vehicle">
                        {{ $order->vehicle_type === 'motor' ? '🏍️ Motor' : '🚗 Mobil' }}
                    </span>
                    <span class="acard-fare">
                        Rp {{ number_format($order->total_fare, 0, ',', '.') }}
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         ORDER HISTORY
    ══════════════════════════════════════════════════════════ --}}
    <div>
        <div class="sec-head">
            <h2>Riwayat Pesanan</h2>
            <a href="{{ route('customer.profile') }}">Lihat Semua →</a>
        </div>

        <div class="history-grid">
            @forelse($recentOrders as $order)
            <a href="{{ route('customer.order.show', $order->id) }}" class="order-card">
                <div class="hcard-inner">
                    <div class="hcard-icon"
                         style="background:{{ $order->service_type === 'kirim_barang'
                             ? '#dcfce7' : ($order->service_type === 'antar_orang' ? '#fef3c7' : '#dbeafe') }}">
                        {{ $order->service_type === 'kirim_barang' ? '📦'
                            : ($order->service_type === 'antar_orang' ? '🛵' : '🍜') }}
                    </div>
                    <div class="hcard-info">
                        <p class="hcard-title">{{ $order->service_label }}</p>
                        <p class="hcard-route">
                            {{ $order->pickup_address }} → {{ $order->destination_address }}
                        </p>
                        <p class="hcard-date">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="hcard-price">
                        <p class="amount">Rp {{ number_format($order->total_fare, 0, ',', '.') }}</p>
                        <span class="badge badge-{{ $order->status }}" style="font-size:.68rem; margin-top:4px; display:inline-block">
                            {{ $order->status_badge['label'] }}
                        </span>
                    </div>
                </div>
            </a>
            @empty
            <div class="order-card col-span-full">
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <p class="empty-title">Belum ada pesanan</p>
                    <p class="empty-sub">Yuk buat pesanan pertama Anda!</p>
                    <a href="{{ route('customer.order') }}" class="empty-cta">Buat Pesanan</a>
                </div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         PROMO & VOUCHER
    ══════════════════════════════════════════════════════════ --}}
    @if ($vouchers->count() > 0)
    <div>
        <div class="sec-head">
            <h2>🎟️ Promo & Voucher</h2>
            <span style="font-size:0.7rem; color:var(--slate-400); font-weight:600">
                Klik kode untuk menyalin
            </span>
        </div>

        <div class="voucher-strip">
            @php
                $voucherGradients = [
                    'linear-gradient(135deg,#15803d,#16a34a)',
                    'linear-gradient(135deg,#c2410c,#ea580c)',
                    'linear-gradient(135deg,#1d4ed8,#3b82f6)',
                    'linear-gradient(135deg,#7c3aed,#8b5cf6)',
                ];
            @endphp

            @foreach ($vouchers as $voucher)
            @php $gradient = $voucherGradients[$loop->index % 4]; @endphp
            <div class="voucher-card" style="background:{{ $gradient }}">
                <div class="voucher-deco" style="width:80px;height:80px;top:-25px;right:-20px;background:rgba(255,255,255,.08)"></div>
                <div class="voucher-deco" style="width:60px;height:60px;bottom:-20px;right:15px;background:rgba(255,255,255,.06)"></div>

                <div style="position:relative;z-index:1">
                    <span class="voucher-service-badge">SEMUA LAYANAN</span>

                    <div class="voucher-value">
                        @if ($voucher->jenis === 'persen')
                            Diskon {{ $voucher->nilai }}%
                        @else
                            Rp {{ number_format($voucher->nilai, 0, ',', '.') }}
                        @endif
                    </div>

                    <div class="voucher-meta">
                        @if ($voucher->min_order > 0)
                            Min. order Rp {{ number_format($voucher->min_order, 0, ',', '.') }} ·
                        @endif
                        Kuota {{ $voucher->kuota - $voucher->terpakai }} tersisa
                    </div>

                    <div class="voucher-divider"></div>

                    <div class="voucher-footer">
                        <button onclick="copyKode('{{ $voucher->kode }}', this)" class="voucher-copy-btn">
                            {{ $voucher->kode }}
                        </button>
                        <span class="voucher-expire">
                            s/d<br>{{ $voucher->expired_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         PROFILE SHORTCUT
    ══════════════════════════════════════════════════════════ --}}
    <a href="{{ route('customer.profile') }}" class="profile-shortcut">
        <div class="p-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>

        <div style="flex:1;min-width:0">
            <p class="p-name">{{ $user->name }}</p>
            <p class="p-email">{{ $user->email }}</p>
        </div>

        <div style="display:flex;align-items:center;gap:6px;flex-shrink:0">
            {{-- Tampil/sembunyi dikelola CSS, tidak perlu JS lagi --}}
            <span class="p-cta">Lihat Profil</span>
            <i class="fas fa-chevron-right" style="color:#cbd5e1;font-size:.75rem"></i>
        </div>
    </a>

</div>

@endsection

@push('scripts')
<script>
/* ── Copy voucher code ──────────────────────────────────────── */
function copyKode(kode, btn) {
    navigator.clipboard.writeText(kode).catch(() => {
        const ta = document.createElement('textarea');
        ta.value = kode;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
    });
    const orig = btn.textContent;
    btn.textContent = '✅ Disalin!';
    btn.style.background = 'rgba(255,255,255,.40)';
    setTimeout(() => {
        btn.textContent = orig;
        btn.style.background = '';
    }, 2000);
}
</script>
@endpush