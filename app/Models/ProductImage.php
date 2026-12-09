<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;

class ProductImage extends Base
{
    protected $casts = ['is_illustration' => 'bool'];
    public function product() { return $this->belongsTo(Product::class); }
    public function getUrlAttribute(): string { return Storage::url($this->path); }
}
