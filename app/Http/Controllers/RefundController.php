<?php
// app/Http/Controllers/RefundController.php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Refund;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefundController extends Controller
{
    /**
     * User mengajukan refund.
     * POST /orders/{order}/refund
     */
public function requestRefund(Request $request, Order $order): RedirectResponse
{
    if ($order->customer_id !== Auth::id()) {
        abort(403, 'Anda tidak memiliki akses ke order ini.');
    }

    if (! $order->canRequestRefund()) {
        return back()->withErrors([
            'refund' => $this->getRefundErrorMessage($order),
        ]);
    }

    $request->validate([
        'reason' => ['nullable', 'string', 'max:500'],
    ]);

    // ✔ update status ORDER
    $order->update([
        'status' => 'refund_requested'
    ]);

    // ✔ buat data refund
    Refund::create([
        'order_id' => $order->id,
        'user_id'  => auth()->id(),
        'amount'   => $order->total_fare,
        'reason'   => $request->input('reason'),
        'status'   => 'pending',
    ]);

    return back()->with('success', 'Permintaan refund berhasil dikirim.');
}

    private function getRefundErrorMessage(Order $order): string
    {
        if ($order->is_refunded) {
            return 'Order ini sudah pernah di-refund.';
        }

        if ($order->refund()->exists()) {
            return 'Permintaan refund untuk order ini sudah ada dan sedang diproses admin.';
        }

        // isPaid() sudah handle logika cash vs non-cash
        return 'Refund hanya dapat dilakukan untuk order yang sudah dibayar lunas. '
            . 'Status pembayaran saat ini: ' . $order->payment_status;
    }

    public function checkStatus(Order $order): \Illuminate\Http\JsonResponse
{
    if ($order->customer_id !== Auth::id()) {
        abort(403);
    }

    $refund = $order->refund;

    return response()->json([
        'status'       => $refund?->status ?? 'none',
        'processed_at' => $refund?->processed_at?->format('d M Y, H:i'),
        'amount'       => $refund?->amount,
    ]);
}
}