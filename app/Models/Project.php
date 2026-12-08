<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory, HasMedia, HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'category',
        'technologies',
        'customer_id',
        'project_url',
        'completion_date',
        'status',
    ];

    protected $casts = [
        'completion_date' => 'date',
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function getTechnologiesListAttribute(): array
    {
        return $this->toList('technologies');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->mediaUrl('image');
    }

    protected function slugSource(): string
    {
        return 'name';
    }
}
