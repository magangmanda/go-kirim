@extends('layouts.app')
@section('title', 'Lacak Pesanan')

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
    <a href="{{ route('customer.dashboard') }}" class="bnav-item">
        <i class="fas fa-home text-xl"></i><span>Beranda</span>
    </a>
    <a href="{{ route('customer.order') }}" class="bnav-item">
        <i class="fas fa-plus-circle text-xl"></i><span>Pesan</span>
    </a>
    <a href="{{ route('customer.tracking') }}" class="bnav-item active">
        <i class="fas fa-map-marker-alt text-xl"></i><span>Tracking</span>
    </a>
    <a href="{{ route('customer.profile') }}" class="bnav-item">
        <i class="fas fa-user text-xl"></i><span>Profil</span>
    </a>
@endsection

@push('styles')
    <style>
        /* ─── Root Layout ─────────────────────────────────────── */
        .page-wrap {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 12px 80px;
        }

        @media (min-width: 768px) {
            .page-wrap { padding: 0 16px 40px; }
        }

        @media (min-width: 1024px) {
            .page-wrap { padding: 0 20px 40px; }
        }

        /* ─── Main Grid ───────────────────────────────────────── */
        .track-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        @media (min-width: 1024px) {
            .track-grid {
                grid-template-columns: 1fr 268px;
                gap: 16px;
                align-items: start;
            }
        }

        /* ─── Card Base ───────────────────────────────────────── */
        .tk-card {
            background: white;
            border: 1px solid #e8ecf0;
            border-radius: 16px;
            overflow: hidden;
        }

        /* ─── Banner ──────────────────────────────────────────── */
        .order-banner {
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border-bottom: 1px solid transparent;
            flex-wrap: wrap;
        }
        .order-banner.green { background: #f0fdf4; border-color: #dcfce7; }
        .order-banner.blue  { background: #eff6ff; border-color: #dbeafe; }
        .order-banner.red   { background: #fef2f2; border-color: #fecaca; }
        .order-banner.gray  { background: #f8fafc; border-color: #e2e8f0; }

        /* ─── Route strip ─────────────────────────────────────── */
        .route-strip { background: #f8fafc; border-radius: 12px; padding: 10px 12px; }
        .route-dot-green { width: 9px; height: 9px; border-radius: 50%; background: #16a34a; flex-shrink: 0; }
        .route-dot-red   { width: 9px; height: 9px; border-radius: 50%; background: #ef4444; flex-shrink: 0; }
        .route-line      { width: 1px; height: 16px; background: #cbd5e1; margin: 2px 0; }

        /* ─── Mitra row ───────────────────────────────────────── */
        .mitra-row { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 12px; }
        .mitra-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: #dcfce7; color: #16a34a;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; font-size: 13px; flex-shrink: 0;
        }
        .icon-btn {
            width: 32px; height: 32px; background: white;
            border: 1px solid #e2e8f0; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            color: #16a34a; cursor: pointer; transition: background .15s; flex-shrink: 0;
        }
        .icon-btn:hover { background: #f0fdf4; }

        /* ─── Tracking steps ──────────────────────────────────── */
        .steps-wrap { display: flex; flex-direction: column; }
        .step-row { display: flex; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f1f5f9; }
        .step-row:last-child { border-bottom: none; }
        .step-icon-col { display: flex; flex-direction: column; align-items: center; flex-shrink: 0; width: 28px; }
        .step-icon {
            width: 28px; height: 28px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; transition: all .3s; flex-shrink: 0;
        }
        .step-icon.done   { background: #16a34a; color: white; font-size: 13px; }
        .step-icon.active { background: #16a34a; color: white; font-size: 13px; animation: stepglow 2s infinite; }
        .step-icon.todo   { background: #f1f5f9; color: #94a3b8; }
        .step-line { width: 1px; flex: 1; min-height: 14px; margin-top: 3px; transition: background .5s; }
        .step-line.done { background: #86efac; }
        .step-line.todo { background: #e2e8f0; }
        .step-body { flex: 1; min-width: 0; padding-bottom: 6px; }
        .step-title { font-size: 12px; font-weight: 700; line-height: 1.3; }
        .step-title.done { color: #1e293b; }
        .step-title.todo { color: #94a3b8; }
        .step-desc { font-size: 10px; margin-top: 2px; line-height: 1.4; }
        .step-desc.done { color: #64748b; }
        .step-desc.todo { color: #cbd5e1; }
        .step-time { font-size: 10px; font-weight: 600; color: #16a34a; margin-top: 2px; }

        .now-pill {
            display: inline-flex; align-items: center; gap: 3px;
            font-size: 9px; font-weight: 800; color: #16a34a;
            background: #f0fdf4; border: 1px solid #bbf7d0;
            padding: 1px 6px; border-radius: 20px; margin-left: 4px;
        }
        .now-dot { width: 5px; height: 5px; border-radius: 50%; background: #16a34a; animation: blink 1.2s infinite; }

        @keyframes blink    { 0%, 100% { opacity: 1 } 50% { opacity: .3 } }
        @keyframes spin     { to { transform: rotate(360deg) } }
        @keyframes slideup  { from { transform: translateY(40px); opacity: 0 } to { transform: translateY(0); opacity: 1 } }
        @keyframes stepglow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, .35); }
            50%       { box-shadow: 0 0 0 6px rgba(22, 163, 74, 0); }
        }

        /* ─── Cancelled box ───────────────────────────────────── */
        .cancel-box {
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 12px; padding: 10px 12px;
            display: flex; gap: 10px; align-items: flex-start;
        }

        /* ─── Total bar ───────────────────────────────────────── */
        .total-bar {
            display: flex; justify-content: space-between; align-items: center;
            background: #f8fafc; border-radius: 10px; padding: 9px 12px;
        }

        /* ─── Payment gate banner ─────────────────────────────── */
        /*
         * Muncul HANYA jika order belum dibayar.
         * Tidak ada form, tidak ada upload — hanya tombol redirect ke /payment.
         */
        .payment-gate {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 14px; border-radius: 12px;
            background: #fffbeb; border: 1px solid #fde68a;
        }
        .payment-gate-icon {
            width: 36px; height: 36px; border-radius: 50%;
            background: #fde68a; display: flex; align-items: center;
            justify-content: center; flex-shrink: 0;
        }
        .payment-gate-btn {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            width: 100%; padding: 10px; border-radius: 12px;
            background: #f59e0b; color: white; font-size: 12px; font-weight: 700;
            text-decoration: none; border: none; cursor: pointer;
            transition: opacity .15s, transform .1s;
        }
        .payment-gate-btn:hover  { opacity: .92; }
        .payment-gate-btn:active { transform: scale(.98); }

        /* ─── Payment confirmed pill ──────────────────────────── */
        .payment-confirmed {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 12px; border-radius: 12px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
        }

        /* ─── History list ────────────────────────────────────── */
        .hist-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 12px;
            border: 1px solid #f1f5f9; background: white;
            text-decoration: none; transition: box-shadow .15s, transform .1s;
        }
        .hist-item:hover  { box-shadow: 0 2px 12px rgba(0, 0, 0, .07); }
        .hist-item:active { transform: scale(.99); }

        /* ─── Sidebar cards ───────────────────────────────────── */
        .side-card { background: white; border: 1px solid #e8ecf0; border-radius: 14px; padding: 12px; }
        .side-label {
            font-size: 9px; font-weight: 800; letter-spacing: .08em;
            text-transform: uppercase; color: #94a3b8; margin-bottom: 8px;
            display: flex; align-items: center; gap: 5px;
        }
        .active-order-row {
            display: flex; align-items: center; gap: 8px;
            padding: 7px 8px; border-radius: 10px;
            border: 1px solid transparent; text-decoration: none; transition: background .15s;
        }
        .active-order-row:hover    { background: #f8fafc; }
        .active-order-row.selected { background: #f0fdf4; border-color: #bbf7d0; }

        /* ─── Chat Box ────────────────────────────────────────── */
        #chatBox {
            display: none; flex-direction: column;
            position: fixed; bottom: 72px; right: 10px;
            width: min(310px, calc(100vw - 16px)); max-height: 400px;
            z-index: 999; border-radius: 16px; overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .15);
            background: white; border: 1px solid #e2e8f0;
        }
        @media (min-width: 1024px) { #chatBox { right: 20px; bottom: 20px; width: 308px; } }
        #chatBox.open { display: flex; }
        #chatMessages {
            flex: 1; overflow-y: auto; padding: 10px; background: #f8fafc;
            display: flex; flex-direction: column; gap: 6px;
            min-height: 140px; max-height: 240px;
        }
        .cb { max-width: 80%; padding: 7px 10px; border-radius: 13px; font-size: 12px; line-height: 1.4; word-break: break-word; }
        .cb.mine   { align-self: flex-end; background: #16a34a; color: white; border-bottom-right-radius: 3px; }
        .cb.theirs { align-self: flex-start; background: white; color: #1e293b; border: 1px solid #e2e8f0; border-bottom-left-radius: 3px; }
        .cb-time   { font-size: 9px; opacity: .55; margin-top: 2px; text-align: right; }
        .cb.theirs .cb-time { text-align: left; }
        .cb-name   { font-size: 9px; font-weight: 700; opacity: .6; margin-bottom: 1px; }

        .chat-btn-wrap { position: relative; display: inline-block; }
        #chatUnreadBadge {
            display: none; position: absolute; top: -3px; right: -3px;
            background: #ef4444; color: white; font-size: 9px; font-weight: 800;
            min-width: 15px; height: 15px; border-radius: 8px;
            align-items: center; justify-content: center;
            padding: 0 3px; border: 2px solid white;
        }
        #chatUnreadBadge.show { display: flex; }

        /* ─── Modal Cancel ────────────────────────────────────── */
        .modal-backdrop {
            display: none; position: fixed; inset: 0; z-index: 9000;
            background: rgba(0, 0, 0, .45);
            align-items: flex-end; justify-content: center; padding: 0;
        }
        @media (min-width: 640px) { .modal-backdrop { align-items: center; padding: 16px; } }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: white; width: 100%; max-width: 380px;
            border-radius: 20px 20px 0 0; padding: 20px 16px;
            animation: slideup .25s ease;
        }
        @media (min-width: 640px) { .modal-box { border-radius: 20px; padding: 24px 20px; } }

        /* ─── Badge helper ────────────────────────────────────── */
        .bdg { display: inline-flex; align-items: center; padding: 2px 7px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .bdg-green  { background: #dcfce7; color: #15803d; }
        .bdg-blue   { background: #dbeafe; color: #1d4ed8; }
        .bdg-yellow { background: #fef9c3; color: #a16207; }
        .bdg-red    { background: #fee2e2; color: #dc2626; }
        .bdg-gray   { background: #f1f5f9; color: #475569; }
    </style>
@endpush

@section('content')
<div class="page-wrap">

    {{-- ── Page Header ── --}}
    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 2px 10px;">
        <h1 style="font-size:15px;font-weight:900;color:#0f172a;margin:0;">Lacak Pesanan 📍</h1>
        @if ($activeOrders->isNotEmpty())
            <span class="bdg bdg-green" style="gap:4px;">
                <span style="width:6px;height:6px;border-radius:50%;background:#16a34a;animation:blink 1.2s infinite;display:inline-block;"></span>
                {{ $activeOrders->count() }} aktif
            </span>
        @endif
    </div>

    {{-- ══ MAIN GRID ══ --}}
    <div class="track-grid">

        {{-- ════════════════════════════════════════
             KOLOM KIRI
        ════════════════════════════════════════ --}}
        <div style="display:flex;flex-direction:column;gap:12px;min-width:0;">

            {{-- ── EMPTY STATE ── --}}
            @if (!$selected && $activeOrders->isEmpty() && $historyOrders->isEmpty())
                <div class="tk-card" style="padding:48px 20px;text-align:center;">
                    <div style="font-size:48px;margin-bottom:12px;">📭</div>
                    <p style="font-weight:900;font-size:15px;color:#334155;margin:0;">Belum ada pesanan</p>
                    <p style="font-size:12px;color:#94a3b8;margin:6px 0 16px;">Buat pesanan pertama Anda sekarang!</p>
                    <a href="{{ route('customer.order') }}"
                        style="display:inline-flex;align-items:center;gap:6px;padding:9px 20px;background:#16a34a;color:white;border-radius:10px;font-size:12px;font-weight:700;text-decoration:none;">
                        <i class="fas fa-plus" style="font-size:10px;"></i> Buat Pesanan
                    </a>
                </div>
            @endif

            {{-- ── DETAIL PESANAN TERPILIH ── --}}
            @if ($selected)
                <div class="tk-card">

                    {{-- ── Banner status ── --}}
                    <div class="order-banner {{ $selected->status === 'cancelled' ? 'red' : ($selected->isRide() ? 'blue' : 'green') }}">
                        <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                            <span style="font-size:18px;flex-shrink:0;">
                                @if ($selected->status === 'cancelled') ❌
                                @elseif($selected->status === 'completed') 🎉
                                @elseif($selected->isRide()) 🛵
                                @else 📦
                                @endif
                            </span>
                            <div style="min-width:0;">
                                <p style="font-weight:900;font-size:12px;color:#0f172a;margin:0;">{{ $selected->order_code }}</p>
                                <p style="font-size:10px;color:#64748b;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $selected->service_label }}
                                    · {{ $selected->vehicle_type === 'motor' ? '🏍️ Motor' : '🚗 Mobil' }}
                                    @if ($selected->distance_km) · {{ $selected->distance_km }} km @endif
                                </p>
                            </div>
                        </div>
                        @php
                            $badgeCls = match ($selected->status) {
                                'completed' => 'bdg-green',
                                'cancelled' => 'bdg-red',
                                'waiting'   => 'bdg-yellow',
                                default     => 'bdg-blue',
                            };
                        @endphp
                        <span class="bdg {{ $badgeCls }}" style="flex-shrink:0;">{{ $selected->status_badge['label'] }}</span>
                    </div>
                    {{-- /Banner --}}

                    <div style="padding:12px;display:flex;flex-direction:column;gap:10px;">

                        {{-- ── Route strip ── --}}
                        <div class="route-strip">
                            <div style="display:flex;gap:8px;align-items:flex-start;">
                                <div style="display:flex;flex-direction:column;align-items:center;padding-top:3px;flex-shrink:0;">
                                    <div class="route-dot-green"></div>
                                    <div class="route-line"></div>
                                    <div class="route-dot-red"></div>
                                </div>
                                <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:8px;">
                                    <div>
                                        <p style="font-size:9px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.06em;margin:0 0 1px;">
                                            {{ $selected->isRide() ? 'Jemput' : 'Pickup' }}
                                        </p>
                                        <p style="font-size:11px;color:#334155;margin:0;line-height:1.4;">{{ $selected->pickup_address }}</p>
                                    </div>
                                    <div>
                                        <p style="font-size:9px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.06em;margin:0 0 1px;">Tujuan</p>
                                        <p style="font-size:11px;color:#334155;margin:0;line-height:1.4;">{{ $selected->destination_address }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- /Route strip --}}

                        {{-- ══════════════════════════════════════
                             PAYMENT GATE
                             ─────────────────────────────────────
                             Tracking hanya menampilkan STATUS
                             pembayaran dan mengarahkan user ke
                             halaman payment jika belum lunas.
                             Tidak ada form, tidak ada upload di sini.
                        ══════════════════════════════════════ --}}
                        @if (!$selected->isPaid())
                            {{--
                                Order belum lunas → tampilkan banner
                                dan tombol redirect ke halaman payment.
                                Tracking steps dikunci sampai paid.
                            --}}
                            <div class="payment-gate">
                                <div class="payment-gate-icon">
                                    <i class="fas fa-lock" style="color:#92400e;font-size:13px;"></i>
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <p style="font-size:12px;font-weight:800;color:#92400e;margin:0;">Pembayaran Belum Selesai</p>
                                    <p style="font-size:10px;color:#a16207;margin:2px 0 0;">Selesaikan pembayaran untuk mengaktifkan tracking.</p>
                                </div>
                            </div>
                            <a href="{{ route('customer.payment', $selected) }}" class="payment-gate-btn">
                                <i class="fas fa-credit-card" style="font-size:11px;"></i>
                                Selesaikan Pembayaran
                            </a>

                        @else
                            {{--
                                Order sudah lunas → tampilkan konfirmasi
                                dan lanjut ke tracking steps + mitra row.
                            --}}
                            <div class="payment-confirmed">
                                <i class="fas fa-check-circle" style="color:#16a34a;font-size:13px;flex-shrink:0;"></i>
                                <div>
                                    <p style="font-size:11px;font-weight:800;color:#15803d;margin:0;">Pembayaran Dikonfirmasi</p>
                                    <p style="font-size:10px;color:#16a34a;margin:0;">{{ $selected->paid_at?->format('d M Y, H:i') }}</p>
                                </div>
                            </div>

                            {{-- ── Mitra row (hanya aktif setelah paid) ── --}}
                            @if ($selected->mitra)
                                @php
                                    $chatAllowedStatuses = $selected->isRide()
                                        ? ['accepted', 'on_the_way', 'picked_up', 'arrived']
                                        : ['accepted', 'picking_up', 'in_progress', 'delivered'];
                                    $chatEnabled = in_array($selected->status, $chatAllowedStatuses);
                                @endphp
                                <div class="mitra-row" style="background:{{ $selected->isRide() ? '#eff6ff' : '#f0fdf4' }};">
                                    <div class="mitra-avatar">{{ strtoupper(substr($selected->mitra->name, 0, 1)) }}</div>
                                    <div style="flex:1;min-width:0;">
                                        <p style="font-weight:700;font-size:12px;color:#1e293b;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $selected->mitra->name }}</p>
                                        <p style="font-size:10px;color:#64748b;margin:0;">
                                            {{ $selected->mitra->mitraProfile?->vehicle_brand ?? 'Motor' }}
                                            &nbsp;·&nbsp;
                                            <span style="color:#f59e0b;font-weight:700;">⭐ {{ $selected->mitra->mitraProfile?->rating ?? '5.0' }}</span>
                                        </p>
                                    </div>
                                    <div style="display:flex;gap:6px;flex-shrink:0;">
                                        @if ($selected->mitra->phone)
                                            <a href="tel:{{ $selected->mitra->phone }}" class="icon-btn" title="Telepon">
                                                <i class="fas fa-phone" style="font-size:11px;"></i>
                                            </a>
                                        @endif
                                        @if ($chatEnabled)
                                            <div class="chat-btn-wrap">
                                                <button class="icon-btn" onclick="toggleChat()" title="Chat">
                                                    <i class="fas fa-comment" style="font-size:11px;"></i>
                                                </button>
                                                <span id="chatUnreadBadge"></span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            {{-- /Mitra row --}}

                            {{-- ── Tracking Steps (hanya setelah paid) ── --}}
                            @php
                                if ($selected->service_type === 'kirim_barang') {
                                    $steps = [
                                        ['status' => 'waiting',     'icon' => '📦', 'title' => 'Pesanan Dibuat',    'desc' => 'Mencari mitra terdekat'],
                                        ['status' => 'accepted',    'icon' => '✅', 'title' => 'Mitra Menerima',    'desc' => 'Mitra siap mengambil barang'],
                                        ['status' => 'picking_up',  'icon' => '🚚', 'title' => 'Ambil Barang',      'desc' => 'Mitra menuju lokasi pickup'],
                                        ['status' => 'in_progress', 'icon' => '🛵', 'title' => 'Dalam Perjalanan',  'desc' => 'Barang dikirim ke tujuan'],
                                        ['status' => 'completed',   'icon' => '🎉', 'title' => 'Selesai',           'desc' => 'Barang sampai di tujuan'],
                                    ];
                                    $statusOrder = ['waiting', 'accepted', 'picking_up', 'in_progress', 'completed'];
                                } elseif ($selected->service_type === 'antar_orang') {
                                    $steps = [
                                        ['status' => 'waiting',    'icon' => '🕐', 'title' => 'Mencari Driver',      'desc' => 'Sistem mencari driver terdekat'],
                                        ['status' => 'accepted',   'icon' => '✅', 'title' => 'Driver Menerima',     'desc' => 'Driver menerima pesanan'],
                                        ['status' => 'on_the_way', 'icon' => '🛵', 'title' => 'Menuju Lokasi',       'desc' => 'Driver dalam perjalanan ke Anda'],
                                        ['status' => 'picked_up',  'icon' => '👤', 'title' => 'Dijemput',            'desc' => 'Perjalanan berlangsung'],
                                        ['status' => 'arrived',    'icon' => '🏁', 'title' => 'Sampai Tujuan',       'desc' => 'Anda telah tiba di tujuan'],
                                        ['status' => 'completed',  'icon' => '🎉', 'title' => 'Perjalanan Selesai',  'desc' => 'Terima kasih telah menggunakan layanan kami'],
                                    ];
                                    $statusOrder = ['waiting', 'accepted', 'on_the_way', 'picked_up', 'arrived', 'completed'];
                                } else {
                                    $steps = [
                                        ['status' => 'waiting',     'icon' => '🍜', 'title' => 'Pesanan Masuk',   'desc' => 'Mencari kurir makanan'],
                                        ['status' => 'accepted',    'icon' => '✅', 'title' => 'Kurir Menerima',  'desc' => 'Kurir siap mengambil pesanan'],
                                        ['status' => 'picking_up',  'icon' => '🏪', 'title' => 'Ambil Pesanan',   'desc' => 'Kurir di restoran'],
                                        ['status' => 'in_progress', 'icon' => '🛵', 'title' => 'Sedang Diantar',  'desc' => 'Pesanan menuju lokasi Anda'],
                                        ['status' => 'completed',   'icon' => '🎉', 'title' => 'Pesanan Tiba',    'desc' => 'Selamat menikmati!'],
                                    ];
                                    $statusOrder = ['waiting', 'accepted', 'picking_up', 'in_progress', 'completed'];
                                }
                                $curIdx = array_search($selected->status, $statusOrder);
                                if ($curIdx === false) { $curIdx = -1; }
                            @endphp

                            <div>
                                <p style="font-size:9px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.07em;margin:0 0 6px;">Status Perjalanan</p>
                                <div class="steps-wrap">
                                    @foreach ($steps as $i => $step)
                                        @php
                                            $sIdx     = array_search($step['status'], $statusOrder);
                                            $isDone   = $curIdx >= $sIdx;
                                            $isActive = $selected->status === $step['status'];
                                            $trk      = $selected->trackings->firstWhere('status', $step['status']);
                                            $iconCls  = $isActive ? 'active' : ($isDone ? 'done' : 'todo');
                                            $lineCls  = $isDone ? 'done' : 'todo';
                                        @endphp
                                        <div class="step-row">
                                            <div class="step-icon-col">
                                                <div class="step-icon {{ $iconCls }}">{{ $isDone ? $step['icon'] : $i + 1 }}</div>
                                                @if (!$loop->last)
                                                    <div class="step-line {{ $lineCls }}"></div>
                                                @endif
                                            </div>
                                            <div class="step-body">
                                                <div style="display:flex;align-items:center;flex-wrap:wrap;">
                                                    <span class="step-title {{ $isDone ? 'done' : 'todo' }}">{{ $step['title'] }}</span>
                                                    @if ($isActive)
                                                        <span class="now-pill"><span class="now-dot"></span>Sekarang</span>
                                                    @endif
                                                </div>
                                                <p class="step-desc {{ $isDone ? 'done' : 'todo' }}">{{ $trk?->description ?? $step['desc'] }}</p>
                                                @if ($trk)
                                                    <p class="step-time"><i class="fas fa-clock" style="font-size:8px;"></i> {{ $trk->created_at->format('H:i · d M Y') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Cancelled box --}}
                                    @if ($selected->status === 'cancelled')
                                        <div class="cancel-box" style="margin-top:8px;">
                                            <span style="font-size:16px;flex-shrink:0;line-height:1;">❌</span>
                                            <div style="flex:1;min-width:0;">
                                                <p style="font-weight:800;font-size:11px;color:#dc2626;margin:0;">Pesanan Dibatalkan</p>
                                                <p style="font-size:10px;color:#f87171;margin:2px 0 0;">
                                                    Oleh <strong class="capitalize">{{ $selected->cancelled_by ?? '-' }}</strong>
                                                    @if ($selected->cancelled_at) · {{ $selected->cancelled_at->format('d M Y, H:i') }} @endif
                                                </p>
                                                @if ($selected->cancel_reason)
                                                    <p style="font-size:10px;color:#475569;margin:4px 0 0;background:white;border:1px solid #fecaca;border-radius:8px;padding:4px 8px;">
                                                        <strong>Alasan:</strong> {{ $selected->cancel_reason }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            {{-- /Tracking Steps --}}

                        @endif
                        {{-- /isPaid check --}}

                        {{-- ── Total bar (selalu tampil) ── --}}
                        <div class="total-bar">
                            <span style="font-size:11px;font-weight:700;color:#64748b;">Total Pembayaran</span>
                            <span style="font-size:14px;font-weight:900;color:#16a34a;">Rp {{ number_format($selected->total_fare, 0, ',', '.') }}</span>
                        </div>

                        {{-- ── Tombol Cancel (hanya jika masih bisa dibatalkan & sudah paid) ── --}}
                        @if ($selected->isCancellable() && $selected->isPaid())
                            <button type="button"
                                onclick="document.getElementById('cancelModal').classList.add('open')"
                                style="width:100%;padding:10px;border:2px solid #fecaca;border-radius:12px;color:#ef4444;font-size:12px;font-weight:700;background:white;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:background .15s,transform .1s;"
                                onmouseover="this.style.background='#fef2f2'"
                                onmouseout="this.style.background='white'">
                                <i class="fas fa-times-circle" style="font-size:11px;"></i> Batalkan Pesanan
                            </button>
                        @endif

                        {{-- ── Tombol Rating (order completed) ── --}}
                        @if ($selected->status === 'completed' && !$selected->customer_rating)
                            <button type="button"
                                onclick="document.getElementById('rateModal').classList.add('open')"
                                style="width:100%;padding:10px;border:2px solid #fde68a;border-radius:12px;color:#92400e;font-size:12px;font-weight:700;background:#fef9c3;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:background .15s,transform .1s;">
                                <i class="fas fa-star" style="font-size:11px;"></i> Beri Penilaian
                            </button>
                        @endif

                        {{-- ══════════════════════════════════════
                             REFUND — hanya tampilkan STATUS,
                             tidak ada logic / form di sini.
                             Ajukan refund ada di halaman order detail.
                        ══════════════════════════════════════ --}}
                        @if ($selected->refund)
                            @if ($selected->refund->status === 'approved')
                                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:12px;background:#f0fdf4;border:1px solid #bbf7d0;">
                                    <i class="fas fa-check-circle" style="color:#16a34a;font-size:13px;"></i>
                                    <div>
                                        <p style="font-size:11px;font-weight:800;color:#15803d;margin:0;">Refund Berhasil</p>
                                        <p style="font-size:10px;color:#16a34a;margin:0;">Saldo telah dikembalikan ke akun Anda.</p>
                                    </div>
                                </div>
                            @elseif ($selected->refund->status === 'pending')
                                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;">
                                    <i class="fas fa-hourglass-half" style="color:#92400e;font-size:13px;"></i>
                                    <div>
                                        <p style="font-size:11px;font-weight:800;color:#92400e;margin:0;">Refund Sedang Diproses</p>
                                        <p style="font-size:10px;color:#a16207;margin:0;">Permintaan refund sedang diverifikasi admin.</p>
                                    </div>
                                </div>
                            @elseif ($selected->refund->status === 'rejected')
                                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:12px;background:#fef2f2;border:1px solid #fecaca;">
                                    <i class="fas fa-times-circle" style="color:#dc2626;font-size:13px;"></i>
                                    <div>
                                        <p style="font-size:11px;font-weight:800;color:#dc2626;margin:0;">Refund Ditolak</p>
                                        @if ($selected->refund->reason)
                                            <p style="font-size:10px;color:#ef4444;margin:2px 0 0;">{{ $selected->refund->reason }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endif
                        {{-- /Refund status --}}

                    </div>
                    {{-- /padding wrapper --}}

                </div>
                {{-- /tk-card --}}

            @endif
            {{-- /@if ($selected) --}}

            {{-- ── RIWAYAT PESANAN ── --}}
            @if ($historyOrders->isNotEmpty())
                <div>
                    <p style="font-size:11px;font-weight:800;color:#334155;margin:0 0 8px 2px;">📋 Riwayat Pengiriman</p>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        @foreach ($historyOrders as $o)
                            <a href="{{ route('customer.order.show', $o->id) }}" class="hist-item">
                                <div style="width:36px;height:36px;border-radius:10px;background:#f8fafc;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">
                                    {{ $o->service_type === 'kirim_barang' ? '📦' : ($o->service_type === 'antar_orang' ? '🛵' : '🍜') }}
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <p style="font-weight:700;font-size:11px;color:#1e293b;margin:0;">{{ $o->order_code }}</p>
                                    <p style="font-size:10px;color:#94a3b8;margin:1px 0 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        {{ $o->pickup_address }} → {{ $o->destination_address }}
                                    </p>
                                    <p style="font-size:10px;color:#cbd5e1;margin:1px 0 0;">{{ $o->created_at->format('d M Y · H:i') }}</p>
                                </div>
                                <div style="text-align:right;flex-shrink:0;">
                                    <p style="font-weight:900;font-size:11px;color:#16a34a;margin:0;">Rp {{ number_format($o->total_fare, 0, ',', '.') }}</p>
                                    @php
                                        $bc = match ($o->status) {
                                            'completed' => 'bdg-green',
                                            'cancelled' => 'bdg-red',
                                            'waiting'   => 'bdg-yellow',
                                            default     => 'bdg-blue',
                                        };
                                    @endphp
                                    <span class="bdg {{ $bc }}" style="margin-top:3px;font-size:9px;">{{ $o->status_badge['label'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <div style="margin-top:10px;">{{ $historyOrders->links() }}</div>
                </div>
            @endif
            {{-- /RIWAYAT --}}

        </div>
        {{-- /KOLOM KIRI --}}

        {{-- ════════════════════════════════════════
             KOLOM KANAN
        ════════════════════════════════════════ --}}
        <div style="display:flex;flex-direction:column;gap:10px;min-width:0;">

            {{-- Daftar pesanan aktif (muncul jika > 1) --}}
            @if ($activeOrders->count() > 1)
                <div class="side-card">
                    <div class="side-label">
                        <span style="width:6px;height:6px;border-radius:50%;background:#16a34a;animation:blink 1.2s infinite;display:inline-block;"></span>
                        Pesanan Aktif ({{ $activeOrders->count() }})
                    </div>
                    <div style="display:flex;flex-direction:column;gap:4px;">
                        @foreach ($activeOrders as $o)
                            <a href="?order_id={{ $o->id }}" class="active-order-row {{ $selected?->id === $o->id ? 'selected' : '' }}">
                                <span style="font-size:14px;flex-shrink:0;">
                                    {{ $o->service_type === 'kirim_barang' ? '📦' : ($o->service_type === 'antar_orang' ? '🛵' : '🍜') }}
                                </span>
                                <div style="flex:1;min-width:0;">
                                    <p style="font-weight:700;font-size:11px;color:#334155;margin:0;">{{ $o->order_code }}</p>
                                    <p style="font-size:10px;color:#94a3b8;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $o->pickup_address }}</p>
                                </div>
                                @php
                                    $bc2 = match ($o->status) {
                                        'completed' => 'bdg-green',
                                        'cancelled' => 'bdg-red',
                                        'waiting'   => 'bdg-yellow',
                                        default     => 'bdg-blue',
                                    };
                                @endphp
                                <span class="bdg {{ $bc2 }}" style="font-size:9px;flex-shrink:0;">{{ $o->status_badge['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Info ringkas pesanan terpilih --}}
            @if ($selected)
                <div class="side-card">
                    <div class="side-label">ℹ️ Info Pesanan</div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        @foreach ([
                            ['Kode',      $selected->order_code],
                            ['Layanan',   $selected->service_label],
                            ['Kendaraan', $selected->vehicle_type === 'motor' ? '🏍️ Motor' : '🚗 Mobil'],
                            ['Jarak',     $selected->distance_km ? $selected->distance_km . ' km' : '-'],
                            ['Bayar',     strtoupper($selected->payment_method)],
                        ] as [$l, $v])
                            <div style="display:flex;justify-content:space-between;gap:8px;align-items:flex-start;">
                                <span style="font-size:10px;color:#94a3b8;flex-shrink:0;">{{ $l }}</span>
                                <span style="font-size:10px;font-weight:700;color:#334155;text-align:right;word-break:break-all;">{{ $v }}</span>
                            </div>
                        @endforeach
                        <div style="border-top:1px solid #f1f5f9;padding-top:6px;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:11px;font-weight:700;color:#475569;">Total</span>
                            <span style="font-size:14px;font-weight:900;color:#16a34a;">Rp {{ number_format($selected->total_fare, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endif

        </div>
        {{-- /KOLOM KANAN --}}

    </div>
    {{-- /MAIN GRID --}}

</div>
{{-- /page-wrap --}}

{{-- ══════════════════════════════════════════════
     FLOATING CHAT
     Hanya aktif jika paid & status memungkinkan chat.
══════════════════════════════════════════════ --}}
@if ($selected && $selected->isPaid() && isset($chatEnabled) && $chatEnabled)
    <div id="chatBox">
        <div style="background:#16a34a;padding:8px 12px;display:flex;align-items:center;gap:8px;flex-shrink:0;">
            <div style="width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:11px;flex-shrink:0;">
                {{ strtoupper(substr($selected->mitra->name, 0, 1)) }}
            </div>
            <div style="flex:1;min-width:0;">
                <p style="font-weight:800;color:white;font-size:12px;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $selected->mitra->name }}</p>
                <p style="font-size:10px;color:rgba(255,255,255,.7);margin:0;">● {{ $selected->isRide() ? 'Driver' : 'Mitra' }} Anda</p>
            </div>
            <button onclick="toggleChat()" style="background:none;border:none;color:rgba(255,255,255,.8);cursor:pointer;font-size:14px;padding:4px;flex-shrink:0;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="chatMessages"></div>
        <div style="padding:8px;border-top:1px solid #e2e8f0;display:flex;gap:6px;background:white;flex-shrink:0;">
            <input type="text" id="chatInput" placeholder="Ketik pesan..." maxlength="500"
                style="flex:1;border:1.5px solid #e2e8f0;border-radius:10px;padding:7px 10px;font-size:12px;outline:none;font-family:inherit;"
                onkeydown="if(event.key==='Enter')sendMessage()"
                onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='#e2e8f0'">
            <button onclick="sendMessage()" style="width:34px;height:34px;background:#16a34a;color:white;border:none;border-radius:10px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-paper-plane" style="font-size:11px;"></i>
            </button>
        </div>
    </div>
@endif

{{-- ══════════════════════════════════════════════
     MODAL: CANCEL
══════════════════════════════════════════════ --}}
@if ($selected && $selected->isCancellable() && $selected->isPaid())
    <div id="cancelModal" class="modal-backdrop">
        <div class="modal-box">
            <div style="text-align:center;margin-bottom:16px;">
                <div style="font-size:40px;margin-bottom:8px;">😔</div>
                <h3 style="font-size:15px;font-weight:900;color:#0f172a;margin:0;">Batalkan Pesanan?</h3>
                <p style="font-size:11px;color:#94a3b8;margin:5px 0 0;">
                    <strong style="color:#475569;">{{ $selected->order_code }}</strong> tidak dapat dikembalikan setelah dibatalkan.
                </p>
            </div>
            <form method="POST" action="{{ route('customer.order.cancel', $selected->id) }}" onsubmit="return konfirmasiCancel()">
                @csrf
                <div style="margin-bottom:12px;">
                    <label style="font-size:11px;font-weight:700;color:#475569;display:block;margin-bottom:5px;">
                        Alasan Pembatalan <span style="color:#ef4444;">*</span>
                    </label>
                    <select name="cancel_reason" id="cancelReason" required
                        style="width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:9px 12px;font-size:12px;outline:none;background:white;font-family:inherit;">
                        <option value="">-- Pilih alasan --</option>
                        <option value="Salah input alamat">Salah input alamat</option>
                        <option value="Ingin mengubah pesanan">Ingin mengubah pesanan</option>
                        <option value="Mitra terlalu lama">Mitra / driver terlalu lama</option>
                        <option value="Keadaan darurat">Keadaan darurat</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="button" onclick="document.getElementById('cancelModal').classList.remove('open')"
                        style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #e2e8f0;background:white;color:#64748b;font-size:12px;font-weight:700;cursor:pointer;">
                        Kembali
                    </button>
                    <button type="submit"
                        style="flex:1;padding:10px;border-radius:10px;border:none;background:#ef4444;color:white;font-size:12px;font-weight:700;cursor:pointer;">
                        Ya, Batalkan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

{{-- ══════════════════════════════════════════════
     MODAL: RATING
══════════════════════════════════════════════ --}}
@if ($selected && $selected->status === 'completed' && !$selected->customer_rating)
    <div id="rateModal" class="modal-backdrop">
        <div class="modal-box">
            <div style="text-align:center;margin-bottom:16px;">
                <div style="font-size:40px;margin-bottom:8px;">⭐</div>
                <h3 style="font-size:15px;font-weight:900;color:#0f172a;margin:0;">Beri Penilaian</h3>
                <p style="font-size:11px;color:#94a3b8;margin:5px 0 0;">
                    Pengalaman Anda dengan <strong style="color:#475569;">{{ $selected->mitra?->name }}</strong>?
                </p>
            </div>
            <form method="POST" action="{{ route('customer.order.rate', $selected->id) }}">
                @csrf
                <div style="display:flex;justify-content:center;gap:8px;margin-bottom:14px;">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" onclick="setRating({{ $i }})" class="star-btn" data-val="{{ $i }}"
                            style="font-size:30px;background:none;border:none;cursor:pointer;color:#e2e8f0;transition:color .15s,transform .15s;padding:0;">★</button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="5">
                <textarea name="review" rows="2" placeholder="Tulis ulasan (opsional)..."
                    style="width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:9px 12px;font-size:12px;outline:none;resize:none;font-family:inherit;box-sizing:border-box;margin-bottom:12px;"></textarea>
                <div style="display:flex;gap:8px;">
                    <button type="button" onclick="document.getElementById('rateModal').classList.remove('open')"
                        style="flex:1;padding:10px;border-radius:10px;border:1.5px solid #e2e8f0;background:white;color:#64748b;font-size:12px;font-weight:700;cursor:pointer;">
                        Nanti
                    </button>
                    <button type="submit"
                        style="flex:1;padding:10px;border-radius:10px;border:none;background:#16a34a;color:white;font-size:12px;font-weight:700;cursor:pointer;">
                        Kirim ⭐
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

@endsection

@push('scripts')

{{-- ── Rating ── --}}
@if ($selected && $selected->status === 'completed' && !$selected->customer_rating)
<script>
    function setRating(val) {
        document.getElementById('ratingInput').value = val;
        document.querySelectorAll('.star-btn').forEach(b => {
            const v = parseInt(b.dataset.val);
            b.style.color     = v <= val ? '#f59e0b' : '#e2e8f0';
            b.style.transform = v <= val ? 'scale(1.1)' : 'scale(1)';
        });
    }
    setRating(5);
    document.getElementById('rateModal')?.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
</script>
@endif

{{-- ── Cancel ── --}}
@if ($selected && $selected->isCancellable() && $selected->isPaid())
<script>
    function konfirmasiCancel() {
        const a = document.getElementById('cancelReason').value;
        if (!a) { alert('Pilih alasan pembatalan.'); return false; }
        return confirm('Batalkan {{ $selected->order_code }}?\nAlasan: ' + a);
    }
    document.getElementById('cancelModal')?.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
</script>
@endif

{{-- ── Chat (Pusher) ── --}}
{{-- Hanya dimuat jika paid & chat aktif — tidak ada payment/refund polling di sini --}}
@if ($selected && $selected->isPaid() && isset($chatEnabled) && $chatEnabled)
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    const CHAT_ORDER_ID = {{ $selected->id }};
    const CHAT_AUTH_ID  = {{ auth()->id() }};
    let chatOpen = false, unreadCount = 0, pusher, channel;

    function initPusher() {
        pusher  = new Pusher('50f762dbbea60782d00e', { cluster: 'ap1', forceTLS: true });
        channel = pusher.subscribe('order-chat.' + CHAT_ORDER_ID);
        channel.bind('new-message', function(data) {
            if (data.sender_id !== CHAT_AUTH_ID) {
                appendMsg(data, false);
                if (!chatOpen) { unreadCount++; updateBadge(); }
            }
        });
    }

    function checkUnread() {
        fetch('/chat/' + CHAT_ORDER_ID + '/unread-count', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json()).then(d => { if (d.unread > 0) { unreadCount = d.unread; updateBadge(); } })
            .catch(() => {});
    }

    function toggleChat() {
        chatOpen = !chatOpen;
        const box = document.getElementById('chatBox');
        if (chatOpen) { box.classList.add('open'); unreadCount = 0; updateBadge(); loadMsgs(); }
        else { box.classList.remove('open'); }
    }

    function loadMsgs() {
        fetch('/chat/' + CHAT_ORDER_ID + '/messages', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(msgs => {
                const c = document.getElementById('chatMessages');
                c.innerHTML = '';
                if (!msgs.length) {
                    c.innerHTML = '<div style="text-align:center;color:#94a3b8;font-size:11px;padding:20px 0;">Belum ada pesan 👋</div>';
                    return;
                }
                msgs.forEach(m => appendMsg(m, m.is_mine));
                scrollBot();
            })
            .catch(() => {
                document.getElementById('chatMessages').innerHTML =
                    '<div style="text-align:center;color:#ef4444;font-size:11px;padding:20px 0;">Gagal memuat.</div>';
            });
    }

    function appendMsg(data, isMine) {
        const c = document.getElementById('chatMessages');
        const w = document.createElement('div');
        w.style.cssText = 'display:flex;flex-direction:column;align-items:' + (isMine ? 'flex-end' : 'flex-start');
        w.innerHTML = `${isMine ? '' : `<div class="cb-name">${esc(data.sender_name)}</div>`}
            <div class="cb ${isMine ? 'mine' : 'theirs'}">${esc(data.message)}<div class="cb-time">${data.time}</div></div>`;
        c.appendChild(w);
        scrollBot();
    }

    function sendMessage() {
        const inp = document.getElementById('chatInput');
        const msg = inp.value.trim();
        if (!msg) return;
        inp.value = ''; inp.disabled = true;
        fetch('/chat/' + CHAT_ORDER_ID + '/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ message: msg }),
        })
        .then(r => r.json())
        .then(d => { appendMsg(d, true); inp.disabled = false; inp.focus(); })
        .catch(() => { inp.disabled = false; inp.value = msg; alert('Gagal mengirim.'); });
    }

    function scrollBot()   { const el = document.getElementById('chatMessages'); if (el) el.scrollTop = el.scrollHeight; }
    function updateBadge() {
        const b = document.getElementById('chatUnreadBadge');
        if (!b) return;
        if (unreadCount > 0) { b.textContent = unreadCount > 9 ? '9+' : unreadCount; b.classList.add('show'); }
        else { b.classList.remove('show'); }
    }
    function esc(s) { const d = document.createElement('div'); d.appendChild(document.createTextNode(s)); return d.innerHTML; }

    document.addEventListener('DOMContentLoaded', () => { initPusher(); checkUnread(); });
</script>
@endif

{{-- ══════════════════════════════════════════════
     CATATAN ARSITEKTUR
     ─────────────────────────────────────────────
     File ini (tracking.blade.php) HANYA boleh berisi:
       ✅ Tampilan status tracking steps
       ✅ Info mitra / driver
       ✅ Chat dengan mitra (jika paid & status aktif)
       ✅ Cancel order (jika paid & masih bisa dibatalkan)
       ✅ Rating (jika completed)
       ✅ Tampil STATUS refund (approved/pending/rejected)

     File ini TIDAK BOLEH berisi:
       ❌ Form upload bukti transfer   → payment.blade.php
       ❌ Form upload screenshot ewallet → payment.blade.php
       ❌ Info rekening bank / QRIS    → payment.blade.php
       ❌ Tombol "Ajukan Refund"       → order/show.blade.php
       ❌ Payment polling JS           → payment.blade.php
       ❌ Refund polling JS            → order/show.blade.php
══════════════════════════════════════════════ --}}

@endpush