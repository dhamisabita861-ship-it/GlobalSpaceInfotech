<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, HasMedia, HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'short_description',
        'full_description',
        'features',
        'price',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    protected function slugSource(): string
    {
        return 'name';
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
