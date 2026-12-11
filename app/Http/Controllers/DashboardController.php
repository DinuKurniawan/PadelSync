<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Player overview: next match ticket and wallet balance.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $nextBooking = $user->bookings()
            ->with('court:id,name,type')
            ->where('starts_at', '>=', now())
            ->whereNot('status', BookingStatus::Cancelled->value)
            ->orderBy('starts_at')
            ->first();

        return Inertia::render('User/Dashboard', [
            'nextBooking' => $nextBooking ? [
                'code' => $nextBooking->code,
                'status' => $nextBooking->status->label(),
                'court' => $nextBooking->court->name,
                'court_type' => $nextBooking->court->type->label(),
                'starts_at' => $nextBooking->starts_at->toIso8601String(),
                'ends_at' => $nextBooking->ends_at->toIso8601String(),
            ] : null,
            'wallet' => [
                'balance' => (float) $user->wallet_balance,
            ],
        ]);
    }
}
