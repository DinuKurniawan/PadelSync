<?php

namespace App\Http\Controllers;

use App\Enums\MembershipPlanType;
use App\Models\MembershipPlan;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MembershipController extends Controller
{
    /**
     * Customer membership, wallet and voucher overview.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $plan = $user->membershipPlan;

        return Inertia::render('User/Membership', [
            'membership' => [
                'status' => $this->membershipStatus($user),
                'plan' => $plan?->only(['id', 'name', 'type', 'price', 'credit_hours', 'discount_percent']),
                'expires_at' => $user->membership_expires_at?->toIso8601String(),
                'days_left' => $this->daysLeft($user),
                'benefits' => $this->benefits($plan),
            ],
            'wallet' => [
                'balance' => (float) $user->wallet_balance,
                'transactions' => $user->walletTransactions()
                    ->latest()
                    ->limit(20)
                    ->get()
                    ->map(fn ($transaction): array => [
                        'id' => $transaction->id,
                        'amount' => $transaction->amount,
                        'description' => $transaction->description,
                        'created_at' => $transaction->created_at?->toIso8601String(),
                    ])
                    ->all(),
            ],
            'vouchers' => Promo::query()
                ->where('is_active', true)
                ->where(fn ($query) => $query
                    ->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now()))
                ->where(fn ($query) => $query
                    ->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now()))
                ->where(fn ($query) => $query
                    ->whereNull('max_uses')
                    ->orWhereColumn('used_count', '<', 'max_uses'))
                ->orderBy('ends_at')
                ->get()
                ->map(fn (Promo $promo): array => [
                    'id' => $promo->id,
                    'name' => $promo->name,
                    'code' => $promo->code,
                    'discount_type' => $promo->discount_type->value,
                    'value' => $promo->value,
                    'ends_at' => $promo->ends_at?->toDateString(),
                ])
                ->all(),
            'topUpOptions' => MembershipPlan::query()
                ->where('type', MembershipPlanType::Credit)
                ->where('is_active', true)
                ->orderBy('price')
                ->get(['id', 'name', 'price', 'credit_hours'])
                ->map(fn (MembershipPlan $plan): array => [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'price' => $plan->price,
                    'credit_hours' => $plan->credit_hours,
                ])
                ->all(),
        ]);
    }

    private function membershipStatus(User $user): string
    {
        if ($user->membership_plan_id === null) {
            return 'none';
        }

        if ($user->membership_expires_at?->isPast()) {
            return 'expired';
        }

        return 'active';
    }

    private function daysLeft(User $user): ?int
    {
        if ($user->membership_expires_at === null) {
            return null;
        }

        return max(0, (int) now()->startOfDay()->diffInDays(
            $user->membership_expires_at->copy()->startOfDay(),
            false,
        ));
    }

    /**
     * @return array<int, array{label: string, icon: string}>
     */
    private function benefits(?MembershipPlan $plan): array
    {
        if ($plan === null) {
            return [];
        }

        $benefits = [];

        if ($plan->discount_percent > 0) {
            $benefits[] = [
                'label' => "Diskon {$plan->discount_percent}% dari tarif lapangan",
                'icon' => 'discount',
            ];
        }

        $benefits[] = [
            'label' => 'Prioritas booking H-14',
            'icon' => 'calendar',
        ];

        if ($plan->credit_hours !== null) {
            $benefits[] = [
                'label' => "Kredit {$plan->credit_hours} jam saat aktivasi",
                'icon' => 'wallet',
            ];
        }

        return $benefits;
    }
}
