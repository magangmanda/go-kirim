@extends('layouts.app')
@section('title', 'Pembayaran')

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
    <a href="{{ route('customer.tracking') }}" class="bnav-item">
        <i class="fas fa-map-marker-alt text-xl"></i><span>Tracking</span>
    </a>
    <a href="{{ route('customer.profile') }}" class="bnav-item">
        <i class="fas fa-user text-xl"></i><span>Profil</span>
    </a>
@endsection

@push('styles')
    <style>
        /* ─── Root ────────────────────────────────────────────── */
        .page-wrap {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            padding: 0 12px 80px;
        }

        @media (min-width: 768px) {
            .page-wrap {
                padding: 0 16px 40px;
            }
        }

        /* ─── Card ────────────────────────────────────────────── */
        .pay-card {
            background: white;
            border: 1px solid #e8ecf0;
            border-radius: 16px;
            overflow: hidden;
        }

        /* ─── Order summary strip ─────────────────────────────── */
        .order-strip {
            padding: 12px 16px;
            background: #f8fafc;
            border-bottom: 1px solid #e8ecf0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ─── Section label ───────────────────────────────────── */
        .sec-label {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #94a3b8;
            margin: 0 0 8px;
        }

        /* ─── Bank card ───────────────────────────────────────── */
        .bank-card {
            background: white;
            border: 1px solid #fde68a;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .bank-logo {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ─── Rekening number row ─────────────────────────────── */
        .rek-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 10px;
        }

        .copy-btn {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: white;
            font-size: 10px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: background .15s;
            flex-shrink: 0;
        }

        .copy-btn:hover {
            background: #f1f5f9;
        }

        .copy-btn.copied {
            color: #16a34a;
            border-color: #bbf7d0;
            background: #f0fdf4;
        }

        /* ─── Total box ───────────────────────────────────────── */
        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 8px;
        }

        /* ─── Upload area ─────────────────────────────────────── */
        .upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 2px dashed #e2e8f0;
            border-radius: 12px;
            padding: 24px 16px;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #fafafa;
            text-align: center;
        }

        .upload-label:hover {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .upload-label.has-file {
            border-color: #16a34a;
            background: #f0fdf4;
            border-style: solid;
        }

        .upload-input {
            display: none;
        }

        /* ─── Preview image ───────────────────────────────────── */
        #previewWrap {
            display: none;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            position: relative;
        }

        #previewWrap img {
            width: 100%;
            display: block;
            max-height: 200px;
            object-fit: cover;
        }

        #removePreview {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 26px;
            height: 26px;
            background: rgba(0, 0, 0, .55);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        /* ─── Submit button ───────────────────────────────────── */
        .btn-submit {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: none;
            background: #16a34a;
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: opacity .15s, transform .1s;
        }

        .btn-submit:hover {
            opacity: .92;
        }

        .btn-submit:active {
            transform: scale(.98);
        }

        .btn-submit:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        /* ─── Waiting state ───────────────────────────────────── */
        .waiting-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 12px;
            background: #fffbeb;
            border: 1px solid #fde68a;
        }

        .waiting-spinner {
            width: 22px;
            height: 22px;
            border: 2.5px solid #fde68a;
            border-top-color: #f59e0b;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            flex-shrink: 0;
        }

        /* ─── Paid state ──────────────────────────────────────── */
        .paid-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        /* ─── Steps indicator ─────────────────────────────────── */
        .pay-steps {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 20px;
        }

        .pay-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            flex: 1;
        }

        .pay-step-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
        }

        .pay-step-circle.done {
            background: #16a34a;
            color: white;
        }

        .pay-step-circle.active {
            background: #f59e0b;
            color: white;
        }

        .pay-step-circle.todo {
            background: #f1f5f9;
            color: #94a3b8;
        }

        .pay-step-line {
            flex: 1;
            height: 2px;
            background: #e2e8f0;
            margin-top: -18px;
        }

        .pay-step-line.done {
            background: #86efac;
        }

        .pay-step-label {
            font-size: 9px;
            font-weight: 700;
            color: #94a3b8;
            text-align: center;
        }

        .pay-step-label.active {
            color: #f59e0b;
        }

        .pay-step-label.done {
            color: #16a34a;
        }

        /* ─── Back link ───────────────────────────────────────── */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-decoration: none;
            padding: 6px 0;
            transition: color .15s;
        }

        .back-link:hover {
            color: #334155;
        }

        /* ─── Badge ───────────────────────────────────────────── */
        .bdg {
            display: inline-flex;
            align-items: center;
            padding: 2px 7px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .bdg-yellow {
            background: #fef9c3;
            color: #a16207;
        }

        .bdg-green {
            background: #dcfce7;
            color: #15803d;
        }

        .bdg-blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }

        @keyframes slideup {
            from {
                transform: translateY(20px);
                opacity: 0
            }

            to {
                transform: translateY(0);
                opacity: 1
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-wrap">

        @php
            $bankData = [
                'bni' => [
                    'name' => 'BNI',
                    'full' => 'Bank Negara Indonesia',
                    'color' => '#f97316',
                    'no_rek' => '1234567890',
                ],
                'bri' => [
                    'name' => 'BRI',
                    'full' => 'Bank Rakyat Indonesia',
                    'color' => '#2563eb',
                    'no_rek' => '1234567890',
                ],
                'mandiri' => [
                    'name' => 'Mandiri',
                    'full' => 'Bank Mandiri',
                    'color' => '#ca8a04',
                    'no_rek' => '1234567890',
                ],
                'bca' => [
                    'name' => 'BCA',
                    'full' => 'Bank Central Asia',
                    'color' => '#0ea5e9',
                    'no_rek' => '1234567890',
                ],
                'bsi' => [
                    'name' => 'BSI',
                    'full' => 'Bank Syariah Indonesia',
                    'color' => '#10b981',
                    'no_rek' => '1234567890',
                ],
                'seabank' => [
                    'name' => 'SeaBank',
                    'full' => 'Sea Bank Indonesia',
                    'color' => '#6366f1',
                    'no_rek' => '1234567890',
                ],
                'btn' => [
                    'name' => 'BTN',
                    'full' => 'Bank Tabungan Negara',
                    'color' => '#dc2626',
                    'no_rek' => '1234567890',
                ],
                'cimb' => ['name' => 'CIMB', 'full' => 'CIMB Niaga', 'color' => '#b91c1c', 'no_rek' => '1234567890'],
            ];

            $ewalletData = [
                'gopay' => ['name' => 'GoPay', 'color' => '#00AED6', 'bg' => '#e0f7ff'],
                'ovo' => ['name' => 'OVO', 'color' => '#4c3494', 'bg' => '#ede9fe'],
                'dana' => ['name' => 'DANA', 'color' => '#1185e0', 'bg' => '#dbeafe'],
                'shopeepay' => ['name' => 'ShopeePay', 'color' => '#ef4444', 'bg' => '#fee2e2'],
                'linkaja' => ['name' => 'LinkAja', 'color' => '#e8282b', 'bg' => '#fee2e2'],
                'astrapay' => ['name' => 'AstraPay', 'color' => '#0d4f9e', 'bg' => '#dbeafe'],
            ];

            $selectedBank = $bankData[$order->bank_selected ?? ''] ?? null;
            $selectedEwallet = $ewalletData[$order->ewallet_selected ?? ''] ?? null;

            // Tentukan step indicator
            // Step 1: Order dibuat ✅
            // Step 2: Pembayaran (active jika belum paid, done jika sudah)
            // Step 3: Tracking (todo sampai paid)
            $step2 = $order->isPaid() ? 'done' : ($order->payment_proof ? 'active' : 'active');
            $step3 = $order->isPaid() ? 'active' : 'todo';
        @endphp

        {{-- ── Header ── --}}
        <div style="padding:12px 2px 16px;">
            <a href="{{ route('customer.tracking', ['order_id' => $order->id]) }}" class="back-link">
                <i class="fas fa-arrow-left" style="font-size:11px;"></i> Kembali ke Tracking
            </a>
            <h1 style="font-size:16px;font-weight:900;color:#0f172a;margin:8px 0 0;">💳 Pembayaran</h1>
            <p style="font-size:11px;color:#94a3b8;margin:3px 0 0;">{{ $order->order_code }} · {{ $order->service_label }}
            </p>
        </div>

        {{-- ── Step Indicator ── --}}
        <div class="pay-steps">
            {{-- Step 1: Order --}}
            <div class="pay-step">
                <div class="pay-step-circle done"><i class="fas fa-check" style="font-size:10px;"></i></div>
                <span class="pay-step-label done">Order</span>
            </div>
            <div class="pay-step-line done"></div>

            {{-- Step 2: Bayar --}}
            <div class="pay-step">
                <div class="pay-step-circle {{ $step2 }}">
                    @if ($order->isPaid())
                        <i class="fas fa-check" style="font-size:10px;"></i>
                    @else
                        2
                    @endif
                </div>
                <span class="pay-step-label {{ $step2 }}">Bayar</span>
            </div>
            <div class="pay-step-line {{ $order->isPaid() ? 'done' : '' }}"></div>

            {{-- Step 3: Tracking --}}
            <div class="pay-step">
                <div class="pay-step-circle {{ $step3 }}">
                    @if ($order->isPaid())
                        <i class="fas fa-map-marker-alt" style="font-size:10px;"></i>
                    @else
                        3
                    @endif
                </div>
                <span class="pay-step-label {{ $step3 }}">Tracking</span>
            </div>
        </div>

        {{-- ══════════════════════════════════════
         JIKA SUDAH PAID → tampil konfirmasi
         + tombol lanjut ke tracking
    ══════════════════════════════════════ --}}
        @if ($order->isPaid())
            <div class="pay-card" style="animation:fadeIn .4s ease;">
                <div
                    style="padding:24px 16px;display:flex;flex-direction:column;align-items:center;text-align:center;gap:10px;">
                    <div
                        style="width:64px;height:64px;border-radius:50%;background:#f0fdf4;border:2px solid #bbf7d0;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-check-circle" style="color:#16a34a;font-size:28px;"></i>
                    </div>
                    <div>
                        <p style="font-size:16px;font-weight:900;color:#15803d;margin:0;">Pembayaran Dikonfirmasi</p>
                        <p style="font-size:11px;color:#16a34a;margin:4px 0 0;">
                            {{ $order->paid_at?->format('d M Y, H:i') }}</p>
                    </div>
                    <div style="background:#f8fafc;border-radius:10px;padding:10px 14px;width:100%;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:11px;color:#64748b;font-weight:600;">Total Dibayar</span>
                            <span style="font-size:15px;font-weight:900;color:#16a34a;">Rp
                                {{ number_format($order->total_fare, 0, ',', '.') }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:4px;">
                            <span style="font-size:10px;color:#94a3b8;">Metode</span>
                            <span
                                style="font-size:10px;font-weight:700;color:#475569;">{{ strtoupper($order->payment_method) }}</span>
                        </div>
                    </div>
                </div>
                <div style="padding:0 16px 16px;">
                    <a href="{{ route('customer.tracking', ['order_id' => $order->id]) }}"
                        style="display:flex;align-items:center;justify-content:center;gap:7px;width:100%;padding:12px;border-radius:12px;background:#16a34a;color:white;font-size:13px;font-weight:700;text-decoration:none;">
                        <i class="fas fa-map-marker-alt" style="font-size:12px;"></i> Lacak Pesanan Sekarang
                    </a>
                </div>
            </div>

            {{-- ══════════════════════════════════════
         JIKA BELUM PAID → tampil form
         sesuai metode pembayaran
    ══════════════════════════════════════ --}}
        @else
            {{-- Order summary strip --}}
            <div class="pay-card" style="margin-bottom:12px;">
                <div class="order-strip">
                    <span style="font-size:20px;flex-shrink:0;">
                        {{ $order->service_type === 'antar_orang' ? '🛵' : '📦' }}
                    </span>
                    <div style="flex:1;min-width:0;">
                        <p style="font-weight:900;font-size:12px;color:#0f172a;margin:0;">{{ $order->order_code }}</p>
                        <p
                            style="font-size:10px;color:#64748b;margin:1px 0 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $order->pickup_address }} → {{ $order->destination_address }}
                        </p>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <p style="font-size:14px;font-weight:900;color:#16a34a;margin:0;">Rp
                            {{ number_format($order->total_fare, 0, ',', '.') }}</p>
                        <p style="font-size:9px;color:#94a3b8;margin:1px 0 0;">Total tagihan</p>
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════
             WAITING CONFIRMATION
             Bukti sudah diupload, menunggu admin
        ══════════════════════════════════════ --}}
            @if ($order->payment_proof && !$order->isPaid())
                <div class="pay-card">
                    <div style="padding:16px;display:flex;flex-direction:column;gap:12px;">

                        <div class="waiting-box">
                            <div class="waiting-spinner"></div>
                            <div style="flex:1;min-width:0;">
                                <p style="font-size:13px;font-weight:800;color:#92400e;margin:0;">Menunggu Konfirmasi Admin
                                </p>
                                <p style="font-size:11px;color:#a16207;margin:3px 0 0;">Bukti pembayaran sedang
                                    diverifikasi. Biasanya 1–5 menit.</p>
                            </div>
                        </div>

                        {{-- Preview bukti yang sudah diupload --}}
                        <div>
                            <p class="sec-label">Bukti yang dikirim</p>
                            <div style="border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti pembayaran"
                                    style="width:100%;display:block;max-height:220px;object-fit:cover;">
                            </div>
                            <p style="font-size:10px;color:#94a3b8;margin:6px 0 0;text-align:center;">
                                <i class="fas fa-clock" style="font-size:9px;"></i>
                                Diupload {{ $order->updated_at->diffForHumans() }}
                            </p>
                        </div>

                        {{-- Info: polling otomatis --}}
                        <div
                            style="display:flex;align-items:flex-start;gap:8px;padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;">
                            <i class="fas fa-info-circle"
                                style="color:#94a3b8;font-size:12px;margin-top:1px;flex-shrink:0;"></i>
                            <p style="font-size:10px;color:#64748b;margin:0;line-height:1.5;">
                                Halaman ini akan otomatis berpindah ke tracking begitu admin mengkonfirmasi pembayaran. Anda
                                tidak perlu menyegarkan halaman.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- ══════════════════════════════════════
             FORM TRANSFER BANK
        ══════════════════════════════════════ --}}
            @elseif ($order->payment_method === 'transfer')
                <div class="pay-card">
                    <div style="padding:16px;display:flex;flex-direction:column;gap:14px;">

                        {{-- Info rekening --}}
                        <div>
                            <p class="sec-label">Transfer ke rekening berikut</p>
                            <div class="bank-card">
                                @if ($selectedBank)
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div class="bank-logo" style="background:{{ $selectedBank['color'] }};">
                                            <span
                                                style="font-size:9px;font-weight:800;color:white;letter-spacing:-0.5px;">{{ $selectedBank['name'] }}</span>
                                        </div>
                                        <div>
                                            <p style="font-size:12px;font-weight:800;color:#0f172a;margin:0;">
                                                {{ $selectedBank['full'] }}</p>
                                            <p style="font-size:10px;color:#64748b;margin:0;">a.n. KirimCepat</p>
                                        </div>
                                    </div>
                                    <div class="rek-row">
                                        <div>
                                            <p style="font-size:9px;color:#94a3b8;font-weight:600;margin:0 0 2px;">Nomor
                                                Rekening</p>
                                            <p
                                                style="font-size:17px;font-weight:900;color:#0f172a;margin:0;letter-spacing:1.5px;">
                                                {{ $selectedBank['no_rek'] }}</p>
                                        </div>
                                        <button class="copy-btn" id="copyBtn"
                                            onclick="copyRekening('{{ $selectedBank['no_rek'] }}')">
                                            <i class="fas fa-copy" style="font-size:10px;"></i> Salin
                                        </button>
                                    </div>
                                @else
                                    <div style="display:flex;align-items:center;gap:8px;padding:8px 0;">
                                        <i class="fas fa-exclamation-circle" style="color:#f59e0b;font-size:13px;"></i>
                                        <p style="font-size:11px;color:#94a3b8;margin:0;">Info rekening tidak ditemukan.
                                            Hubungi admin.</p>
                                    </div>
                                @endif

                                <div class="total-box">
                                    <span style="font-size:11px;color:#16a34a;font-weight:700;">Total Transfer</span>
                                    <span style="font-size:15px;font-weight:900;color:#16a34a;">Rp
                                        {{ number_format($order->total_fare, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Panduan singkat --}}
                        <div style="background:#f8fafc;border-radius:10px;padding:10px 12px;">
                            <p class="sec-label" style="margin-bottom:6px;">Cara pembayaran</p>
                            @foreach (['Buka aplikasi mobile banking atau ATM Anda', 'Transfer tepat nominal di atas ke rekening tersebut', 'Simpan bukti transfer (screenshot / struk)', 'Upload foto bukti di bawah ini'] as $n => $step)
                                <div
                                    style="display:flex;gap:8px;align-items:flex-start;{{ !$loop->last ? 'margin-bottom:6px;' : '' }}">
                                    <div
                                        style="width:18px;height:18px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                                        <span
                                            style="font-size:9px;font-weight:800;color:#475569;">{{ $n + 1 }}</span>
                                    </div>
                                    <p style="font-size:11px;color:#475569;margin:0;line-height:1.5;">{{ $step }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Form upload --}}
                        <form method="POST" action="{{ route('customer.payment.upload', $order->id) }}"
                            enctype="multipart/form-data" id="uploadForm"
                            style="display:flex;flex-direction:column;gap:10px;">
                            @csrf

                            <div>
                                <p class="sec-label">Upload bukti transfer</p>
                                <label class="upload-label" for="paymentProof" id="uploadLabel">
                                    <div
                                        style="width:40px;height:40px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-cloud-upload-alt" style="color:#94a3b8;font-size:18px;"></i>
                                    </div>
                                    <p style="font-size:12px;font-weight:700;color:#475569;margin:0;">Tap untuk pilih foto
                                    </p>
                                    <p style="font-size:10px;color:#94a3b8;margin:0;">JPG, PNG — maks. 5MB</p>
                                </label>
                                <input type="file" name="payment_proof" id="paymentProof" class="upload-input"
                                    accept="image/*" required onchange="previewFile(this)">
                                @error('payment_proof')
                                    <p style="font-size:10px;color:#ef4444;margin:4px 0 0;">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Preview --}}
                            <div id="previewWrap">
                                <img id="previewImg" src="" alt="Preview">
                                <button type="button" id="removePreview" onclick="removeFile()">
                                    <i class="fas fa-times" style="font-size:10px;"></i>
                                </button>
                            </div>

                            <button type="submit" class="btn-submit" id="submitBtn" disabled>
                                <i class="fas fa-upload" style="font-size:12px;"></i>
                                <span id="submitText">Pilih foto dulu</span>
                            </button>
                        </form>

                    </div>
                </div>

                {{-- ══════════════════════════════════════
             FORM E-WALLET
        ══════════════════════════════════════ --}}
            @elseif ($order->payment_method === 'e_wallet')
                <div class="pay-card">
                    <div style="padding:16px;display:flex;flex-direction:column;gap:14px;">

                        {{-- Info e-wallet --}}
                        <div>
                            <p class="sec-label">Bayar melalui</p>
                            <div class="bank-card" style="border-color:#fed7aa;background:#fff7ed;">
                                @if ($selectedEwallet)
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div
                                            style="width:44px;height:44px;border-radius:12px;background:{{ $selectedEwallet['bg'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <span
                                                style="font-size:10px;font-weight:800;color:{{ $selectedEwallet['color'] }};">{{ $selectedEwallet['name'] }}</span>
                                        </div>
                                        <div>
                                            <p style="font-size:13px;font-weight:800;color:#0f172a;margin:0;">
                                                {{ $selectedEwallet['name'] }}</p>
                                            <p style="font-size:10px;color:#64748b;margin:0;">Transfer ke akun terdaftar
                                            </p>
                                        </div>
                                        <div style="margin-left:auto;text-align:right;">
                                            <p style="font-size:15px;font-weight:900;color:#16a34a;margin:0;">Rp
                                                {{ number_format($order->total_fare, 0, ',', '.') }}</p>
                                            <p style="font-size:9px;color:#94a3b8;margin:0;">Total tagihan</p>
                                        </div>
                                    </div>
                                @else
                                    <p style="font-size:11px;color:#94a3b8;margin:0;">Info e-wallet tidak ditemukan.
                                        Hubungi admin.</p>
                                @endif
                            </div>
                        </div>

                        {{-- Panduan singkat --}}
                        <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:10px 12px;">
                            <p class="sec-label" style="margin-bottom:6px;">Cara pembayaran</p>
                            @foreach (['Buka aplikasi ' . ($selectedEwallet['name'] ?? 'e-wallet') . ' di ponsel Anda', 'Lakukan transfer sesuai nominal tagihan di atas', 'Screenshot halaman konfirmasi pembayaran', 'Upload screenshot di bawah ini'] as $n => $step)
                                <div
                                    style="display:flex;gap:8px;align-items:flex-start;{{ !$loop->last ? 'margin-bottom:6px;' : '' }}">
                                    <div
                                        style="width:18px;height:18px;border-radius:50%;background:#fed7aa;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                                        <span
                                            style="font-size:9px;font-weight:800;color:#92400e;">{{ $n + 1 }}</span>
                                    </div>
                                    <p style="font-size:11px;color:#92400e;margin:0;line-height:1.5;">{{ $step }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Form upload --}}
                        <form method="POST" action="{{ route('customer.payment.upload', $order->id) }}"
                            enctype="multipart/form-data" id="uploadForm"
                            style="display:flex;flex-direction:column;gap:10px;">
                            @csrf

                            <div>
                                <p class="sec-label">Upload screenshot bukti</p>
                                <label class="upload-label" for="paymentProof" id="uploadLabel">
                                    <div
                                        style="width:40px;height:40px;border-radius:50%;background:#fff7ed;border:1px solid #fed7aa;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-image" style="color:#f97316;font-size:18px;"></i>
                                    </div>
                                    <p style="font-size:12px;font-weight:700;color:#475569;margin:0;">Tap untuk pilih
                                        screenshot</p>
                                    <p style="font-size:10px;color:#94a3b8;margin:0;">JPG, PNG — maks. 5MB</p>
                                </label>
                                <input type="file" name="payment_proof" id="paymentProof" class="upload-input"
                                    accept="image/*" required onchange="previewFile(this)">
                                @error('payment_proof')
                                    <p style="font-size:10px;color:#ef4444;margin:4px 0 0;">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Preview --}}
                            <div id="previewWrap">
                                <img id="previewImg" src="" alt="Preview">
                                <button type="button" id="removePreview" onclick="removeFile()">
                                    <i class="fas fa-times" style="font-size:10px;"></i>
                                </button>
                            </div>

                            <button type="submit" class="btn-submit" id="submitBtn" disabled
                                style="background:#f97316;">
                                <i class="fas fa-upload" style="font-size:12px;"></i>
                                <span id="submitText">Pilih screenshot dulu</span>
                            </button>
                        </form>

                    </div>
                </div>

                {{-- ══════════════════════════════════════
             QRIS
        ══════════════════════════════════════ --}}
            @elseif ($order->payment_method === 'qris')
                <div class="pay-card">
                    <div style="padding:16px;display:flex;flex-direction:column;gap:14px;">

                        <div style="text-align:center;padding:8px 0;">
                            <div
                                style="width:56px;height:56px;border-radius:14px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                                <i class="fas fa-qrcode" style="font-size:28px;color:#334155;"></i>
                            </div>
                            <p style="font-size:13px;font-weight:800;color:#0f172a;margin:0;">Scan QRIS untuk membayar</p>
                            <p style="font-size:11px;color:#64748b;margin:5px 0 0;">
                                Total: <strong style="color:#16a34a;">Rp
                                    {{ number_format($order->total_fare, 0, ',', '.') }}</strong>
                            </p>
                        </div>

                        {{-- QR code area --}}
                        <div style="display:flex;justify-content:center;">
                            <div
                                style="border:2px solid #e2e8f0;border-radius:16px;padding:16px;background:white;display:inline-block;">

                                @php
                                    $qrisImage = \App\Models\Setting::get('qris_image');
                                @endphp

                                @if ($qrisImage)
                                    <img src="{{ asset('storage/' . $qrisImage) }}" alt="QRIS {{ $order->order_code }}"
                                        style="width:180px;height:auto;border-radius:8px;display:block;">
                                @else
                                    <div
                                        style="width:180px;height:180px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <div style="text-align:center;">
                                            <i class="fas fa-qrcode"
                                                style="font-size:60px;color:#cbd5e1;display:block;margin-bottom:6px;"></i>
                                            <p style="font-size:9px;color:#94a3b8;margin:0;">QR Code
                                                {{ $order->order_code }}</p>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                        {{-- Upload Bukti Pembayaran QRIS (sama dengan Transfer) --}}
                        @if ($order->payment_proof)
                            {{-- Sudah upload → tampil di waiting-box seperti Transfer --}}
                        @else
                            <form method="POST" action="{{ route('customer.payment.upload', $order->id) }}"
                                enctype="multipart/form-data" id="uploadForm"
                                style="display:flex;flex-direction:column;gap:10px;">
                                @csrf

                                <div>
                                    <p class="sec-label">Upload bukti pembayaran QRIS</p>
                                    <label class="upload-label" for="paymentProof" id="uploadLabel">
                                        <div
                                            style="width:40px;height:40px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;">
                                            <i class="fas fa-cloud-upload-alt" style="color:#94a3b8;font-size:18px;"></i>
                                        </div>
                                        <p style="font-size:12px;font-weight:700;color:#475569;margin:0;">Tap untuk pilih
                                            foto</p>
                                        <p style="font-size:10px;color:#94a3b8;margin:0;">JPG, PNG — maks. 3MB</p>
                                    </label>
                                    <input type="file" name="payment_proof" id="paymentProof" class="upload-input"
                                        accept="image/*" required onchange="previewFile(this)">
                                    @error('payment_proof')
                                        <p style="font-size:10px;color:#ef4444;margin:4px 0 0;">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Preview --}}
                                <div id="previewWrap">
                                    <img id="previewImg" src="" alt="Preview">
                                    <button type="button" id="removePreview" onclick="removeFile()">
                                        <i class="fas fa-times" style="font-size:10px;"></i>
                                    </button>
                                </div>

                                <button type="submit" class="btn-submit" id="submitBtn" disabled>
                                    <i class="fas fa-upload" style="font-size:12px;"></i>
                                    <span id="submitText">Pilih foto dulu</span>
                                </button>
                            </form>
                        @endif


                        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:10px 12px;">
                            <div style="display:flex;gap:8px;align-items:flex-start;">
                                <i class="fas fa-info-circle"
                                    style="color:#16a34a;font-size:12px;margin-top:1px;flex-shrink:0;"></i>
                                {{-- Ubah teks info di bawah --}}
                                <p style="font-size:10px;color:#15803d;margin:0;line-height:1.5;">
                                    Scan QR di atas lalu upload screenshot bukti pembayaran.
                                    Admin akan mengkonfirmasi dalam 1–5 menit.
                                </p>
                            </div>
                        </div>

                        {{-- Tombol cek status manual --}}
                        <a href="{{ route('customer.payment', $order) }}"
                            style="display:flex;align-items:center;justify-content:center;gap:7px;width:100%;padding:11px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0;color:#475569;font-size:12px;font-weight:700;text-decoration:none;">
                            <i class="fas fa-sync-alt" style="font-size:11px;"></i> Cek Status Pembayaran
                        </a>

                    </div>
                </div>

                {{-- ══════════════════════════════════════
             Metode tidak dikenal
        ══════════════════════════════════════ --}}
            @else
                <div class="pay-card">
                    <div style="padding:24px 16px;text-align:center;">
                        <p style="font-size:13px;color:#94a3b8;">Metode pembayaran tidak dikenali. Hubungi admin.</p>
                    </div>
                </div>
            @endif

        @endif
        {{-- /isPaid check --}}

    </div>
    {{-- /page-wrap --}}
