<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Order, MitraProfile, ServiceRate, MitraEarning};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Storage};
use App\Services\BonusService;
use App\Models\BonusRate;
use App\Models\Voucher;
use App\Models\OrderTracking; 

class AdminController extends Controller
{
    // ── Dashboard ──────────────────────────────────────────────
public function dashboard(Request $request)
{
    $period = $request->get('period', 'today');
 
    [$start, $end] = match ($period) {
        'week'  => [now()->startOfWeek(), now()->endOfWeek()],
        'month' => [now()->startOfMonth(), now()->endOfMonth()],
        default => [today()->startOfDay(), today()->endOfDay()],
    };
 
    // ══════════════════════════════════════════════════════════
    // QUERY KOMISI — baca dari MitraEarning, bukan dari orders
    //
    // Kenapa? Karena MitraEarning sudah punya record negatif
    // (type='refund_correction') saat refund disetujui.
    // Dengan sum() di sini, koreksi refund otomatis terhitung.
    //
    // Analogi: total kas = semua pemasukan + semua pengeluaran
    //          (pengeluaran sudah negatif, langsung ikut terhitung)
    // ══════════════════════════════════════════════════════════
 
    // Revenue period (today/week/month) — pakai earned_date
    $revenue = MitraEarning::whereBetween('earned_date', [$start, $end])
        ->sum('platform_fee');
 
    // Revenue per service type — join ke orders untuk filter service_type
    $revenueKirimBarang = MitraEarning::join('orders', 'mitra_earnings.order_id', '=', 'orders.id')
        ->whereBetween('mitra_earnings.earned_date', [$start, $end])
        ->where('orders.service_type', 'kirim_barang')
        ->sum('mitra_earnings.platform_fee');
 
    $revenueAntarOrang = MitraEarning::join('orders', 'mitra_earnings.order_id', '=', 'orders.id')
        ->whereBetween('mitra_earnings.earned_date', [$start, $end])
        ->where('orders.service_type', 'antar_orang')
        ->sum('mitra_earnings.platform_fee');
 
    // Total komisi semua waktu — otomatis berkurang saat ada refund
    $totalKomisi = MitraEarning::sum('platform_fee');
 
    // Chart revenue — pakai earned_date, bukan completed_at
    $revenueChart = MitraEarning::selectRaw('DATE(earned_date) as date, SUM(platform_fee) as total')
        ->whereBetween('earned_date', [$start, $end])
        ->groupBy('date')
        ->orderBy('date')
        ->pluck('total', 'date');
 
    // ══════════════════════════════════════════════════════════
    // Bagian bawah ini TIDAK BERUBAH — sama persis dengan sebelumnya
    // ══════════════════════════════════════════════════════════
 
    $orderCount     = Order::whereBetween('created_at', [$start, $end])->count();
    $todayOrders    = Order::today()->count();
    $todayRevenue   = $revenue;
    $totalCustomers = User::where('role', 'customer')->count();
    $totalMitras    = User::where('role', 'mitra')->count();
    $activeMitras   = MitraProfile::where('is_online', true)
        ->whereHas('user', fn($q) => $q->where('is_active', true)->where('status', '!=', 'suspended'))
        ->count();
    $pendingOrders  = Order::where('status', 'waiting')->count();
    $recentOrders   = Order::with('customer', 'mitra')->latest()->take(10)->get();
    $orderStats     = Order::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
 
    return view('admin.dashboard', compact(
        'todayOrders', 'todayRevenue', 'totalCustomers',
        'activeMitras', 'totalMitras', 'pendingOrders',
        'recentOrders', 'orderStats', 'revenueChart',
        'period', 'revenue', 'revenueKirimBarang', 'revenueAntarOrang',
        'orderCount', 'start', 'end', 'totalKomisi'
    ));
}

