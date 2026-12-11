<?php

namespace Database\Seeders;

use App\Enums\CourtStatus;
use App\Enums\CourtType;
use App\Models\Court;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourtSeeder extends Seeder
{
    /**
     * Seed the club's six courts.
     */
    public function run(): void
    {
        $courts = [
            [
                'name' => 'Court A',
                'type' => CourtType::Indoor,
                'image' => '/images/court-indoor.avif',
                'description' => 'Lapangan indoor ber-AC dengan turf bersertifikat WPT dan cahaya merata dari delapan lampu LED. Suhu dan pantulan bola stabil, jadi permainan terasa sama cepatnya pagi atau malam.',
                'price_offpeak' => 180000,
                'price_peak' => 240000,
                'price_weekend' => 260000,
            ],
            [
                'name' => 'Court B',
                'type' => CourtType::Indoor,
                'image' => '/images/court-indoor.avif',
                'description' => 'Lapangan indoor ber-AC dengan turf bersertifikat WPT dan cahaya merata dari delapan lampu LED. Suhu dan pantulan bola stabil, jadi permainan terasa sama cepatnya pagi atau malam.',
                'price_offpeak' => 180000,
                'price_peak' => 240000,
                'price_weekend' => 260000,
            ],
            [
                'name' => 'Court C',
                'type' => CourtType::SemiOutdoor,
                'image' => '/images/court-semi-outdoor.avif',
                'description' => 'Berada di bawah kanopi dengan sirkulasi terbuka. Teduh saat matahari tinggi dan tetap kering saat hujan ringan, dengan pandangan langsung ke lapangan sekitar.',
                'price_offpeak' => 150000,
                'price_peak' => 200000,
                'price_weekend' => 220000,
            ],
            [
                'name' => 'Court D',
                'type' => CourtType::SemiOutdoor,
                'image' => '/images/court-semi-outdoor.avif',
                'description' => 'Berada di bawah kanopi dengan sirkulasi terbuka. Teduh saat matahari tinggi dan tetap kering saat hujan ringan, dengan pandangan langsung ke lapangan sekitar.',
                'price_offpeak' => 150000,
                'price_peak' => 200000,
                'price_weekend' => 220000,
            ],
            [
                'name' => 'Court E',
                'type' => CourtType::Outdoor,
                'image' => '/images/court-outdoor.avif',
                'description' => 'Lapangan terbuka dengan floodlight 400 lux yang menyala sejak sore. Angin dan langit jadi bagian permainan — favorit untuk sesi matahari terbenam.',
                'price_offpeak' => 120000,
                'price_peak' => 160000,
                'price_weekend' => 180000,
            ],
            [
                'name' => 'Court F',
                'type' => CourtType::Outdoor,
                'image' => '/images/court-outdoor.avif',
                'description' => 'Lapangan terbuka dengan floodlight 400 lux yang menyala sejak sore. Angin dan langit jadi bagian permainan — favorit untuk sesi matahari terbenam.',
                'price_offpeak' => 120000,
                'price_peak' => 160000,
                'price_weekend' => 180000,
            ],
        ];

        foreach ($courts as $index => $court) {
            Court::updateOrCreate(
                ['slug' => Str::slug($court['name'])],
                [
                    ...$court,
                    'slug' => Str::slug($court['name']),
                    'status' => CourtStatus::Available,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
