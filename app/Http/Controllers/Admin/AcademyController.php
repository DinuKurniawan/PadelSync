<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademySession;
use App\Models\Coach;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AcademyController extends Controller
{
    private const SESSION_TYPES = ['class', 'americano', 'mexicano'];

    private const SESSION_STATUSES = ['scheduled', 'completed', 'cancelled'];

    private const LEVELS = ['beginner', 'intermediate', 'advanced', 'open'];

    private const TOURNAMENT_STATUSES = ['draft', 'open', 'ongoing', 'completed'];

    private const REGISTRATION_STATUSES = ['pending', 'confirmed', 'waitlisted', 'cancelled'];

    public function index(): Response
    {
        $coaches = Coach::query()
            ->withCount('sessions')
            ->withCount(['sessions as upcoming_sessions_count' => fn ($query) => $query
                ->where('starts_at', '>=', now())
                ->where('status', 'scheduled'),
            ])
            ->orderBy('name')
            ->get();

        $sessions = AcademySession::query()
            ->with(['coach:id,name', 'players:id,name,email'])
            ->orderByDesc('starts_at')
            ->get();

        $tournaments = Tournament::query()
            ->with(['registrations' => fn ($query) => $query
                ->with('user:id,name,email')
                ->orderBy('id'),
            ])
            ->orderByDesc('starts_at')
            ->get()
            ->each(fn (Tournament $tournament) => $tournament->bracket = $this->bracketView($tournament));

        return Inertia::render('Admin/Academy', [
            'coaches' => $coaches,
            'sessions' => $sessions,
            'tournaments' => $tournaments,
            'players' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function storeCoach(Request $request): RedirectResponse
    {
        Coach::create($this->coachData($request));

        return back();
    }

    public function updateCoach(Request $request, Coach $coach): RedirectResponse
    {
        $coach->update($this->coachData($request));

        return back();
    }

    public function destroyCoach(Coach $coach): RedirectResponse
    {
        $coach->delete();

        return back();
    }

    public function storeSession(Request $request): RedirectResponse
    {
        AcademySession::create($this->sessionData($request));

        return back();
    }

    public function updateSession(Request $request, AcademySession $session): RedirectResponse
    {
        $session->update($this->sessionData($request));

        return back();
    }

    public function destroySession(AcademySession $session): RedirectResponse
    {
        $session->delete();

        return back();
    }

    public function storePlayer(Request $request, AcademySession $session): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')],
        ]);

        $session->loadCount('players');

        if ($session->status !== 'scheduled') {
            throw ValidationException::withMessages([
                'user_id' => 'Hanya sesi terjadwal yang bisa menerima pemain.',
            ]);
        }

        if ($session->players()->whereKey($data['user_id'])->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'Pemain sudah terdaftar di sesi ini.',
            ]);
        }

        if ($session->players_count >= $session->max_participants) {
            throw ValidationException::withMessages([
                'user_id' => 'Kuota sesi sudah penuh.',
            ]);
        }

        $session->players()->attach($data['user_id']);

        return back();
    }

    public function destroyPlayer(AcademySession $session, User $user): RedirectResponse
    {
        $session->players()->detach($user->id);

        return back();
    }

    public function storeTournament(Request $request): RedirectResponse
    {
        Tournament::create($this->tournamentData($request));

        return back();
    }

    public function updateTournament(Request $request, Tournament $tournament): RedirectResponse
    {
        $tournament->update($this->tournamentData($request));

        return back();
    }

    public function destroyTournament(Tournament $tournament): RedirectResponse
    {
        $tournament->delete();

        return back();
    }

    public function storeRegistration(Request $request, Tournament $tournament): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')],
        ]);

        if ($tournament->registrations()->where('user_id', $data['user_id'])->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'Pemain sudah terdaftar di turnamen ini.',
            ]);
        }

        $confirmed = $tournament->registrations()->where('status', 'confirmed')->count();

        $tournament->registrations()->create([
            'user_id' => $data['user_id'],
            'status' => $confirmed < $tournament->max_participants ? 'confirmed' : 'waitlisted',
        ]);

        return back();
    }

    public function updateRegistration(Request $request, Tournament $tournament, TournamentRegistration $registration): RedirectResponse
    {
        abort_unless($registration->tournament_id === $tournament->id, 404);

        $data = $request->validate([
            'status' => ['required', Rule::in(self::REGISTRATION_STATUSES)],
        ]);

        if ($data['status'] === 'confirmed' && $registration->status !== 'confirmed') {
            $confirmed = $tournament->registrations()
                ->where('status', 'confirmed')
                ->whereKeyNot($registration->id)
                ->count();

            if ($confirmed >= $tournament->max_participants) {
                throw ValidationException::withMessages([
                    'status' => 'Kuota turnamen sudah penuh.',
                ]);
            }
        }

        $registration->update($data);

        return back();
    }

    public function destroyRegistration(Tournament $tournament, TournamentRegistration $registration): RedirectResponse
    {
        abort_unless($registration->tournament_id === $tournament->id, 404);

        $registration->delete();

        return back();
    }

    public function generateBracket(Tournament $tournament): RedirectResponse
    {
        if ($tournament->status === 'completed') {
            throw ValidationException::withMessages([
                'bracket' => 'Turnamen sudah selesai, bagan tidak bisa dibuat ulang.',
            ]);
        }

        $players = $tournament->registrations()
            ->where('status', 'confirmed')
            ->pluck('user_id')
            ->all();

        if (count($players) < 2) {
            throw ValidationException::withMessages([
                'bracket' => 'Butuh minimal dua pemain terkonfirmasi.',
            ]);
        }

        shuffle($players);

        $slots = 2 ** (int) ceil(log(count($players), 2));
        $byeCount = $slots - count($players);
        $index = 0;
        $first = [];

        for ($i = 0; $i < $slots / 2; $i++) {
            if ($i < $byeCount) {
                $first[] = $this->match($players[$index++], null);
            } else {
                $first[] = $this->match($players[$index++], $players[$index++] ?? null);
            }
        }

        $rounds = [['round' => 1, 'matches' => $first]];

        for ($remaining = (int) ($slots / 2); $remaining > 1; $remaining = (int) ($remaining / 2)) {
            $rounds[] = [
                'round' => count($rounds) + 1,
                'matches' => array_fill(0, (int) ($remaining / 2), $this->match(null, null)),
            ];
        }

        foreach ($first as $i => $match) {
            if ($match['winner'] !== null && isset($rounds[1])) {
                $slot = $i % 2 === 0 ? 'player_one' : 'player_two';
                $rounds[1]['matches'][intdiv($i, 2)][$slot] = $match['winner'];
            }
        }

        $tournament->update(['bracket' => $rounds]);

        return back();
    }

    public function updateScore(Request $request, Tournament $tournament): RedirectResponse
    {
        $data = $request->validate([
            'round' => ['required', 'integer', 'min:1'],
            'match' => ['required', 'integer', 'min:0'],
            'score_one' => ['required', 'integer', 'min:0', 'max:99'],
            'score_two' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        if ($data['score_one'] === $data['score_two']) {
            throw ValidationException::withMessages([
                'score_one' => 'Skor padel tidak boleh imbang.',
            ]);
        }

        $bracket = $tournament->bracket;

        if (! $bracket) {
            throw ValidationException::withMessages([
                'bracket' => 'Buat bagan terlebih dahulu.',
            ]);
        }

        $roundIndex = $data['round'] - 1;
        $matchIndex = $data['match'];
        $match = $bracket[$roundIndex]['matches'][$matchIndex] ?? null;

        if (! $match) {
            throw ValidationException::withMessages([
                'match' => 'Pertandingan tidak ditemukan.',
            ]);
        }

        if ($match['player_one'] === null || $match['player_two'] === null) {
            throw ValidationException::withMessages([
                'match' => 'Pertandingan belum memiliki dua pemain.',
            ]);
        }

        $match['score_one'] = $data['score_one'];
        $match['score_two'] = $data['score_two'];
        $match['winner'] = $data['score_one'] > $data['score_two']
            ? $match['player_one']
            : $match['player_two'];
        $bracket[$roundIndex]['matches'][$matchIndex] = $match;

        if (isset($bracket[$roundIndex + 1])) {
            $next = &$bracket[$roundIndex + 1]['matches'][intdiv($matchIndex, 2)];

            if ($next['score_one'] !== null || $next['score_two'] !== null) {
                throw ValidationException::withMessages([
                    'score_one' => 'Babak berikutnya sudah dimainkan. Buat ulang bagan.',
                ]);
            }

            $next[$matchIndex % 2 === 0 ? 'player_one' : 'player_two'] = $match['winner'];
        }

        $tournament->update(['bracket' => $bracket]);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function coachData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'specialty' => ['nullable', 'string', 'max:80'],
            'rate_per_session' => ['required', 'integer', 'min:0', 'max:100000000'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function sessionData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(self::SESSION_TYPES)],
            'coach_id' => ['nullable', 'integer', Rule::exists('coaches', 'id')],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'max_participants' => ['required', 'integer', 'min:2', 'max:64'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'status' => ['required', Rule::in(self::SESSION_STATUSES)],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function tournamentData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'level' => ['required', Rule::in(self::LEVELS)],
            'starts_at' => ['required', 'date'],
            'entry_fee' => ['required', 'integer', 'min:0', 'max:100000000'],
            'max_participants' => ['required', 'integer', 'min:2', 'max:128'],
            'status' => ['required', Rule::in(self::TOURNAMENT_STATUSES)],
        ]);
    }

    /**
     * @return array{player_one: int|null, player_two: int|null, score_one: int|null, score_two: int|null, winner: int|null}
     */
    private function match(?int $playerOne, ?int $playerTwo): array
    {
        return [
            'player_one' => $playerOne,
            'player_two' => $playerTwo,
            'score_one' => null,
            'score_two' => null,
            'winner' => $playerOne !== null && $playerTwo === null ? $playerOne : null,
        ];
    }

    /**
     * @return array<int, array{round: int, matches: array<int, array<string, mixed>>}>
     */
    private function bracketView(Tournament $tournament): array
    {
        $bracket = $tournament->bracket;

        if (! $bracket) {
            return [];
        }

        $ids = collect($bracket)
            ->flatMap(fn (array $round) => collect($round['matches'])
                ->flatMap(fn (array $match) => [$match['player_one'], $match['player_two'], $match['winner']]))
            ->filter()
            ->unique();

        $names = User::query()->whereKey($ids)->pluck('name', 'id');

        return collect($bracket)->map(fn (array $round) => [
            'round' => $round['round'],
            'matches' => collect($round['matches'])->map(fn (array $match) => [
                'player_one' => $match['player_one'],
                'player_two' => $match['player_two'],
                'score_one' => $match['score_one'],
                'score_two' => $match['score_two'],
                'winner' => $match['winner'],
                'player_one_name' => $match['player_one'] ? ($names[$match['player_one']] ?? 'Pemain dihapus') : null,
                'player_two_name' => $match['player_two'] ? ($names[$match['player_two']] ?? 'Pemain dihapus') : null,
                'winner_name' => $match['winner'] ? ($names[$match['winner']] ?? 'Pemain dihapus') : null,
            ])->all(),
        ])->all();
    }
}
