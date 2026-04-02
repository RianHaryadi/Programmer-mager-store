<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'subtotal', 'total',
        'status', 'notes', 'confirmed_at', 'completed_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    const STATUSES = [
        'pending' => ['label' => 'Menunggu Pembayaran', 'color' => 'yellow'],
        'paid' => ['label' => 'Sudah Dibayar', 'color' => 'blue'],
        'confirmed' => ['label' => 'Dikonfirmasi', 'color' => 'green'],
        'completed' => ['label' => 'Selesai', 'color' => 'emerald'],
        'cancelled' => ['label' => 'Dibatalkan', 'color' => 'red'],
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUSES[$this->status]['color'] ?? 'gray';
    }

    public function getStatusBadgeAttribute(): string
    {
        $label = $this->status_label;
        $colorValue = $this->status_color;

        $colors = [
            'yellow' => 'bg-amber-100 text-amber-800 border-amber-200',
            'blue' => 'bg-blue-100 text-blue-800 border-blue-200',
            'indigo' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'green' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'emerald' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'red' => 'bg-rose-100 text-rose-800 border-rose-200',
            'gray' => 'bg-slate-100 text-slate-800 border-slate-200',
        ];

        $class = $colors[$colorValue] ?? $colors['gray'];

        return "<span class=\"px-2.5 py-1 rounded-full text-xs font-bold border {$class}\">{$label}</span>";
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function isDownloadable(): bool
    {
        return in_array($this->status, ['confirmed', 'completed']);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'PM-' . strtoupper(uniqid());
        });
    }
}
