<?php

namespace App\Models;

use App\Enums\CourtStatus;
use App\Enums\CourtType;
use Database\Factories\CourtFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'type',
    'status',
    'image',
    'description',
    'price_offpeak',
    'price_peak',
    'price_weekend',
    'sort_order',
])]
class Court extends Model
{
    /** @use HasFactory<CourtFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => CourtType::class,
            'status' => CourtStatus::class,
        ];
    }

    /**
     * Optional per-hour rate overrides for this court.
     *
     * @return HasMany<CourtRate, $this>
     */
    public function rates(): HasMany
    {
        return $this->hasMany(CourtRate::class)
            ->orderBy('day_type')
            ->orderBy('start_time');
    }
}
