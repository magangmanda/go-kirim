<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    /**
     * Panel admin: daftar semua permintaan penarikan
     */
    public function index(Request $request)
    {
        $filter = $request->get('status', 'pending');

        $withdrawals = Withdrawal::with('mitra')
            ->when($filter !== 'all', fn($q) => $q->where('status', $filter))
            ->latest()
            ->paginate(15);

        $counts = [
            'pending'  => Withdrawal::pending()->count(),
            'approved' => Withdrawal::where('status', 'approved')->count(),
            'rejected' => Withdrawal::where('status', 'rejected')->count(),
            'all'      => Withdrawal::count(),
        ];

        return view('admin.withdrawal.index', compact('withdrawals', 'counts', 'filter'));
    }

    /**
     * Setujui permintaan penarikan
     */
    public function approve(Request $request, Withdrawal $withdrawal)
    {
        if (! $withdrawal->isPending()) {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        $withdrawal->update([
            'status'       => 'approved',
            'admin_note'   => $request->admin_note ?? 'Disetujui oleh admin.',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        // TODO: kirim notifikasi ke mitra (email / push notification)
        // Notification::send($withdrawal->mitra, new WithdrawalApproved($withdrawal));

        return back()->with('success', "Penarikan Rp " . number_format($withdrawal->amount, 0, ',', '.') . " berhasil disetujui.");
    }

    /**
     * Tolak permintaan penarikan → saldo dikembalikan ke mitra
     */
    public function reject(Request $request, Withdrawal $withdrawal)
    {
        if (! $withdrawal->isPending()) {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'admin_note' => ['required', 'string', 'max:255'],
        ], [
            'admin_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $withdrawal->update([
            'status'       => 'rejected',
            'admin_note'   => $request->admin_note,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        // ── Kembalikan saldo ke mitra ──────────────────────
        $withdrawal->mitra->mitraProfile()->increment('balance', $withdrawal->amount);

        // TODO: kirim notifikasi ke mitra
        // Notification::send($withdrawal->mitra, new WithdrawalRejected($withdrawal));

        return back()->with('success', "Penarikan ditolak dan saldo Rp " . number_format($withdrawal->amount, 0, ',', '.') . " telah dikembalikan.");
    }
}
