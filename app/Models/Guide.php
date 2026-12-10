<?php

namespace App\Models;

class Guide extends Base
{
    protected $casts = ['steps' => 'array', 'is_published' => 'bool'];
    public function product() { return $this->belongsTo(Product::class); }
    public function carModel() { return $this->belongsTo(CarModel::class); }
    public function progress() { return $this->hasMany(GuideProgress::class); }
    public function getStepCountAttribute(): int { return count($this->steps ?? []); }
    /** First step picture, else the product photo. */
    public function getThumbUrlAttribute(): ?string
    {
        foreach ($this->steps ?? [] as $s) if ($u = self::stepImageUrl($s)) return $u;
        return $this->product?->image_url;
    }

    public function getYoutubeIdAttribute(): ?string { return youtube_id($this->video_url); }

    public static function stepImageUrl(array $step): ?string
    {
        return empty($step['image']) ? null : \Illuminate\Support\Facades\Storage::url($step['image']);
    }
}
