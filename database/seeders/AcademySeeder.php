<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AcademySession;
use App\Models\Coach;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\User;
use Illuminate\Database\Seeder;

class AcademySeeder extends Seeder
{
    public function run(): void
    {
        $coaches = Coach::factory()->count(2)->create();

        $customers = User::query()
            ->where('role', UserRole::Customer)
            ->take(4)
            ->get();

        if ($customers->isEmpty()) {
            $customers = User::factory()->count(4)->create(['role' => UserRole::Customer]);
        }

        $class = AcademySession::factory()->for($coaches->first())->create([
            'title' => 'Kelas pemula dewasa',
            'type' => 'class',
            'starts_at' => now()->addDays(2)->setTime(18, 0),
            'ends_at' => now()->addDays(2)->setTime(19, 30),
            'price' => 150000,
        ]);
        $class->players()->attach($customers->take(3)->pluck('id'));

        AcademySession::factory()->for($coaches->last())->create([
            'title' => 'Mexicano akhir pekan',
            'type' => 'mexicano',
            'starts_at' => now()->addDays(5)->setTime(9, 0),
            'ends_at' => now()->addDays(5)->setTime(11, 0),
            'max_participants' => 16,
            'price' => 100000,
        ]);

        $tournament = Tournament::factory()->create([
            'name' => 'PadelSync Community Cup',
            'level' => 'intermediate',
            'status' => 'open',
        ]);

        foreach ($customers as $index => $customer) {
            TournamentRegistration::create([
                'tournament_id' => $tournament->id,
                'user_id' => $customer->id,
                'status' => $index < 3 ? 'confirmed' : 'pending',
            ]);
        }
    }
}
