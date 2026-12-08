<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slug ?: $model->{$model->slugSource()};

            if (blank($source)) {
                return;
            }

            $base = Str::slug($source);
            $slug = $base;
            $index = 2;

            while (static::where('slug', $slug)
                ->when($model->exists, fn ($query) => $query->where('id', '!=', $model->getKey()))
                ->exists()) {
                $slug = $base.'-'.$index++;
            }

            $model->slug = $slug;
        });
    }

    protected function slugSource(): string
    {
        return 'title';
    }
}
