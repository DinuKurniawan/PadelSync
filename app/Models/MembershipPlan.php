<?php

namespace App\Models;

use App\Enums\MembershipPlanType;
use Database\Factories\MembershipPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'price', 'duration_days', 'credit_hours', 'discount_percent', 'is_active'])]
class MembershipPlan extends Model
{
    /** @use HasFactory<MembershipPlanFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => MembershipPlanType::class,
            'price' => 'integer',
            'credit_hours' => 'float',
            'discount_percent' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Customers currently subscribed to this plan.
     *
     * @return HasMany<User, $this>
     */
    public function customers(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
