{{-- resources/views/admin/withdrawal/index.blade.php --}}
{{-- Sesuaikan @extends dengan layout admin Anda --}}
@extends('layouts.app')
@section('title', 'Kelola Penarikan Dana')

@section('sidebar-nav')
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-tachometer-alt w-5"></i> Dashboard</a>
    <a href="{{ route('admin.transactions') }}" class="sidebar-link"><i class="fas fa-receipt w-5"></i> Transaksi</a>
    <a href="{{ route('admin.withdrawal.index') }}" class="sidebar-link"><i class="fas fa-money-bill-wave w-5"></i>
        Penarikan</a>
    <a href="{{ route('admin.customers') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Customer</a>
    <a href="{{ route('admin.mitras') }}" class="sidebar-link"><i class="fas fa-motorcycle w-5"></i> Mitra</a>
    <a href="{{ route('admin.bonus.index') }}" class="sidebar-link"><i class="fas fa-trophy w-5"></i> Bonus Performa</a>
    <a href="{{ route('admin.rates') }}" class="sidebar-link"><i class="fas fa-cog w-5"></i> Setting Tarif</a>
    <a href="{{ route('admin.settings') }}" class="sidebar-link"><i class="fas fa-qrcode w-5"></i> Setting QRIS</a>
    <a href="{{ route('admin.vouchers.index') }}" class="sidebar-link"><i class="fas fa-ticket-alt w-5"></i> Voucher</a>

@endsection

