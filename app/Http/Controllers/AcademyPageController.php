<?php

namespace App\Http\Controllers;

use App\Models\AcademySession;
use App\Models\Coach;
use Inertia\Inertia;
use Inertia\Response;

class AcademyPageController extends Controller
{
    /**
     * Show the public academy page with its roster and upcoming sessions.
     */
    public function __invoke(): Response
    {
        $sessions = AcademySession::query()
            ->with('coach:id,name')
            ->withCount('players')
            ->where('status', 'scheduled')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get()
            ->map(fn (AcademySession $session) => [
                'id' => $session->id,
                'title' => $session->title,
                'type' => $session->type,
                'starts_at' => $session->starts_at->toIso8601String(),
                'ends_at' => $session->ends_at?->toIso8601String(),
                'price' => $session->price,
                'max_participants' => $session->max_participants,
                'spots_left' => max($session->max_participants - $session->players_count, 0),
                'coach_id' => $session->coach_id,
                'coach_name' => $session->coach?->name,
            ]);

        return Inertia::render('Public/Academy', [
            'coaches' => Coach::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'specialty', 'rate_per_session']),
            'sessions' => $sessions,
        ]);
    }
}