    // ── Manajemen Transaksi ────────────────────────────────────
    public function transactions(Request $request)
    {
        
        $query = Order::with('customer', 'mitra')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('service_type')) {
            $query->where('service_type', $request->service_type);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('order_code', 'like', "%$s%")->orWhereHas('customer', fn($q2) => $q2->where('name', 'like', "%$s%")));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(20)->withQueryString();
        return view('admin.transactions', compact('orders'));
    }

    // ── Manajemen Customer ─────────────────────────────────────
    public function customers(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('ordersAsCustomer')->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(
                fn($q) => $q
                    ->where('name', 'like', "%$s%")
                    ->orWhere('email', 'like', "%$s%")
                    ->orWhere('phone', 'like', "%$s%"),
            );
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $customers = $query->paginate(20)->withQueryString();
        return view('admin.customers', compact('customers'));
    }

    // ── Manajemen Mitra ────────────────────────────────────────
    public function mitras(Request $request)
    {
        $query = User::where('role', 'mitra')->with('mitraProfile')->withCount('ordersAsMitra')->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }
        if ($request->filled('vehicle_type')) {
            $query->whereHas('mitraProfile', fn($q) => $q->where('vehicle_type', $request->vehicle_type));
        }

        $mitras = $query->paginate(20)->withQueryString();
        return view('admin.mitras', compact('mitras'));
    }

    // ── Toggle User Status ─────────────────────────────────────
    // BARU
    public function toggleUserStatus(User $user)
    {
        if ($user->is_active) {
            // Suspend
            $user->update([
                'is_active' => false,
                'status' => 'suspended',
            ]);
            // Paksa offline
            $user->mitraProfile?->update(['is_online' => false]);

            return back()->with('success', "Mitra {$user->name} berhasil disuspend.");
        } else {
            // Aktifkan kembali
            $user->update([
                'is_active' => true,
                'status' => 'active',
            ]);

            return back()->with('success', "Mitra {$user->name} berhasil diaktifkan kembali.");
        }
    }

    // ── Setting Tarif ──────────────────────────────────────────
    public function rates()
    {
        $rates = ServiceRate::all()->keyBy('vehicle_type');
        return view('admin.rates', compact('rates'));
    }

    public function updateRates(Request $request)
    {
        $data = $request->validate([
            'motor_rate_per_km' => 'required|numeric|min:100',
            'motor_service_fee' => 'required|numeric|min:0',
            'motor_platform_commission' => 'required|numeric|min:0|max:50',
            'motor_min_fare' => 'required|numeric|min:0',
            'mobil_rate_per_km' => 'required|numeric|min:100',
            'mobil_service_fee' => 'required|numeric|min:0',
            'mobil_platform_commission' => 'required|numeric|min:0|max:50',
            'mobil_min_fare' => 'required|numeric|min:0',
        ]);

        foreach (['motor', 'mobil'] as $type) {
            ServiceRate::updateOrCreate(
                ['vehicle_type' => $type],
                [
                    'rate_per_km' => $data["{$type}_rate_per_km"],
                    'service_fee' => $data["{$type}_service_fee"],
                    'platform_commission' => $data["{$type}_platform_commission"],
                    'min_fare' => $data["{$type}_min_fare"],
                    'updated_by' => Auth::id(),
                ],
            );
        }

        return back()->with('success', 'Tarif berhasil diperbarui!');
    }

    // ── Order Detail & Force Update ────────────────────────────
    public function orderDetail(Order $order)
    {
        $order->load('customer', 'mitra.mitraProfile', 'items', 'trackings.updatedBy');
        return view('admin.order-detail', compact('order'));
    }

