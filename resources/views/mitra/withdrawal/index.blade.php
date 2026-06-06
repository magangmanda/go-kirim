@extends('layouts.app')
@section('title', 'Tarik Dana')

@section('sidebar-nav')
    <a href="{{ route('mitra.dashboard') }}" class="sidebar-link">
        <i class="fas fa-tachometer-alt w-5"></i> Dashboard
    </a>
    <a href="{{ route('mitra.earnings') }}" class="sidebar-link">
        <i class="fas fa-wallet w-5"></i> Pendapatan
    </a>
    <a href="{{ route('mitra.withdrawal.index') }}" class="sidebar-link active">
        <i class="fas fa-money-bill-wave w-5"></i> Tarik Dana
    </a>
    <a href="{{ route('mitra.history') }}" class="sidebar-link">
        <i class="fas fa-history w-5"></i> Riwayat Pesanan
    </a>
    <a href="{{ route('mitra.ratings') }}" class="sidebar-link">
        <i class="fas fa-star w-5"></i> Rating & Ulasan
    </a>
@endsection

@section('bottom-nav')
    <a href="{{ route('mitra.dashboard') }}" class="bnav-item">
        <i class="fas fa-home text-xl"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('mitra.earnings') }}" class="bnav-item">
        <i class="fas fa-wallet text-xl"></i><span>Pendapatan</span>
    </a>
    <a href="{{ route('mitra.withdrawal.index') }}" class="bnav-item active">
        <i class="fas fa-money-bill-wave text-xl"></i><span>Tarik Dana</span>
    </a>
    <a href="{{ route('mitra.profile') }}" class="bnav-item">
        <i class="fas fa-user text-xl"></i><span>Profil</span>
    </a>
@endsection

