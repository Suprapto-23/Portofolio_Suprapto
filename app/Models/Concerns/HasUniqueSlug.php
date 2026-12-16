<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

// Mengisi slug otomatis dan mencegah error "duplicate entry" jika judul sama.
trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            if ($model->slug && ! $model->isDirty('slug')) {
                return;
            }

            $base = $model->slug ?: (Str::slug($model->title ?? $model->name) ?: 'item');
            $slug = $base;

            for ($i = 2; static::where('slug', $slug)->whereKeyNot($model->getKey())->exists(); $i++) {
                $slug = "$base-$i";
            }

            $model->slug = $slug;
        });
    }
}
