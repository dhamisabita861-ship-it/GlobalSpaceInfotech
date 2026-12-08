<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesImageUploads
{
    /**
     * Store an uploaded image on the public disk and return its path.
     * Existing local files are deleted when replaced.
     */
    protected function storeImage(Request $request, string $field, string $directory, ?string $existing = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $existing;
        }

        if ($existing && ! Str::startsWith($existing, ['http://', 'https://'])) {
            Storage::disk('public')->delete($existing);
        }

        return $request->file($field)->store($directory, 'public');
    }

    /**
     * Delete a locally stored file.
     */
    protected function deleteImage(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