@section('content')
    <div class="w-full max-w-5xl mx-auto px-0 sm:px-2 md:px-4 space-y-4 sm:space-y-5 pb-8">

        {{-- Page title --}}
        <h1 class="font-black text-lg sm:text-xl md:text-2xl text-slate-800 pt-2 px-1">
            💸 Tarik Dana
        </h1>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mx-1 sm:mx-0 p-3 rounded-xl text-sm font-semibold flex items-center gap-2"
                style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mx-1 sm:mx-0 p-3 rounded-xl text-sm font-semibold flex items-center gap-2"
                style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5">

            {{-- ══ KIRI: Form Penarikan ══════════════════════════════ --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Saldo card --}}
                <div class="card overflow-hidden">
                    <div class="p-5 sm:p-6 md:p-8 bg-gradient-to-br from-primary-600 to-primary-500 text-white">
                        <p class="text-green-100 text-xs sm:text-sm font-medium">Saldo Tersedia</p>
                        <p class="font-black mt-1 leading-none" style="font-size: clamp(1.9rem, 5vw, 3rem)">
                            Rp {{ number_format($balance, 0, ',', '.') }}
                        </p>
                        <p class="text-green-200 text-xs sm:text-sm mt-1">
                            Saldo dapat ditarik ke rekening bank / dompet digital
                        </p>
                    </div>
                </div>

                {{-- Form --}}
                @if ($hasPending)
                    <div class="card p-6 sm:p-8 text-center">
                        <div class="text-4xl mb-3">⏳</div>
                        <p class="font-bold text-slate-700 text-base sm:text-lg">Ada Permintaan Sedang Diproses</p>
                        <p class="text-slate-400 text-xs sm:text-sm mt-1">
                            Permintaan penarikan Anda sebelumnya masih dalam antrian admin.<br>
                            Anda dapat mengajukan lagi setelah permintaan tersebut selesai diproses.
                        </p>
                    </div>
                @elseif($balance < 10000)
                    <div class="card p-6 sm:p-8 text-center">
                        <div class="text-4xl mb-3">💰</div>
                        <p class="font-bold text-slate-700 text-base sm:text-lg">Saldo Belum Cukup</p>
                        <p class="text-slate-400 text-xs sm:text-sm mt-1">
                            Minimal penarikan adalah Rp 10.000. Selesaikan lebih banyak pesanan!
                        </p>
                    </div>
                @else
                    <div class="card p-4 sm:p-6">
                        <h2 class="font-black text-slate-800 text-sm sm:text-base mb-5">
                            🏦 Form Penarikan Dana
                        </h2>

                        <form method="POST" action="{{ route('mitra.withdrawal.store') }}" id="withdrawalForm">
                            @csrf
                            <div class="space-y-4">

                                {{-- Jumlah --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1.5">
                                        Jumlah Penarikan <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                                        <input type="number" name="amount" id="amount"
                                            min="10000" max="{{ $balance }}" step="1000"
                                            placeholder="Contoh: 100000"
                                            value="{{ old('amount') }}"
                                            class="w-full pl-10 pr-4 py-3 border rounded-xl text-sm font-semibold
                                                   focus:outline-none focus:border-primary-500 transition
                                                   @error('amount') border-red-400 @else border-slate-200 @enderror">
                                    </div>
                                    @error('amount')
                                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                    <p class="text-slate-400 text-xs mt-1">
                                        Saldo tersedia: <span class="font-bold text-primary-600">Rp
                                            {{ number_format($balance, 0, ',', '.') }}</span>
                                        · Min. Rp 10.000
                                    </p>
                                    {{-- Quick amount buttons --}}
                                    <div class="flex gap-2 mt-2 flex-wrap">
                                        @foreach ([50000, 100000, 200000, 500000] as $quick)
                                            @if ($quick <= $balance)
                                                <button type="button" onclick="setAmount({{ $quick }})"
                                                    class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold
                                                           text-slate-500 hover:bg-primary-50 hover:border-primary-300
                                                           hover:text-primary-600 transition">
                                                    {{ number_format($quick / 1000, 0) }}K
                                                </button>
                                            @endif
                                        @endforeach
                                        <button type="button" onclick="setAmount({{ $balance }})"
                                            class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold
                                                   text-slate-500 hover:bg-primary-50 hover:border-primary-300
                                                   hover:text-primary-600 transition">
                                            Semua
                                        </button>
                                    </div>
                                </div>

                                {{-- Bank --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1.5">
                                        Bank / Dompet Digital <span class="text-red-500">*</span>
                                    </label>
                                    <select name="bank_name"
                                        class="w-full py-3 px-4 border rounded-xl text-sm font-semibold bg-white
                                               focus:outline-none focus:border-primary-500 transition
                                               @error('bank_name') border-red-400 @else border-slate-200 @enderror">
                                        <option value="">-- Pilih Bank --</option>
                                        @foreach ($banks as $bank)
                                            <option value="{{ $bank }}"
                                                {{ old('bank_name') === $bank ? 'selected' : '' }}>
                                                {{ $bank }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bank_name')
                                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- No Rekening --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1.5">
                                        Nomor Rekening / No. HP <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="account_number"
                                        placeholder="Contoh: 1234567890"
                                        value="{{ old('account_number') }}"
                                        maxlength="30"
                                        class="w-full py-3 px-4 border rounded-xl text-sm font-semibold
                                               focus:outline-none focus:border-primary-500 transition
                                               @error('account_number') border-red-400 @else border-slate-200 @enderror">
                                    @error('account_number')
                                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Nama pemilik --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1.5">
                                        Nama Pemilik Rekening <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="account_name"
                                        placeholder="Sesuai buku tabungan / KTP"
                                        value="{{ old('account_name') }}"
                                        maxlength="100"
                                        class="w-full py-3 px-4 border rounded-xl text-sm font-semibold
                                               focus:outline-none focus:border-primary-500 transition
                                               @error('account_name') border-red-400 @else border-slate-200 @enderror">
                                    @error('account_name')
                                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- ✅ FIX: Password dengan id="pinInput" dan styling konsisten --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1.5">
                                        Password Akun <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="pin" id="pinInput"
                                        placeholder="Masukkan password login Anda"
                                        autocomplete="off"
                                        class="w-full py-3 px-4 border rounded-xl text-sm font-semibold
                                               focus:outline-none focus:border-primary-500 transition
                                               @error('pin') border-red-400 @else border-slate-200 @enderror">
                                    @error('pin')
                                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                    <p class="text-slate-400 text-xs mt-1">
                                        Masukkan password yang sama seperti saat login.
                                    </p>
                                </div>

                                {{-- Info biaya --}}
                                <div class="bg-slate-50 rounded-xl p-4 space-y-2 text-xs">
                                    <div class="flex justify-between text-slate-500">
                                        <span>Jumlah ditarik</span>
                                        <span class="font-bold text-slate-700" id="previewAmount">Rp –</span>
                                    </div>
                                    <div class="flex justify-between text-slate-500">
                                        <span>Biaya admin</span>
                                        <span class="font-bold text-slate-500">Rp 0
                                            <span class="font-normal">(gratis)</span>
                                        </span>
                                    </div>
                                    <div class="flex justify-between border-t border-slate-200 pt-2">
                                        <span class="font-bold text-slate-700">Yang diterima</span>
                                        <span class="font-black text-primary-600" id="previewReceive">Rp –</span>
                                    </div>
                                </div>

                                <button type="button" onclick="openConfirmModal()"
                                    class="w-full py-3.5 text-white font-black rounded-2xl text-sm
                                           transition active:scale-[.98] hover:brightness-110"
                                    style="background:#15803d">
                                    💸 Ajukan Penarikan
                                </button>

                            </div>
                        </form>
                    </div>
                @endif

            </div>{{-- end kiri --}}

            {{-- ══ KANAN: Sidebar ══════════════════════════════════ --}}
            <div class="space-y-4">

                {{-- Info proses --}}
                <div class="card p-4 sm:p-5">
                    <h2 class="font-black text-slate-800 text-sm sm:text-base mb-4">📋 Informasi Penarikan</h2>
                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex items-start gap-2.5">
                            <span class="text-lg flex-shrink-0">⏱️</span>
                            <div>
                                <p class="font-bold text-slate-700">Waktu Proses</p>
                                <p class="text-slate-400 mt-0.5">Admin memproses dalam 1×24 jam kerja</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="text-lg flex-shrink-0">💳</span>
                            <div>
                                <p class="font-bold text-slate-700">Minimal Penarikan</p>
                                <p class="text-slate-400 mt-0.5">Rp 10.000 per transaksi</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="text-lg flex-shrink-0">🔒</span>
                            <div>
                                <p class="font-bold text-slate-700">Keamanan</p>
                                {{-- ✅ FIX: Teks disesuaikan dari PIN ke password --}}
                                <p class="text-slate-400 mt-0.5">Verifikasi password diperlukan setiap transaksi</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="text-lg flex-shrink-0">↩️</span>
                            <div>
                                <p class="font-bold text-slate-700">Jika Ditolak</p>
                                <p class="text-slate-400 mt-0.5">Saldo otomatis dikembalikan ke akun Anda</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Link ke pendapatan --}}
                <a href="{{ route('mitra.earnings') }}"
                    class="card p-4 flex items-center gap-3 hover:shadow-md transition-all group">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 text-xl"
                        style="background:#dcfce7">💰</div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-slate-800 text-sm">Rincian Pendapatan</p>
                        <p class="text-xs text-slate-400 mt-0.5">Lihat detail per order</p>
                    </div>
                    <i class="fas fa-chevron-right text-xs text-slate-300 group-hover:text-slate-500 transition flex-shrink-0"></i>
                </a>

                <a href="{{ route('mitra.dashboard') }}"
                    class="card p-4 flex items-center gap-3 hover:shadow-md transition-all group">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 text-xl"
                        style="background:#eff6ff">🏠</div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-slate-800 text-sm">Kembali ke Dashboard</p>
                        <p class="text-xs text-slate-400 mt-0.5">Lihat pesanan aktif</p>
                    </div>
                    <i class="fas fa-chevron-right text-xs text-slate-300 group-hover:text-slate-500 transition flex-shrink-0"></i>
                </a>

            </div>{{-- end kanan --}}

        </div>{{-- end grid --}}

        {{-- ══ Riwayat Penarikan ═══════════════════════════════════ --}}
        <div>
            <h2 class="font-black text-slate-800 text-sm sm:text-base mb-3 px-1">
                📋 Riwayat Penarikan
            </h2>

            @if ($withdrawals->isEmpty())
                <div class="card p-10 sm:p-14 text-center">
                    <div class="text-4xl sm:text-5xl mb-3">📭</div>
                    <p class="font-bold text-slate-600 sm:text-lg">Belum ada riwayat penarikan</p>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1">
                        Ajukan penarikan pertama Anda sekarang
                    </p>
                </div>
            @else
                <div class="space-y-2 sm:space-y-3">
                    @foreach ($withdrawals as $w)
                        @php
                            $badge     = $w->status_badge;
                            $bgMap     = ['pending' => '#fff7ed', 'approved' => '#f0fdf4', 'rejected' => '#fef2f2'];
                            $borderMap = ['pending' => '#fcd34d', 'approved' => '#86efac', 'rejected' => '#fca5a5'];
                        @endphp
                        <div class="card p-4 sm:p-5"
                            style="border-left: 4px solid {{ $borderMap[$w->status] }};
                                   background: {{ $bgMap[$w->status] }}">
                            <div class="flex items-start justify-between gap-3 flex-wrap">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap mb-1">
                                        <span class="font-black text-slate-800 text-sm sm:text-base">
                                            Rp {{ number_format($w->amount, 0, ',', '.') }}
                                        </span>
                                        <span class="badge {{ $badge['class'] }} text-xs">
                                            {{ $badge['label'] }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500">
                                        🏦 {{ $w->bank_name }} · {{ $w->account_number }} · a.n. {{ $w->account_name }}
                                    </p>
                                    @if ($w->admin_note)
                                        <p class="text-xs font-semibold mt-1.5"
                                            style="color: {{ $w->status === 'rejected' ? '#dc2626' : '#15803d' }}">
                                            💬 {{ $w->admin_note }}
                                        </p>
                                    @endif
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-xs text-slate-400">{{ $w->created_at->format('d M Y') }}</p>
                                    @if ($w->processed_at)
                                        <p class="text-xs text-slate-400 mt-0.5">
                                            Diproses: {{ $w->processed_at->format('d M Y H:i') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">{{ $withdrawals->links() }}</div>
            @endif
        </div>

    </div>

    {{-- ══ Modal Konfirmasi ═══════════════════════════════════════ --}}
    <div id="confirmModal"
         class="fixed inset-0 z-50 bg-black/50 items-end sm:items-center justify-center"
         style="display:none">
        <div class="bg-white w-full max-w-sm rounded-t-2xl sm:rounded-2xl p-6
                    sm:mx-auto mx-0 animate-[slideup_.25s_ease]">
            <div class="text-center mb-5">
                <div class="text-4xl mb-2">💸</div>
                <h3 class="font-black text-slate-800 text-base">Konfirmasi Penarikan</h3>
                <p class="text-slate-400 text-xs mt-1">Pastikan data rekening sudah benar</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 space-y-2 text-xs mb-5">
                <div class="flex justify-between">
                    <span class="text-slate-500">Jumlah</span>
                    <span class="font-black text-primary-600" id="modalAmount">–</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Bank</span>
                    <span class="font-bold text-slate-700" id="modalBank">–</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Rekening</span>
                    <span class="font-bold text-slate-700" id="modalAccount">–</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">A.n.</span>
                    <span class="font-bold text-slate-700" id="modalName">–</span>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeConfirmModal()"
                    class="flex-1 py-3 border-2 border-slate-200 rounded-xl font-bold text-sm
                           text-slate-500 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="button" onclick="submitForm()"
                    class="flex-1 py-3 text-white font-black rounded-xl text-sm
                           transition active:scale-[.98]"
                    style="background:#15803d">
                    Ya, Kirim ✓
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function setAmount(val) {
            document.getElementById('amount').value = val;
            updatePreview();
        }

        function updatePreview() {
            const amt = parseInt(document.getElementById('amount').value) || 0;
            const fmt = n => 'Rp ' + n.toLocaleString('id-ID');
            document.getElementById('previewAmount').textContent  = amt ? fmt(amt) : 'Rp –';
            document.getElementById('previewReceive').textContent = amt ? fmt(amt) : 'Rp –';
        }

        document.getElementById('amount')?.addEventListener('input', updatePreview);

        function openConfirmModal() {
            const amt  = parseInt(document.getElementById('amount').value);
            const bank = document.querySelector('[name=bank_name]').value;
            const acc  = document.querySelector('[name=account_number]').value;
            const name = document.querySelector('[name=account_name]').value;
            const pin  = document.getElementById('pinInput').value;

            if (!amt || amt < 10000)     { alert('Jumlah penarikan minimal Rp 10.000'); return; }
            if (!bank)                   { alert('Pilih bank / dompet digital'); return; }
            if (!acc.trim())             { alert('Nomor rekening wajib diisi'); return; }
            if (!name.trim())            { alert('Nama pemilik rekening wajib diisi'); return; }
            if (!pin)                    { alert('Password wajib diisi'); return; } {{-- ✅ FIX: alert diubah --}}

            const fmt = n => 'Rp ' + n.toLocaleString('id-ID');
            document.getElementById('modalAmount').textContent  = fmt(amt);
            document.getElementById('modalBank').textContent    = bank;
            document.getElementById('modalAccount').textContent = acc;
            document.getElementById('modalName').textContent    = name;

            document.getElementById('confirmModal').style.display = 'flex';
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').style.display = 'none';
        }

        function submitForm() {
            closeConfirmModal();
            document.getElementById('withdrawalForm').submit();
        }

        document.getElementById('confirmModal').addEventListener('click', function(e) {
            if (e.target === this) closeConfirmModal();
        });
    </script>
@endpush