public function forceUpdateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:waiting,accepted,picking_up,in_progress,delivered,completed,cancelled'
    ]);

    $oldStatus = $order->status;
    $newStatus = $request->status;

    $updateData = [
        'status'       => $newStatus,
        'completed_at' => $newStatus === 'completed' ? now() : $order->completed_at,
        'cancelled_at' => $newStatus === 'cancelled' ? now() : $order->cancelled_at,
    ];

    // ✅ FIX: Isi platform_fee & mitra_earning jika belum ada
    if ($newStatus === 'completed' && $order->platform_fee == 0) {
        $updateData['platform_fee']  = round($order->base_fare * 0.1, 2);
        $updateData['mitra_earning'] = round($order->base_fare * 0.9, 2);
    }

    $order->update($updateData);

    OrderTracking::create([
        'order_id'    => $order->id,
        'status'      => $newStatus,
        'description' => "Status diubah paksa oleh admin dari {$oldStatus} ke {$newStatus}.",
        'updated_by'  => Auth::id(),
    ]);

    if ($newStatus === 'completed' && $order->mitra_id) {
        $order->refresh();
        $order->mitra?->mitraProfile?->increment('total_trips');
        $order->mitra?->mitraProfile?->increment('total_earnings', $order->mitra_earning ?? 0);

        // ✅ Buat MitraEarning juga
        MitraEarning::firstOrCreate(
            ['order_id' => $order->id],
            [
                'mitra_id'     => $order->mitra_id,
                'type'         => 'order',
                'gross_amount' => $order->base_fare ?? 0,
                'platform_fee' => $order->platform_fee ?? 0,
                'net_amount'   => $order->mitra_earning ?? 0,
                'bonus'        => 0,
                'earned_date'  => now(),
            ]
        );
    }

    return back()->with('success', "Status #{$order->order_code} diubah ke " . ucfirst(str_replace('_', ' ', $newStatus)));
}

    // ── Konfirmasi Pembayaran (QRIS & Transfer) ────────────────
    public function confirmPayment(Order $order)
    {
        // Guard: hanya bisa konfirmasi jika sudah ada bukti dan status pending
        abort_if($order->payment_status !== 'pending' || !$order->payment_proof, 422, 'Pesanan ini tidak dalam status menunggu konfirmasi.');

        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'paid_by' => Auth::id(),
        ]);

           cache()->put('payment_confirmed_' . $order->id, true, now()->addMinutes(10));

        return back()->with('success', 'Pembayaran #' . $order->order_code . ' dikonfirmasi!');
    }

    // ── Tolak Bukti Pembayaran ─────────────────────────────────
    // ✅ METHOD BARU — customer diminta upload ulang
    public function rejectPayment(Request $request, Order $order)
    {
        abort_if($order->payment_status !== 'pending', 422, 'Pesanan ini tidak dalam status menunggu konfirmasi.');

        $request->validate(
            [
                'reject_reason' => 'required|string|max:255',
            ],
            [
                'reject_reason.required' => 'Alasan penolakan wajib diisi.',
            ],
        );

        // Hapus bukti yang salah dari storage
        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->update([
            'payment_proof' => null,
            'payment_status' => 'unpaid', // customer harus upload ulang
        ]);

        return back()->with('success', 'Bukti pembayaran #' . $order->order_code . ' ditolak. Customer diminta upload ulang.');
    }

    // ── Daftar Pembayaran Transfer Menunggu Konfirmasi ─────────
    // ✅ METHOD BARU — khusus transfer (QRIS sudah ada di order detail)
    public function pendingTransfers(Request $request)
    {
        $query = Order::with('customer')->where('payment_method', 'transfer')->where('payment_status', 'pending')->whereNotNull('payment_proof')->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('order_code', 'like', "%$s%")->orWhereHas('customer', fn($q2) => $q2->where('name', 'like', "%$s%")));
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.pending-transfers', compact('orders'));
    }

    // ── Verifikasi Mitra ───────────────────────────────────────
    public function verifyMitra(Request $request, User $user)
    {
        abort_if($user->role !== 'mitra', 403);

        $request->validate([
            'status' => 'required|in:verified,rejected,pending',
        ]);

        $user->mitraProfile()->updateOrCreate(['user_id' => $user->id], ['status' => $request->status]);

        $label = match ($request->status) {
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            default => 'Pending',
        };

        return back()->with('success', "Status mitra {$user->name} berhasil diubah menjadi {$label}.");
    }

    // app/Http/Controllers/AdminController.php


    public function suspendMitra(User $user)
    {
        if ($user->isSuspended()) {
            return redirect()->back()->with('error', 'Mitra sudah dalam status suspended.');
        }

        $user->update([
            'status' => 'suspended',
            'is_active' => false,
        ]);

        return redirect()
            ->back()
            ->with('success', "Mitra {$user->name} berhasil disuspend.");
    }

    public function unsuspendMitra(User $user)
    {
        $user->update([
            'status' => 'active',
            'is_active' => true,
        ]);

        return redirect()
            ->back()
            ->with('success', "Suspend mitra {$user->name} berhasil dicabut.");
    }

    // AdminBonusController::processAll()
// ── Proses Bonus Performa ──────────────────────────────────
// ── Bonus Index ────────────────────────────────────────────
public function bonusIndex()
{
    $rates = BonusRate::orderBy('min_orders')->get();

    $mitraRecap = User::where('role', 'mitra')
        ->where('is_active', true)
        ->get()
        ->map(function ($user) {
            $bonus = app(BonusService::class)->calculate($user, 'week');
            return (object) array_merge($bonus, [
                'name' => $user->name,
                'id'   => $user->id,
            ]);
        })
        ->sortByDesc('order_count')
        ->values();

    $mitras = User::where('role', 'mitra')->orderBy('name')->get();

    $history = MitraEarning::with('mitra')
        ->whereIn('type', ['bonus', 'manual'])
        ->latest('earned_date')
        ->paginate(15);

    return view('admin.bonus', compact('rates', 'mitraRecap', 'mitras', 'history'));
}

// ── Bonus Update Tier ──────────────────────────────────────
public function bonusUpdate(Request $request, BonusRate $rate)
{
    $request->validate([
        'bonus_amount' => 'required|integer|min:0',
        'rating_bonus' => 'required|integer|min:0',
        'min_orders'   => 'required|integer|min:0',
        'max_orders'   => 'nullable|integer|min:0',
    ]);

    $rate->update([
        'bonus_amount' => $request->bonus_amount,
        'rating_bonus' => $request->rating_bonus,
        'min_orders'   => $request->min_orders,
        'max_orders'   => $request->max_orders ?: null,
        'is_active'    => $request->boolean('is_active'),
    ]);

    return back()->with('success', 'Konfigurasi ' . ucfirst($rate->tier_name) . ' berhasil disimpan.');
}

