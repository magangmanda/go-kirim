<?php

// app/Http/Controllers/Admin/AdminRefundController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MitraEarning;
use App\Models\Refund;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminRefundController extends Controller
{
    /**
     * Daftar semua permintaan refund.
     * GET /admin/refunds
     */
    public function index(Request $request): View
    {
        $refunds = Refund::with(['order', 'user'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20);

        return view('admin.refunds.index', compact('refunds'));
    }

    /**
     * Admin menyetujui refund.
     * POST /admin/refunds/{refund}/approve
     */
    public function approveRefund(Refund $refund): RedirectResponse
    {
        if (! $refund->isPending()) {
            return back()->withErrors([
                'refund' => 'Refund ini sudah diproses sebelumnya (status: ' . $refund->status . ').',
            ]);
        }

        DB::transaction(function () use ($refund) {

            // ── 1. Approve refund ──────────────────────────────
            $refund->update([
                'status'       => 'approved',
                'processed_at' => now(),
            ]);

            // ── 2. Update status order ─────────────────────────
            $refund->order->update([
                'status'         => 'refunded',
                'payment_status' => 'refunded',
                'cancelled_at'   => now(),
            ]);

            // ── 3. Kembalikan saldo customer ───────────────────
            $refund->customer->addBalance($refund->amount);

            // ── 4. Koreksi komisi mitra & platform fee ─────────
            //
            // Cari MitraEarning asli dari order ini.
            // Jika ada → buat record koreksi NEGATIF sebagai
            // pembatalan komisi. Record lama tidak dihapus
            // agar riwayat tetap utuh (audit trail).
            //
            // Analogi: seperti catat -Rp di buku kas,
            // bukan menghapus catatan sebelumnya.
            //
            $originalEarning = MitraEarning::where('order_id', $refund->order_id)
                ->where('type', 'order')
                ->first();

            if ($originalEarning) {
                // Cek apakah koreksi sudah pernah dibuat sebelumnya
                // agar tidak double-koreksi jika admin klik 2x
                $alreadyCorrected = MitraEarning::where('order_id', $refund->order_id)
                    ->where('type', 'refund_correction')
                    ->exists();

                if (! $alreadyCorrected) {
                    MitraEarning::create([
                        'mitra_id'     => $originalEarning->mitra_id,
                        'order_id'     => $refund->order_id,
                        'type'         => 'refund_correction',  // tipe khusus koreksi refund

                        // Semua nilai NEGATIF — kebalikan dari earning asli
                        'gross_amount' => -$originalEarning->gross_amount,
                        'platform_fee' => -$originalEarning->platform_fee,
                        'net_amount'   => -$originalEarning->net_amount,

                        'bonus'        => 0,
                        'earned_date'  => now(),
                        'note'         => 'Koreksi refund order #' . $refund->order->order_code,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.refunds.index')
            ->with('success', 'Refund disetujui. Saldo customer dikembalikan & komisi mitra dikoreksi.');
    }

    /**
     * Admin menolak refund.
     * POST /admin/refunds/{refund}/reject
     */
    public function rejectRefund(Request $request, Refund $refund): RedirectResponse
    {
        if (! $refund->isPending()) {
            return back()->withErrors([
                'refund' => 'Refund ini sudah diproses sebelumnya (status: ' . $refund->status . ').',
            ]);
        }

        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $refund) {
            $refund->update([
                'status'       => 'rejected',
                'reason'       => $request->input('reason'),
                'processed_at' => now(),
            ]);

            // Kembalikan status order ke completed agar tidak menggantung
            $refund->order->update(['status' => 'completed']);
        });

        return redirect()->route('admin.refunds.index')
            ->with('success', 'Refund berhasil ditolak.');
    }
}