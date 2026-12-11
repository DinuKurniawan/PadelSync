<?php

namespace App\Models;

use Database\Factories\CoachFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'phone', 'specialty', 'rate_per_session', 'is_active'])]
class Coach extends Model
{
    /** @use HasFactory<CoachFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rate_per_session' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<AcademySession, $this>
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(AcademySession::class);
    }
}
