<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'payment_method', 'payment_gateway', 'bank_name', 'account_name',
        'account_number', 'amount', 'proof_file', 'status',
        'rejected_reason', 'paid_at', 'confirmed_at', 'confirmed_by',
        'midtrans_snap_token', 'midtrans_redirect_url',
        'midtrans_transaction_id', 'midtrans_payment_type',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    const STATUSES = [
        'pending' => ['label' => 'Menunggu Konfirmasi', 'color' => 'yellow'],
        'confirmed' => ['label' => 'Dikonfirmasi', 'color' => 'green'],
        'rejected' => ['label' => 'Ditolak', 'color' => 'red'],
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class , 'confirmed_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUSES[$this->status]['color'] ?? 'gray';
    }
}
