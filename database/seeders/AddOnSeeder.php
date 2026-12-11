<?php

namespace Database\Seeders;

use App\Enums\AddOnCategory;
use App\Models\AddOn;
use Illuminate\Database\Seeder;

class AddOnSeeder extends Seeder
{
    /**
     * Seed rental gear and counter stock.
     */
    public function run(): void
    {
        $addOns = [
            ['name' => 'Sewa raket + bola', 'category' => AddOnCategory::Rental, 'price' => 50000, 'unit' => 'per sesi', 'stock' => 24],
            ['name' => 'Tabung bola padel', 'category' => AddOnCategory::Purchase, 'price' => 35000, 'unit' => 'per tube', 'stock' => 40],
            ['name' => 'Handuk & loker', 'category' => AddOnCategory::Rental, 'price' => 0, 'unit' => 'termasuk', 'stock' => 24],
            ['name' => 'Air mineral', 'category' => AddOnCategory::Purchase, 'price' => 10000, 'unit' => 'per botol', 'stock' => 48],
        ];

        foreach ($addOns as $addOn) {
            AddOn::updateOrCreate(
                ['name' => $addOn['name']],
                [...$addOn, 'is_active' => true],
            );
        }
    }
}
