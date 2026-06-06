<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    protected $fillable = [
        'mitra_id',
        'amount',
        'bank_name',
        'account_number',
        'account_name',
        'status',
        'admin_note',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    // ── Relasi ──────────────────────────────────────────────
    public function mitra(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // ── Helper ──────────────────────────────────────────────
    public function getStatusBadgeAttribute(): array
    {
        return match($this->status) {
            'pending'  => ['label' => 'Menunggu',  'class' => 'badge-warning'],
            'approved' => ['label' => 'Disetujui', 'class' => 'badge-success'],
            'rejected' => ['label' => 'Ditolak',   'class' => 'badge-danger'],
            default    => ['label' => 'Unknown',   'class' => 'badge-secondary'],
        };
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // ── Scope ────────────────────────────────────────────────
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForMitra($query, int $mitraId)
    {
        return $query->where('mitra_id', $mitraId);
    }
}
