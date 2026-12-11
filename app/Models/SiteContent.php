<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class SiteContent extends Model
{
    /**
     * @return array<string, array<string, mixed>>
     */
    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    /**
     * Stored content keyed by section. Pages merge this over their defaults.
     *
     * @return array<string, mixed>
     */
    public static function stored(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }

    /**
     * @param  array<string, mixed>  $value
     */
    public static function put(string $key, array $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
