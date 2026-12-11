<?php

namespace App\Http\Controllers;

use App\Models\AddOn;
use App\Models\Court;
use Inertia\Inertia;
use Inertia\Response;

class PricingController extends Controller
{
    /**
     * Show the public rate card.
     */
    public function __invoke(): Response
    {
        return Inertia::render('Public/Pricing', [
            'courts' => Court::query()
                ->orderBy('sort_order')
                ->get(['name', 'slug', 'type', 'status', 'price_offpeak', 'price_peak', 'price_weekend']),
            'addOns' => AddOn::query()
                ->where('is_active', true)
                ->orderBy('category')
                ->orderBy('name')
                ->get(['name', 'category', 'price', 'unit', 'stock']),
        ]);
    }
}
