@extends('layouts.app')
@section('title', 'Pembayaran Berhasil')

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
.ps-wrap {
    max-width: 480px;
    margin: 0 auto;
    padding: 16px 14px 100px;
}
.ps-card {
    background: white;
    border: 1px solid #e8ecf0;
    border-radius: 20px;
    overflow: hidden;
}

/* ── Success hero ── */
.ps-hero {
    background: linear-gradient(145deg, #f0fdf4 0%, #dcfce7 100%);
    padding: 36px 20px 28px;
    text-align: center;
    border-bottom: 1px solid #bbf7d0;
}
.ps-check-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: white;
    border: 3px solid #86efac;
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: popIn .45s cubic-bezier(.17,.67,.35,1.3);
    box-shadow: 0 8px 24px rgba(22,163,74,.15);
}
@keyframes popIn {
    0%   { transform: scale(0); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
.ps-check-path {
    stroke-dasharray: 50;
    stroke-dashoffset: 50;
    animation: drawCheck .55s .3s ease forwards;
}
@keyframes drawCheck { to { stroke-dashoffset: 0; } }
.ps-hero h2 {
    font-size: 20px;
    font-weight: 900;
    color: #14532d;
    margin: 0 0 6px;
}
.ps-hero p {
    font-size: 13px;
    color: #166534;
    margin: 0;
    line-height: 1.5;
}
.ps-badge-paid {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #16a34a;
    color: white;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 16px;
    border-radius: 20px;
    margin-top: 14px;
}

/* ── Section ── */
.ps-section {
    padding: 16px 18px;
    border-bottom: 1px solid #f1f5f9;
}
.ps-section:last-child { border-bottom: none; }
.ps-section-label {
    font-size: 10px;
    font-weight: 800;
    color: #94a3b8;
    letter-spacing: .07em;
    text-transform: uppercase;
    margin-bottom: 10px;
}
.ps-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
    font-size: 13px;
}
.ps-row span:first-child { color: #64748b; }
.ps-row span:last-child  { font-weight: 600; color: #1e293b; }
.ps-row.discount span:last-child { color: #16a34a; }
.ps-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 18px;
    background: #f8fafc;
}
.ps-total-row span:first-child { font-size: 14px; font-weight: 700; color: #475569; }
.ps-total-row span:last-child  { font-size: 20px; font-weight: 900; color: #16a34a; }

/* ── Confirm info ── */
.ps-confirm-box {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 12px;
    padding: 12px 14px;
}
.ps-confirm-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #16a34a;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* ── Proof image ── */
.ps-proof-img {
    width: 100%;
    max-height: 200px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    transition: opacity .15s;
}
.ps-proof-img:hover { opacity: .9; }

/* ── Buttons ── */
.ps-btn-primary {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 13px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: opacity .15s;
}
.ps-btn-primary:hover { opacity: .9; }
.ps-btn-outline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 11px;
    background: white;
    color: #475569;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background .15s;
    margin-top: 8px;
}
.ps-btn-outline:hover { background: #f8fafc; }

/* ── Confetti ── */
.confetti-wrap {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 9999;
    overflow: hidden;
}
.conf {
    position: absolute;
    top: -10px;
    width: 8px;
    height: 8px;
    border-radius: 2px;
    animation: fall linear forwards;
}
@keyframes fall {
    to { transform: translateY(110vh) rotate(720deg); opacity: 0; }
}

/* ── Proof modal ── */
#proofModal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.75);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}
#proofModal.open { display: flex; }
#proofModal img {
    max-width: 92vw;
    max-height: 88vh;
    border-radius: 12px;
}
</style>
@endpush

@section('content')
<div class="ps-wrap">

    {{-- Confetti --}}
    <div class="confetti-wrap" id="confettiWrap"></div>

    {{-- Page title --}}
    <div style="display:flex;align-items:center;gap:10px;padding:4px 2px 14px;">
        <a href="{{ route('customer.tracking', ['order_id' => $order->id]) }}"
           style="width:32px;height:32px;border-radius:10px;border:1px solid #e2e8f0;
                  background:white;display:flex;align-items:center;justify-content:center;
                  color:#475569;text-decoration:none;flex-shrink:0;">
            <i class="fas fa-arrow-left" style="font-size:12px;"></i>
        </a>
        <h1 style="font-size:15px;font-weight:900;color:#0f172a;margin:0;">Detail Pembayaran</h1>
    </div>

    <div class="ps-card">

        {{-- ── Hero ── --}}
        <div class="ps-hero">
            <div class="ps-check-circle">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                     stroke="#16a34a" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline class="ps-check-path" points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <h2>Pembayaran Berhasil!</h2>
            <p>Transaksi Anda telah dikonfirmasi oleh admin.<br>Pesanan sedang diproses.</p>
            <span class="ps-badge-paid">
                <i class="fas fa-check-circle" style="font-size:11px;"></i>
                Lunas
            </span>
        </div>

        {{-- ── Info Konfirmasi ── --}}
        <div class="ps-section">
            <div class="ps-confirm-box">
                <div class="ps-confirm-icon">
                    <i class="fas fa-shield-alt" style="font-size:14px;"></i>
                </div>
                <div>
                    <p style="font-size:12px;font-weight:800;color:#15803d;margin:0;">
                        Dikonfirmasi oleh Admin
                    </p>
                    <p style="font-size:11px;color:#166534;margin:2px 0 0;">
                        {{ $order->paid_at?->format('d M Y, H:i') ?? now()->format('d M Y, H:i') }}
                        @if($order->paidBy)
                            &nbsp;·&nbsp; {{ $order->paidBy->name }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- ── Rincian Pembayaran ── --}}
        <div class="ps-section">
            <div class="ps-section-label">Rincian Pembayaran</div>
            <div class="ps-row">
                <span>Metode Bayar</span>
                <span>
                    {{ $order->payment_method_label }}
                    @if($order->bank_selected) — {{ strtoupper($order->bank_selected) }} @endif
                    @if($order->ewallet_selected) — {{ strtoupper($order->ewallet_selected) }} @endif
                </span>
            </div>
            <div class="ps-row">
                <span>Status</span>
                <span style="color:#16a34a;">✓ Lunas</span>
            </div>
            <div class="ps-row">
                <span>Tanggal Bayar</span>
                <span>{{ $order->paid_at?->format('d M Y, H:i') ?? '-' }}</span>
            </div>
        </div>

        {{-- ── Bukti Transfer ── --}}
        @if($order->payment_proof)
        <div class="ps-section">
            <div class="ps-section-label">Bukti Transfer</div>
            <img src="{{ asset('storage/' . $order->payment_proof) }}"
                 class="ps-proof-img"
                 alt="Bukti Transfer"
                 onclick="document.getElementById('proofModal').classList.add('open')">
            <p style="font-size:11px;color:#94a3b8;margin:6px 0 0;text-align:center;">
                Klik untuk memperbesar
            </p>
        </div>
        @endif

        {{-- ── Rincian Order ── --}}
        <div class="ps-section">
            <div class="ps-section-label">Rincian Order</div>
            <div class="ps-row">
                <span>Kode Order</span>
                <span style="font-family:monospace;">{{ $order->order_code }}</span>
            </div>
            <div class="ps-row">
                <span>Layanan</span>
                <span>{{ $order->service_label }}</span>
            </div>
            <div class="ps-row">
                <span>Kendaraan</span>
                <span>{{ $order->vehicle_type === 'motor' ? '🏍️ Motor' : '🚗 Mobil' }}</span>
            </div>
            <div class="ps-row">
                <span>Jarak</span>
                <span>{{ $order->distance_km }} km</span>
            </div>
        </div>

        {{-- ── Rincian Biaya ── --}}
        <div class="ps-section">
            <div class="ps-section-label">Rincian Biaya</div>
            <div class="ps-row">
                <span>Ongkir ({{ $order->distance_km }} km)</span>
                <span>Rp {{ number_format($order->base_fare, 0, ',', '.') }}</span>
            </div>
            <div class="ps-row">
                <span>Biaya Layanan</span>
                <span>Rp {{ number_format($order->service_fee, 0, ',', '.') }}</span>
            </div>
            @if($order->diskon > 0)
            <div class="ps-row discount">
                <span>Diskon Voucher</span>
                <span>- Rp {{ number_format($order->diskon, 0, ',', '.') }}</span>
            </div>
            @endif
        </div>

        {{-- ── Total ── --}}
        <div class="ps-total-row">
            <span>Total Dibayar</span>
            <span>Rp {{ number_format($order->total_fare, 0, ',', '.') }}</span>
        </div>

        {{-- ── Actions ── --}}
        <div style="padding:16px 18px 20px;display:flex;flex-direction:column;gap:0;">
            <a href="{{ route('customer.tracking', ['order_id' => $order->id]) }}"
               class="ps-btn-primary">
                <i class="fas fa-map-marker-alt" style="font-size:13px;"></i>
                Lihat Status Pengiriman
            </a>
            <a href="{{ route('customer.dashboard') }}" class="ps-btn-outline">
                <i class="fas fa-home" style="font-size:12px;"></i>
                Kembali ke Beranda
            </a>
        </div>

    </div>
    {{-- end ps-card --}}

</div>

{{-- ── Proof Modal ── --}}
@if($order->payment_proof)
<div id="proofModal" onclick="this.classList.remove('open')">
    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer">
</div>
@endif

@endsection

@push('scripts')
<script>
// Confetti
(function(){
    const colors = ['#16a34a','#86efac','#4ade80','#fbbf24','#60a5fa','#f472b6'];
    const wrap = document.getElementById('confettiWrap');
    for(let i = 0; i < 60; i++){
        const c = document.createElement('div');
        c.className = 'conf';
        c.style.left        = Math.random() * 100 + 'vw';
        c.style.background  = colors[Math.floor(Math.random() * colors.length)];
        c.style.width       = (6 + Math.random() * 6) + 'px';
        c.style.height      = (6 + Math.random() * 6) + 'px';
        c.style.animationDuration = (1.5 + Math.random() * 2) + 's';
        c.style.animationDelay   = (Math.random() * 1.2) + 's';
        c.style.opacity     = 0.8 + Math.random() * 0.2;
        wrap.appendChild(c);
    }
    setTimeout(() => wrap.remove(), 8000);
})();
</script>
@endpush