@extends('layouts.app')
@section('title', 'Buat Pesanan')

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
    <a href="{{ route('customer.order') }}" class="bnav-item active">
        <i class="fas fa-plus-circle text-xl"></i><span>Pesan</span>
    </a>
    <a href="{{ route('customer.tracking') }}" class="bnav-item">
        <i class="fas fa-map-marker-alt text-xl"></i><span>Tracking</span>
    </a>
    <a href="#" class="bnav-item">
        <i class="fas fa-user text-xl"></i><span>Profil</span>
    </a>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <style>
        /* ══════════════════════════════════════════════════════════════
                       BASE RESPONSIVE STYLES
                       ══════════════════════════════════════════════════════════════ */

        #map {
            height: 300px;
            width: 100%;
            border-radius: 16px;
            z-index: 1;
        }

        @media (min-width: 768px) {
            #map {
                height: 400px;
            }
        }

        @media (min-width: 1024px) {
            #map {
                height: 450px;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       LEAFLET CUSTOMIZATION
                       ══════════════════════════════════════════════════════════════ */

        .leaflet-routing-container {
            display: none !important;
        }

        .leaflet-control-attribution {
            font-size: 9px !important;
            background: rgba(255, 255, 255, 0.85) !important;
            border-radius: 6px !important;
        }

        .leaflet-control-zoom a {
            border-radius: 8px !important;
            font-weight: 700 !important;
        }

        /* ══════════════════════════════════════════════════════════════
                       MAP MODE BUTTONS
                       ══════════════════════════════════════════════════════════════ */

        .map-mode-buttons-wrapper {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .map-mode-btn {
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 2px solid #e2e8f0;
            background: white;
            color: #64748b;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        @media (max-width: 640px) {
            .map-mode-btn {
                padding: 0.4rem 0.8rem;
                font-size: 11px;
                flex: 1;
                min-width: 100px;
            }

            .map-mode-buttons-wrapper {
                gap: 0.5rem;
            }
        }

        .map-mode-btn.pickup-active {
            background: #16a34a;
            border-color: #16a34a;
            color: white;
        }

        .map-mode-btn.dest-active {
            background: #ef4444;
            border-color: #ef4444;
            color: white;
        }

        /* ══════════════════════════════════════════════════════════════
                       ADDRESS BOX
                       ══════════════════════════════════════════════════════════════ */

        .address-box {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            background: white;
            transition: border-color 0.2s;
            font-size: 14px;
            font-weight: 500;
            color: #1e293b;
            min-height: 48px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 640px) {
            .address-box {
                padding: 10px 12px;
                font-size: 13px;
                min-height: 44px;
            }
        }

        .address-box:hover {
            border-color: #16a34a;
        }

        .address-box.set {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .address-box .placeholder {
            color: #94a3b8;
            font-weight: 500;
        }

        /* ══════════════════════════════════════════════════════════════
                       SEARCH INPUT
                       ══════════════════════════════════════════════════════════════ */

        .search-wrapper {
            position: relative;
        }

        .search-input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            z-index: 2;
        }

        .form-input {
            width: 100%;
            padding: 10px 40px 10px 32px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        @media (max-width: 640px) {
            .form-input {
                padding: 8px 40px 8px 32px;
                font-size: 13px;
            }
        }

        .search-input-clear {
            position: absolute;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            background: #94a3b8;
            border: none;
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            font-size: 10px;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            line-height: 1;
            z-index: 3;
        }

        .search-input-clear.show {
            display: flex;
        }

        .search-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.14);
            z-index: 9999;
            max-height: 240px;
            overflow-y: auto;
            display: none;
        }

        .search-dropdown.show {
            display: block;
        }

        .search-dropdown-item {
            padding: 11px 14px;
            font-size: 13px;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        @media (max-width: 640px) {
            .search-dropdown-item {
                padding: 10px 12px;
                font-size: 12px;
            }
        }

        .search-dropdown-item:last-child {
            border-bottom: none;
        }

        .search-dropdown-item:hover {
            background: #f0fdf4;
        }

        .search-dropdown-item:hover .dd-name {
            color: #16a34a;
        }

        .search-dropdown-item .dd-icon {
            flex-shrink: 0;
            margin-top: 1px;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .search-dropdown-item .dd-text {
            flex: 1;
            min-width: 0;
        }

        .search-dropdown-item .dd-name {
            font-weight: 600;
            font-size: 13px;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-dropdown-item .dd-addr {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-dropdown-loading {
            padding: 16px;
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .spin {
            animation: spin 0.8s linear infinite;
            display: inline-block;
        }

        /* ══════════════════════════════════════════════════════════════
                       PRICE DISPLAY
                       ══════════════════════════════════════════════════════════════ */

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            padding: 4px 0;
        }

        @media (max-width: 640px) {
            .price-row {
                font-size: 13px;
                padding: 3px 0;
            }
        }

        .price-row .label {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
        }

        .price-row .value {
            font-weight: 700;
            color: white;
        }

        /* ══════════════════════════════════════════════════════════════
                       PAYMENT SECTION ANIMATIONS
                       ══════════════════════════════════════════════════════════════ */

        .sub-payment-section {
            display: none;
            margin-top: 12px;
            animation: fadeSlideDown 0.25s ease;
        }

        .sub-payment-section.show {
            display: block;
        }

        @keyframes fadeSlideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sub-payment-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        /* ══════════════════════════════════════════════════════════════
                       BANK GRID - RESPONSIVE
                       ══════════════════════════════════════════════════════════════ */

        .bank-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(90px, 1fr));
            gap: 8px;
        }

        @media (max-width: 640px) {
            .bank-grid {
                grid-template-columns: repeat(auto-fit, minmax(75px, 1fr));
                gap: 6px;
            }
        }

        @media (max-width: 480px) {
            .bank-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }
        }

        .bank-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
            background: white;
        }

        @media (max-width: 640px) {
            .bank-card {
                padding: 8px 6px;
                border-radius: 10px;
            }
        }

        .bank-card:hover {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .bank-card.selected {
            border: 2px solid #16a34a;
            background: #f0fdf4;
        }

        .bank-card .bank-logo {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
            color: white;
            letter-spacing: -0.5px;
        }

        @media (max-width: 640px) {
            .bank-card .bank-logo {
                width: 36px;
                height: 36px;
                font-size: 9px;
                border-radius: 8px;
            }
        }

        .bank-card .bank-name {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            text-align: center;
        }

        @media (max-width: 640px) {
            .bank-card .bank-name {
                font-size: 10px;
            }
        }

        .bank-card .bank-full {
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
        }

        @media (max-width: 640px) {
            .bank-card .bank-full {
                font-size: 8px;
                display: none;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       E-WALLET GRID - RESPONSIVE
                       ══════════════════════════════════════════════════════════════ */

        .ewallet-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(90px, 1fr));
            gap: 8px;
        }

        @media (max-width: 640px) {
            .ewallet-grid {
                grid-template-columns: repeat(auto-fit, minmax(75px, 1fr));
                gap: 6px;
            }
        }

        @media (max-width: 480px) {
            .ewallet-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }
        }

        .ewallet-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
            background: white;
        }

        @media (max-width: 640px) {
            .ewallet-card {
                padding: 8px 6px;
                border-radius: 10px;
            }
        }

        .ewallet-card:hover {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .ewallet-card.selected {
            border: 2px solid #16a34a;
            background: #f0fdf4;
        }

        .ewallet-card .ew-logo {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 640px) {
            .ewallet-card .ew-logo {
                width: 36px;
                height: 36px;
                border-radius: 8px;
            }
        }

        .ewallet-card .ew-name {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            text-align: center;
        }

        @media (max-width: 640px) {
            .ewallet-card .ew-name {
                font-size: 10px;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       PAYMENT OPTIONS RADIO
                       ══════════════════════════════════════════════════════════════ */

        .payment-options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
        }

        @media (max-width: 640px) {
            .payment-options-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
        }

        @media (max-width: 480px) {
            .payment-options-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }
        }

        .payment-option {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 3px;
            padding: 3px;
            border-radius: 11px;
            border: 2px solid #e2e8f0;
            background: white;
        }

        @media (max-width: 640px) {
            .payment-option {
                gap: 2px;
                padding: 2px;
            }
        }

        .payment-option-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @media (max-width: 640px) {
            .payment-option-icon {
                width: 32px;
                height: 32px;
                border-radius: 8px;
            }
        }

        .payment-option-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .payment-option-text p:first-child {
            font-weight: bold;
            font-size: 12px;
            color: #1e293b;
        }

        @media (max-width: 640px) {
            .payment-option-text p:first-child {
                font-size: 11px;
            }
        }

        .payment-option-text p:last-child {
            font-size: 10px;
            color: #94a3b8;
        }

        @media (max-width: 640px) {
            .payment-option-text p:last-child {
                font-size: 9px;
                display: none;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       GENERAL CARD STYLING
                       ══════════════════════════════════════════════════════════════ */

        .card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 640px) {
            .card {
                border-radius: 12px;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       FORM LABELS & INPUTS
                       ══════════════════════════════════════════════════════════════ */

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #1e293b;
            margin-bottom: 6px;
            display: block;
        }

        @media (max-width: 640px) {
            .form-label {
                font-size: 13px;
                margin-bottom: 5px;
            }
        }

        .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            background: white;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        @media (max-width: 640px) {
            .form-select {
                padding: 8px 10px;
                font-size: 13px;
            }
        }

        .form-select:focus {
            outline: none;
            border-color: #16a34a;
        }

        /* ══════════════════════════════════════════════════════════════
                       MAIN CONTAINER & SPACING
                       ══════════════════════════════════════════════════════════════ */

        .main-container {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 1rem;
        }

        @media (min-width: 640px) {
            .main-container {
                max-width: 640px;
                padding: 1.25rem;
            }
        }

        @media (min-width: 1024px) {
            .main-container {
                max-width: 1024px;
                padding: 1.5rem;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       SERVICE TYPE SELECTOR
                       ══════════════════════════════════════════════════════════════ */

        .service-type-box {
            padding: 1rem;
            text-align: center;
            border: 2px solid transparent;
            border-radius: 12px;
            transition: all 0.2s;
        }

        @media (max-width: 640px) {
            .service-type-box {
                padding: 0.875rem;
            }
        }

        .service-type-box .icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        @media (max-width: 640px) {
            .service-type-box .icon {
                font-size: 1.75rem;
            }
        }

        .service-type-box .label {
            font-weight: bold;
            font-size: 14px;
            color: #1e293b;
        }

        @media (max-width: 640px) {
            .submit-btn {
                padding: 0.875rem !important;
                margin-top: 0.75rem;
                border-radius: 14px !important;
                font-size: 14px;
                margin-bottom: 80px;
                /* ← TAMBAH INI, agar tidak tertutup bottom nav */
            }
        }

        .service-type-box .desc {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 0.25rem;
        }

        /* ══════════════════════════════════════════════════════════════
                       BUTTON STYLING
                       ══════════════════════════════════════════════════════════════ */

        .btn-primary {
            background: #16a34a;
            color: white;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
            padding: 0.5rem 1rem;
            white-space: nowrap;
        }

        @media (max-width: 640px) {
            .btn-primary {
                padding: 0.4rem 0.8rem;
                font-size: 12px;
            }
        }

        .btn-primary:hover:not(:disabled) {
            background: #15803d;
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* ══════════════════════════════════════════════════════════════
                       BANNER & ALERT
                       ══════════════════════════════════════════════════════════════ */

        .distance-banner {
            border-radius: 12px;
            padding: 12px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        @media (max-width: 640px) {
            .distance-banner {
                padding: 10px;
                font-size: 12px;
            }
        }

        .error-banner {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 1rem;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .error-banner {
                padding: 0.875rem;
                font-size: 13px;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       HEADER RESPONSIVE
                       ══════════════════════════════════════════════════════════════ */

        .page-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 640px) {
            .page-header {
                gap: 10px;
                margin-bottom: 1rem;
            }
        }

        .page-header h1 {
            font-size: 1.125rem;
            font-weight: 900;
            color: #1e293b;
        }

        @media (max-width: 640px) {
            .page-header h1 {
                font-size: 1rem;
            }
        }

        .page-header p {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
        }

        @media (max-width: 640px) {
            .page-header p {
                font-size: 11px;
            }
        }

        .back-btn {
            width: 36px;
            height: 36px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        @media (max-width: 640px) {
            .back-btn {
                width: 32px;
                height: 32px;
                border-radius: 8px;
            }
        }

        .back-btn:hover {
            background: #f1f5f9;
        }

        /* ══════════════════════════════════════════════════════════════
                       SUBMIT BUTTON
                       ══════════════════════════════════════════════════════════════ */

        .submit-btn {
            width: 100%;
            font-weight: 900;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            margin-top: 1rem;
        }

        @media (max-width: 640px) {
            .submit-btn {
                padding: 0.875rem !important;
                margin-top: 0.75rem;
                border-radius: 14px !important;
                font-size: 14px;
            }
        }

        @media (min-width: 641px) {
            .submit-btn {
                padding: 1rem !important;
                border-radius: 1.5rem !important;
                font-size: 16px;
            }
        }

        /* ══════════════════════════════════════════════════════════════
                       VOUCHER SECTION
                       ══════════════════════════════════════════════════════════════ */

        .voucher-input-group {
            display: flex;
            gap: 8px;
        }

        @media (max-width: 640px) {
            .voucher-input-group {
                gap: 6px;
                flex-wrap: wrap;
            }
        }

        .voucher-input-group input {
            flex: 1;
            min-width: 150px;
        }

        @media (max-width: 640px) {
            .voucher-input-group input {
                min-width: 100px;
            }
        }

        .voucher-msg {
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .voucher-msg {
                padding: 8px 10px;
                font-size: 12px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="main-container">
        <div class="space-y-5">

            {{-- HEADER --}}
            <div class="page-header">
                <a href="{{ route('customer.dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left text-slate-600 text-sm"></i>
                </a>
                <div>
                    <h1>Buat Pesanan</h1>
                    <p>Tentukan lokasi di peta atau cari alamat</p>
                </div>
            </div>

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="error-banner flex items-start gap-2">
                    <i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i>
                    <div>
                        @foreach ($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- SERVICE SELECTOR --}}
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-2">
                @foreach ([['kirim_barang', '📦', 'Kirim Barang', 'Dokumen, paket'], ['antar_orang', '🛵', 'Antar Orang', 'Motor & Mobil']] as [$val, $icon, $label, $desc])
                    <label class="cursor-pointer">
                        <input type="radio" name="service_type_sel" value="{{ $val }}"
                            class="sr-only service-type-radio" {{ $serviceType === $val ? 'checked' : '' }}>
                        <div
                            class="service-type-box card border-2 transition-all
                            {{ $serviceType === $val ? 'border-green-500 bg-green-50' : 'border-transparent' }}
                            hover:border-green-300">
                            <div class="icon">{{ $icon }}</div>
                            <p class="label">{{ $label }}</p>
                            <p class="desc">{{ $desc }}</p>
                        </div>
                    </label>
                @endforeach
            </div>

            <form method="POST" action="{{ route('customer.order.store') }}" id="orderForm">
                @csrf
                <input type="hidden" name="service_type" id="service_type_hidden" value="{{ $serviceType }}">
                <input type="hidden" name="pickup_lat" id="pickup_lat" value="">
                <input type="hidden" name="pickup_lng" id="pickup_lng" value="">
                <input type="hidden" name="destination_lat" id="destination_lat" value="">
                <input type="hidden" name="destination_lng" id="destination_lng" value="">
                <input type="hidden" name="pickup_address" id="pickup_address_val" value="{{ old('pickup_address') }}">
                <input type="hidden" name="destination_address" id="destination_address_val"
                    value="{{ old('destination_address') }}">
                <input type="hidden" name="distance_km" id="distance_km" value="{{ old('distance_km', '1') }}">
                <input type="hidden" name="voucher_code" id="voucher_id_input" value="">
                <input type="hidden" name="diskon" id="diskon_input" value="0">

                {{-- MAP SECTION --}}
                <div class="card p-4 sm:p-5 space-y-4">
                    <h2 class="font-black text-slate-800 flex items-center gap-2 flex-wrap">
                        🗺️ Pilih Lokasi
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full"
                            style="background:#dcfce7;color:#166534;">OpenStreetMap · Gratis</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        {{-- Pickup Search --}}
                        <div class="search-wrapper">
                            <label class="form-label">🟢 Titik Jemput</label>
                            <div class="search-input-group">
                                <span class="search-input-icon">
                                    <i class="fas fa-circle text-green-500" style="font-size:9px"></i>
                                </span>
                                <input type="text" id="searchPickup" placeholder="Ketik nama tempat atau jalan..."
                                    autocomplete="off" class="form-input"
                                    style="padding-left:32px; padding-right:72px; border-color:#16a34a;">
                                <button type="button" id="clearPickup" class="search-input-clear"
                                    onclick="clearSearch('pickup')">✕</button>
                                <button type="button" onclick="triggerSearch('pickup')"
                                    class="absolute right-3 top-2.5 text-xs font-bold px-2 py-1 rounded-lg transition btn-primary"
                                    style="font-size:11px;">Cari</button>
                            </div>
                            <div id="dropdownPickup" class="search-dropdown"></div>
                        </div>

                        {{-- Dest Search --}}
                        <div class="search-wrapper">
                            <label class="form-label">🔴 Titik Tujuan</label>
                            <div class="search-input-group">
                                <span class="search-input-icon">
                                    <i class="fas fa-map-marker-alt text-red-500" style="font-size:11px"></i>
                                </span>
                                <input type="text" id="searchDest" placeholder="Ketik nama tempat atau jalan..."
                                    autocomplete="off" class="form-input"
                                    style="padding-left:32px; padding-right:72px; border-color:#ef4444;">
                                <button type="button" id="clearDest" class="search-input-clear"
                                    onclick="clearSearch('dest')">✕</button>
                                <button type="button" onclick="triggerSearch('dest')"
                                    class="absolute right-3 top-2.5 text-xs font-bold px-2 py-1 rounded-lg transition"
                                    style="background:#ef4444;color:white;font-size:11px;border:none;cursor:pointer;">Cari</button>
                            </div>
                            <div id="dropdownDest" class="search-dropdown"></div>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 font-medium -mt-1">
                        <i class="fas fa-lightbulb text-yellow-400 mr-1"></i>
                        Ketik minimal 3 huruf → saran muncul otomatis. Atau klik langsung di peta.
                    </p>

                    {{-- Map Mode Buttons --}}
                    <div class="map-mode-buttons-wrapper">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Mode Klik:</span>
                        <button type="button" id="btnPickup" onclick="setMapMode('pickup')"
                            class="map-mode-btn pickup-active">
                            <span class="w-3 h-3 rounded-full inline-block"
                                style="background:#22c55e;border:2px solid white;box-shadow:0 0 0 2px #16a34a"></span>
                            Jemput
                        </button>
                        <button type="button" id="btnDest" onclick="setMapMode('dest')" class="map-mode-btn">
                            <span class="w-3 h-3 rounded-full inline-block"
                                style="background:#ef4444;border:2px solid white;box-shadow:0 0 0 2px #dc2626"></span>
                            Tujuan
                        </button>
                        <button type="button" onclick="locateMe()" class="map-mode-btn ml-auto">
                            <i class="fas fa-location-arrow text-blue-500"></i>
                            <span class="hidden sm:inline">Lokasi</span>
                        </button>
                    </div>

                    <div id="map" class="shadow-md"></div>

                    {{-- Selected Addresses --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <p class="form-label mb-1">Titik Jemput</p>
                            <div id="pickupAddressBox" class="address-box">
                                <span class="w-3 h-3 rounded-full flex-shrink-0" style="background:#16a34a"></span>
                                <span class="placeholder" id="pickupAddressText">Belum dipilih – klik peta atau
                                    cari</span>
                            </div>
                        </div>
                        <div>
                            <p class="form-label mb-1">Titik Tujuan</p>
                            <div id="destAddressBox" class="address-box">
                                <span class="w-3 h-3 rounded-full flex-shrink-0" style="background:#ef4444"></span>
                                <span class="placeholder" id="destAddressText">Belum dipilih – klik peta atau cari</span>
                            </div>
                        </div>
                    </div>

                    <div id="distanceBanner" class="hidden distance-banner">
                        <i class="fas fa-route flex-shrink-0"></i>
                        <span id="distanceText">–</span>
                    </div>
                </div>

                {{-- DETAIL BARANG --}}
                <div class="card p-4 sm:p-5 space-y-4 mt-4" id="detailBarangSection"
                    style="{{ $serviceType !== 'kirim_barang' ? 'display:none' : '' }}">
                    <h2 class="font-black text-slate-800 flex items-center gap-2">📦 Detail Barang</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label">Jenis Barang</label>
                            <select name="item_type" class="form-select">
                                <option value="">-- Pilih --</option>
                                @foreach (['dokumen' => '📄 Dokumen', 'elektronik' => '📱 Elektronik', 'makanan' => '🍱 Makanan', 'pakaian' => '👕 Pakaian', 'obat' => '💊 Obat-obatan', 'lainnya' => '📦 Lainnya'] as $v => $l)
                                    <option value="{{ $v }}" {{ old('item_type') === $v ? 'selected' : '' }}>
                                        {{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Berat (kg)</label>
                            <input type="number" name="item_weight" value="{{ old('item_weight') }}" step="0.1"
                                min="0.1" max="100" class="form-input" placeholder="0.5">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Catatan untuk Mitra</label>
                        <textarea name="notes" rows="2" class="form-input resize-none"
                            placeholder="Cth: Barang fragile, tolong hati-hati">{{ old('notes') }}</textarea>
                    </div>
                </div>

                {{-- DETAIL ANTAR --}}
                <div class="card p-4 sm:p-5 mt-4" id="detailAntarSection" ...>
                    <h2 class="font-black text-slate-800 mb-4 flex items-center gap-2">🛵 Detail Perjalanan</h2>
                    <label class="form-label">Jumlah Penumpang</label>
                    <select name="passengers" id="passengersSelect" class="form-select">
                        <option value="1">1 Orang</option>
                        <option value="2">2 Orang</option>
                        <option value="3">3 Orang</option>
                    </select>
                    <p class="text-xs text-slate-400 mt-1.5" id="passengerNote">
                        <i class="fas fa-info-circle text-blue-400 mr-1"></i>
                        Motor maksimal 1 penumpang, mobil sesuai kapasitas.
                    </p>
     
                    {{-- ✅ Catatan untuk antar orang --}}
                    <div class="mt-3">
                        <label class="form-label">Catatan untuk Mitra</label>
                        <textarea name="notes" rows="2" class="form-input resize-none"
                            placeholder="Cth: Tolong jemput di depan gerbang, pakai helm ekstra">{{ old('notes') }}</textarea>
                    </div>
                </div>
                </div>

                {{-- KENDARAAN & PEMBAYARAN --}}
                <div class="card p-4 sm:p-5 space-y-4 mt-4">
                    <h2 class="font-black text-slate-800">⚙️ Kendaraan & Pembayaran</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label">Kendaraan</label>
                            <select name="vehicle_type" id="vehicle_type" class="form-select"
                                onchange="updateEstimate(); updatePassengerOptions();">
                                <option value="motor">🏍️ Motor – Rp 2.500/km</option>
                                <option value="mobil">🚗 Mobil – Rp 4.000/km</option>
                            </select>
                        </div>

                    
                        {{-- METODE PEMBAYARAN --}}
                        <div>
                            <label class="form-label">Metode Pembayaran</label>
                            <input type="hidden" name="payment_method" id="payment_method_input" value="cash">
                            <input type="hidden" name="bank_selected" id="bank_selected_input" value="">
                            <input type="hidden" name="ewallet_selected" id="ewallet_selected_input" value="">

                            <div class="payment-options-grid mt-1">
                                @foreach ([['cash', '💵', 'Tunai', 'Bayar langsung', '#dcfce7'], ['transfer', '🏦', 'Transfer', 'Via bank', '#eff6ff'], ['qris', '📱', 'QRIS', 'Scan & bayar', '#fdf4ff'], ['e_wallet', '💳', 'E-Wallet', 'GoPay, OVO', '#fff7ed']] as [$val, $emoji, $label, $sub, $bg])
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method_radio" value="{{ $val }}"
                                            class="sr-only payment-radio" {{ $val === 'cash' ? 'checked' : '' }}>
                                        <div
                                            class="payment-option border-2 transition-all
                                            {{ $val === 'cash' ? 'border-green-500 bg-green-50' : 'border-slate-200 bg-white' }}">
                                            <div class="payment-option-icon" style="background:{{ $bg }};">
                                                <span style="font-size:18px">{{ $emoji }}</span>
                                            </div>
                                            <div class="payment-option-text">
                                                <p>{{ $label }}</p>
                                                <p>{{ $sub }}</p>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            {{-- TRANSFER: Pilih Bank --}}
                            <div id="bankSection" class="sub-payment-section">
                                <p class="sub-payment-label mt-3">🏦 Pilih Bank Tujuan</p>
                                <div class="bank-grid">
                                    @foreach ([['bni', '#f97316', 'BNI', 'Bank Negara Indonesia'], ['bri', '#2563eb', 'BRI', 'Bank Rakyat Indonesia'], ['mandiri', '#ca8a04', 'Mandiri', 'Bank Mandiri'], ['bca', '#0ea5e9', 'BCA', 'Bank Central Asia'], ['bsi', '#10b981', 'BSI', 'Bank Syariah Indonesia'], ['seabank', '#6366f1', 'SeaBank', 'Sea Bank Indonesia'], ['btn', '#dc2626', 'BTN', 'Bank Tabungan Negara'], ['cimb', '#b91c1c', 'CIMB', 'CIMB Niaga']] as [$code, $color, $short, $full])
                                        <div class="bank-card" data-bank="{{ $code }}"
                                            onclick="selectBank('{{ $code }}','{{ $short }}')">
                                            <div class="bank-logo" style="background:{{ $color }}">
                                                {{ $short }}</div>
                                            <p class="bank-name">{{ $short }}</p>
                                            <p class="bank-full">{{ $full }}</p>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2">
                                    <i class="fas fa-info-circle text-blue-400 mr-1"></i>
                                    Pilih bank tujuan transfer pembayaran.
                                </p>
                            </div>

                            {{-- E-WALLET: Pilih Dompet --}}
                            <div id="ewalletSection" class="sub-payment-section">
                                <p class="sub-payment-label mt-3">💳 Pilih E-Wallet</p>
                                <div class="ewallet-grid">
                                    @foreach ([['gopay', '#00AED6', 'GoPay', '#e0f7ff'], ['ovo', '#4c3494', 'OVO', '#ede9fe'], ['dana', '#1185e0', 'DANA', '#dbeafe'], ['shopeepay', '#ef4444', 'ShopeePay', '#fee2e2'], ['linkaja', '#e8282b', 'LinkAja', '#fee2e2'], ['astrapay', '#0d4f9e', 'AstraPay', '#dbeafe']] as [$code, $color, $name, $bg])
                                        <div class="ewallet-card" data-ew="{{ $code }}"
                                            onclick="selectEwallet('{{ $code }}','{{ $name }}')">
                                            <div class="ew-logo" style="background:{{ $bg }}">
                                                <span
                                                    style="font-size:11px;font-weight:800;color:{{ $color }}">{{ $name }}</span>
                                            </div>
                                            <p class="ew-name">{{ $name }}</p>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2">
                                    <i class="fas fa-info-circle text-blue-400 mr-1"></i>
                                    Pembayaran diarahkan ke aplikasi e-wallet yang dipilih.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- VOUCHER --}}
                <div class="card p-4 sm:p-5 space-y-3 mt-4">
                    <h2 class="font-black text-slate-800 flex items-center gap-2">🎟️ Kode Promo</h2>
                    <div class="voucher-input-group">
                        <input type="text" id="kode_voucher" placeholder="Masukkan kode voucher..."
                            class="form-input uppercase" oninput="this.value = this.value.toUpperCase()">
                        <button type="button" id="btnVoucher" onclick="cekVoucher()" class="btn-primary">
                            Gunakan
                        </button>
                    </div>
                    <div id="msg_voucher" class="hidden voucher-msg"></div>
                </div>

                {{-- ESTIMASI HARGA --}}
                <div class="card p-4 sm:p-5 mt-4 text-white" style="background:linear-gradient(135deg,#15803d,#16a34a)">
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                        <h3 class="font-black text-lg">💰 Estimasi Harga</h3>
                        <button type="button" onclick="updateEstimate()"
                            class="text-xs font-bold px-3 py-1.5 rounded-lg transition"
                            style="background:rgba(255,255,255,0.2)">
                            <i class="fas fa-sync-alt mr-1"></i> <span class="hidden sm:inline">Hitung Ulang</span>
                        </button>
                    </div>
                    <div class="space-y-2">
                        <div class="price-row">
                            <span class="label">Jarak Tempuh</span>
                            <span class="value" id="estJarak">– km</span>
                        </div>
                        <div class="price-row">
                            <span class="label">Ongkos Kirim</span>
                            <span class="value" id="estOngkir">–</span>
                        </div>
                        <div class="price-row">
                            <span class="label">Biaya Layanan</span>
                            <span class="value" id="estLayanan">Rp 2.000</span>
                        </div>

                        <div class="price-row" id="barisDiskon" style="display:none">
                            <span class="label">🎟️ Diskon Voucher</span>
                            <span class="value" id="estDiskon" style="color:#86efac">-Rp 0</span>
                        </div>

                        <div style="border-top:1px solid rgba(255,255,255,0.25);margin-top:8px;padding-top:8px"
                            class="price-row">
                            <span style="font-weight:800;font-size:15px;color:white">Total Estimasi</span>
                            <span style="font-weight:900;font-size:22px;color:white" id="estTotal">–</span>
                        </div>
                    </div>
                </div>

                {{-- SUBMIT --}}
                <button type="submit" id="submitBtn"
                    class="submit-btn py-3 sm:py-4 rounded-xl sm:rounded-2xl mb-20 sm:mb-0"
                    style="background:#16a34a;color:white;opacity:0.5;cursor:not-allowed" disabled>
                    <i class="fas fa-rocket"></i>
                    <span id="submitText">Pilih titik jemput & tujuan terlebih dahulu</span>
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.min.js"></script>

    <script>
        // ── State ─────────────────────────────────────────────────────────────
        let map, routingControl;
        let pickupMarker = null,
            destMarker = null;
        let mapMode = 'pickup';
        let pickupLatLng = null,
            destLatLng = null;
        let timerPickup = null,
            timerDest = null;

        // ── Icons ─────────────────────────────────────────────────────────────
        const pickupIcon = L.divIcon({
            html: `<div style="width:36px;height:36px;border-radius:50% 50% 50% 0;
                background:#16a34a;border:3px solid white;
                box-shadow:0 3px 12px rgba(0,0,0,0.35);
                transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;">
                <span style="transform:rotate(45deg);font-size:15px">📦</span></div>`,
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -40]
        });

        const destIcon = L.divIcon({
            html: `<div style="width:36px;height:36px;border-radius:50% 50% 50% 0;
                background:#ef4444;border:3px solid white;
                box-shadow:0 3px 12px rgba(0,0,0,0.35);
                transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;">
                <span style="transform:rotate(45deg);font-size:15px">📍</span></div>`,
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -40]
        });

        // ── Init Map ──────────────────────────────────────────────────────────
        function initMap() {
            map = L.map('map', {
                zoomControl: true
            }).setView([-7.7956, 110.3695], 13);
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 20,
            }).addTo(map);

            map.on('click', function(e) {
                if (mapMode === 'pickup') setPickupPoint(e.latlng, null);
                else setDestPoint(e.latlng, null);
            });
            map.getContainer().style.cursor = 'crosshair';
        }

        // ── Set Mode ──────────────────────────────────────────────────────────
        function setMapMode(mode) {
            mapMode = mode;
            document.getElementById('btnPickup').className = mode === 'pickup' ? 'map-mode-btn pickup-active' :
                'map-mode-btn';
            document.getElementById('btnDest').className = mode === 'dest' ? 'map-mode-btn dest-active' : 'map-mode-btn';
        }

        // ── Set Pickup Point ──────────────────────────────────────────────────
        function setPickupPoint(latlng, addressStr) {
            pickupLatLng = latlng;
            if (pickupMarker) map.removeLayer(pickupMarker);
            pickupMarker = L.marker(latlng, {
                    icon: pickupIcon,
                    draggable: true
                })
                .addTo(map).bindPopup('<b style="color:#16a34a">📦 Titik Jemput</b>').openPopup();
            pickupMarker.on('dragend', function(e) {
                pickupLatLng = e.target.getLatLng();
                reverseGeocode(pickupLatLng, 'pickup');
                drawRoute();
            });
            if (addressStr) setPickupAddress(addressStr, latlng);
            else reverseGeocode(latlng, 'pickup');
            if (!destLatLng) setTimeout(() => setMapMode('dest'), 300);
            drawRoute();
            checkReady();
        }

        // ── Set Dest Point ────────────────────────────────────────────────────
        function setDestPoint(latlng, addressStr) {
            destLatLng = latlng;
            if (destMarker) map.removeLayer(destMarker);
            destMarker = L.marker(latlng, {
                    icon: destIcon,
                    draggable: true
                })
                .addTo(map).bindPopup('<b style="color:#ef4444">📍 Titik Tujuan</b>').openPopup();
            destMarker.on('dragend', function(e) {
                destLatLng = e.target.getLatLng();
                reverseGeocode(destLatLng, 'dest');
                drawRoute();
            });
            if (addressStr) setDestAddress(addressStr, latlng);
            else reverseGeocode(latlng, 'dest');
            drawRoute();
            checkReady();
        }

        // ── Reverse Geocode ───────────────────────────────────────────────────
        function reverseGeocode(latlng, type) {
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${latlng.lat}&lon=${latlng.lng}&format=json&addressdetails=1`, {
                    headers: {
                        'User-Agent': 'KirimCepat/1.0',
                        'Accept-Language': 'id'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    const addr = data.display_name || `${latlng.lat.toFixed(5)}, ${latlng.lng.toFixed(5)}`;
                    if (type === 'pickup') setPickupAddress(addr, latlng);
                    else setDestAddress(addr, latlng);
                })
                .catch(() => {
                    const addr = `${latlng.lat.toFixed(5)}, ${latlng.lng.toFixed(5)}`;
                    if (type === 'pickup') setPickupAddress(addr, latlng);
                    else setDestAddress(addr, latlng);
                });
        }

        // ── Set Address Display ───────────────────────────────────────────────
        function setPickupAddress(addr, latlng) {
            const shortAddr = addr.split(',').slice(0, 3).join(',');
            document.getElementById('pickupAddressText').textContent = addr;
            document.getElementById('pickupAddressText').className = '';
            document.getElementById('pickupAddressBox').classList.add('set');
            document.getElementById('pickup_address_val').value = addr;
            document.getElementById('pickup_lat').value = latlng.lat;
            document.getElementById('pickup_lng').value = latlng.lng;
            document.getElementById('searchPickup').value = shortAddr;
            document.getElementById('clearPickup').classList.add('show');
            closeDropdown('pickup');
            checkReady();
        }

        function setDestAddress(addr, latlng) {
            const shortAddr = addr.split(',').slice(0, 3).join(',');
            document.getElementById('destAddressText').textContent = addr;
            document.getElementById('destAddressText').className = '';
            document.getElementById('destAddressBox').classList.add('set');
            document.getElementById('destination_address_val').value = addr;
            document.getElementById('destination_lat').value = latlng.lat;
            document.getElementById('destination_lng').value = latlng.lng;
            document.getElementById('searchDest').value = shortAddr;
            document.getElementById('clearDest').classList.add('show');
            closeDropdown('dest');
            checkReady();
        }

        // ── Draw Route ────────────────────────────────────────────────────────
        function drawRoute() {
            if (!pickupLatLng || !destLatLng) return;
            if (routingControl) map.removeControl(routingControl);
            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(pickupLatLng.lat, pickupLatLng.lng),
                    L.latLng(destLatLng.lat, destLatLng.lng),
                ],
                routeWhileDragging: false,
                addWaypoints: false,
                draggableWaypoints: false,
                fitSelectedRoutes: true,
                show: false,
                lineOptions: {
                    styles: [{
                            color: '#16a34a',
                            weight: 5,
                            opacity: 0.85
                        },
                        {
                            color: '#86efac',
                            weight: 3,
                            opacity: 0.5,
                            dashArray: '8,4'
                        },
                    ]
                },
                createMarker: () => null,
            }).addTo(map);

            routingControl.on('routesfound', function(e) {
                const route = e.routes[0];
                const distKm = (route.summary.totalDistance / 1000).toFixed(1);
                document.getElementById('distance_km').value = distKm;
                document.getElementById('distanceBanner').classList.remove('hidden');
                document.getElementById('distanceText').textContent =
                    `Jarak: ${distKm} km · Estimasi waktu: ${Math.ceil(route.summary.totalTime / 60)} menit`;
                updateEstimate();
            });

            routingControl.on('routingerror', function() {
                const dist = map.distance(pickupLatLng, destLatLng);
                const distKm = (dist / 1000).toFixed(1);
                document.getElementById('distance_km').value = distKm;
                document.getElementById('distanceBanner').classList.remove('hidden');
                document.getElementById('distanceText').textContent = `Jarak estimasi: ${distKm} km (garis lurus)`;
                updateEstimate();
            });
        }

        // ── Search ────────────────────────────────────────────────────────────
        function doSearch(type) {
            const inputId = type === 'pickup' ? 'searchPickup' : 'searchDest';
            const dropdownId = type === 'pickup' ? 'dropdownPickup' : 'dropdownDest';
            const query = document.getElementById(inputId).value.trim();
            const dropdown = document.getElementById(dropdownId);
            const color = type === 'pickup' ? '#16a34a' : '#ef4444';
            const iconBg = type === 'pickup' ? '#dcfce7' : '#fee2e2';

            if (query.length < 3) {
                closeDropdown(type);
                return;
            }

            dropdown.innerHTML =
                `<div class="search-dropdown-loading"><span class="spin">⟳</span> Mencari "<strong>${query}</strong>"...</div>`;
            dropdown.classList.add('show');

            fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(query)}&format=json&limit=6&addressdetails=1&countrycodes=id`, {
                    headers: {
                        'User-Agent': 'KirimCepat/1.0',
                        'Accept-Language': 'id'
                    }
                })
                .then(r => r.json())
                .then(results => {
                    if (!results.length) {
                        dropdown.innerHTML =
                            `<div class="search-dropdown-loading" style="color:#94a3b8"><i class="fas fa-search-minus"></i> Alamat tidak ditemukan</div>`;
                        return;
                    }
                    dropdown.innerHTML = '';
                    results.forEach(r => {
                        const nameParts = r.display_name.split(', ');
                        const placeName = nameParts.slice(0, 2).join(', ');
                        const placeAddr = nameParts.slice(2, 5).join(', ');
                        const item = document.createElement('div');
                        item.className = 'search-dropdown-item';
                        item.innerHTML = `
                        <div class="dd-icon" style="background:${iconBg}">
                            <i class="fas fa-map-marker-alt" style="color:${color};font-size:12px"></i>
                        </div>
                        <div class="dd-text">
                            <div class="dd-name">${placeName}</div>
                            <div class="dd-addr">${placeAddr || r.display_name}</div>
                        </div>`;
                        item.addEventListener('mousedown', function(e) {
                            e.preventDefault();
                            const latlng = L.latLng(parseFloat(r.lat), parseFloat(r.lon));
                            if (type === 'pickup') {
                                setPickupPoint(latlng, r.display_name);
                                map.setView(latlng, 16);
                            } else {
                                setDestPoint(latlng, r.display_name);
                                map.setView(latlng, 16);
                            }
                        });
                        dropdown.appendChild(item);
                    });
                })
                .catch(() => {
                    dropdown.innerHTML =
                        `<div class="search-dropdown-loading" style="color:#ef4444"><i class="fas fa-exclamation-triangle"></i> Gagal terhubung. Coba lagi.</div>`;
                });
        }

        function triggerSearch(type) {
            if (type === 'pickup') {
                clearTimeout(timerPickup);
                doSearch('pickup');
            } else {
                clearTimeout(timerDest);
                doSearch('dest');
            }
        }

        function clearSearch(type) {
            document.getElementById(type === 'pickup' ? 'searchPickup' : 'searchDest').value = '';
            document.getElementById(type === 'pickup' ? 'clearPickup' : 'clearDest').classList.remove('show');
            closeDropdown(type);
            document.getElementById(type === 'pickup' ? 'searchPickup' : 'searchDest').focus();
        }

        function closeDropdown(type) {
            document.getElementById(type === 'pickup' ? 'dropdownPickup' : 'dropdownDest').classList.remove('show');
        }

        function bindSearchInput(inputId, type) {
            const input = document.getElementById(inputId);
            const clearBtn = document.getElementById(type === 'pickup' ? 'clearPickup' : 'clearDest');
            input.addEventListener('input', function() {
                clearBtn.classList.toggle('show', this.value.length > 0);
                if (type === 'pickup') {
                    clearTimeout(timerPickup);
                    timerPickup = setTimeout(() => doSearch('pickup'), 450);
                } else {
                    clearTimeout(timerDest);
                    timerDest = setTimeout(() => doSearch('dest'), 450);
                }
            });
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    triggerSearch(type);
                }
                if (e.key === 'Escape') closeDropdown(type);
            });
            input.addEventListener('blur', () => setTimeout(() => closeDropdown(type), 200));
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#' + inputId) &&
                    !e.target.closest('#dropdown' + (type === 'pickup' ? 'Pickup' : 'Dest')))
                    closeDropdown(type);
            });
        }

        // ── Locate Me ─────────────────────────────────────────────────────────
        function locateMe() {
            if (!navigator.geolocation) {
                alert('Browser tidak mendukung GPS');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                pos => {
                    const latlng = L.latLng(pos.coords.latitude, pos.coords.longitude);
                    map.setView(latlng, 16);
                    setPickupPoint(latlng, null);
                    setMapMode('dest');
                },
                () => alert('Tidak dapat mengakses lokasi. Pastikan izin GPS diaktifkan.')
            );
        }

        // ── Update Estimate ───────────────────────────────────────────────────
        function updateEstimate() {
            const vehicle = document.getElementById('vehicle_type').value;
            const distance = parseFloat(document.getElementById('distance_km').value) || 0;
            if (distance <= 0) return;

            const ratePerKm = vehicle === 'motor' ? 2500 : 4000;
            const ongkir = Math.round(distance * ratePerKm);
            const layanan = 2000;
            const diskon = voucherAktif ? voucherAktif.diskon : 0;
            const total = ongkir + layanan - diskon;

            const fmt = n => 'Rp ' + n.toLocaleString('id-ID');

            document.getElementById('estJarak').textContent = distance + ' km';
            document.getElementById('estOngkir').textContent = fmt(ongkir);
            document.getElementById('estLayanan').textContent = fmt(layanan);
            document.getElementById('estTotal').textContent = fmt(total);

            if (voucherAktif) {
                document.getElementById('estDiskon').textContent = '-' + fmt(diskon);
                document.getElementById('barisDiskon').style.display = 'flex';
            }
        }

        // ── Check Ready ───────────────────────────────────────────────────────
        function checkReady() {
            const btn = document.getElementById('submitBtn');
            const text = document.getElementById('submitText');
            if (pickupLatLng && destLatLng) {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
                text.textContent = 'Buat Pesanan Sekarang';
            } else if (pickupLatLng) {
                btn.disabled = true;
                btn.style.opacity = '0.5';
                btn.style.cursor = 'not-allowed';
                text.textContent = 'Pilih titik tujuan terlebih dahulu';
            } else {
                btn.disabled = true;
                btn.style.opacity = '0.5';
                btn.style.cursor = 'not-allowed';
                text.textContent = 'Pilih titik jemput & tujuan terlebih dahulu';
            }
        }

        // ── Payment Radio ─────────────────────────────────────────────────────
        document.querySelectorAll('.payment-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment-option').forEach(opt => {
                    opt.classList.remove('border-green-500', 'bg-green-50');
                    opt.classList.add('border-slate-200', 'bg-white');
                });
                this.nextElementSibling.classList.remove('border-slate-200', 'bg-white');
                this.nextElementSibling.classList.add('border-green-500', 'bg-green-50');
                document.getElementById('payment_method_input').value = this.value;

                document.getElementById('bankSection').classList.toggle('show', this.value === 'transfer');
                document.getElementById('ewalletSection').classList.toggle('show', this.value ===
                    'e_wallet');

                if (this.value !== 'transfer') {
                    document.querySelectorAll('.bank-card').forEach(c => c.classList.remove('selected'));
                    document.getElementById('bank_selected_input').value = '';
                }
                if (this.value !== 'e_wallet') {
                    document.querySelectorAll('.ewallet-card').forEach(c => c.classList.remove('selected'));
                    document.getElementById('ewallet_selected_input').value = '';
                }
            });
        });

        function selectBank(code, name) {
            document.querySelectorAll('.bank-card').forEach(c => c.classList.remove('selected'));
            document.querySelector(`.bank-card[data-bank="${code}"]`).classList.add('selected');
            document.getElementById('bank_selected_input').value = code;
        }

        function selectEwallet(code, name) {
            document.querySelectorAll('.ewallet-card').forEach(c => c.classList.remove('selected'));
            document.querySelector(`.ewallet-card[data-ew="${code}"]`).classList.add('selected');
            document.getElementById('ewallet_selected_input').value = code;
        }

       // ── Service Type Selector ─────────────────────────────────────────────
        document.querySelectorAll('.service-type-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('service_type_hidden').value = this.value;
                document.querySelectorAll('.service-type-box').forEach(box => {
                    box.classList.remove('border-green-500', 'bg-green-50');
                    box.classList.add('border-transparent');
                });
                this.nextElementSibling.classList.add('border-green-500', 'bg-green-50');
                this.nextElementSibling.classList.remove('border-transparent');
                document.getElementById('detailBarangSection').style.display = this.value ===
                    'kirim_barang' ? '' : 'none';
                document.getElementById('detailAntarSection').style.display = this.value === 'antar_orang' ?
                    '' : 'none';
                // ✅ TAMBAHAN BARU
                const isBarang = this.value === 'kirim_barang';
                document.querySelector('#detailBarangSection textarea[name="notes"]').disabled = !isBarang;
                document.querySelector('#detailAntarSection textarea[name="notes"]').disabled = isBarang;
            });
        });

        // ── Form Validation ───────────────────────────────────────────────────
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            if (!pickupLatLng || !destLatLng) {
                e.preventDefault();
                alert('Silakan pilih titik jemput dan tujuan terlebih dahulu!');
                return;
            }
            if (!document.getElementById('pickup_address_val').value ||
                !document.getElementById('destination_address_val').value) {
                e.preventDefault();
                alert('Alamat belum terdeteksi, tunggu sebentar atau coba klik ulang peta.');
                return;
            }
        });

        // ── VOUCHER ─────────────────────────────────────────────────────────
        let voucherAktif = null;

        async function cekVoucher() {
            const kode = document.getElementById('kode_voucher').value.trim();
            const total = hitungTotalBersih();
            const btn = document.getElementById('btnVoucher');

            if (!kode) {
                tampilMsgVoucher('Masukkan kode voucher terlebih dahulu', 'error');
                return;
            }
            if (total <= 0) {
                tampilMsgVoucher('Pilih lokasi dulu agar harga bisa dihitung', 'error');
                return;
            }

            btn.textContent = 'Mengecek...';
            btn.disabled = true;

            try {
                const res = await fetch('{{ route('voucher.cek') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        kode,
                        total_order: total
                    })
                });

                const data = await res.json();

                if (data.valid) {
                    voucherAktif = data;
                    document.getElementById('voucher_id_input').value = data.kode;
                    document.getElementById('diskon_input').value = data.diskon;

                    document.getElementById('barisDiskon').style.display = 'flex';
                    document.getElementById('estDiskon').textContent =
                        '-Rp ' + data.diskon.toLocaleString('id-ID');
                    document.getElementById('estTotal').textContent =
                        'Rp ' + data.total_baru.toLocaleString('id-ID');

                    tampilMsgVoucher('✅ ' + data.pesan, 'success');

                    btn.textContent = 'Hapus';
                    btn.style.background = '#ef4444';
                    btn.disabled = false;
                    btn.onclick = hapusVoucher;

                } else {
                    tampilMsgVoucher('❌ ' + data.pesan, 'error');
                    btn.textContent = 'Gunakan';
                    btn.style.background = '#16a34a';
                    btn.disabled = false;
                }

            } catch (e) {
                tampilMsgVoucher('Terjadi kesalahan, coba lagi', 'error');
                btn.textContent = 'Gunakan';
                btn.disabled = false;
            }
        }

        function hapusVoucher() {
            voucherAktif = null;
            document.getElementById('voucher_id_input').value = '';
            document.getElementById('diskon_input').value = 0;
            document.getElementById('kode_voucher').value = '';
            document.getElementById('barisDiskon').style.display = 'none';
            document.getElementById('msg_voucher').classList.add('hidden');

            const btn = document.getElementById('btnVoucher');
            btn.textContent = 'Gunakan';
            btn.style.background = '#16a34a';
            btn.disabled = false;
            btn.onclick = cekVoucher;

            updateEstimate();
        }

        function tampilMsgVoucher(pesan, tipe) {
            const msg = document.getElementById('msg_voucher');
            msg.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'bg-red-50', 'text-red-600');
            msg.classList.add(tipe === 'success' ? 'bg-green-50' : 'bg-red-50');
            msg.classList.add(tipe === 'success' ? 'text-green-700' : 'text-red-600');
            msg.textContent = pesan;
            msg.classList.remove('hidden');
        }


        // ── Update opsi penumpang berdasarkan kendaraan ───────────────
        function updatePassengerOptions() {
            const vehicle = document.getElementById('vehicle_type').value;
            const select = document.getElementById('passengersSelect');
            const current = select.value;

            select.innerHTML = '';

            if (vehicle === 'motor') {
                select.innerHTML = '<option value="1">1 Orang</option>';
            } else {
                [1, 2, 3, 4, 5, 6, 7].forEach(n => {
                    const opt = document.createElement('option');
                    opt.value = n;
                    opt.textContent = n + ' Orang';
                    select.appendChild(opt);
                });
                // Pertahankan pilihan sebelumnya kalau masih valid
                if (current && parseInt(current) <= 7) select.value = current;
            }
        }

        function hitungTotalBersih() {
            const vehicle = document.getElementById('vehicle_type').value;
            const distance = parseFloat(document.getElementById('distance_km').value) || 0;
            if (distance <= 0) return 0;
            const ratePerKm = vehicle === 'motor' ? 2500 : 4000;
            return Math.round(distance * ratePerKm) + 2000;
        }

        // ── Init ──────────────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', function() {
            initMap();
            bindSearchInput('searchPickup', 'pickup');
            bindSearchInput('searchDest', 'dest');
            updatePassengerOptions();

          // ✅ TAMBAHAN BARU
            const activeType = '{{ $serviceType }}';
            document.querySelector('#detailBarangSection textarea[name="notes"]').disabled = activeType !== 'kirim_barang';
            document.querySelector('#detailAntarSection textarea[name="notes"]').disabled = activeType !== 'antar_orang';
        });
    </script>
@endpush
