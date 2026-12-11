<?php

namespace App\Http\Controllers;

use App\Models\AcademySession;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class MatchPageController extends Controller
{
    /**
     * @var array<string, string>
     */
    public const LEVEL_LABELS = [
        'beginner' => 'Beginner',
        'bronze' => 'Bronze',
        'silver' => 'Silver',
        'gold' => 'Gold',
    ];

    /**
     * Registered open play sessions, tournaments and match history for the player.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $sessions = AcademySession::query()
            ->whereIn('type', ['americano', 'mexicano'])
            ->where('status', 'scheduled')
            ->where('starts_at', '>=', now())
            ->whereHas('players', fn ($query) => $query->whereKey($user->id))
            ->orderBy('starts_at')
            ->get(['id', 'title', 'type', 'starts_at', 'ends_at', 'price']);

        $tournaments = Tournament::query()
            ->whereHas('registrations', fn ($query) => $query
                ->where('user_id', $user->id)
                ->where('status', '!=', 'cancelled'))
            ->where('starts_at', '>=', now())
            ->with(['registrations' => fn ($query) => $query->where('user_id', $user->id)])
            ->orderBy('starts_at')
            ->get(['id', 'name', 'level', 'starts_at', 'entry_fee']);

        $events = $sessions
            ->map(fn (AcademySession $session): array => [
                'key' => 'session-'.$session->id,
                'kind' => 'open_play',
                'title' => $session->title,
                'type' => $session->type,
                'level' => null,
                'starts_at' => $session->starts_at->toIso8601String(),
                'ends_at' => $session->ends_at?->toIso8601String(),
                'price' => $session->price,
                'status' => 'scheduled',
            ])
            ->concat($tournaments->map(fn (Tournament $tournament): array => [
                'key' => 'tournament-'.$tournament->id,
                'kind' => 'tournament',
                'title' => $tournament->name,
                'type' => null,
                'level' => $tournament->level,
                'starts_at' => $tournament->starts_at->toIso8601String(),
                'ends_at' => null,
                'price' => $tournament->entry_fee,
                'status' => $tournament->registrations->first()?->status ?? 'pending',
            ]))
            ->sortBy('starts_at')
            ->values();

        $matches = $this->matchHistory($user->id);
        $wins = $matches->where('won', true)->count();
        $played = $matches->count();

        return Inertia::render('User/Matches', [
            'level' => [
                'key' => $this->levelKey($user->level),
                'label' => self::LEVEL_LABELS[$this->levelKey($user->level)],
            ],
            'stats' => [
                'upcoming_events' => $events->count(),
                'matches_played' => $played,
                'wins' => $wins,
                'win_rate' => $played > 0 ? (int) round($wins / $played * 100) : 0,
            ],
            'events' => $events->all(),
            'matches' => $matches->all(),
        ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function matchHistory(int $userId): Collection
    {
        $tournaments = Tournament::query()
            ->whereHas('registrations', fn ($query) => $query
                ->where('user_id', $userId)
                ->where('status', 'confirmed'))
            ->whereNotNull('bracket')
            ->orderBy('starts_at')
            ->get(['id', 'name', 'starts_at', 'bracket']);

        $rows = collect();
        $opponentIds = collect();

        foreach ($tournaments as $tournament) {
            $rounds = $tournament->bracket ?? [];

            foreach ($rounds as $round) {
                foreach ($round['matches'] ?? [] as $match) {
                    $players = [$match['player_one'], $match['player_two']];

                    if (! in_array($userId, $players, true)
                        || in_array(null, $players, true)
                        || $match['score_one'] === null
                        || $match['score_two'] === null) {
                        continue;
                    }

                    $isPlayerOne = $match['player_one'] === $userId;
                    $opponentId = $isPlayerOne ? $match['player_two'] : $match['player_one'];
                    $opponentIds->push($opponentId);

                    $rows->push([
                        'played_at' => $tournament->starts_at->toIso8601String(),
                        'tournament' => $tournament->name,
                        'round' => $round['round'],
                        'total_rounds' => count($rounds),
                        'opponent_id' => $opponentId,
                        'score' => sprintf(
                            '%d–%d',
                            $isPlayerOne ? $match['score_one'] : $match['score_two'],
                            $isPlayerOne ? $match['score_two'] : $match['score_one'],
                        ),
                        'won' => $match['winner'] === $userId,
                    ]);
                }
            }
        }

        $names = User::query()->whereKey($opponentIds->unique())->pluck('name', 'id');

        return $rows
            ->map(fn (array $row): array => [
                ...$row,
                'opponent' => $names[$row['opponent_id']] ?? 'Pemain dihapus',
            ])
            ->sortByDesc('played_at')
            ->values();
    }

    private function levelKey(?string $level): string
    {
        return array_key_exists($level ?? '', self::LEVEL_LABELS) ? $level : 'beginner';
    }
}
