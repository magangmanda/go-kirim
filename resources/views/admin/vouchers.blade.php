@extends('layouts.app')
@section('sidebar-nav')
  <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-tachometer-alt w-5"></i> Dashboard</a>
  <a href="{{ route('admin.transactions') }}" class="sidebar-link"><i class="fas fa-receipt w-5"></i> Transaksi</a>
  <a href="{{ route('admin.withdrawal.index') }}" class="sidebar-link"><i class="fas fa-money-bill-wave w-5"></i> Penarikan</a>
  <a href="{{ route('admin.customers') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Customer</a>
  <a href="{{ route('admin.mitras') }}" class="sidebar-link"><i class="fas fa-motorcycle w-5"></i> Mitra</a>
  <a href="{{ route('admin.bonus.index') }}" class="sidebar-link"><i class="fas fa-trophy w-5"></i> Bonus Performa</a>
  <a href="{{ route('admin.rates') }}" class="sidebar-link"><i class="fas fa-cog w-5"></i> Setting Tarif</a>
  <a href="{{ route('admin.settings') }}" class="sidebar-link"><i class="fas fa-qrcode w-5"></i> Setting QRIS</a>
<a href="{{ route('admin.vouchers.index') }}" class="sidebar-link"><i class="fas fa-ticket-alt w-5"></i> Voucher</a>

@endsection

@section('content')
<div class="p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">🎟️ Kelola Voucher</h1>
            <p class="text-sm text-gray-500 mt-1">Buat dan atur kode promo untuk customer</p>
        </div>
        <button onclick="document.getElementById('modalVoucher').classList.remove('hidden')"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            + Buat Voucher
        </button>
    </div>




    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Total Voucher</p>
            <p class="text-2xl font-semibold">{{ $vouchers->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Aktif</p>
            <p class="text-2xl font-semibold text-green-600">
                {{ $vouchers->where('is_active', true)->count() }}
            </p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Nonaktif</p>
            <p class="text-2xl font-semibold text-gray-400">
                {{ $vouchers->where('is_active', false)->count() }}
            </p>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Kode</th>
                    <th class="px-4 py-3 text-left">Jenis</th>
                    <th class="px-4 py-3 text-left">Nilai</th>
                    <th class="px-4 py-3 text-left">Min Order</th>
                    <th class="px-4 py-3 text-left">Kuota</th>
                    <th class="px-4 py-3 text-left">Expired</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($vouchers as $voucher)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-semibold text-green-600">
                        {{ $voucher->kode }}
                    </td>
                    <td class="px-4 py-3">
                        @if($voucher->jenis === 'persen')
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Persen</span>
                        @else
                            <span class="bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded-full">Nominal</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-semibold">
                        @if($voucher->jenis === 'persen')
                            {{ $voucher->nilai }}%
                        @else
                            Rp {{ number_format($voucher->nilai, 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">
                        Rp {{ number_format($voucher->min_order, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                <div class="bg-green-500 h-1.5 rounded-full"
                                     style="width: {{ $voucher->kuota > 0 ? min(100, ($voucher->terpakai / $voucher->kuota * 100)) : 0 }}%">
                                </div>
                            </div>
                            <span class="text-xs text-gray-500">
                                {{ $voucher->terpakai }}/{{ $voucher->kuota }}
                            </span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        @if($voucher->expired_at < now())
                            <span class="text-red-500">{{ $voucher->expired_at->format('d M Y') }}</span>
                            <br><span class="text-red-400">Kadaluarsa</span>
                        @else
                            {{ $voucher->expired_at->format('d M Y') }}
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($voucher->is_active)
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Aktif</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-full">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-2">
                            {{-- Toggle --}}
                            <form action="{{ route('admin.vouchers.toggle', $voucher) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="text-xs px-3 py-1 rounded-lg border
                                    {{ $voucher->is_active
                                        ? 'border-orange-300 text-orange-600 hover:bg-orange-50'
                                        : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                                    {{ $voucher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            {{-- Hapus --}}
                            <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST"
                                  onsubmit="return confirm('Hapus voucher {{ $voucher->kode }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-xs px-3 py-1 rounded-lg border border-red-300 text-red-500 hover:bg-red-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-12 text-gray-400">
                        Belum ada voucher. Klik "Buat Voucher" untuk menambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Buat Voucher --}}
<div id="modalVoucher" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-xl">
        <div class="flex justify-between items-center px-6 pt-5 pb-4 border-b">
            <h2 class="font-semibold text-lg">Buat Voucher Baru</h2>
            <button onclick="document.getElementById('modalVoucher').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
        </div>

        <form action="{{ route('admin.vouchers.store') }}" method="POST" class="px-6 py-4 space-y-4">
            @csrf

            {{-- Kode --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Kode Voucher</label>
                <input type="text" name="kode" placeholder="Contoh: LEBARAN20"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-green-400"
                    oninput="this.value = this.value.toUpperCase()"
                    value="{{ old('kode') }}" required>
                <p class="text-xs text-gray-400 mt-1">Hanya huruf dan angka, maks 20 karakter</p>
            </div>

            {{-- Jenis & Nilai --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Jenis Diskon</label>
                    <select name="jenis" id="jenisDiskon"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                        <option value="persen" {{ old('jenis') === 'persen' ? 'selected' : '' }}>Persen (%)</option>
                        <option value="nominal" {{ old('jenis') === 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">
                        Nilai <span id="satuanLabel">(%)</span>
                    </label>
                    <input type="number" name="nilai" placeholder="10" min="1"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                        value="{{ old('nilai') }}" required>
                </div>
            </div>

            {{-- Min Order & Kuota --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Min Order (Rp)</label>
                    <input type="number" name="min_order" placeholder="10000" min="0"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                        value="{{ old('min_order', 0) }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Kuota</label>
                    <input type="number" name="kuota" placeholder="100" min="1"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                        value="{{ old('kuota', 100) }}" required>
                </div>
            </div>

            {{-- Expired --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Tanggal Expired</label>
                <input type="date" name="expired_at"
                    min="{{ now()->addDay()->format('Y-m-d') }}"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                    value="{{ old('expired_at') }}" required>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button"
                    onclick="document.getElementById('modalVoucher').classList.add('hidden')"
                    class="flex-1 border border-gray-200 text-gray-600 rounded-lg py-2 text-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white rounded-lg py-2 text-sm font-medium">
                    Simpan Voucher
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('jenisDiskon').addEventListener('change', function() {
        document.getElementById('satuanLabel').textContent = this.value === 'persen' ? '(%)' : '(Rp)';
    });

    // Buka modal otomatis jika ada error
    @if($errors->any())
        document.getElementById('modalVoucher').classList.remove('hidden');
    @endif
</script>
@endpush

@endsection