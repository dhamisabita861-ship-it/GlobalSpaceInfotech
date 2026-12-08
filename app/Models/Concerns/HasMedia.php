<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasMedia
{
    /**
     * Resolve a stored image path or remote URL to a public URL.
     */
    public function mediaUrl(string $field = 'image', ?string $fallback = null): string
    {
        $value = $this->getAttribute($field);

        if (blank($value)) {
            return $fallback ?: 'https://placehold.co/800x600/e2e8f0/475569?text=GlobalSpaceInfotech';
        }

        if (Str::startsWith($value, ['http://', 'https://'])) {
            return $value;
        }

        return Storage::disk('public')->url($value);
    }

    /**
     * Convert a newline or comma separated text field into a clean array.
     */
    public function toList(string $field): array
    {
        $value = $this->getAttribute($field);

        if (blank($value)) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n|,/', $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
