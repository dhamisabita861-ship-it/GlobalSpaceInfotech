<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'name',
        'position',
        'photo',
        'biography',
        'skills',
        'email',
        'facebook',
        'twitter',
        'linkedin',
        'github',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function getSkillsListAttribute(): array
    {
        return $this->toList('skills');
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->mediaUrl('photo', 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&size=400&background=e2e8f0&color=475569');
    }
}
