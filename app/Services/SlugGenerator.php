<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Silinmiş kayıtlar da sayılır: "slug" sütunundaki unique index onları da kapsar.
     *
     * @param  class-string<Model>  $model
     */
    public function generate(string $model, string $text): string
    {
        // Yalnızca simgelerden oluşan metinler boş slug üretir.
        $base = Str::slug($text) ?: Str::lower(Str::random(8));
        $slug = $base;

        for ($suffix = 2; $this->isTaken($model, $slug); $suffix++) {
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }

    /**
     * @param  class-string<Model>  $model
     */
    private function isTaken(string $model, string $slug): bool
    {
        return $model::query()->withoutGlobalScopes()->where('slug', $slug)->exists();
    }
}
