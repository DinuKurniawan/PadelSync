<?php

namespace App\Models;

use App\Enums\AddOnCategory;
use Database\Factories\AddOnFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'category',
    'price',
    'unit',
    'stock',
    'is_active',
])]
class AddOn extends Model
{
    /** @use HasFactory<AddOnFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => AddOnCategory::class,
            'is_active' => 'boolean',
        ];
    }
}