// ── Bonus Manual ───────────────────────────────────────────
public function bonusManual(Request $request)
{
    $request->validate([
        'mitra_id' => 'required|exists:users,id',
        'amount'   => 'required|integer|min:1',
        'period'   => 'required|in:today,week,month',
        'note'     => 'nullable|string|max:100',
    ]);

    MitraEarning::create([
        'mitra_id'     => $request->mitra_id,
        'type'         => 'manual',
        'bonus'        => $request->amount,
        'net_amount'   => 0,
        'gross_amount' => 0,
        'platform_fee' => 0,
        'note'         => $request->note,
        'period'       => $request->period,
        'earned_date'  => now(),
    ]);

    return back()->with('success', 'Bonus manual berhasil ditambahkan.');
}

// ── Proses Bonus Performa ──────────────────────────────────
public function processAll(Request $request)
{
    $period = $request->get('period', 'week');
    $results = [];

    // Tentukan rentang tanggal berdasarkan period
    $startDate = match($period) {
        'today' => now()->startOfDay(),
        'week'  => now()->startOfWeek(),
        'month' => now()->startOfMonth(),
    };

    User::where('role', 'mitra')
        ->where('is_active', true)
        ->each(function ($user) use ($period, $startDate, &$results) {
            $bonus = app(BonusService::class)->calculate($user, $period);

            if ($bonus['total_bonus'] > 0) {
                // ✅ Cek apakah bonus periode ini sudah pernah diproses
                $alreadyProcessed = MitraEarning::where('mitra_id', $user->id)
                    ->where('type', 'bonus')
                    ->where('period', $period)
                    ->whereDate('earned_date', '>=', $startDate)
                    ->exists();

                if (!$alreadyProcessed) {
                    MitraEarning::create([
                        'mitra_id'     => $user->id,
                        'type'         => 'bonus',
                        'tier'         => $bonus['tier'], 
                        'bonus'        => $bonus['total_bonus'],
                        'net_amount'   => 0,
                        'gross_amount' => 0,
                        'platform_fee' => 0,
                        'period'       => $period,
                        'earned_date'  => now(),
                        'note'         => 'Bonus performa tier ' . $bonus['tier'],
                    ]);

                    $results[] = [
                        'mitra'       => $user->name,
                        'order_count' => $bonus['order_count'],
                        'tier'        => $bonus['tier'],
                        'total_bonus' => $bonus['total_bonus'],
                        'status'      => 'dicairkan',
                    ];
                } else {
                    $results[] = [
                        'mitra'       => $user->name,
                        'order_count' => $bonus['order_count'],
                        'tier'        => $bonus['tier'],
                        'total_bonus' => $bonus['total_bonus'],
                        'status'      => 'sudah dicairkan', // ⚠️ skip
                    ];
                }
            }
        });

    $dicairkan = collect($results)->where('status', 'dicairkan')->count();
    $skip      = collect($results)->where('status', 'sudah dicairkan')->count();

    return redirect()->route('admin.bonus.index')
        ->with('success', "Proses selesai: {$dicairkan} bonus dicairkan, {$skip} mitra sudah dicairkan sebelumnya.");
}


public function vouchers()
{
    $vouchers = Voucher::withCount('usages as terpakai')->latest()->paginate(20);
    return view('admin.vouchers', compact('vouchers'));
}


public function voucherStore(Request $request)
{
    $request->validate([
        'kode'       => 'required|unique:vouchers,kode|alpha_num|max:20',
        'jenis'      => 'required|in:persen,nominal',
        'nilai'      => 'required|numeric|min:1',
        'min_order'  => 'nullable|numeric|min:0',
        'kuota'      => 'required|integer|min:1',
        'expired_at' => 'required|date|after:today',
    ], [
        'kode.unique'    => 'Kode voucher sudah digunakan.',
        'kode.alpha_num' => 'Kode hanya boleh huruf dan angka.',
        'expired_at.after' => 'Tanggal expired harus setelah hari ini.',
    ]);

    Voucher::create([
        'kode'      => strtoupper($request->kode),
        'jenis'     => $request->jenis,
        'nilai'     => $request->nilai,
        'min_order' => $request->min_order ?? 0,
        'kuota'     => $request->kuota,
        'expired_at'=> $request->expired_at,
        'is_active' => true,
    ]);

    return back()->with('success', 'Voucher berhasil dibuat!');
}

public function voucherToggle(Voucher $voucher)
{
    $newStatus = !$voucher->is_active;
    $voucher->update(['is_active' => $newStatus]);
    $status = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
    return back()->with('success', "Voucher {$voucher->kode} berhasil {$status}!");
}

public function voucherDestroy(Voucher $voucher)
{
    $kode = $voucher->kode;
    $voucher->delete();
    return back()->with('success', "Voucher {$kode} berhasil dihapus!");
}

}