@section('content')
    <div class="w-full max-w-6xl mx-auto px-0 sm:px-2 md:px-4 space-y-5 pb-8">

        <h1 class="font-black text-xl sm:text-2xl text-slate-800 pt-2 px-1">
            💳 Kelola Penarikan Dana
        </h1>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="p-3 rounded-xl text-sm font-semibold flex items-center gap-2"
                style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded-xl text-sm font-semibold flex items-center gap-2"
                style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        {{-- ── Stats ──────────────────────────────────────────── --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
            @foreach ([['pending', '⏳', 'Menunggu', 'bg-amber-50 border-amber-200 text-amber-700'], ['approved', '✅', 'Disetujui', 'bg-green-50 border-green-200 text-green-700'], ['rejected', '❌', 'Ditolak', 'bg-red-50 border-red-200 text-red-700'], ['all', '📋', 'Semua', 'bg-slate-50 border-slate-200 text-slate-700']] as [$key, $ico, $lbl, $style])
                <a href="?status={{ $key }}"
                    class="card p-4 border-2 transition hover:shadow-md
              {{ $filter === $key ? 'ring-2 ring-offset-1 ring-primary-400' : '' }} {{ $style }}">
                    <div class="text-2xl mb-1">{{ $ico }}</div>
                    <p class="font-black text-2xl">{{ $counts[$key] }}</p>
                    <p class="text-xs font-bold opacity-75 mt-0.5">{{ $lbl }}</p>
                </a>
            @endforeach
        </div>

        {{-- ── Tabel / List ───────────────────────────────────── --}}
        <div class="card overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
                <h2 class="font-black text-slate-800 text-sm sm:text-base">
                    @if ($filter === 'pending')
                        ⏳ Menunggu Diproses
                    @elseif($filter === 'approved')
                        ✅ Sudah Disetujui
                    @elseif($filter === 'rejected')
                        ❌ Sudah Ditolak
                    @else
                        📋 Semua Permintaan
                    @endif
                </h2>
                @if ($counts['pending'] > 0)
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-600">
                        {{ $counts['pending'] }} perlu diproses
                    </span>
                @endif
            </div>

            @if ($withdrawals->isEmpty())
                <div class="p-14 text-center">
                    <div class="text-5xl mb-3">🎉</div>
                    <p class="font-bold text-slate-600">Tidak ada data</p>
                </div>
            @else
                {{-- Mobile: card list --}}
                <div class="divide-y divide-slate-100 sm:hidden">
                    @foreach ($withdrawals as $w)
                        @php
                            $borderMap = ['pending' => '#fcd34d', 'approved' => '#86efac', 'rejected' => '#fca5a5'];
                        @endphp
                        <div class="p-4" style="border-left: 3px solid {{ $borderMap[$w->status] }}">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <p class="font-black text-slate-800">Rp {{ number_format($w->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $w->mitra?->name ?? '–' }}</p>
                                </div>
                                <span class="badge {{ $w->status_badge['class'] }} text-xs">
                                    {{ $w->status_badge['label'] }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mb-3">
                                🏦 {{ $w->bank_name }} · {{ $w->account_number }} · a.n. {{ $w->account_name }}<br>
                                📅 {{ $w->created_at->format('d M Y H:i') }}
                            </p>
                            @if ($w->isPending())
                                @include('admin.withdrawal._action_buttons', ['w' => $w])
                            @elseif($w->admin_note)
                                <p class="text-xs font-semibold"
                                    style="color: {{ $w->status === 'rejected' ? '#dc2626' : '#15803d' }}">
                                    💬 {{ $w->admin_note }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Desktop: table --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach (['#', 'Mitra', 'Jumlah', 'Bank', 'Rekening', 'A.n.', 'Status', 'Tgl Request', 'Aksi'] as $th)
                                    <th class="px-4 py-3 text-left text-xs font-black text-slate-500 whitespace-nowrap">
                                        {{ $th }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($withdrawals as $w)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-4 py-3 text-slate-400 text-xs">{{ $w->id }}</td>
                                    <td class="px-4 py-3 font-bold text-slate-700 whitespace-nowrap">
                                        {{ $w->mitra?->name ?? '–' }}
                                    </td>
                                    <td class="px-4 py-3 font-black text-primary-600 whitespace-nowrap">
                                        Rp {{ number_format($w->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $w->bank_name }}</td>
                                    <td class="px-4 py-3 font-mono text-slate-600">{{ $w->account_number }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $w->account_name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="badge {{ $w->status_badge['class'] }} text-xs">
                                            {{ $w->status_badge['label'] }}
                                        </span>
                                        @if ($w->admin_note)
                                            <p class="text-xs text-slate-400 mt-1 max-w-xs truncate"
                                                title="{{ $w->admin_note }}">
                                                {{ $w->admin_note }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-slate-400 text-xs whitespace-nowrap">
                                        {{ $w->created_at->format('d M Y') }}<br>
                                        {{ $w->created_at->format('H:i') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($w->isPending())
                                            @include('admin.withdrawal._action_buttons', ['w' => $w])
                                        @else
                                            <span class="text-xs text-slate-400">
                                                {{ $w->processed_at?->format('d M Y H:i') ?? '–' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $withdrawals->appends(['status' => $filter])->links() }}
                </div>
            @endif
        </div>

    </div>

    {{-- ══ Reject Modal ════════════════════════════════════════ --}}
    <div id="rejectModal" class="fixed inset-0 z-50 bg-black/50 items-end sm:items-center justify-center"
        style="display:none">
        <div class="bg-white w-full max-w-sm rounded-t-2xl sm:rounded-2xl p-6 sm:mx-auto mx-0">
            <div class="text-center mb-4">
                <div class="text-3xl mb-1">❌</div>
                <h3 class="font-black text-slate-800">Tolak Permintaan?</h3>
                <p class="text-slate-400 text-xs mt-1">Saldo akan dikembalikan otomatis ke mitra</p>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-500 mb-1.5">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="admin_note" rows="3" required placeholder="Contoh: Nomor rekening tidak valid..."
                        class="w-full border border-slate-200 rounded-xl p-3 text-sm
                         focus:outline-none focus:border-red-400 resize-none">
        </textarea>
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeRejectModal()"
                        class="flex-1 py-3 border-2 border-slate-200 rounded-xl font-bold text-sm
                       text-slate-500 hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 py-3 bg-red-500 text-white font-black rounded-xl text-sm
                       hover:bg-red-600 transition">
                        Ya, Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openRejectModal(id) {
            document.getElementById('rejectForm').action = '/admin/withdrawal/' + id + '/reject';
            document.getElementById('rejectModal').style.display = 'flex';
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) closeRejectModal();
        });
    </script>
@endpush
