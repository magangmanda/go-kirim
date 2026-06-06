<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\MitraEarning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    // Daftar bank / dompet digital
    const BANKS = [
        'BCA', 'Mandiri', 'BNI', 'BRI',
        'CIMB Niaga', 'Danamon',
        'DANA', 'OVO', 'GoPay', 'ShopeePay',
    ];

    /**
     * Halaman tarik dana
     */
    public function index(Request $request)
    {
        $mitra = Auth::user();

        // 🔥 Hitung total pendapatan
        $totalEarning = MitraEarning::where('mitra_id', $mitra->id)
            ->select(DB::raw('SUM(net_amount + bonus) as total'))
            ->value('total') ?? 0;

        // 🔥 Hitung total penarikan
        $totalWithdraw = Withdrawal::where('mitra_id', $mitra->id)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        // 🔥 Saldo akhir
        $balance = $totalEarning - $totalWithdraw;

        $withdrawals = Withdrawal::forMitra($mitra->id)
            ->latest()
            ->paginate(10);

        $hasPending = Withdrawal::forMitra($mitra->id)
            ->pending()
            ->exists();

        return view('mitra.withdrawal.index', compact(
            'balance',
            'withdrawals',
            'hasPending'
        ))->with('banks', self::BANKS);
    }

    /**
     * Proses tarik dana
     */
    public function store(Request $request)
    {
        $mitra = Auth::user();

        // 🔥 Hitung saldo ulang (WAJIB sama dengan index)
        $totalEarning = MitraEarning::where('mitra_id', $mitra->id)
            ->select(DB::raw('SUM(net_amount + bonus) as total'))
            ->value('total') ?? 0;

        $totalWithdraw = Withdrawal::where('mitra_id', $mitra->id)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        $balance = $totalEarning - $totalWithdraw;

        // 🔐 Validasi
        $request->validate([
            'amount'         => ['required', 'numeric', 'min:10000', 'max:' . $balance],
            'bank_name'      => ['required', 'in:' . implode(',', self::BANKS)],
            'account_number' => ['required', 'string', 'min:8', 'max:30'],
            'account_name'   => ['required', 'string', 'max:100'],
            'pin'            => ['required', 'string'],
        ], [
            'amount.min' => 'Minimal penarikan adalah Rp 10.000.',
            'amount.max' => 'Jumlah melebihi saldo tersedia.',
        ]);

        // 🔒 Verifikasi PIN
       if (! Hash::check($request->pin, $mitra->password)) {
            return back()
                ->withErrors(['pin' => 'PIN salah.'])
                ->withInput($request->except('pin'));
        }

        // 🚫 Cegah double pending
        if (Withdrawal::forMitra($mitra->id)->pending()->exists()) {
            return back()->with('error', 'Masih ada penarikan yang diproses.');
        }

        // 🚫 Safety tambahan
        if ($request->amount > $balance) {
            return back()->with('error', 'Saldo tidak mencukupi.');
        }

        // 💾 Simpan withdrawal
        Withdrawal::create([
            'mitra_id'       => $mitra->id,
            'amount'         => $request->amount,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
            'status'         => 'pending',
        ]);

        return redirect()
            ->route('mitra.withdrawal.index')
            ->with('success', 'Penarikan berhasil diajukan!');
    }
}