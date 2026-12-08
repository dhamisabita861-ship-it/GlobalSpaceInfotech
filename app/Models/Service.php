<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory, HasMedia, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'icon',
        'image',
        'short_description',
        'full_description',
        'features',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function getFeaturesListAttribute(): array
    {
        return $this->toList('features');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->mediaUrl('image');
    }
}
