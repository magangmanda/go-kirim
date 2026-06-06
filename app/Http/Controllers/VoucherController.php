<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function cek(Request $request)
    {
        $request->validate([
            'kode'        => 'required|string',
            'total_order' => 'required|numeric|min:0',
        ]);

        // 1. Cari voucher berdasarkan kode
        $voucher = Voucher::where('kode', strtoupper(trim($request->kode)))->first();

        // 2. Voucher tidak ditemukan
        if (!$voucher) {
            return response()->json([
                'valid' => false,
                'pesan' => 'Kode voucher tidak ditemukan'
            ]);
        }

        // 3. Voucher tidak aktif
        if (!$voucher->is_active) {
            return response()->json([
                'valid' => false,
                'pesan' => 'Voucher tidak aktif'
            ]);
        }

        // 4. Voucher sudah kadaluarsa
        if ($voucher->expired_at < now()) {
            return response()->json([
                'valid' => false,
                'pesan' => 'Voucher sudah kadaluarsa'
            ]);
        }

        // 5. Kuota habis
        if ($voucher->terpakai >= $voucher->kuota) {
            return response()->json([
                'valid' => false,
                'pesan' => 'Kuota voucher sudah habis'
            ]);
        }

        // 6. Cek minimum order
        if ($request->total_order < $voucher->min_order) {
            return response()->json([
                'valid' => false,
                'pesan' => 'Minimum order Rp ' . number_format($voucher->min_order, 0, ',', '.')
            ]);
        }

        // 7. Cek user sudah pernah pakai voucher ini
        $sudahPakai = $voucher->usages()
            ->where('user_id', auth()->id())
            ->exists();

        if ($sudahPakai) {
            return response()->json([
                'valid' => false,
                'pesan' => 'Kamu sudah pernah menggunakan voucher ini'
            ]);
        }

        // 8. Hitung diskon
        if ($voucher->jenis === 'persen') {
            $diskon = $request->total_order * ($voucher->nilai / 100);
        } else {
            $diskon = $voucher->nilai;
        }

        // Pastikan diskon tidak melebihi total order
        $diskon    = min($diskon, $request->total_order);
        $totalBaru = $request->total_order - $diskon;

        return response()->json([
            'valid'      => true,
            'voucher_id' => $voucher->id,
            'kode'       => $voucher->kode,
            'jenis'      => $voucher->jenis,
            'nilai'      => $voucher->nilai,
            'diskon'     => $diskon,
            'total_baru' => $totalBaru,
            'pesan'      => 'Voucher berhasil! Hemat Rp ' . number_format($diskon, 0, ',', '.'),
        ]);
    }
}