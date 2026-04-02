<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Service extends Model
{
    use Sluggable;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'is_negotiable',
        'features', 'delivery_days', 'revisions', 'badge_color',
        'is_active', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'is_negotiable' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => ['source' => 'name']
        ];
    }

    public function requests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_negotiable)
            return 'Negosiasi';
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