@endsection

@push('scripts')
    {{-- ── Preview & upload UX ── --}}
    <script>
        function previewFile(input) {
            const file = input.files[0];
            if (!file) return;

            // Validasi ukuran file (maks 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maks 5MB.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('previewWrap').style.display = 'block';
                document.getElementById('uploadLabel').style.display = 'none';

                const btn = document.getElementById('submitBtn');
                btn.disabled = false;
                btn.style.opacity = '1';
                document.getElementById('submitText').textContent = 'Kirim Bukti Pembayaran';
            };
            reader.readAsDataURL(file);
        }

        function removeFile() {
            document.getElementById('paymentProof').value = '';
            document.getElementById('previewWrap').style.display = 'none';
            document.getElementById('uploadLabel').style.display = 'flex';

            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            document.getElementById('submitText').textContent = 'Pilih foto dulu';
        }

        // Loading state saat submit
        document.getElementById('uploadForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML =
                '<div style="width:16px;height:16px;border:2px solid rgba(255,255,255,.4);border-top-color:white;border-radius:50%;animation:spin 1s linear infinite;"></div> Mengunggah...';
        });
    </script>

    {{-- ── Salin nomor rekening ── --}}
    <script>
        function copyRekening(noRek) {
            navigator.clipboard.writeText(noRek).then(() => {
                const btn = document.getElementById('copyBtn');
                btn.classList.add('copied');
                btn.innerHTML = '<i class="fas fa-check" style="font-size:10px;"></i> Tersalin';
                setTimeout(() => {
                    btn.classList.remove('copied');
                    btn.innerHTML = '<i class="fas fa-copy" style="font-size:10px;"></i> Salin';
                }, 2000);
            }).catch(() => {
                // fallback untuk browser lama
                const el = document.createElement('textarea');
                el.value = noRek;
                document.body.appendChild(el);
                el.select();
                document.execCommand('copy');
                document.body.removeChild(el);
                alert('Nomor rekening disalin: ' + noRek);
            });
        }
    </script>

    @if ($order->isPaid())
        <style>
            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }
        </style>
        <div
            style="position:fixed;inset:0;background:white;z-index:9999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;">
            <div
                style="width:60px;height:60px;border:4px solid #bbf7d0;border-top-color:#16a34a;border-radius:50%;animation:spin 1s linear infinite;">
            </div>
            <p style="font-size:15px;font-weight:800;color:#16a34a;">Pembayaran Dikonfirmasi!</p>
            <p style="font-size:12px;color:#64748b;">Mengalihkan ke halaman pembayaran berhasil...</p>
        </div>
        <script>
            setTimeout(() => {
                window.location.href = '{{ route('customer.payment.success', $order->id) }}';
            }, 3000);
        </script>
    @endif

    {{-- ── Polling: cek status pembayaran otomatis ── --}}
    {{-- Aktif hanya jika bukti sudah diupload dan belum paid --}}
    @if (!$order->isPaid() && $order->payment_proof)
        <script>
            (function() {
                const CHECK_URL = '{{ route('customer.payment.check', $order->id) }}';
                const SUCCESS_URL = '{{ route('customer.payment.success', $order->id) }}';
                let attempts = 0;

                fetch(CHECK_URL, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                }).then(r => r.json()).then(data => {
                    if (data.paid) {
                        window.location.href = SUCCESS_URL;
                    }
                });

                const polling = setInterval(async () => {
                    try {
                        if (++attempts > 120) {
                            clearInterval(polling);
                            return;
                        }
                        const res = await fetch(CHECK_URL, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        if (data.paid) {
                            clearInterval(polling);
                            showToast();
                            setTimeout(() => {
                                window.location.href = SUCCESS_URL;
                            }, 3000);
                        }
                    } catch (e) {}
                }, 2000);

                function showToast() {
                    const t = document.createElement('div');
                    t.style.cssText =
                        `position:fixed;bottom:90px;left:50%;transform:translateX(-50%);background:#16a34a;color:white;padding:12px 24px;border-radius:40px;font-size:13px;font-weight:700;z-index:9999;box-shadow:0 4px 20px rgba(22,163,74,.4);display:flex;align-items:center;gap:8px;white-space:nowrap;`;
                    t.innerHTML = `<i class="fas fa-check-circle"></i> Pembayaran dikonfirmasi!`;
                    document.body.appendChild(t);
                }

                window.addEventListener('beforeunload', () => clearInterval(polling));
            })();
        </script>
    @endif
@endpush
