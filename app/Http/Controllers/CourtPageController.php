<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Inertia\Inertia;
use Inertia\Response;

class CourtPageController extends Controller
{
    /**
     * Show a public court dossier.
     */
    public function show(Court $court): Response
    {
        $court->load('rates');

        return Inertia::render('Public/CourtDetail', [
            'courtData' => $court,
            'otherCourts' => Court::query()
                ->whereKeyNot($court->getKey())
                ->orderBy('sort_order')
                ->limit(3)
                ->get(['name', 'slug', 'type', 'status', 'price_offpeak', 'price_peak', 'price_weekend', 'sort_order']),
        ]);
    }
}
