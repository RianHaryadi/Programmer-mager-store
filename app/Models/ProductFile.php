<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFile extends Model
{
    protected $fillable = ['product_id', 'name', 'file_path', 'file_type', 'file_size', 'is_primary'];

    protected $casts = [
        'is_primary' => 'boolean',
        'file_size' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        if (!$this->file_size)
            return 'N/A';
        $kb = $this->file_size / 1024;
        if ($kb < 1024)
            return round($kb, 1) . ' KB';
        return round($kb / 1024, 1) . ' MB';
    }
}
