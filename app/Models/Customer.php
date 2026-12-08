<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'company_name',
        'logo',
        'website',
        'description',
        'contact_person',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->mediaUrl('logo', 'https://placehold.co/300x140/f8fafc/475569?text='.urlencode($this->company_name));
    }
}
