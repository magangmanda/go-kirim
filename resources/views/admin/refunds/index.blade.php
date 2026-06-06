@extends('layouts.app')

@section('title', 'Manajemen Refund')



@section('sidebar-nav')
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-tachometer-alt w-5"></i> Dashboard</a>
    <a href="{{ route('admin.transactions') }}" class="sidebar-link"><i class="fas fa-receipt w-5"></i> Transaksi</a>
    <a href="{{ route('admin.withdrawal.index') }}" class="sidebar-link"><i class="fas fa-money-bill-wave w-5"></i>
        Penarikan</a>
        <a href="{{ route('admin.refunds.index') }}" class="sidebar-link"><i class="fas fa-credit-card w-5"></i> Refund</a>

    <a href="{{ route('admin.customers') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Customer</a>
    <a href="{{ route('admin.mitras') }}" class="sidebar-link"><i class="fas fa-motorcycle w-5"></i> Mitra</a>
    <a href="{{ route('admin.bonus.index') }}" class="sidebar-link"><i class="fas fa-trophy w-5"></i> Bonus Performa</a>
    <a href="{{ route('admin.rates') }}" class="sidebar-link"><i class="fas fa-cog w-5"></i> Setting Tarif</a>
    <a href="{{ route('admin.settings') }}" class="sidebar-link"><i class="fas fa-qrcode w-5"></i> Setting QRIS</a>
    <a href="{{ route('admin.vouchers.index') }}" class="sidebar-link"><i class="fas fa-ticket-alt w-5"></i> Voucher</a>
@endsection

@section('content')

<div class="px-4 lg:px-8 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-6">
        <h1 class="text-xl font-bold text-slate-800">Daftar Refund</h1>

        {{-- FILTER --}}
        <div class="flex flex-wrap gap-2">
            @foreach (['' => 'Semua', 'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $val => $label)
                <a href="{{ route('admin.refunds.index', $val ? ['status' => $val] : []) }}"
                   class="px-4 py-2 rounded-xl text-sm font-semibold transition
                   {{ request('status', '') === $val 
                        ? 'bg-green-600 text-white shadow' 
                        : 'bg-white border text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                {{-- HEADER TABLE --}}
                <thead class="bg-slate-100 text-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Kode Order</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Layanan</th>
                        <th class="px-4 py-3 text-left">Refund</th>
                        <th class="px-4 py-3 text-left">Alasan</th>
                        <th class="px-4 py-3 text-left">Metode</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>

                {{-- BODY --}}
                <tbody class="divide-y">

                    @forelse ($refunds as $refund)
                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3">{{ $refund->id }}</td>

                            <td class="px-4 py-3 font-semibold text-slate-700">
                                {{ $refund->order->order_code ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $refund->customer->name ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $refund->order->service_label ?? '-' }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-green-600">
                                Rp {{ number_format($refund->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $refund->reason ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $refund->order->payment_method_label ?? '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-4 py-3">
                                @if ($refund->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif ($refund->status == 'approved')
                                    <span class="badge badge-success">Disetujui</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-4 py-3">

                                @if ($refund->status == 'pending')

                                    {{-- APPROVE --}}
                                    <form action="{{ route('admin.refunds.approve', $refund) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-bold rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
                                            Setujui
                                        </button>
                                    </form>

                                    {{-- REJECT --}}
                                    <button
                                        onclick="openModal({{ $refund->id }})"
                                        class="px-3 py-1.5 text-xs font-bold rounded-lg bg-red-500 text-white hover:bg-red-600 transition ml-1">
                                        Tolak
                                    </button>

                                @else
                                    <span class="text-xs text-slate-400">
                                        {{ $refund->processed_at?->format('d/m/Y H:i') ?? '-' }}
                                    </span>
                                @endif

                            </td>
                        </tr>

                        {{-- MODAL REJECT --}}
                        <div id="modal-{{ $refund->id }}"
                             class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

                            <div class="bg-white w-full max-w-md rounded-xl p-6">

                                <h3 class="font-bold text-lg mb-3">
                                    Tolak Refund
                                </h3>

                                <p class="text-sm text-slate-500 mb-4">
                                    {{ $refund->order->order_code ?? '-' }} - 
                                    {{ $refund->customer->name ?? '-' }}
                                </p>

                                <form action="{{ route('admin.refunds.reject', $refund) }}" method="POST">
                                    @csrf

                                    <textarea name="reason"
                                              class="w-full border rounded-lg p-3 text-sm"
                                              placeholder="Alasan penolakan..."
                                              required></textarea>

                                    <div class="flex justify-end gap-2 mt-4">
                                        <button type="button"
                                                onclick="closeModal({{ $refund->id }})"
                                                class="px-4 py-2 text-sm bg-slate-200 rounded-lg">
                                            Batal
                                        </button>

                                        <button type="submit"
                                                class="px-4 py-2 text-sm bg-red-500 text-white rounded-lg">
                                            Tolak
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-10 text-slate-400">
                                Tidak ada data refund
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $refunds->withQueryString()->links() }}
    </div>

</div>

{{-- SCRIPT MODAL --}}
<script>
function openModal(id) {
    document.getElementById('modal-' + id).classList.remove('hidden');
    document.getElementById('modal-' + id).classList.add('flex');
}

function closeModal(id) {
    document.getElementById('modal-' + id).classList.add('hidden');
}
</script>

@endsection