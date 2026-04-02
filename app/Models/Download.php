<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    protected $fillable = [
        'user_id', 'product_file_id', 'order_id',
        'token', 'expires_at', 'download_count',
        'max_downloads', 'last_downloaded_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_downloaded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productFile()
    {
        return $this->belongsTo(ProductFile::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function isValid(): bool
    {
        return $this->expires_at->isFuture()
            && $this->download_count < $this->max_downloads;
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isLimitReached(): bool
    {
        return $this->download_count >= $this->max_downloads;
    }
}
