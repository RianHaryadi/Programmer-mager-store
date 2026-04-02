<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = [
        'user_id', 'service_id', 'title', 'description',
        'deadline', 'reference_file', 'budget', 'status',
        'admin_notes', 'responded_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'responded_at' => 'datetime',
        'budget' => 'decimal:2',
    ];

    const STATUSES = [
        'pending' => ['label' => 'Menunggu', 'color' => 'yellow'],
        'reviewing' => ['label' => 'Ditinjau', 'color' => 'blue'],
        'in_progress' => ['label' => 'Dikerjakan', 'color' => 'indigo'],
        'completed' => ['label' => 'Selesai', 'color' => 'green'],
        'cancelled' => ['label' => 'Dibatalkan', 'color' => 'red'],
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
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
        $color = $this->status_color;
        $label = $this->status_label;

        $colors = [
            'yellow' => 'bg-amber-100 text-amber-800 border-amber-200',
            'blue' => 'bg-blue-100 text-blue-800 border-blue-200',
            'indigo' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'green' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'red' => 'bg-rose-100 text-rose-800 border-rose-200',
            'gray' => 'bg-slate-100 text-slate-800 border-slate-200',
        ];

        $class = $colors[$color] ?? $colors['gray'];

        return "<span class=\"px-2.5 py-1 rounded-full text-xs font-bold border {$class}\">{$label}</span>";
    }
}
